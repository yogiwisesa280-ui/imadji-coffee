<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model
{
    public function daftar_menu()
    {
        return $this->db
            ->select('menus.*, kategori.nama_kategori')
            ->from('menus')
            ->join('kategori', 'kategori.id = menus.kategori_id')
            ->where('menus.tersedia', 1)
            ->where('menus.stok >', 0)
            ->order_by('menus.nama_menu', 'ASC')
            ->get()
            ->result();
    }

    public function simpan_transaksi($pelanggan, $items, $user_id)
    {
        $this->db->trans_begin();

        // Simpan data pelanggan
        $this->db->insert('pelanggan', $pelanggan);
        $pelanggan_id = $this->db->insert_id();

        if (!$pelanggan_id) {
            $this->db->trans_rollback();
            return [
                'status' => false,
                'pesan' => 'Data pelanggan gagal disimpan.'
            ];
        }

        $detail = [];
        $total = 0;

        // Periksa stok dan harga terbaru dari database
        foreach ($items as $item) {
            $menu = $this->db->query(
                "SELECT * FROM menus WHERE id = ? FOR UPDATE",
                [$item['menu_id']]
            )->row();

            if (!$menu || $menu->tersedia != 1) {
                $this->db->trans_rollback();
                return [
                    'status' => false,
                    'pesan' => 'Menu tidak tersedia.'
                ];
            }

            if ($menu->stok < $item['jumlah']) {
                $this->db->trans_rollback();
                return [
                    'status' => false,
                    'pesan' => 'Stok ' . $menu->nama_menu . ' tidak mencukupi.'
                ];
            }

            $subtotal = $menu->harga * $item['jumlah'];
            $total += $subtotal;

            $detail[] = [
                'menu_id'   => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga'     => $menu->harga,
                'jumlah'    => $item['jumlah'],
                'subtotal'  => $subtotal
            ];
        }

        // Buat kode pesanan
        $kode = 'KSR-' . date('YmdHis') . '-' . random_int(100, 999);

        // Simpan pesanan
        $pesanan = [
            'kode_pesanan'      => $kode,
            'pelanggan_id'      => $pelanggan_id,
            'user_id'           => $user_id,
            'tipe_pesanan'      => 'kasir',
            'catatan'           => NULL,
            'subtotal'          => $total,
            'total'             => $total,
            'status_pesanan'    => 'diproses',
            'status_pembayaran' => 'berhasil',
            'stok_diproses'     => 1
        ];

        $this->db->insert('pesanan', $pesanan);
        $pesanan_id = $this->db->insert_id();

        if (!$pesanan_id) {
            $this->db->trans_rollback();
            return [
                'status' => false,
                'pesan' => 'Pesanan gagal disimpan.'
            ];
        }

        // Simpan detail dan kurangi stok
        foreach ($detail as $d) {
            $d['pesanan_id'] = $pesanan_id;
            $this->db->insert('detail_pesanan', $d);

            $this->db
                ->set('stok', 'stok - ' . (int) $d['jumlah'], FALSE)
                ->where('id', $d['menu_id'])
                ->update('menus');
        }

        // Simpan pembayaran tunai
        $pembayaran = [
            'pesanan_id'        => $pesanan_id,
            'metode_pembayaran' => 'tunai',
            'total_pembayaran'  => $total,
            'status_pembayaran' => 'berhasil',
            'waktu_pembayaran'  => date('Y-m-d H:i:s')
        ];

        $this->db->insert('pembayaran', $pembayaran);
        $pembayaran_id = $this->db->insert_id();

        // Catat log pembayaran
        if ($pembayaran_id) {
            $this->db->insert('payment_logs', [
                'pembayaran_id'  => $pembayaran_id,
                'status_sebelumnya' => 'pending',
                'status_baru'    => 'berhasil',
                'sumber'         => 'kasir',
                'transaction_id' => NULL,
                'payload'        => NULL
            ]);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return [
                'status' => false,
                'pesan' => 'Transaksi gagal disimpan. Silakan coba lagi.'
            ];
        }

        $this->db->trans_commit();

        return [
            'status' => true,
            'kode'   => $kode
        ];
    }
}
