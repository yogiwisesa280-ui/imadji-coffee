
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('roles', 'view');

        $this->load->model('Role_model');
        $this->load->library('form_validation');
    }

    // Menampilkan seluruh role
    public function index()
    {
        $data['judul'] = 'Manajemen Role';
        $data['roles'] = $this->Role_model->semua();

        $this->tampilkan_halaman('admin/role/index', $data);
    }

    // Form tambah role
    public function tambah()
    {
        $this->cek_akses('roles', 'add');

        $data['judul'] = 'Tambah Role';

        $this->tampilkan_halaman('admin/role/form', $data);
    }

    // Menyimpan role baru
    public function simpan()
    {
        $this->cek_akses('roles', 'add');

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $nama = trim($this->input->post('nama_role', TRUE));

        $this->form_validation->set_rules(
            'nama_role',
            'Nama Role',
            'required|trim'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
            return;
        }

        if ($this->Role_model->nama_ada($nama)) {
            $this->session->set_flashdata('error', 'Nama role sudah digunakan.');
            redirect('role/tambah');
            return;
        }

        $data = [
            'nama_role' => $nama,
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        ];

        if ($this->Role_model->tambah($data)) {
            $this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Role gagal ditambahkan.');
        }

        redirect('role');
    }

    // Form edit role
    public function edit($id)
    {
        $this->cek_akses('roles', 'edit');

        $data['judul'] = 'Edit Role';
        $data['role'] = $this->Role_model->cari($id);

        if (!$data['role']) {
            show_404();
        }

        $this->tampilkan_halaman('admin/role/form', $data);
    }

    // Memperbarui role
    public function update($id)
    {
        $this->cek_akses('roles', 'edit');

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $role = $this->Role_model->cari($id);

        if (!$role) {
            show_404();
        }

        $nama = trim($this->input->post('nama_role', TRUE));

        $this->form_validation->set_rules(
            'nama_role',
            'Nama Role',
            'required|trim'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }

        if ($this->Role_model->nama_ada($nama, $id)) {
            $this->session->set_flashdata('error', 'Nama role sudah digunakan.');
            redirect('role/edit/' . $id);
            return;
        }

        $data = [
            'nama_role' => $nama,
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        ];

        if ($this->Role_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Role gagal diperbarui.');
        }

        redirect('role');
    }

    // Menghapus role
    public function hapus($id)
    {
        $this->cek_akses('roles', 'delete');

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        // Role bawaan tidak boleh dihapus
        if (in_array((int) $id, [1, 2, 3], TRUE)) {
            $this->session->set_flashdata('error', 'Role bawaan tidak boleh dihapus.');
            redirect('role');
            return;
        }

        if (!$this->Role_model->cari($id)) {
            show_404();
        }

        if ($this->Role_model->memiliki_pengguna($id)) {
            $this->session->set_flashdata('error', 'Role masih digunakan oleh pengguna.');
            redirect('role');
            return;
        }

        if ($this->Role_model->hapus($id)) {
            $this->session->set_flashdata('success', 'Role berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Role gagal dihapus.');
        }

        redirect('role');
    }

    // Menampilkan pengaturan hak akses role
    public function akses($id)
    {
        $this->cek_akses('roles', 'edit');

        $role = $this->Role_model->cari($id);

        if (!$role) {
            show_404();
        }

        $data['judul'] = 'Pengaturan Hak Akses';
        $data['role'] = $role;
        $data['permissions'] = $this->Role_model->semua_permission();
        $data['akses'] = $this->Role_model->akses_role($id);

        $this->tampilkan_halaman('admin/role/akses', $data);
    }

    // Menyimpan pengaturan hak akses
    public function simpan_akses($id)
    {
        $this->cek_akses('roles', 'edit');

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $role = $this->Role_model->cari($id);

        if (!$role) {
            show_404();
        }

        // Hak akses Admin utama tidak boleh diubah
        if ((int) $id === 1) {
            $this->session->set_flashdata(
                'error',
                'Hak akses Admin utama tidak boleh diubah.'
            );
            redirect('role');
            return;
        }

        $akses = $this->input->post('akses');

        if (!is_array($akses)) {
            $akses = [];
        }

        if ($this->Role_model->simpan_akses($id, $akses)) {
            $this->session->set_flashdata(
                'success',
                'Hak akses berhasil diperbarui.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Hak akses gagal diperbarui.'
            );
        }

        redirect('role');
    }
    private function tampilkan_halaman($view, $data)
    {
        $data['nama'] = $this->session->userdata('nama_lengkap')
            ?: $this->session->userdata('nama');
        $data['role_id'] = (int) $this->session->userdata('role_id');

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/footer');
    }

}
