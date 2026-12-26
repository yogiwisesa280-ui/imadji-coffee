
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('pesanan', 'view');

        $this->load->model('Pesanan_model');
    }

    // DAFTAR PESANAN
    public function index()
    {
        $this->cek_akses('pesanan', 'view');

        $data['pesanan'] = $this->Pesanan_model->get_all_pesanan();

        $this->load->view('kasir/pesanan/index', $data);
    }

    // DETAIL PESANAN
    public function detail($id)
    {
        $this->cek_akses('pesanan', 'view');

        $data['pesanan'] = $this->Pesanan_model->get_pesanan_by_id($id);

        if (!$data['pesanan']) {
            show_404();
        }

        $data['detail'] = $this->Pesanan_model->get_detail_pesanan($id);

        $this->load->view('kasir/pesanan/detail', $data);
    }

    // UBAH STATUS PESANAN
    public function ubah_status($id)
    {
        $this->cek_akses('pesanan', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $status = $this->input->post('status_pesanan', TRUE);

        $status_valid = array(
            'diproses',
            'siap_diambil',
            'selesai'
        );

        if (!in_array($status, $status_valid, TRUE)) {
            show_error('Status pesanan tidak valid.', 400);
        }

        $berhasil = $this->Pesanan_model->ubah_status($id, $status);

        if ($berhasil) {
            $this->session->set_flashdata(
                'success',
                'Status pesanan berhasil diperbarui.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Status pesanan gagal diperbarui.'
            );
        }

        redirect('pesanan/detail/' . $id);
    }

    // MEMBATALKAN PESANAN
    public function batalkan($id)
    {
        $this->cek_akses('pesanan', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $hasil = $this->Pesanan_model->batalkan_pesanan($id);

        if ($hasil['status']) {
            $this->session->set_flashdata('success', $hasil['pesan']);
        } else {
            $this->session->set_flashdata('error', $hasil['pesan']);
        }

        redirect('pesanan/detail/' . $id);
    }

    // KONFIRMASI PENGEMBALIAN UANG
    public function refund($id)
    {
        $this->cek_akses('pesanan', 'edit');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $catatan = trim(
            $this->input->post('catatan_pengembalian', TRUE)
        );

        if ($catatan === '') {
            $this->session->set_flashdata(
                'error',
                'Catatan pengembalian uang wajib diisi.'
            );

            redirect('pesanan/detail/' . $id);
            return;
        }

        $user_id = (int) $this->session->userdata('user_id');

        if ($user_id <= 0) {
            show_error('Sesi pengguna tidak valid.', 401);
        }

        $hasil = $this->Pesanan_model->konfirmasi_refund(
            $id,
            $user_id,
            $catatan
        );

        if ($hasil['status']) {
            $this->session->set_flashdata('success', $hasil['pesan']);
        } else {
            $this->session->set_flashdata('error', $hasil['pesan']);
        }

        redirect('pesanan/detail/' . $id);
    }

    // HAPUS PESANAN KHUSUS ADMIN
    public function hapus($id)
    {
        if ((int) $this->session->userdata('role_id') !== 1) {
            show_error('Anda tidak memiliki izin untuk menghapus pesanan.', 403);
        }

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $hasil = $this->Pesanan_model->hapus_pesanan($id);

        if ($hasil['status']) {
            $this->session->set_flashdata('success', $hasil['pesan']);
        } else {
            $this->session->set_flashdata('error', $hasil['pesan']);
        }

        redirect('pesanan');
    }
}
