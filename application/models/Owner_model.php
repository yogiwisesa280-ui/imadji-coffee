
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Owner_model extends CI_Model
{
    // TOTAL PENDAPATAN
    public function total_pendapatan()
    {
        $result = $this->db
            ->select_sum('pesanan.total', 'total_pendapatan')
            ->from('pesanan')
            ->where('pesanan.status_pembayaran', 'berhasil')
            ->where('pesanan.status_pesanan', 'selesai')
            ->get()
            ->row();

        return $result->total_pendapatan ?? 0;
    }

    // JUMLAH PESANAN
    public function jumlah_pesanan()
    {
        return $this->db
            ->where('status_pesanan', 'selesai')
            ->where('status_pembayaran', 'berhasil')
            ->count_all_results('pesanan');
    }

    // TRANSAKSI HARI INI
    public function transaksi_hari_ini()
    {
        return $this->db
            ->where('status_pesanan', 'selesai')
            ->where('status_pembayaran', 'berhasil')
            ->where('DATE(created_at) = CURDATE()', NULL, FALSE)
            ->count_all_results('pesanan');
    }

    // JUMLAH MENU TERSEDIA
    public function jumlah_menu()
    {
        return $this->db
            ->where('tersedia', 1)
            ->count_all_results('menus');
    }

    // LIMA TRANSAKSI TERBARU
    public function transaksi_terbaru()
    {
        return $this->db
            ->select('
                pesanan.kode_pesanan,
                pesanan.created_at,
                pesanan.total,
                pesanan.tipe_pesanan,
                pesanan.status_pesanan,
                pesanan.status_pembayaran,
                pelanggan.nama_pelanggan
            ')
            ->from('pesanan')
            ->join(
                'pelanggan',
                'pelanggan.id = pesanan.pelanggan_id',
                'left'
            )
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pesanan.status_pembayaran', 'berhasil')
            ->order_by('pesanan.id', 'DESC')
            ->limit(5)
            ->get()
            ->result();
    }

    // LAPORAN PENJUALAN
    public function laporan_penjualan($tanggal_awal, $tanggal_akhir)
    {
        return $this->db
            ->select('
                pesanan.kode_pesanan,
                pesanan.created_at,
                pesanan.total,
                pesanan.tipe_pesanan,
                pesanan.status_pesanan,
                pesanan.status_pembayaran,
                pelanggan.nama_pelanggan
            ')
            ->from('pesanan')
            ->join(
                'pelanggan',
                'pelanggan.id = pesanan.pelanggan_id',
                'left'
            )
            ->where('pesanan.status_pembayaran', 'berhasil')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('DATE(pesanan.created_at) >=', $tanggal_awal)
            ->where('DATE(pesanan.created_at) <=', $tanggal_akhir)
            ->order_by('pesanan.created_at', 'DESC')
            ->get()
            ->result();
    }

    // TOTAL PENDAPATAN BERDASARKAN PERIODE
    public function total_laporan($tanggal_awal, $tanggal_akhir)
    {
        $result = $this->db
            ->select_sum('pesanan.total', 'total_pendapatan')
            ->from('pesanan')
            ->where('pesanan.status_pembayaran', 'berhasil')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('DATE(pesanan.created_at) >=', $tanggal_awal)
            ->where('DATE(pesanan.created_at) <=', $tanggal_akhir)
            ->get()
            ->row();

        return $result->total_pendapatan ?? 0;
    }
}
