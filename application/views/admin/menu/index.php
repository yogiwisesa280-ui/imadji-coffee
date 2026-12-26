
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$role_id = (int) $this->session->userdata('role_id');

$boleh_tambah = $this->Rbac_model->cek_akses($role_id, 'menus', 'add');
$boleh_edit   = $this->Rbac_model->cek_akses($role_id, 'menus', 'edit');
$boleh_hapus  = $this->Rbac_model->cek_akses($role_id, 'menus', 'delete');

$tampilkan_aksi = $boleh_edit || $boleh_hapus;
?>

<!-- HEADER -->
<?php $this->load->view('layouts/header'); ?>

<!-- SIDEBAR -->
<?php $this->load->view('layouts/sidebar'); ?>

<!-- MAIN CONTENT -->
<main class="app-main">

    <!-- JUDUL HALAMAN -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="page-heading-card">
                <h3>Manajemen Menu</h3>

                <p>
                    Kelola daftar makanan dan minuman Imadji Coffee.
                </p>
            </div>

        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <!-- NOTIFIKASI -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= html_escape($this->session->flashdata('success')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= html_escape($this->session->flashdata('error')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- DAFTAR MENU -->
            <div class="card">

                <div class="card-header d-flex align-items-center">

                    <h5 class="card-title mb-0">
                        Daftar Menu
                    </h5>

                    <?php if ($boleh_tambah): ?>
                        <a href="<?= site_url('menu/tambah'); ?>"
                           class="btn btn-primary btn-sm ms-auto">
                            <i class="fa-solid fa-plus"></i>
                            Tambah Menu
                        </a>
                    <?php endif; ?>

                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th width="50">No.</th>
                                    <th>Nama Menu</th>
                                    <th>Deskripsi</th>
                                    <th width="110">Foto</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th width="80">Stok</th>
                                    <th>Status</th>

                                    <?php if ($tampilkan_aksi): ?>
                                        <th width="180" class="text-center">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($menus)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($menus as $m): ?>
                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($m->nama_menu); ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($m->deskripsi)): ?>
                                                    <?= html_escape($m->deskripsi); ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($m->foto)): ?>

                                                    <img
                                                        src="<?= base_url('assets/uploads/' . rawurlencode($m->foto)); ?>"
                                                        alt="<?= html_escape($m->nama_menu); ?>"
                                                        width="80"
                                                        height="65"
                                                        style="object-fit: cover; border-radius: 8px;"
                                                    >

                                                <?php else: ?>

                                                    <span class="text-muted">
                                                        Belum ada foto
                                                    </span>

                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?= html_escape($m->nama_kategori); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($m->harga, 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?= (int) $m->stok; ?>
                                            </td>

                                            <td>
                                                <?php if ($m->tersedia == 1): ?>

                                                    <span class="badge text-bg-success">
                                                        Tersedia
                                                    </span>

                                                <?php else: ?>

                                                    <span class="badge text-bg-danger">
                                                        Tidak Tersedia
                                                    </span>

                                                <?php endif; ?>
                                            </td>

                                            <?php if ($tampilkan_aksi): ?>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2 flex-nowrap">

                                                        <?php if ($boleh_edit): ?>

                                                            <a href="<?= site_url('menu/edit/' . $m->id); ?>"
                                                               class="btn btn-warning btn-sm">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                                Edit
                                                            </a>

                                                        <?php endif; ?>

                                                        <?php if ($boleh_hapus): ?>

                                                            <?= form_open(
                                                                'menu/hapus/' . $m->id,
                                                                [
                                                                    'class' => 'd-inline mb-0',
                                                                    'onsubmit' => "return confirm('Yakin ingin menghapus menu ini?');"
                                                                ]
                                                            ); ?>

                                                                <button type="submit"
                                                                        class="btn btn-danger btn-sm">
                                                                    <i class="fa-solid fa-trash"></i>
                                                                    Hapus
                                                                </button>

                                                            <?= form_close(); ?>

                                                        <?php endif; ?>

                                                    </div>
                                                </td>
                                            <?php endif; ?>

                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="<?= $tampilkan_aksi ? 9 : 8; ?>"
                                            class="text-center py-4">
                                            Belum ada data menu.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>
                </div>

            </div>

        </div>
    </div>

</main>

<!-- FOOTER -->
<?php $this->load->view('layouts/footer'); ?>
