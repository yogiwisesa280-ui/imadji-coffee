
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Role | Imadji Coffee</title>

    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/imadji-background.css'); ?>">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- MAIN CONTENT -->
    <main class="app-main">

        <!-- Judul Halaman dalam Card -->
        <section class="app-content-header">
            <div class="container-fluid">

                <div class="page-heading-card">
                    <h3>Manajemen Role</h3>
                    <p>
                        Kelola role pengguna dan pengaturan hak akses sistem.
                    </p>
                </div>

            </div>
        </section>

        <!-- Konten -->
        <section class="content">
            <div class="container-fluid">

                <!-- Notifikasi -->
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

                <!-- Card Daftar Role -->
                <div class="card">

                    <!-- Card Header -->
                    <div class="card-header d-flex align-items-center">

                        <h5 class="card-title mb-0">
                            Daftar Role Pengguna
                        </h5>

                        <a href="<?= site_url('role/tambah'); ?>"
                           class="btn btn-primary btn-sm ms-auto">
                            <i class="fas fa-plus"></i> Tambah Role
                        </a>

                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Nama Role</th>
                                        <th>Deskripsi</th>
                                        <th width="280" class="text-center">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($roles)): ?>
                                        <?php $no = 1; ?>

                                        <?php foreach ($roles as $role): ?>
                                            <tr>
                                                <td><?= $no++; ?></td>

                                                <td>
                                                    <?= html_escape($role->nama_role); ?>
                                                </td>

                                                <td>
                                                    <?= html_escape($role->deskripsi ?? '-'); ?>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-1 flex-wrap">

                                                        <a href="<?= site_url('role/edit/' . $role->id); ?>"
                                                           class="btn btn-warning btn-sm">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>

                                                        <?php if ((int) $role->id !== 1): ?>

                                                            <a href="<?= site_url('role/akses/' . $role->id); ?>"
                                                               class="btn btn-info btn-sm">
                                                                <i class="fas fa-user-shield"></i> Hak Akses
                                                            </a>

                                                            <form action="<?= site_url('role/hapus/' . $role->id); ?>"
                                                                  method="POST"
                                                                  class="m-0"
                                                                  onsubmit="return confirm('Yakin ingin menghapus role ini?');">

                                                                <?php if ($this->config->item('csrf_protection')): ?>
                                                                    <input type="hidden"
                                                                           name="<?= $this->security->get_csrf_token_name(); ?>"
                                                                           value="<?= $this->security->get_csrf_hash(); ?>">
                                                                <?php endif; ?>

                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-trash"></i> Hapus
                                                                </button>

                                                            </form>

                                                        <?php endif; ?>

                                                    </div>
                                                </td>
                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4">
                                                Belum ada data role.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>
                <!-- End Card Daftar Role -->

            </div>
        </section>

    </main>

</div>

<script src="<?= base_url('assets/dist/js/adminlte.js'); ?>"></script>

</body>
</html>
