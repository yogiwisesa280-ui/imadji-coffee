
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('kategori', 'view');

        $this->load->model('Kategori_model');
        $this->load->library('form_validation');
    }

    // DAFTAR KATEGORI
    public function index()
    {
        $data['judul'] = 'Manajemen Kategori';
        $data['kategori'] = $this->Kategori_model->semua();

        $this->load->view('admin/kategori/index', $data);
    }

    // FORM TAMBAH KATEGORI
    public function tambah()
    {
        $this->cek_akses('kategori', 'add');

        $data['judul'] = 'Tambah Kategori';

        $this->load->view('admin/kategori/form', $data);
    }

    // SIMPAN KATEGORI
    public function simpan()
    {
        $this->cek_akses('kategori', 'add');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $this->form_validation->set_rules(
            'nama_kategori',
            'Nama kategori',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
            return;
        }

        $data = [
            'nama_kategori' => $this->input->post('nama_kategori', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        ];

        if ($this->Kategori_model->tambah($data)) {
            $this->session->set_flashdata(
                'success',
                'Kategori berhasil ditambahkan.'
            );

            redirect('kategori');
        } else {
            $this->session->set_flashdata(
                'error',
                'Gagal menambahkan kategori.'
            );

            redirect('kategori/tambah');
        }
    }

    // FORM EDIT KATEGORI
    public function edit($id)
    {
        $this->cek_akses('kategori', 'edit');

        $data['kategori'] = $this->Kategori_model->cari($id);

        if (!$data['kategori']) {
            show_404();
        }

        $data['judul'] = 'Edit Kategori';

        $this->load->view('admin/kategori/form', $data);
    }

    // UPDATE KATEGORI
    public function update($id)
    {
        $this->cek_akses('kategori', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $kategori = $this->Kategori_model->cari($id);

        if (!$kategori) {
            show_404();
        }

        $this->form_validation->set_rules(
            'nama_kategori',
            'Nama kategori',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }

        $data = [
            'nama_kategori' => $this->input->post('nama_kategori', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        ];

        $this->Kategori_model->update($id, $data);

        $this->session->set_flashdata(
            'success',
            'Kategori berhasil diperbarui.'
        );

        redirect('kategori');
    }

    // HAPUS KATEGORI
    public function hapus($id)
    {
        $this->cek_akses('kategori', 'delete');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $kategori = $this->Kategori_model->cari($id);

        if (!$kategori) {
            show_404();
        }

        if ($this->Kategori_model->memiliki_menu($id)) {
            $this->session->set_flashdata(
                'error',
                'Kategori masih digunakan oleh menu. Pindahkan atau hapus menu terlebih dahulu.'
            );

            redirect('kategori');
            return;
        }

        $this->Kategori_model->hapus($id);

        $this->session->set_flashdata(
            'success',
            'Kategori berhasil dihapus.'
        );

        redirect('kategori');
    }
}
