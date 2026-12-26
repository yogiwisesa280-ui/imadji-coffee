
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rbac_model extends CI_Model
{
    public function cek_akses($role_id, $nama_permission, $aksi = 'view')
    {
        $kolom_akses = [
            'view'   => 'can_view',
            'add'    => 'can_add',
            'edit'   => 'can_edit',
            'delete' => 'can_delete'
        ];

        if (!isset($kolom_akses[$aksi])) {
            return FALSE;
        }

        $kolom = $kolom_akses[$aksi];

        $hasil = $this->db
            ->select('ram.' . $kolom)
            ->from('role_access_menu ram')
            ->join(
                'permissions p',
                'p.id = ram.permission_id'
            )
            ->where('ram.role_id', $role_id)
            ->where('p.nama_permission', $nama_permission)
            ->get()
            ->row();

        return $hasil && (int) $hasil->$kolom === 1;
    }
}
