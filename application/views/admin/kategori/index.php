
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$role_id = (int) $this->session->userdata('role_id');

$boleh_tambah = $this->Rbac_model->cek_akses($role_id, 'kategori', 'add');
$boleh_edit   = $this->Rbac_model->cek_akses($role_id, 'kategori', 'edit');
$boleh_hapus  = $this->Rbac_model->cek_akses($role_id, 'kategori', 'delete');

$tampilkan_aksi = $boleh_edit || $boleh_hapus;
?>

<!-- HEADER -->
<?php $this->load->view('layouts/header'); ?>

<!-- SIDEBAR -->
<?php $this->load->view('layouts/sidebar'); ?>

<!-- MAIN CONTENT -->
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">

            <div class="page-heading-card">
                <h3>
                    <?= html_escape($judul ?? 'Manajemen Kategori'); ?>
                </h3>

                <p>
                    Kelola kategori makanan dan minuman Imadji Coffee.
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

            <!-- DAFTAR KATEGORI -->
            <div class="card">

                <div class="card-header d-flex align-items-center">

                    <h5 class="card-title mb-0">
                        Daftar Kategori
                    </h5>

                    <?php if ($boleh_tambah): ?>
                        <a href="<?= site_url('kategori/tambah'); ?>"
                           class="btn btn-primary btn-sm ms-auto">
                            <i class="fa-solid fa-plus"></i>
                            Tambah Kategori
                        </a>
                    <?php endif; ?>

                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th width="60">No.</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>

                                    <?php if ($tampilkan_aksi): ?>
                                        <th width="190" class="text-center">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($kategori)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($kategori as $k): ?>
                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($k->nama_kategori); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($k->deskripsi ?? '-'); ?>
                                            </td>

                                            <?php if ($tampilkan_aksi): ?>
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-2 flex-nowrap">

                                                        <?php if ($boleh_edit): ?>
                                                            <a href="<?= site_url('kategori/edit/' . $k->id); ?>"
                                                               class="btn btn-warning btn-sm">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                                Edit
                                                            </a>
                                                        <?php endif; ?>

                                                        <?php if ($boleh_hapus): ?>
                                                            <?= form_open(
                                                                'kategori/hapus/' . $k->id,
                                                                [
                                                                    'class' => 'd-inline mb-0',
                                                                    'onsubmit' => "return confirm('Yakin ingin menghapus kategori ini?');"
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
                                        <td colspan="<?= $tampilkan_aksi ? 4 : 3; ?>"
                                            class="text-center py-4">
                                            Belum ada data kategori.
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
