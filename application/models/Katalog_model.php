
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog_model extends CI_Model
{
    public function get_menu_tersedia()
    {
        return $this->db
            ->select('menus.*, kategori.nama_kategori')
            ->from('menus')
            ->join('kategori', 'kategori.id = menus.kategori_id', 'left')
            ->where('menus.tersedia', 1)
            ->where('menus.stok >', 0)
            ->order_by('menus.nama_menu', 'ASC')
            ->get()
            ->result();
    }

    public function get_kategori()
    {
        return $this->db
            ->order_by('nama_kategori', 'ASC')
            ->get('kategori')
            ->result();
    }
}
