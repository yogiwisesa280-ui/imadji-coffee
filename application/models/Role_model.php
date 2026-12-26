
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role_model extends CI_Model
{
    // Mengambil semua role
    public function semua()
    {
        return $this->db
            ->order_by('id', 'ASC')
            ->get('roles')
            ->result();
    }

    // Mengambil satu role berdasarkan ID
    public function cari($id)
    {
        return $this->db
            ->get_where('roles', ['id' => $id])
            ->row();
    }

    // Memeriksa nama role agar tidak duplikat
    public function nama_ada($nama, $kecuali_id = null)
    {
        $this->db->where('nama_role', $nama);

        if ($kecuali_id !== null) {
            $this->db->where('id !=', $kecuali_id);
        }

        return $this->db->count_all_results('roles') > 0;
    }

    // Menambahkan role
    public function tambah($data)
    {
        return $this->db->insert('roles', $data);
    }

    // Memperbarui role
    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('roles', $data);
    }

    // Memeriksa apakah role masih digunakan pengguna
    public function memiliki_pengguna($id)
    {
        return $this->db
            ->where('role_id', $id)
            ->count_all_results('users') > 0;
    }

    // Menghapus role
    public function hapus($id)
    {
        return $this->db->delete('roles', ['id' => $id]);
    }

    // Mengambil seluruh permission
    public function semua_permission()
    {
        return $this->db
            ->order_by('id', 'ASC')
            ->get('permissions')
            ->result();
    }

    // Mengambil hak akses berdasarkan role
    public function akses_role($role_id)
    {
        $hasil = $this->db
            ->select('permission_id, can_view, can_add, can_edit, can_delete')
            ->where('role_id', $role_id)
            ->get('role_access_menu')
            ->result();

        $akses = [];

        foreach ($hasil as $row) {
            $akses[$row->permission_id] = $row;
        }

        return $akses;
    }

    // Menyimpan hak akses role
    public function simpan_akses($role_id, $akses)
    {
        $this->db->trans_start();

        foreach ($this->semua_permission() as $permission) {
            $data = [
                'role_id'       => $role_id,
                'permission_id' => $permission->id,
                'can_view'      => isset($akses[$permission->id]['view']) ? 1 : 0,
                'can_add'       => isset($akses[$permission->id]['add']) ? 1 : 0,
                'can_edit'      => isset($akses[$permission->id]['edit']) ? 1 : 0,
                'can_delete'    => isset($akses[$permission->id]['delete']) ? 1 : 0
            ];

            $this->db->replace('role_access_menu', $data);
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
