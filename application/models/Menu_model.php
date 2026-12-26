
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model
{
    public function semua()
    {
        return $this->db
            ->select('menus.*, kategori.nama_kategori')
            ->from('menus')
            ->join('kategori', 'kategori.id = menus.kategori_id')
            ->order_by('menus.id', 'DESC')
            ->get()
            ->result();
    }

    public function daftar_kategori()
    {
        return $this->db
            ->order_by('nama_kategori', 'ASC')
            ->get('kategori')
            ->result();
    }

    public function kategori_ada($id)
    {
        return $this->db
            ->where('id', $id)
            ->count_all_results('kategori') > 0;
    }

    public function cari($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('menus')
            ->row();
    }

    public function tambah($data)
    {
        return $this->db->insert('menus', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('menus', $data);
    }

    public function memiliki_pesanan($id)
    {
        return $this->db
            ->where('menu_id', $id)
            ->count_all_results('detail_pesanan') > 0;
    }

    public function hapus($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('menus');
    }
}
