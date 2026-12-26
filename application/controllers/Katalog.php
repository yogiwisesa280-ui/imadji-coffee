
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Katalog_model');
    }

    public function index()
    {
        $data['judul'] = 'Menu Imadji Coffee';
        $data['menu'] = $this->Katalog_model->get_menu_tersedia();
        $data['kategori'] = $this->Katalog_model->get_kategori();

        $this->load->view('pelanggan/katalog', $data);
    }
}
