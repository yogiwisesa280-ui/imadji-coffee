
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('menus', 'view');

        $this->load->model('Menu_model');
        $this->load->library('form_validation');
    }

    // HALAMAN DAFTAR MENU
    public function index()
    {
        $data['menus'] = $this->Menu_model->semua();

        $this->load->view('admin/menu/index', $data);
    }

    // FORM TAMBAH MENU
    public function tambah()
    {
        $this->cek_akses('menus', 'add');

        $data['kategori'] = $this->Menu_model->daftar_kategori();

        $this->load->view('admin/menu/form', $data);
    }

    // KONFIGURASI UPLOAD FOTO
    private function konfigurasi_upload()
    {
        $config['upload_path']   = FCPATH . 'assets/uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);
    }

    // SIMPAN MENU BARU
    public function simpan()
    {
        $this->cek_akses('menus', 'add');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $this->form_validation->set_rules(
            'nama_menu',
            'Nama Menu',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'kategori_id',
            'Kategori',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'harga',
            'Harga',
            'required|numeric'
        );

        $this->form_validation->set_rules(
            'stok',
            'Stok',
            'required|integer'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('menu/tambah');
            return;
        }

        $kategori_id = (int) $this->input->post('kategori_id');
        $harga = $this->input->post('harga');
        $stok = $this->input->post('stok');

        if (
            !$this->Menu_model->kategori_ada($kategori_id) ||
            $harga < 0 ||
            $stok < 0
        ) {
            $this->session->set_flashdata(
                'error',
                'Kategori, harga, atau stok tidak valid.'
            );

            redirect('menu/tambah');
            return;
        }

        // UPLOAD FOTO
        $foto = NULL;

        if (!empty($_FILES['foto']['name'])) {
            $this->konfigurasi_upload();

            if (!$this->upload->do_upload('foto')) {
                $this->session->set_flashdata(
                    'error',
                    $this->upload->display_errors('', '')
                );

                redirect('menu/tambah');
                return;
            }

            $hasil_upload = $this->upload->data();
            $foto = $hasil_upload['file_name'];
        }

        $data = array(
            'kategori_id' => $kategori_id,
            'nama_menu'   => $this->input->post('nama_menu', TRUE),
            'deskripsi'   => $this->input->post('deskripsi', TRUE),
            'harga'       => $harga,
            'stok'        => $stok,
            'tersedia'    => $this->input->post('tersedia') == '1' ? 1 : 0,
            'foto'        => $foto
        );

        $berhasil = $this->Menu_model->tambah($data);

        if (!$berhasil) {
            if ($foto && is_file(FCPATH . 'assets/uploads/' . $foto)) {
                unlink(FCPATH . 'assets/uploads/' . $foto);
            }

            $this->session->set_flashdata(
                'error',
                'Gagal menyimpan menu.'
            );

            redirect('menu/tambah');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Menu berhasil ditambahkan.'
        );

        redirect('menu');
    }

    // FORM EDIT MENU
    public function edit($id)
    {
        $this->cek_akses('menus', 'edit');

        $data['menu'] = $this->Menu_model->cari($id);

        if (!$data['menu']) {
            show_404();
        }

        $data['kategori'] = $this->Menu_model->daftar_kategori();

        $this->load->view('admin/menu/form', $data);
    }

    // UPDATE MENU
    public function update($id)
    {
        $this->cek_akses('menus', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $menu = $this->Menu_model->cari($id);

        if (!$menu) {
            show_404();
        }

        $this->form_validation->set_rules(
            'nama_menu',
            'Nama Menu',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'kategori_id',
            'Kategori',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'harga',
            'Harga',
            'required|numeric'
        );

        $this->form_validation->set_rules(
            'stok',
            'Stok',
            'required|integer'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('menu/edit/' . $id);
            return;
        }

        $kategori_id = (int) $this->input->post('kategori_id');
        $harga = $this->input->post('harga');
        $stok = $this->input->post('stok');

        if (
            !$this->Menu_model->kategori_ada($kategori_id) ||
            $harga < 0 ||
            $stok < 0
        ) {
            $this->session->set_flashdata(
                'error',
                'Kategori, harga, atau stok tidak valid.'
            );

            redirect('menu/edit/' . $id);
            return;
        }

        // FOTO LAMA TETAP DIGUNAKAN JIKA TIDAK ADA FOTO BARU
        $foto = $menu->foto;
        $foto_baru = NULL;

        if (!empty($_FILES['foto']['name'])) {
            $this->konfigurasi_upload();

            if (!$this->upload->do_upload('foto')) {
                $this->session->set_flashdata(
                    'error',
                    $this->upload->display_errors('', '')
                );

                redirect('menu/edit/' . $id);
                return;
            }

            $hasil_upload = $this->upload->data();

            $foto_baru = $hasil_upload['file_name'];
            $foto = $foto_baru;
        }

        $data = array(
            'kategori_id' => $kategori_id,
            'nama_menu'   => $this->input->post('nama_menu', TRUE),
            'deskripsi'   => $this->input->post('deskripsi', TRUE),
            'harga'       => $harga,
            'stok'        => $stok,
            'tersedia'    => $this->input->post('tersedia') == '1' ? 1 : 0,
            'foto'        => $foto
        );

        $berhasil = $this->Menu_model->update($id, $data);

        if (!$berhasil) {
            if ($foto_baru && is_file(FCPATH . 'assets/uploads/' . $foto_baru)) {
                unlink(FCPATH . 'assets/uploads/' . $foto_baru);
            }

            $this->session->set_flashdata(
                'error',
                'Gagal memperbarui menu.'
            );

            redirect('menu/edit/' . $id);
            return;
        }

        // HAPUS FOTO LAMA JIKA FOTO BERHASIL DIGANTI
        if ($foto_baru && !empty($menu->foto)) {
            $foto_lama = FCPATH . 'assets/uploads/' . $menu->foto;

            if (is_file($foto_lama)) {
                unlink($foto_lama);
            }
        }

        $this->session->set_flashdata(
            'success',
            'Menu berhasil diperbarui.'
        );

        redirect('menu');
    }

    // HAPUS MENU
    public function hapus($id)
    {
        $this->cek_akses('menus', 'delete');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $menu = $this->Menu_model->cari($id);

        if (!$menu) {
            show_404();
        }

        if ($this->Menu_model->memiliki_pesanan($id)) {
            $this->session->set_flashdata(
                'error',
                'Menu tidak dapat dihapus karena sudah tercatat dalam pesanan.'
            );

            redirect('menu');
            return;
        }

        $berhasil = $this->Menu_model->hapus($id);

        if ($berhasil) {
            // HAPUS FILE FOTO DARI FOLDER
            if (!empty($menu->foto)) {
                $lokasi_foto = FCPATH . 'assets/uploads/' . $menu->foto;

                if (is_file($lokasi_foto)) {
                    unlink($lokasi_foto);
                }
            }

            $this->session->set_flashdata(
                'success',
                'Menu berhasil dihapus.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Gagal menghapus menu.'
            );
        }

        redirect('menu');
    }
}
