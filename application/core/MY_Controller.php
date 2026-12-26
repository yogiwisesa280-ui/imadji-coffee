
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Periksa apakah pengguna sudah login.
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        // Ambil ID pengguna dari session.
        $user_id = (int) $this->session->userdata('user_id');

        // Periksa kembali status akun ke database.
        $user = $this->db
            ->where('id', $user_id)
            ->get('users')
            ->row();

        // Jika akun tidak ditemukan atau sudah dinonaktifkan.
        if (!$user || $user->status !== 'aktif') {

            $this->session->unset_userdata(array(
                'user_id',
                'nama',
                'nama_lengkap',
                'username',
                'role_id',
                'logged_in'
            ));

            $this->session->set_flashdata(
                'error',
                'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.'
            );

            redirect('auth');
            return;
        }

        $this->load->model('Rbac_model');
    }

    protected function cek_akses($permission, $aksi = 'view')
    {
        $role_id = (int) $this->session->userdata('role_id');

        if (!$this->Rbac_model->cek_akses($role_id, $permission, $aksi)) {
            show_error('Anda tidak memiliki hak akses ke halaman ini.', 403);
        }
    }
}

class Admin_Controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ((int) $this->session->userdata('role_id') !== 1) {
            show_error('Anda tidak memiliki hak akses ke halaman ini.', 403);
        }
    }
}

class Kasir_Controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ((int) $this->session->userdata('role_id') !== 2) {
            show_error('Anda tidak memiliki hak akses ke halaman ini.', 403);
        }
    }
}

class Owner_Controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ((int) $this->session->userdata('role_id') !== 3) {
            show_error('Anda tidak memiliki hak akses ke halaman ini.', 403);
        }
    }
}
