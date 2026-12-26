
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends CI_Model
{
    public function semua()
    {
        $this->db->select('users.*, roles.nama_role');
        $this->db->from('users');
        $this->db->join('roles', 'roles.id = users.role_id');
        $this->db->order_by('users.id', 'DESC');

        return $this->db->get()->result();
    }

    public function daftar_role()
    {
        return $this->db->get('roles')->result();
    }

    public function role_ada($id)
    {
        return $this->db->where('id', $id)
                        ->count_all_results('roles') > 0;
    }

    public function cari($id)
    {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function tambah($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)
                        ->update('users', $data);
    }

    public function memiliki_pesanan($id)
    {
        return $this->db->where('user_id', $id)
                        ->count_all_results('pesanan') > 0;
    }

    public function hapus($id)
    {
        return $this->db->delete('users', ['id' => $id]);
    }
}
