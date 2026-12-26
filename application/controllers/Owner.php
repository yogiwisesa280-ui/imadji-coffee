
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Owner extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $role_id = (int) $this->session->userdata('role_id');
        $method = $this->router->fetch_method();

        // DASHBOARD OWNER HANYA BOLEH DIAKSES OWNER
        if ($method === 'index' && $role_id !== 3) {
            show_error(
                'Anda tidak memiliki akses ke dashboard Owner.',
                403
            );
            return;
        }

        // LAPORAN BOLEH DIAKSES ADMIN DAN OWNER
        if (
            $method === 'laporan' &&
            !in_array($role_id, [1, 3], TRUE)
        ) {
            show_error(
                'Anda tidak memiliki akses ke laporan.',
                403
            );
            return;
        }

        $this->load->model('Owner_model');
    }

    // DASHBOARD OWNER
    public function index()
    {
        $this->cek_akses('dashboard', 'view');

        $data['total_pendapatan'] = $this->Owner_model->total_pendapatan();
        $data['jumlah_pesanan'] = $this->Owner_model->jumlah_pesanan();
        $data['transaksi_hari_ini'] = $this->Owner_model->transaksi_hari_ini();
        $data['jumlah_menu'] = $this->Owner_model->jumlah_menu();
        $data['transaksi_terbaru'] = $this->Owner_model->transaksi_terbaru();

        $this->load->view('owner/dashboard', $data);
    }

    // LAPORAN PENJUALAN
    public function laporan()
    {
        $this->cek_akses('laporan', 'view');

        $tanggal_awal = $this->input->get('tanggal_awal', TRUE);
        $tanggal_akhir = $this->input->get('tanggal_akhir', TRUE);

        // DEFAULT PERIODE: BULAN INI
        if (empty($tanggal_awal)) {
            $tanggal_awal = date('Y-m-01');
        }

        if (empty($tanggal_akhir)) {
            $tanggal_akhir = date('Y-m-d');
        }

        // VALIDASI FORMAT DAN KEABSAHAN TANGGAL
        $format_tanggal = '/^\d{4}-\d{2}-\d{2}$/';

        $tanggal_awal_valid = preg_match($format_tanggal, $tanggal_awal)
            && checkdate(
                (int) substr($tanggal_awal, 5, 2),
                (int) substr($tanggal_awal, 8, 2),
                (int) substr($tanggal_awal, 0, 4)
            );

        $tanggal_akhir_valid = preg_match($format_tanggal, $tanggal_akhir)
            && checkdate(
                (int) substr($tanggal_akhir, 5, 2),
                (int) substr($tanggal_akhir, 8, 2),
                (int) substr($tanggal_akhir, 0, 4)
            );

        if (
            !$tanggal_awal_valid ||
            !$tanggal_akhir_valid ||
            $tanggal_awal > $tanggal_akhir
        ) {
            show_error('Rentang tanggal laporan tidak valid.', 400);
            return;
        }

        // DATA LAPORAN
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        $data['transaksi'] = $this->Owner_model->laporan_penjualan(
            $tanggal_awal,
            $tanggal_akhir
        );

        $data['total_pendapatan'] = $this->Owner_model->total_laporan(
            $tanggal_awal,
            $tanggal_akhir
        );

        $data['jumlah_transaksi'] = count($data['transaksi']);

        $this->load->view('owner/laporan', $data);
    }
}
