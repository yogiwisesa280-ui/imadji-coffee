
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midtrans_webhook extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->config->load('midtrans', TRUE);
    }

    public function index()
    {
        // Webhook hanya menerima POST
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Method Not Allowed', 405);
            return;
        }

        // Membaca notifikasi Midtrans
        $json = json_decode($this->input->raw_input_stream);

        if (
            !$json ||
            !isset(
                $json->order_id,
                $json->status_code,
                $json->gross_amount,
                $json->signature_key,
                $json->transaction_status
            )
        ) {
            show_error('Notifikasi Midtrans tidak lengkap.', 400);
            return;
        }

        // Verifikasi signature
        $signature_key = $this->config->item(
            'midtrans_signature_key',
            'midtrans'
        );

        if (empty($signature_key)) {
            log_message('error', 'Midtrans signature key tidak tersedia.');
            show_error('Konfigurasi signature tidak tersedia.', 500);
            return;
        }

        $signature = hash(
            'sha512',
            $json->order_id .
            $json->status_code .
            $json->gross_amount .
            $signature_key
        );

        if (!hash_equals($signature, $json->signature_key)) {
            log_message('error', 'Midtrans signature tidak valid.');
            show_error('Signature tidak valid.', 403);
            return;
        }

        // Mulai transaksi database
        $this->db->trans_begin();

        // Kunci data pembayaran
        $pembayaran = $this->db->query(
            "SELECT * FROM pembayaran
             WHERE order_id_midtrans = ?
             FOR UPDATE",
            array($json->order_id)
        )->row();

        if (!$pembayaran) {
            $this->db->trans_rollback();
            show_error('Data pembayaran tidak ditemukan.', 404);
            return;
        }

        // Validasi nominal
        $nominal_midtrans = number_format(
            (float) $json->gross_amount, 2, '.', ''
        );

        $nominal_database = number_format(
            (float) $pembayaran->total_pembayaran, 2, '.', ''
        );

        if ($nominal_midtrans !== $nominal_database) {
            $this->db->trans_rollback();
            show_error('Nominal pembayaran tidak sesuai.', 400);
            return;
        }

        // Kunci data pesanan
        $pesanan = $this->db->query(
            "SELECT * FROM pesanan WHERE id = ? FOR UPDATE",
            array($pembayaran->pesanan_id)
        )->row();

        if (!$pesanan) {
            $this->db->trans_rollback();
            show_error('Data pesanan tidak ditemukan.', 404);
            return;
        }

        // Membaca status Midtrans
        $transaction_status = strtolower($json->transaction_status);

        $fraud_status = isset($json->fraud_status)
            ? strtolower($json->fraud_status)
            : '';

        // Konversi status
        switch ($transaction_status) {
            case 'settlement':
                $status_baru = 'berhasil';
                break;

            case 'capture':
                $status_baru = ($fraud_status === 'accept')
                    ? 'berhasil'
                    : 'pending';
                break;

            case 'pending':
                $status_baru = 'pending';
                break;

            case 'deny':
            case 'cancel':
            case 'failure':
                $status_baru = 'gagal';
                break;

            case 'expire':
                $status_baru = 'kedaluwarsa';
                break;

            default:
                $this->db->trans_rollback();
                show_error('Status transaksi tidak dikenali.', 400);
                return;
        }

        // Status pembayaran yang sudah final tidak boleh diturunkan
        if (
            in_array(
                $pembayaran->status_pembayaran,
                array('berhasil', 'dikembalikan'),
                TRUE
            )
        ) {
            $this->db->trans_commit();
            echo 'OK';
            return;
        }

        $status_lama = $pembayaran->status_pembayaran;

        // Perbarui pembayaran
        $this->db
            ->where('id', $pembayaran->id)
            ->update('pembayaran', array(
                'status_pembayaran' => $status_baru,
                'transaction_id_midtrans' =>
                    isset($json->transaction_id)
                        ? $json->transaction_id
                        : NULL,
                'metode_pembayaran' =>
                    isset($json->payment_type)
                        ? $json->payment_type
                        : NULL
            ));

        // Perbarui status pesanan
        $this->db
            ->where('id', $pesanan->id)
            ->update('pesanan', array(
                'status_pembayaran' => $status_baru
            ));

        // Kembalikan stok SATU KALI jika pembayaran gagal/kedaluwarsa
        if (
            in_array($status_baru, array('gagal', 'kedaluwarsa'), TRUE) &&
            (int) $pesanan->stok_diproses === 1
        ) {
            $detail_pesanan = $this->db
                ->where('pesanan_id', $pesanan->id)
                ->get('detail_pesanan')
                ->result();

            foreach ($detail_pesanan as $item) {
                $this->db
                    ->set(
                        'stok',
                        'stok + ' . (int) $item->jumlah,
                        FALSE
                    )
                    ->where('id', $item->menu_id)
                    ->update('menus');
            }

            // Tandai stok sudah dikembalikan
            $this->db
                ->where('id', $pesanan->id)
                ->update('pesanan', array(
                    'stok_diproses' => 0
                ));
        }

        // Catat riwayat perubahan status
        if ($status_lama !== $status_baru) {
            $this->db->insert('payment_logs', array(
                'pembayaran_id' => $pembayaran->id,
                'status_sebelumnya' => $status_lama,
                'status_baru' => $status_baru,
                'sumber' => 'midtrans',
                'transaction_id' =>
                    isset($json->transaction_id)
                        ? $json->transaction_id
                        : NULL,
                'payload' => json_encode($json)
            ));
        }

        // Periksa transaksi database
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            log_message(
                'error',
                'Midtrans webhook gagal memperbarui database.'
            );

            show_error('Gagal memperbarui pembayaran.', 500);
            return;
        }

        // Selesaikan transaksi
        $this->db->trans_commit();

        echo 'OK';
    }
}
