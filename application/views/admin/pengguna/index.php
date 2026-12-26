
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="page-heading-card">
                <h3><?= html_escape($judul ?? 'Manajemen Pengguna'); ?></h3>
                <p>Kelola data pengguna dan status akun sistem.</p>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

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

            <div class="card">

                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title mb-0">Daftar Pengguna</h5>

                    <a href="<?= site_url('pengguna/tambah'); ?>"
                       class="btn btn-primary btn-sm ms-auto">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Pengguna
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th width="270" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($pengguna)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($pengguna as $p): ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($p->nama_lengkap); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($p->username); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($p->nama_role); ?>
                                            </td>

                                            <td>
                                                <?php if ($p->status === 'aktif'): ?>
                                                    <span class="badge text-bg-success">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-2 flex-nowrap">

                                                    <a href="<?= site_url('pengguna/edit/' . $p->id); ?>"
                                                       class="btn btn-warning btn-sm">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                        Edit
                                                    </a>

                                                    <!-- FORM UBAH STATUS -->
                                                    <?= form_open('pengguna/ubah_status/' . $p->id, [
                                                        'class' => 'd-inline',
                                                        'onsubmit' => "return confirm('Ubah status pengguna ini?')"
                                                    ]); ?>

                                                        <button type="submit"
                                                                class="btn btn-secondary btn-sm">
                                                            <i class="fa-solid fa-toggle-on"></i>
                                                            Ubah Status
                                                        </button>

                                                    <?= form_close(); ?>

                                                    <!-- FORM HAPUS -->
                                                    <?= form_open('pengguna/hapus/' . $p->id, [
                                                        'class' => 'd-inline',
                                                        'onsubmit' => "return confirm('Yakin ingin menghapus pengguna ini?')"
                                                    ]); ?>

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm">
                                                            <i class="fa-solid fa-trash"></i>
                                                            Hapus
                                                        </button>

                                                    <?= form_close(); ?>

                                                </div>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            Belum ada pengguna.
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

<?php $this->load->view('layouts/footer'); ?>
