
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $cart = $this->session->userdata('keranjang');

        if (!is_array($cart)) {
            $cart = array();
        }

        $data['keranjang'] = array();
        $data['total'] = 0;

        foreach ($cart as $id => $jumlah) {
            $menu = $this->db
                ->where('id', (int) $id)
                ->where('tersedia', 1)
                ->where('stok >', 0)
                ->get('menus')
                ->row();

            if (!$menu) {
                continue;
            }

            $jumlah = min((int) $jumlah, (int) $menu->stok);

            if ($jumlah <= 0) {
                continue;
            }

            $subtotal = $menu->harga * $jumlah;

            $menu->jumlah = $jumlah;
            $menu->subtotal = $subtotal;

            $data['keranjang'][] = $menu;
            $data['total'] += $subtotal;
        }

        $this->load->view('pelanggan/keranjang', $data);
    }

    public function tambah()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $id = (int) $this->input->post('menu_id');
        $jumlah = max(1, (int) $this->input->post('jumlah'));

        $menu = $this->db
            ->where('id', $id)
            ->where('tersedia', 1)
            ->where('stok >', 0)
            ->get('menus')
            ->row();

        if (!$menu) {
            $this->session->set_flashdata('error', 'Menu tidak tersedia atau stok habis.');
            redirect('katalog');
            return;
        }

        $cart = $this->session->userdata('keranjang');

        if (!is_array($cart)) {
            $cart = array();
        }

        $jumlah_baru = isset($cart[$id])
            ? (int) $cart[$id] + $jumlah
            : $jumlah;

        if ($jumlah_baru > (int) $menu->stok) {
            $this->session->set_flashdata(
                'error',
                'Jumlah melebihi stok yang tersedia.'
            );
            redirect('katalog');
            return;
        }

        $cart[$id] = $jumlah_baru;

        $this->session->set_userdata('keranjang', $cart);

        $this->session->set_flashdata(
            'success',
            $menu->nama_menu . ' berhasil ditambahkan ke keranjang.'
        );

        redirect('keranjang');
    }

    public function update()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $id = (int) $this->input->post('menu_id');
        $jumlah = (int) $this->input->post('jumlah');

        $cart = $this->session->userdata('keranjang');

        if (!is_array($cart) || !isset($cart[$id])) {
            redirect('keranjang');
            return;
        }

        if ($jumlah <= 0) {
            unset($cart[$id]);
        } else {
            $menu = $this->db
                ->where('id', $id)
                ->where('tersedia', 1)
                ->where('stok >', 0)
                ->get('menus')
                ->row();

            if (!$menu) {
                unset($cart[$id]);
            } elseif ($jumlah > (int) $menu->stok) {
                $this->session->set_flashdata(
                    'error',
                    'Jumlah melebihi stok yang tersedia.'
                );
                redirect('keranjang');
                return;
            } else {
                $cart[$id] = $jumlah;
            }
        }

        $this->session->set_userdata('keranjang', $cart);

        $this->session->set_flashdata('success', 'Keranjang berhasil diperbarui.');

        redirect('keranjang');
    }

    public function hapus($id)
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        $id = (int) $id;
        $cart = $this->session->userdata('keranjang');

        if (is_array($cart) && isset($cart[$id])) {
            unset($cart[$id]);
            $this->session->set_userdata('keranjang', $cart);
        }

        $this->session->set_flashdata('success', 'Menu berhasil dihapus dari keranjang.');

        redirect('keranjang');
    }
}
