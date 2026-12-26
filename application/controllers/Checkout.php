
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('midtrans_lib');
    }

    // ==========================================
    // HALAMAN CHECKOUT
    // ==========================================
    public function index()
    {
        $cart = $this->session->userdata('keranjang');

        if (!is_array($cart) || empty($cart)) {
            $this->session->set_flashdata(
                'error',
                'Keranjang masih kosong.'
            );
            redirect('katalog');
            return;
        }

        $data['items'] = array();
        $data['total'] = 0;

        foreach ($cart as $id => $jumlah) {
            $menu = $this->db
                ->where('id', (int) $id)
                ->where('tersedia', 1)
                ->where('stok >', 0)
                ->get('menus')
                ->row();

            if (!$menu) {
                continue;
            }

            $jumlah = (int) $jumlah;

            if ($jumlah <= 0 || $jumlah > (int) $menu->stok) {
                continue;
            }

            $menu->jumlah = $jumlah;
            $menu->subtotal = $menu->harga * $jumlah;

            $data['items'][] = $menu;
            $data['total'] += $menu->subtotal;
        }

        if (empty($data['items'])) {
            $this->session->set_flashdata(
                'error',
                'Menu tidak tersedia atau stok tidak mencukupi.'
            );

            redirect('keranjang');
            return;
        }

        $this->load->view('pelanggan/checkout', $data);
    }


    // ==========================================
    // PROSES PENYIMPANAN PESANAN
    // ==========================================
    public function proses()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $nama = trim($this->input->post('nama_pelanggan', TRUE));
        $telepon = trim($this->input->post('no_telepon', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $catatan = trim($this->input->post('catatan', TRUE));

        // Validasi pelanggan.
        if (
            $nama === '' ||
            strlen($nama) > 100 ||
            $telepon === '' ||
            strlen($telepon) > 25 ||
            strlen($email) > 120 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $this->session->set_flashdata(
                'error',
                'Lengkapi data pelanggan dengan benar.'
            );

            redirect('checkout');
            return;
        }

        $cart = $this->session->userdata('keranjang');

        if (!is_array($cart) || empty($cart)) {
            $this->session->set_flashdata(
                'error',
                'Keranjang masih kosong.'
            );

            redirect('katalog');
            return;
        }

        $this->db->trans_begin();

        try {
            $items = array();
            $total = 0;

            // Periksa dan kunci stok.
            foreach ($cart as $id => $jumlah) {
                $id = (int) $id;
                $jumlah = (int) $jumlah;

                if ($id <= 0 || $jumlah <= 0) {
                    throw new Exception('Data keranjang tidak valid.');
                }

                $menu = $this->db->query(
                    "SELECT * FROM menus
                     WHERE id = ? AND tersedia = 1
                     FOR UPDATE",
                    array($id)
                )->row();

                if (!$menu || $jumlah > (int) $menu->stok) {
                    throw new Exception(
                        'Stok menu ' .
                        ($menu ? $menu->nama_menu : '') .
                        ' tidak mencukupi. Silakan periksa keranjang.'
                    );
                }

                $subtotal = (float) $menu->harga * $jumlah;

                $items[] = array(
                    'menu' => $menu,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                );

                $total += $subtotal;
            }

            if (empty($items) || $total <= 0) {
                throw new Exception('Tidak ada menu yang dapat dipesan.');
            }

            // Simpan pelanggan.
            $this->db->insert('pelanggan', array(
                'nama_pelanggan' => $nama,
                'no_telepon' => $telepon,
                'email' => $email
            ));

            $pelanggan_id = $this->db->insert_id();

            if (!$pelanggan_id) {
                throw new Exception('Gagal menyimpan data pelanggan.');
            }

            // Buat kode pesanan.
            $kode_pesanan = 'IMJ-' .
                date('YmdHis') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            // Simpan pesanan.
            $this->db->insert('pesanan', array(
                'kode_pesanan' => $kode_pesanan,
                'pelanggan_id' => $pelanggan_id,
                'user_id' => NULL,
                'tipe_pesanan' => 'online',
                'catatan' => $catatan,
                'subtotal' => $total,
                'total' => $total,
                'status_pesanan' => 'menunggu',
                'status_pembayaran' => 'pending',
                'stok_diproses' => 1
            ));

            $pesanan_id = $this->db->insert_id();

            if (!$pesanan_id) {
                throw new Exception('Gagal menyimpan pesanan.');
            }

            // Simpan detail dan kurangi stok.
            foreach ($items as $item) {
                $menu = $item['menu'];
                $jumlah = $item['jumlah'];

                $this->db->insert('detail_pesanan', array(
                    'pesanan_id' => $pesanan_id,
                    'menu_id' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'harga' => $menu->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $item['subtotal']
                ));

                $this->db
                    ->set('stok', 'stok - ' . (int) $jumlah, FALSE)
                    ->where('id', $menu->id)
                    ->update('menus');

                if ($this->db->affected_rows() !== 1) {
                    throw new Exception('Gagal memperbarui stok menu.');
                }
            }

            // Buat pembayaran pending.
            $this->db->insert('pembayaran', array(
                'pesanan_id' => $pesanan_id,
                'order_id_midtrans' => NULL,
                'snap_token' => NULL,
                'metode_pembayaran' => NULL,
                'total_pembayaran' => $total,
                'status_pembayaran' => 'pending'
            ));

            $pembayaran_id = $this->db->insert_id();

            if (!$pembayaran_id) {
                throw new Exception('Gagal membuat data pembayaran.');
            }

            // Catat log pembayaran.
            $this->db->insert('payment_logs', array(
                'pembayaran_id' => $pembayaran_id,
                'status_sebelumnya' => NULL,
                'status_baru' => 'pending',
                'sumber' => 'checkout',
                'transaction_id' => NULL,
                'payload' => json_encode(array(
                    'kode_pesanan' => $kode_pesanan,
                    'keterangan' => 'Pesanan online dibuat'
                ))
            ));

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyimpan pesanan ke database.');
            }

            $this->db->trans_commit();

            // Simpan izin akses pesanan pada sesi browser.
            $akses_pesanan = $this->session->userdata('akses_pesanan');

            if (!is_array($akses_pesanan)) {
                $akses_pesanan = array();
            }

            $akses_pesanan[$kode_pesanan] = TRUE;

            $this->session->set_userdata(
                'akses_pesanan',
                $akses_pesanan
            );

            // Kosongkan keranjang setelah berhasil.
            $this->session->unset_userdata('keranjang');

            // Arahkan ke halaman konfirmasi.
            redirect('checkout/konfirmasi/' . $kode_pesanan);

        } catch (Throwable $e) {
            $this->db->trans_rollback();

            log_message('error', 'Checkout gagal: ' . $e->getMessage());

            $this->session->set_flashdata('error', $e->getMessage());

            redirect('checkout');
        }
    }


    // ==========================================
    // HALAMAN KONFIRMASI PESANAN
    // ==========================================
    public function konfirmasi($kode = NULL)
    {
        if (empty($kode)) {
            redirect('katalog');
            return;
        }

        // Periksa hak akses sesi browser.
        $akses_pesanan = $this->session->userdata('akses_pesanan');

        if (
            !is_array($akses_pesanan) ||
            !isset($akses_pesanan[$kode]) ||
            $akses_pesanan[$kode] !== TRUE
        ) {
            show_error(
                'Anda tidak memiliki akses ke halaman konfirmasi pesanan ini.',
                403
            );
            return;
        }

        // Cari pesanan.
        $pesanan = $this->db
            ->where('kode_pesanan', $kode)
            ->get('pesanan')
            ->row();

        if (!$pesanan) {
            show_404();
            return;
        }

        $data['pesanan'] = $pesanan;

        // Ambil data pelanggan.
        $data['pelanggan'] = $this->db
            ->where('id', $pesanan->pelanggan_id)
            ->get('pelanggan')
            ->row();

        // Ambil detail pesanan.
        $data['detail'] = $this->db
            ->where('pesanan_id', $pesanan->id)
            ->get('detail_pesanan')
            ->result();

        // Ambil data pembayaran.
        $data['pembayaran'] = $this->db
            ->where('pesanan_id', $pesanan->id)
            ->get('pembayaran')
            ->row();

        // Ambil Client Key Midtrans.
        $this->config->load('midtrans', TRUE);
        $midtrans = $this->config->item('midtrans');

        $data['midtrans_client_key'] =
            $midtrans['midtrans_client_key'];

        $data['midtrans_is_production'] = FALSE;

        $this->load->view('pelanggan/konfirmasi', $data);
    }


    // ==========================================
    // MEMBUAT SNAP TOKEN MIDTRANS
    // ==========================================
    public function bayar($kode = NULL)
    {
        if (empty($kode)) {
            redirect('katalog');
            return;
        }

        // Periksa hak akses sesi browser.
        $akses_pesanan = $this->session->userdata('akses_pesanan');

        if (
            !is_array($akses_pesanan) ||
            !isset($akses_pesanan[$kode]) ||
            $akses_pesanan[$kode] !== TRUE
        ) {
            show_error(
                'Anda tidak memiliki akses ke pesanan ini.',
                403
            );
            return;
        }

        try {
            // Cari pesanan.
            $pesanan = $this->db
                ->where('kode_pesanan', $kode)
                ->get('pesanan')
                ->row();

            if (!$pesanan) {
                show_404();
                return;
            }

            // Cari pelanggan.
            $pelanggan = $this->db
                ->where('id', $pesanan->pelanggan_id)
                ->get('pelanggan')
                ->row();

            // Cari pembayaran.
            $pembayaran = $this->db
                ->where('pesanan_id', $pesanan->id)
                ->get('pembayaran')
                ->row();

            // Cari detail pesanan.
            $detail = $this->db
                ->where('pesanan_id', $pesanan->id)
                ->get('detail_pesanan')
                ->result();

            if (!$pelanggan || !$pembayaran || empty($detail)) {
                throw new Exception('Data pesanan tidak lengkap.');
            }

            if (
                $pembayaran->status_pembayaran !== 'pending' ||
                $pesanan->status_pembayaran !== 'pending'
            ) {
                throw new Exception('Pesanan tidak menunggu pembayaran.');
            }

            // Gunakan token yang sudah tersedia.
            if (!empty($pembayaran->snap_token)) {
                redirect('checkout/konfirmasi/' . $kode);
                return;
            }

            // Siapkan detail menu.
            $item_details = array();

            foreach ($detail as $item) {
                $item_details[] = array(
                    'id' => (string) $item->menu_id,
                    'price' => (int) round($item->harga),
                    'quantity' => (int) $item->jumlah,
                    'name' => substr($item->nama_menu, 0, 50)
                );
            }

            // Siapkan transaksi Midtrans.
            $params = array(
                'transaction_details' => array(
                    'order_id' => $pesanan->kode_pesanan,
                    'gross_amount' => (int) round($pesanan->total)
                ),

                'item_details' => $item_details,

                'customer_details' => array(
                    'first_name' => $pelanggan->nama_pelanggan,
                    'email' => $pelanggan->email,
                    'phone' => $pelanggan->no_telepon
                ),

                // URL tujuan setelah pembayaran selesai.
                'callbacks' => array(
                    'finish' => site_url(
                        'checkout/konfirmasi/' . $pesanan->kode_pesanan
                    )
                )
            );

            // Minta Snap Token.
            $snap_token = \Midtrans\Snap::getSnapToken($params);

            if (empty($snap_token)) {
                throw new Exception('Snap Token gagal dibuat.');
            }

            // Simpan Snap Token.
            $berhasil = $this->db
                ->where('id', $pembayaran->id)
                ->update('pembayaran', array(
                    'order_id_midtrans' => $pesanan->kode_pesanan,
                    'snap_token' => $snap_token
                ));

            if (!$berhasil) {
                throw new Exception('Gagal menyimpan Snap Token.');
            }

            // Kembali ke halaman konfirmasi.
            redirect('checkout/konfirmasi/' . $kode);

        } catch (Throwable $e) {
            log_message(
                'error',
                'Midtrans gagal membuat transaksi: ' . $e->getMessage()
            );

            show_error(
                'Pembayaran belum dapat dibuat. Periksa konfigurasi Midtrans dan log aplikasi.',
                500
            );
        }
    }
}
