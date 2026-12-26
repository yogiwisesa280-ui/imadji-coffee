
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$is_edit = isset($pengguna);

$action = $is_edit
    ? 'pengguna/update/' . $pengguna->id
    : 'pengguna/simpan';
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-3">

            <!-- JUDUL HALAMAN -->
            <div class="page-heading-card">
                <h3>
                    <i class="fa-solid fa-users me-2"></i>
                    <?= html_escape($judul); ?>
                </h3>

                <p>
                    <?= $is_edit
                        ? 'Perbarui informasi akun pengguna.'
                        : 'Tambahkan akun pengguna baru Imadji Coffee.'; ?>
                </p>
            </div>

            <!-- FORM PENGGUNA -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa-solid fa-user-pen me-2"></i>
                        Form <?= $is_edit ? 'Edit Pengguna' : 'Tambah Pengguna'; ?>
                    </h5>
                </div>

                <div class="card-body">

                    <!-- PESAN ERROR -->
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= html_escape($this->session->flashdata('error')); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <?= form_open($action); ?>

                        <!-- NAMA LENGKAP -->
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                required
                                value="<?= html_escape(set_value(
                                    'nama_lengkap',
                                    $is_edit ? $pengguna->nama_lengkap : ''
                                )); ?>"
                            >
                        </div>

                        <!-- USERNAME -->
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                Username
                            </label>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                required
                                value="<?= html_escape(set_value(
                                    'username',
                                    $is_edit ? $pengguna->username : ''
                                )); ?>"
                            >
                        </div>

                        <!-- PASSWORD -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password

                                <?php if ($is_edit): ?>
                                    <small class="text-muted">
                                        (Kosongkan jika tidak diubah)
                                    </small>
                                <?php endif; ?>
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="<?= $is_edit
                                    ? 'Masukkan password baru jika ingin mengubah'
                                    : 'Masukkan password'; ?>"
                                <?= $is_edit ? '' : 'required'; ?>
                                minlength="8"
                                autocomplete="new-password"
                            >

                            <small class="text-muted">
                                Password minimal 8 karakter.
                            </small>
                        </div>

                        <!-- ROLE PENGGUNA -->
                        <div class="mb-4">
                            <label for="role_id" class="form-label">
                                Role Pengguna
                            </label>

                            <select
                                id="role_id"
                                name="role_id"
                                class="form-select"
                                required
                            >
                                <option value="">-- Pilih Role --</option>

                                <?php foreach ($roles as $r): ?>
                                    <option
                                        value="<?= $r->id; ?>"
                                        <?= set_select(
                                            'role_id',
                                            $r->id,
                                            $is_edit && (int) $pengguna->role_id === (int) $r->id
                                        ); ?>
                                    >
                                        <?= html_escape($r->nama_role); ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <!-- TOMBOL -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                <?= $is_edit ? 'Simpan Perubahan' : 'Simpan Pengguna'; ?>
                            </button>

                            <a href="<?= site_url('pengguna'); ?>"
                               class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left me-1"></i>
                                Kembali
                            </a>

                        </div>

                    <?= form_close(); ?>

                </div>
            </div>

        </div>
    </div>

</main>

<?php $this->load->view('layouts/footer'); ?>
