
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_model extends CI_Model
{
    // SEMUA TRANSAKSI YANG SUDAH SELESAI
    public function semua_transaksi()
    {
        return $this->db
            ->select('
                pesanan.id,
                pesanan.kode_pesanan,
                pesanan.created_at,
                pesanan.total,
                pesanan.tipe_pesanan,
                pesanan.status_pesanan,
                pesanan.status_pembayaran,
                pelanggan.nama_pelanggan,
                COALESCE(users.nama_lengkap, "-") AS nama_kasir
            ')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id = pesanan.pelanggan_id')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pesanan.status_pembayaran', 'berhasil')
            ->order_by('pesanan.id', 'DESC')
            ->get()
            ->result();
    }

    // DETAIL TRANSAKSI
    public function detail_transaksi($pesanan_id)
    {
        return $this->db
            ->select('
                detail_pesanan.*,
                pesanan.kode_pesanan,
                pesanan.created_at,
                pesanan.total,
                pesanan.tipe_pesanan,
                pesanan.status_pesanan,
                pesanan.status_pembayaran,
                pelanggan.nama_pelanggan,
                pelanggan.no_telepon,
                COALESCE(users.nama_lengkap, "-") AS nama_kasir
            ')
            ->from('detail_pesanan')
            ->join('pesanan', 'pesanan.id = detail_pesanan.pesanan_id')
            ->join('pelanggan', 'pelanggan.id = pesanan.pelanggan_id')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->where('pesanan.id', $pesanan_id)
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pesanan.status_pembayaran', 'berhasil')
            ->get()
            ->result();
    }
}
