
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model
{
    public function semua()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get('kategori')
            ->result();
    }

    public function cari($id)
    {
        return $this->db
            ->get_where('kategori', ['id' => $id])
            ->row();
    }

    public function tambah($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('kategori', $data);
    }

    public function memiliki_menu($id)
    {
        return $this->db
            ->where('kategori_id', $id)
            ->count_all_results('menus') > 0;
    }

    public function hapus($id)
    {
        return $this->db->delete('kategori', ['id' => $id]);
    }
}
