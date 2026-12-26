<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$role = '';

if ($role_id == 1) {
    $role = 'Administrator';
} elseif ($role_id == 2) {
    $role = 'Kasir';
} elseif ($role_id == 3) {
    $role = 'Owner';
}
?>

<main class="app-main">

    <!-- Judul Dashboard -->
    <div class="app-content-header">
        <div class="container-fluid py-3">
            <div class="dashboard-title-card">
                <h3>Dashboard <?= html_escape($role); ?></h3>
                <p>
                    Selamat datang, <?= html_escape($nama); ?>.
                    Selamat bekerja di Imadji Coffee.
                </p>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <!-- Kartu Role -->
                <div class="col-12">

                    <?php if ($role_id == 1): ?>

                        <div class="admin-welcome-card">
                            <div class="inner">
                                <h3>Administrator</h3>
                                <p>Pengelolaan Sistem Imadji Coffee</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                        </div>

                    <?php elseif ($role_id == 2): ?>

                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3>Kasir</h3>
                                <p>Pengelolaan Transaksi Imadji Coffee</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- Informasi Akun -->
                <div class="col-12">

                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-user-circle me-2"></i>
                                Informasi Akun
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="text-muted">
                                        Nama Lengkap
                                    </label>

                                    <p class="fw-semibold mb-0">
                                        <?= html_escape($nama); ?>
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="text-muted">
                                        Hak Akses
                                    </label>

                                    <p class="fw-semibold mb-0">
                                        <?= html_escape($role); ?>
                                    </p>
                                </div>

                                <div class="col-12">
                                    <label class="text-muted">
                                        Status Akun
                                    </label>

                                    <p class="mb-0">
                                        <span class="badge text-bg-success">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Aktif
                                        </span>
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</main>
