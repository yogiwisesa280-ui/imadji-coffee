
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cek_akses('pembayaran', 'view');

        $this->load->model('Transaksi_model');
        $this->load->library('form_validation');
    }

    // HALAMAN TRANSAKSI
    public function index()
    {
        // Hanya pengguna yang memiliki izin tambah
        // yang boleh membuka form transaksi.
        $this->cek_akses('pembayaran', 'add');

        $data['menus'] = $this->Transaksi_model->daftar_menu();

        $this->load->view('kasir/transaksi/index', $data);
    }

    // SIMPAN TRANSAKSI
    public function simpan()
    {
        $this->cek_akses('pembayaran', 'add');

        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $this->form_validation->set_rules(
            'nama_pelanggan',
            'Nama Pelanggan',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'no_telepon',
            'Nomor Telepon',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect('transaksi');
            return;
        }

        $jumlah = $this->input->post('jumlah');

        if (!is_array($jumlah)) {
            $this->session->set_flashdata(
                'error',
                'Pilih minimal satu menu.'
            );

            redirect('transaksi');
            return;
        }

        $items = [];

        foreach ($jumlah as $menu_id => $qty) {
            $qty = (int) $qty;

            if ($qty > 0) {
                $items[] = [
                    'menu_id' => (int) $menu_id,
                    'jumlah'  => $qty
                ];
            }
        }

        if (empty($items)) {
            $this->session->set_flashdata(
                'error',
                'Pilih minimal satu menu.'
            );

            redirect('transaksi');
            return;
        }

        $pelanggan = [
            'nama_pelanggan' => $this->input->post('nama_pelanggan', TRUE),
            'no_telepon'     => $this->input->post('no_telepon', TRUE)
        ];

        $hasil = $this->Transaksi_model->simpan_transaksi(
            $pelanggan,
            $items,
            $this->session->userdata('user_id')
        );

        if ($hasil['status']) {
            $this->session->set_flashdata(
                'success',
                'Transaksi berhasil disimpan. Kode pesanan: ' . $hasil['kode']
            );
        } else {
            $this->session->set_flashdata(
                'error',
                $hasil['pesan']
            );
        }

        redirect('transaksi');
    }
}
