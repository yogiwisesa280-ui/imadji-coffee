
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    // MENGAMBIL SEMUA PESANAN YANG BELUM SELESAI
    public function get_all_pesanan()
    {
        return $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id = pesanan.pelanggan_id', 'left')
            ->where("(pesanan.status_pesanan != 'selesai' OR pesanan.status_pembayaran != 'berhasil')", NULL, FALSE)
            ->order_by('pesanan.created_at', 'DESC')
            ->get()
            ->result();
    }

    // MENGAMBIL PESANAN BERDASARKAN ID
    public function get_pesanan_by_id($id)
    {
        return $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.no_telepon')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id = pesanan.pelanggan_id', 'left')
            ->where('pesanan.id', $id)
            ->get()
            ->row();
    }

    // MENGAMBIL DETAIL PESANAN
    public function get_detail_pesanan($id)
    {
        return $this->db
            ->where('pesanan_id', $id)
            ->get('detail_pesanan')
            ->result();
    }

    // MENGUBAH STATUS PESANAN
    public function ubah_status($id, $status)
    {
        $pesanan = $this->get_pesanan_by_id($id);

        if (!$pesanan || $pesanan->status_pembayaran !== 'berhasil') {
            return FALSE;
        }

        $alur_status = array(
            'menunggu' => array('diproses'),
            'diproses' => array('siap_diambil'),
            'siap_diambil' => array('selesai')
        );

        $status_sekarang = $pesanan->status_pesanan;

        if (
            !isset($alur_status[$status_sekarang]) ||
            !in_array($status, $alur_status[$status_sekarang], TRUE)
        ) {
            return FALSE;
        }

        return $this->db
            ->where('id', $id)
            ->where('status_pembayaran', 'berhasil')
            ->update('pesanan', array(
                'status_pesanan' => $status
            ));
    }

    // MEMBATALKAN PESANAN DAN MENGEMBALIKAN STOK
    public function batalkan_pesanan($id)
    {
        $this->db->trans_begin();

        $pesanan = $this->db->query(
            "SELECT * FROM pesanan WHERE id = ? FOR UPDATE",
            array($id)
        )->row();

        if (!$pesanan) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan tidak ditemukan.'
            );
        }

        if (
            $pesanan->status_pesanan === 'selesai' ||
            $pesanan->status_pesanan === 'dibatalkan'
        ) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan selesai atau sudah dibatalkan.'
            );
        }

        if ($pesanan->status_pembayaran !== 'berhasil') {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Status pembayaran tidak memungkinkan pembatalan ini.'
            );
        }

        if ((int) $pesanan->stok_diproses === 1) {
            $detail = $this->get_detail_pesanan($id);

            foreach ($detail as $item) {
                $this->db
                    ->set('stok', 'stok + ' . (int) $item->jumlah, FALSE)
                    ->where('id', $item->menu_id)
                    ->update('menus');
            }
        }

        $this->db
            ->where('id', $id)
            ->update('pesanan', array(
                'status_pesanan' => 'dibatalkan',
                'stok_diproses' => 0
            ));

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pembatalan gagal. Silakan coba lagi.'
            );
        }

        $this->db->trans_commit();

        return array(
            'status' => TRUE,
            'pesan' => 'Pesanan berhasil dibatalkan dan stok telah disesuaikan.'
        );
    }

    // KONFIRMASI PENGEMBALIAN UANG
    public function konfirmasi_refund($id, $user_id, $catatan)
    {
        $this->db->trans_begin();

        $pesanan = $this->db->query(
            "SELECT * FROM pesanan WHERE id = ? FOR UPDATE",
            array($id)
        )->row();

        if (!$pesanan) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan tidak ditemukan.'
            );
        }

        if ($pesanan->status_pesanan !== 'dibatalkan') {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan belum dibatalkan.'
            );
        }

        $pembayaran = $this->db->query(
            "SELECT * FROM pembayaran
             WHERE pesanan_id = ?
             AND status_pembayaran = 'berhasil'
             FOR UPDATE",
            array($id)
        )->row();

        if (!$pembayaran) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pembayaran berhasil tidak ditemukan atau sudah diproses.'
            );
        }

        if (!empty($pembayaran->waktu_pengembalian)) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Refund sudah pernah dikonfirmasi.'
            );
        }

        $this->db
            ->where('id', $pembayaran->id)
            ->where('status_pembayaran', 'berhasil')
            ->update('pembayaran', array(
                'status_pembayaran' => 'dikembalikan',
                'waktu_pengembalian' => date('Y-m-d H:i:s'),
                'user_pengembalian_id' => $user_id,
                'catatan_pengembalian' => $catatan
            ));

        $this->db
            ->where('id', $id)
            ->where('status_pembayaran', 'berhasil')
            ->update('pesanan', array(
                'status_pembayaran' => 'dikembalikan'
            ));

        $this->db->insert('payment_logs', array(
            'pembayaran_id' => $pembayaran->id,
            'status_sebelumnya' => 'berhasil',
            'status_baru' => 'dikembalikan',
            'sumber' => 'kasir',
            'transaction_id' => $pembayaran->transaction_id_midtrans,
            'payload' => json_encode(array(
                'catatan' => $catatan,
                'user_id' => $user_id
            ))
        ));

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Konfirmasi refund gagal.'
            );
        }

        $this->db->trans_commit();

        return array(
            'status' => TRUE,
            'pesan' => 'Refund berhasil dicatat.'
        );
    }

    // MENGHAPUS PESANAN KHUSUS ADMIN DAN MENGEMBALIKAN STOK
    public function hapus_pesanan($id)
    {
        $this->db->trans_begin();

        // KUNCI DATA PESANAN
        $pesanan = $this->db->query(
            "SELECT * FROM pesanan WHERE id = ? FOR UPDATE",
            array($id)
        )->row();

        if (!$pesanan) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan tidak ditemukan.'
            );
        }

        // LINDUNGI PESANAN YANG SUDAH SELESAI ATAU DIBAYAR
        if (
            $pesanan->status_pesanan === 'selesai' ||
            $pesanan->status_pembayaran === 'berhasil' ||
            $pesanan->status_pembayaran === 'dikembalikan'
        ) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan yang sudah dibayar atau selesai tidak dapat dihapus.'
            );
        }

        // KEMBALIKAN STOK JIKA SEBELUMNYA SUDAH DIKURANGI
        if ((int) $pesanan->stok_diproses === 1) {
            $detail = $this->get_detail_pesanan($id);

            foreach ($detail as $item) {
                $this->db
                    ->set('stok', 'stok + ' . (int) $item->jumlah, FALSE)
                    ->where('id', $item->menu_id)
                    ->update('menus');
            }
        }

        // HAPUS LOG PEMBAYARAN TERLEBIH DAHULU
        $this->db->query(
            "DELETE FROM payment_logs
             WHERE pembayaran_id IN (
                 SELECT id FROM pembayaran WHERE pesanan_id = ?
             )",
            array($id)
        );

        // HAPUS DATA PEMBAYARAN
        $this->db
            ->where('pesanan_id', $id)
            ->delete('pembayaran');

        // HAPUS DETAIL PESANAN
        $this->db
            ->where('pesanan_id', $id)
            ->delete('detail_pesanan');

        // HAPUS PESANAN
        $this->db
            ->where('id', $id)
            ->delete('pesanan');

        // PERIKSA TRANSAKSI
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return array(
                'status' => FALSE,
                'pesan' => 'Pesanan gagal dihapus. Periksa relasi tabel database.'
            );
        }

        $this->db->trans_commit();

        return array(
            'status' => TRUE,
            'pesan' => 'Pesanan berhasil dihapus dan stok telah disesuaikan.'
        );
    }
}
