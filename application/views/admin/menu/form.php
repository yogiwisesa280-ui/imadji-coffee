
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$edit = isset($menu);
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-3">

            <!-- JUDUL HALAMAN -->
            <div class="page-heading-card">
                <h3>
                    <i class="fa-solid fa-mug-hot me-2"></i>
                    <?= $edit ? 'Edit Menu' : 'Tambah Menu'; ?>
                </h3>

                <p>
                    <?= $edit
                        ? 'Ubah informasi menu Imadji Coffee.'
                        : 'Tambahkan menu makanan dan minuman baru.'; ?>
                </p>
            </div>

            <!-- PESAN ERROR -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= html_escape($this->session->flashdata('error')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <!-- FORM MENU -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa-solid fa-pen-to-square me-2"></i>
                        Form <?= $edit ? 'Edit Menu' : 'Menu Baru'; ?>
                    </h5>
                </div>

                <div class="card-body">

                    <form method="post"
                          enctype="multipart/form-data"
                          action="<?= $edit
                              ? site_url('menu/update/' . $menu->id)
                              : site_url('menu/simpan'); ?>">

                        <!-- TOKEN CSRF -->
                        <input type="hidden"
                               name="<?= $this->security->get_csrf_token_name(); ?>"
                               value="<?= $this->security->get_csrf_hash(); ?>">

                        <!-- NAMA MENU -->
                        <div class="mb-3">
                            <label for="nama_menu" class="form-label">
                                Nama Menu
                            </label>

                            <input
                                type="text"
                                id="nama_menu"
                                name="nama_menu"
                                class="form-control"
                                placeholder="Contoh: Es Kopi Susu"
                                value="<?= html_escape(set_value(
                                    'nama_menu',
                                    $edit ? $menu->nama_menu : ''
                                )); ?>"
                                required
                            >
                        </div>

                        <!-- KATEGORI -->
                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">
                                Kategori
                            </label>

                            <select
                                id="kategori_id"
                                name="kategori_id"
                                class="form-select"
                                required
                            >
                                <option value="">-- Pilih Kategori --</option>

                                <?php foreach ($kategori as $k): ?>
                                    <option
                                        value="<?= $k->id; ?>"
                                        <?= set_select(
                                            'kategori_id',
                                            $k->id,
                                            $edit && $menu->kategori_id == $k->id
                                        ); ?>
                                    >
                                        <?= html_escape($k->nama_kategori); ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <!-- DESKRIPSI -->
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan deskripsi menu"
                            ><?= html_escape(set_value(
                                'deskripsi',
                                $edit ? $menu->deskripsi : ''
                            )); ?></textarea>
                        </div>

                        <!-- FOTO MENU -->
                        <div class="mb-3">
                            <label for="foto" class="form-label">
                                Foto Menu
                            </label>

                            <?php if ($edit && !empty($menu->foto)): ?>
                                <div class="mb-3">
                                    <p class="text-secondary mb-2">
                                        Foto saat ini:
                                    </p>

                                    <img
                                        src="<?= base_url('assets/uploads/' . rawurlencode($menu->foto)); ?>"
                                        alt="Foto <?= html_escape($menu->nama_menu); ?>"
                                        style="width: 180px; height: 140px; object-fit: cover;"
                                        class="rounded border"
                                    >
                                </div>
                            <?php endif; ?>

                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2 MB.
                            </small>

                            <?php if ($edit): ?>
                                <small class="d-block text-muted">
                                    Kosongkan jika tidak ingin mengganti foto.
                                </small>
                            <?php endif; ?>
                        </div>

                        <!-- HARGA -->
                        <div class="mb-3">
                            <label for="harga" class="form-label">
                                Harga (Rp)
                            </label>

                            <input
                                type="number"
                                id="harga"
                                name="harga"
                                class="form-control"
                                min="0"
                                placeholder="Contoh: 18000"
                                value="<?= html_escape(set_value(
                                    'harga',
                                    $edit ? $menu->harga : ''
                                )); ?>"
                                required
                            >
                        </div>

                        <!-- STOK -->
                        <div class="mb-3">
                            <label for="stok" class="form-label">
                                Stok
                            </label>

                            <input
                                type="number"
                                id="stok"
                                name="stok"
                                class="form-control"
                                min="0"
                                placeholder="Masukkan jumlah stok"
                                value="<?= html_escape(set_value(
                                    'stok',
                                    $edit ? $menu->stok : '0'
                                )); ?>"
                                required
                            >
                        </div>

                        <!-- STATUS -->
                        <div class="mb-4">
                            <label for="tersedia" class="form-label">
                                Status Menu
                            </label>

                            <select
                                id="tersedia"
                                name="tersedia"
                                class="form-select"
                            >
                                <option
                                    value="1"
                                    <?= set_select(
                                        'tersedia',
                                        '1',
                                        !$edit || $menu->tersedia == 1
                                    ); ?>
                                >
                                    Tersedia
                                </option>

                                <option
                                    value="0"
                                    <?= set_select(
                                        'tersedia',
                                        '0',
                                        $edit && $menu->tersedia == 0
                                    ); ?>
                                >
                                    Tidak Tersedia
                                </option>
                            </select>
                        </div>

                        <!-- TOMBOL -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                <?= $edit ? 'Simpan Perubahan' : 'Simpan Menu'; ?>
                            </button>

                            <a href="<?= site_url('menu'); ?>"
                               class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left me-1"></i>
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</main>

<?php $this->load->view('layouts/footer'); ?>
