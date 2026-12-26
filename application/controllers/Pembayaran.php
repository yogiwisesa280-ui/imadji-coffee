
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('midtrans_lib');
    }

    public function bayar($kode = NULL)
    {
        if (empty($kode)) {
            redirect('katalog');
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

        // Periksa status pembayaran.
        if ($pesanan->status_pembayaran !== 'pending') {
            $this->session->set_flashdata(
                'error',
                'Pesanan ini tidak sedang menunggu pembayaran.'
            );

            redirect('checkout/konfirmasi/' . $kode);
            return;
        }

        // Ambil data pelanggan.
        $pelanggan = $this->db
            ->where('id', $pesanan->pelanggan_id)
            ->get('pelanggan')
            ->row();

        // Ambil data pembayaran.
        $pembayaran = $this->db
            ->where('pesanan_id', $pesanan->id)
            ->get('pembayaran')
            ->row();

        if (!$pelanggan || !$pembayaran) {
            show_error('Data pembayaran tidak ditemukan.');
            return;
        }

        try {

            // Gunakan token yang sudah dibuat jika tersedia.
            if (empty($pembayaran->snap_token)) {

                $params = array(
                    'transaction_details' => array(
                        'order_id' => $pesanan->kode_pesanan,
                        'gross_amount' => (int) $pesanan->total
                    ),

                    'customer_details' => array(
                        'first_name' => $pelanggan->nama_pelanggan,
                        'email' => $pelanggan->email,
                        'phone' => $pelanggan->no_telepon
                    )
                );

                // Buat transaksi Snap ke Midtrans.
                $snap = \Midtrans\Snap::createTransaction($params);

                if (empty($snap->token)) {
                    throw new Exception(
                        'Midtrans tidak memberikan Snap Token.'
                    );
                }

                // Simpan Snap Token ke database.
                $this->db
                    ->where('id', $pembayaran->id)
                    ->update('pembayaran', array(
                        'order_id_midtrans' => $pesanan->kode_pesanan,
                        'snap_token' => $snap->token
                    ));

                if ($this->db->affected_rows() < 0) {
                    throw new Exception(
                        'Gagal menyimpan Snap Token.'
                    );
                }

                $token = $snap->token;

            } else {
                $token = $pembayaran->snap_token;
            }

            // Ambil Client Key Sandbox.
            $this->config->load('midtrans', TRUE);

            $midtrans_config = $this->config->item('midtrans');

            $data['snap_token'] = $token;
            $data['client_key'] =
                $midtrans_config['midtrans_client_key'];

            $data['pesanan'] = $pesanan;

            $this->load->view(
                'pelanggan/pembayaran',
                $data
            );

        } catch (Throwable $e) {

            log_message(
                'error',
                'Midtrans error: ' . $e->getMessage()
            );

            show_error(
                'Gagal menghubungkan pembayaran ke Midtrans. Periksa konfigurasi dan koneksi internet.'
            );
        }
    }
}
