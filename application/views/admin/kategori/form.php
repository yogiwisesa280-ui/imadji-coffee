
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$is_edit = isset($kategori);
$action = $is_edit
    ? 'kategori/update/' . $kategori->id
    : 'kategori/simpan';
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-3">

            <!-- Judul Halaman -->
            <div class="page-heading-card">
                <h3>
                    <i class="fa-solid fa-tags me-2"></i>
                    <?= html_escape($judul); ?>
                </h3>
                <p>
                    <?= $is_edit
                        ? 'Perbarui informasi kategori menu.'
                        : 'Tambahkan kategori menu baru Imadji Coffee.'; ?>
                </p>
            </div>

            <!-- Form Kategori -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa-solid fa-pen-to-square me-2"></i>
                        Form <?= $is_edit ? 'Edit' : 'Tambah'; ?> Kategori
                    </h5>
                </div>

                <div class="card-body">

                    <!-- Pesan Validasi -->
                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <?= form_open($action); ?>

                        <!-- Nama Kategori -->
                        <div class="mb-3">
                            <label for="nama_kategori" class="form-label">
                                Nama Kategori
                            </label>

                            <input
                                type="text"
                                id="nama_kategori"
                                name="nama_kategori"
                                class="form-control"
                                placeholder="Masukkan nama kategori"
                                required
                                value="<?= html_escape(set_value(
                                    'nama_kategori',
                                    $is_edit ? $kategori->nama_kategori : ''
                                )); ?>"
                            >
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                class="form-control"
                                rows="4"
                                placeholder="Masukkan deskripsi kategori"
                            ><?= html_escape(set_value(
                                'deskripsi',
                                $is_edit ? $kategori->deskripsi : ''
                            )); ?></textarea>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                <?= $is_edit ? 'Update' : 'Simpan'; ?>
                            </button>

                            <a href="<?= site_url('kategori'); ?>"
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
