
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('riwayat', 'view');

        $this->load->model('Riwayat_model');
    }

    // HALAMAN RIWAYAT TRANSAKSI
    public function index()
    {
        $this->cek_akses('riwayat', 'view');

        $data['transaksi'] = $this->Riwayat_model->semua_transaksi();

        $this->load->view('kasir/riwayat/index', $data);
    }

    // DETAIL TRANSAKSI
    public function detail($id)
    {
        $this->cek_akses('riwayat', 'view');

        $id = (int) $id;

        if ($id <= 0) {
            show_404();
        }

        $data['detail'] = $this->Riwayat_model->detail_transaksi($id);

        if (empty($data['detail'])) {
            show_404();
        }

        $this->load->view('kasir/riwayat/detail', $data);
    }
}
