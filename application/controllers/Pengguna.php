
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('users', 'view');

        $this->load->library('form_validation');
        $this->load->model('Pengguna_model');
    }

    // DAFTAR PENGGUNA
    public function index()
    {
        $data['judul'] = 'Manajemen Pengguna';
        $data['pengguna'] = $this->Pengguna_model->semua();

        $this->load->view('admin/pengguna/index', $data);
    }

    // FORM TAMBAH PENGGUNA
    public function tambah()
    {
        $this->cek_akses('users', 'add');

        $data['judul'] = 'Tambah Pengguna';
        $data['roles'] = $this->Pengguna_model->daftar_role();

        $this->load->view('admin/pengguna/form', $data);
    }

    // SIMPAN PENGGUNA
    public function simpan()
    {
        $this->cek_akses('users', 'add');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $this->form_validation->set_rules(
            'nama_lengkap',
            'Nama lengkap',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'username',
            'Username',
            'required|trim|is_unique[users.username]'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[8]'
        );

        $this->form_validation->set_rules(
            'role_id',
            'Role',
            'required|integer'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->tampilkan_form_tambah();
            return;
        }

        $role_id = (int) $this->input->post('role_id');

        if (!$this->Pengguna_model->role_ada($role_id)) {
            $this->session->set_flashdata('error', 'Role tidak valid.');
            redirect('pengguna/tambah');
            return;
        }

        $data = [
            'role_id' => $role_id,
            'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
            'username' => $this->input->post('username', TRUE),
            'password' => password_hash(
                $this->input->post('password'),
                PASSWORD_DEFAULT
            ),
            'status' => 'aktif'
        ];

        if ($this->Pengguna_model->tambah($data)) {
            $this->session->set_flashdata(
                'success',
                'Pengguna berhasil ditambahkan.'
            );

            redirect('pengguna');
        } else {
            $this->session->set_flashdata(
                'error',
                'Gagal menambahkan pengguna.'
            );

            redirect('pengguna/tambah');
        }
    }

    // MENAMPILKAN FORM TAMBAH
    private function tampilkan_form_tambah()
    {
        $data['judul'] = 'Tambah Pengguna';
        $data['roles'] = $this->Pengguna_model->daftar_role();

        $this->load->view('admin/pengguna/form', $data);
    }

    // FORM EDIT PENGGUNA
    public function edit($id)
    {
        $this->cek_akses('users', 'edit');

        $data['pengguna'] = $this->Pengguna_model->cari($id);

        if (!$data['pengguna']) {
            show_404();
        }

        $data['judul'] = 'Edit Pengguna';
        $data['roles'] = $this->Pengguna_model->daftar_role();

        $this->load->view('admin/pengguna/form', $data);
    }

    // UPDATE PENGGUNA
    public function update($id)
    {
        $this->cek_akses('users', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $pengguna = $this->Pengguna_model->cari($id);

        if (!$pengguna) {
            show_404();
        }

        $this->form_validation->set_rules(
            'nama_lengkap',
            'Nama lengkap',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'username',
            'Username',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'role_id',
            'Role',
            'required|integer'
        );

        $username = $this->input->post('username', TRUE);

        if ($username !== $pengguna->username) {
            $this->form_validation->set_rules(
                'username',
                'Username',
                'is_unique[users.username]'
            );
        }

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }

        $role_id = (int) $this->input->post('role_id');

        if (!$this->Pengguna_model->role_ada($role_id)) {
            $this->session->set_flashdata('error', 'Role tidak valid.');
            redirect('pengguna/edit/' . $id);
            return;
        }

        $data = [
            'role_id' => $role_id,
            'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
            'username' => $username,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $password = $this->input->post('password');

        if (!empty($password)) {
            if (strlen($password) < 8) {
                $this->session->set_flashdata(
                    'error',
                    'Password baru minimal 8 karakter.'
                );

                redirect('pengguna/edit/' . $id);
                return;
            }

            $data['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        if ($this->Pengguna_model->update($id, $data)) {
            $this->session->set_flashdata(
                'success',
                'Data pengguna berhasil diperbarui.'
            );

            redirect('pengguna');
        } else {
            $this->session->set_flashdata(
                'error',
                'Gagal memperbarui pengguna.'
            );

            redirect('pengguna/edit/' . $id);
        }
    }

    // UBAH STATUS PENGGUNA
    public function ubah_status($id)
    {
        $this->cek_akses('users', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $pengguna = $this->Pengguna_model->cari($id);

        if (!$pengguna) {
            show_404();
        }

        if ((int) $id === (int) $this->session->userdata('user_id')) {
            $this->session->set_flashdata(
                'error',
                'Kamu tidak dapat menonaktifkan akun sendiri.'
            );

            redirect('pengguna');
            return;
        }

        $status_baru = ($pengguna->status === 'aktif')
            ? 'nonaktif'
            : 'aktif';

        $this->Pengguna_model->update($id, [
            'status' => $status_baru,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata(
            'success',
            'Status pengguna berhasil diubah.'
        );

        redirect('pengguna');
    }

    // HAPUS PENGGUNA
    public function hapus($id)
    {
        $this->cek_akses('users', 'delete');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $pengguna = $this->Pengguna_model->cari($id);

        if (!$pengguna) {
            show_404();
        }

        if ((int) $id === (int) $this->session->userdata('user_id')) {
            $this->session->set_flashdata(
                'error',
                'Kamu tidak dapat menghapus akun sendiri.'
            );

            redirect('pengguna');
            return;
        }

        if ($this->Pengguna_model->memiliki_pesanan($id)) {
            $this->session->set_flashdata(
                'error',
                'Pengguna memiliki riwayat pesanan. Nonaktifkan akun saja.'
            );

            redirect('pengguna');
            return;
        }

        $this->Pengguna_model->hapus($id);

        $this->session->set_flashdata(
            'success',
            'Pengguna berhasil dihapus.'
        );

        redirect('pengguna');
    }
}
