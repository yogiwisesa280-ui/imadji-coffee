
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('auth/dashboard');
            return;
        }

        $this->load->view('auth/login');
    }

    public function proses_login()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');

        $user = $this->db
            ->where('username', $username)
            ->where('status', 'aktif')
            ->get('users')
            ->row();

        if ($user && password_verify($password, $user->password)) {

            $this->session->sess_regenerate(TRUE);

            $session_data = array(
                'user_id'      => $user->id,
                'nama'         => $user->nama_lengkap,
                'nama_lengkap' => $user->nama_lengkap,
                'username'     => $user->username,
                'role_id'      => $user->role_id,
                'logged_in'    => TRUE
            );

            $this->session->set_userdata($session_data);

            redirect('auth/dashboard');

        } else {
            $this->session->set_flashdata(
                'error',
                'Username atau password salah!'
            );

            redirect('auth');
        }
    }

    public function dashboard()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        // Periksa ulang status akun dari database.
        $user_id = (int) $this->session->userdata('user_id');

        $user = $this->db
            ->where('id', $user_id)
            ->get('users')
            ->row();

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

        if (!$this->Rbac_model->cek_akses(
            (int) $this->session->userdata('role_id'),
            'dashboard',
            'view'
        )) {
            show_error('Anda tidak memiliki akses ke dashboard.', 403);
            return;
        }

        $role_id = (int) $this->session->userdata('role_id');

        // Dashboard Owner
        if ($role_id === 3) {
            $this->load->model('Owner_model');

            $data['total_pendapatan'] = $this->Owner_model->total_pendapatan();
            $data['jumlah_pesanan'] = $this->Owner_model->jumlah_pesanan();
            $data['transaksi_hari_ini'] = $this->Owner_model->transaksi_hari_ini();
            $data['jumlah_menu'] = $this->Owner_model->jumlah_menu();
            $data['transaksi_terbaru'] = $this->Owner_model->transaksi_terbaru();

            $data['judul'] = 'Dashboard Owner';
            $data['nama'] = $this->session->userdata('nama');
            $data['role_id'] = $role_id;

            $this->load->view('layouts/header', $data);
            $this->load->view('layouts/sidebar', $data);
            $this->load->view('owner/dashboard', $data);
            $this->load->view('layouts/footer', $data);

            return;
        }

        // Dashboard Administrator dan Kasir
        $data['judul'] = 'Dashboard';
        $data['nama'] = $this->session->userdata('nama');
        $data['role_id'] = $role_id;

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('auth/dashboard', $data);
        $this->load->view('layouts/footer', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth');
    }
}
