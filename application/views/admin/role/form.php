<?php
$edit = isset($role);
?>

<main class="app-main">
    <section class="content-header">
        <div class="container-fluid">
            <h1><?= $edit ? 'Edit Role' : 'Tambah Role'; ?></h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Data Role</h3>
                </div>

                <form method="POST"
                      action="<?= $edit
                          ? site_url('role/update/' . $role->id)
                          : site_url('role/simpan'); ?>">

                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden"
                               name="<?= $this->security->get_csrf_token_name(); ?>"
                               value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php endif; ?>

                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="nama_role">Nama Role</label>
                            <input type="text"
                                   name="nama_role"
                                   id="nama_role"
                                   class="form-control"
                                   placeholder="Masukkan nama role"
                                   value="<?= html_escape(
                                       set_value('nama_role', $edit ? $role->nama_role : '')
                                   ); ?>"
                                   required>
                            <?= form_error('nama_role', '<small class="text-danger">', '</small>'); ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi"
                                      id="deskripsi"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan deskripsi role"><?= html_escape(
                                        set_value('deskripsi', $edit ? $role->deskripsi : '')
                                      ); ?></textarea>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            <?= $edit ? 'Simpan Perubahan' : 'Simpan'; ?>
                        </button>

                        <a href="<?= site_url('role'); ?>" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </section>
</main>
