
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$role_id = (int) $this->session->userdata('role_id');

$nama = $this->session->userdata('nama_lengkap')
    ?: $this->session->userdata('nama')
    ?: 'Pengguna';

$nama_role = [
    1 => 'Administrator',
    2 => 'Kasir',
    3 => 'Owner'
][$role_id] ?? 'Pengguna';

$controller_aktif = strtolower((string) $this->uri->segment(1));
$method_aktif = strtolower((string) $this->uri->segment(2));

$izin = function ($permission, $aksi = 'view') use ($role_id) {
    return $this->Rbac_model->cek_akses($role_id, $permission, $aksi);
};

$tampilkan_menu = function ($permission, $url, $judul, $icon, $controller, $method = null) use ($izin, $controller_aktif, $method_aktif) {
    if (!$izin($permission, 'view')) {
        return;
    }

    $active = ($controller_aktif === $controller)
        && (
            $method === null
            || $method_aktif === $method
            || ($method === 'index' && $method_aktif === '')
        );
    ?>

    <li class="nav-item">
        <a href="<?= site_url($url); ?>"
           class="nav-link <?= $active ? 'active' : ''; ?>">

            <i class="nav-icon fa-solid <?= html_escape($icon); ?>"></i>
            <p><?= html_escape($judul); ?></p>
        </a>
    </li>

    <?php
};

$dashboard_aktif = (
    ($controller_aktif === 'auth' && $method_aktif === 'dashboard')
    || ($controller_aktif === 'owner' && ($method_aktif === '' || $method_aktif === 'index'))
);
?>

<style>
    .app-sidebar .sidebar-brand {
        padding: 0 16px;
    }

    .app-sidebar .brand-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 58px;
        text-decoration: none;
    }

    .app-sidebar .brand-text {
        font-size: 19px;
        letter-spacing: 0.3px;
    }

    .app-sidebar .user-panel {
        padding: 14px 20px;
        margin: 8px 12px 14px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    .app-sidebar .user-panel .info {
        padding-left: 0;
        min-width: 0;
    }

    .app-sidebar .user-panel .info span {
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .app-sidebar .user-panel .info small {
        font-size: 12px;
    }

    .app-sidebar .sidebar-menu {
        padding: 0 12px;
    }

    .app-sidebar .sidebar-menu .nav-item {
        margin-bottom: 4px;
    }

    .app-sidebar .sidebar-menu .nav-link {
        display: flex;
        align-items: center;
        min-height: 43px;
        padding: 10px 14px;
        border-radius: 8px;
        gap: 10px;
        transition: background-color 0.2s ease;
    }

    .app-sidebar .sidebar-menu .nav-icon {
        width: 20px;
        min-width: 20px;
        margin: 0;
        font-size: 15px;
        text-align: center;
    }

    .app-sidebar .sidebar-menu .nav-link p {
        margin: 0;
        font-size: 13.5px;
        font-weight: 500;
        flex: 1;
    }

    .app-sidebar .sidebar-menu .nav-link.active {
        border-radius: 8px;
    }

    .app-sidebar .sidebar-menu .nav-header {
        padding: 18px 14px 8px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .app-sidebar .sidebar-menu {
            padding: 0 10px;
        }

        .app-sidebar .sidebar-menu .nav-link {
            padding: 10px 12px;
        }
    }
</style>

<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

    <!-- BRAND -->
    <div class="sidebar-brand">
        <a href="<?= site_url('auth/dashboard'); ?>" class="brand-link">

            <img
                src="<?= base_url('assets/uploads/Imadji-Coffee.png'); ?>"
                alt="Logo Imadji Coffee"
                class="brand-image"
                style="width: 38px; height: 38px; object-fit: contain; margin-right: 10px;"
            >

            <span class="brand-text fw-light">
                <b>Imadji</b> Coffee
            </span>

        </a>
    </div>

    <div class="sidebar-wrapper">

        <!-- INFORMASI PENGGUNA -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="info">
                <span class="d-block text-white">
                    <?= html_escape($nama); ?>
                </span>

                <small class="text-white-50">
                    <?= html_escape($nama_role); ?>
                </small>
            </div>

        </div>

        <!-- NAVIGASI -->
        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu">

                <!-- DASHBOARD -->
                <?php if ($izin('dashboard')): ?>
                    <li class="nav-item">

                        <a href="<?= site_url('auth/dashboard'); ?>"
                           class="nav-link <?= $dashboard_aktif ? 'active' : ''; ?>">

                            <i class="nav-icon fa-solid fa-gauge-high"></i>
                            <p>Dashboard</p>

                        </a>

                    </li>
                <?php endif; ?>

                <!-- MASTER DATA -->
                <?php if ($role_id === 1): ?>
                    <li class="nav-header">MASTER DATA</li>
                <?php endif; ?>

                <?php
                $tampilkan_menu('kategori', 'kategori', 'Kategori', 'fa-tags', 'kategori');

                $tampilkan_menu('menus', 'menu', 'Menu', 'fa-mug-hot', 'menu');

                $tampilkan_menu('users', 'pengguna', 'Pengguna', 'fa-users', 'pengguna');

                $tampilkan_menu('roles', 'role', 'Manajemen Role', 'fa-user-shield', 'role');
                ?>

                <!-- TRANSAKSI -->
                <?php if ($role_id === 2): ?>
                    <li class="nav-header">TRANSAKSI</li>
                <?php endif; ?>

                <?php
                $tampilkan_menu('pesanan', 'pesanan', 'Daftar Pesanan', 'fa-receipt', 'pesanan');
                ?>

                <!-- TRANSAKSI KASIR -->
                <?php if ($role_id === 2): ?>

                    <?php
                    $tampilkan_menu(
                        'pembayaran',
                        'transaksi',
                        'Transaksi Kasir',
                        'fa-cash-register',
                        'transaksi'
                    );
                    ?>

                <?php endif; ?>

                <!-- RIWAYAT -->
                <?php
                $tampilkan_menu('riwayat', 'riwayat', 'Riwayat Transaksi', 'fa-clock-rotate-left', 'riwayat');
                ?>

                <!-- LAPORAN OWNER -->
                <?php if ($role_id === 3 && $izin('laporan')): ?>
                    <li class="nav-header">LAPORAN</li>
                <?php endif; ?>

                <?php
                $tampilkan_menu(
                    'laporan',
                    'owner/laporan',
                    'Laporan Penjualan',
                    'fa-chart-column',
                    'owner',
                    'laporan'
                );
                ?>

            </ul>

        </nav>

    </div>

</aside>
