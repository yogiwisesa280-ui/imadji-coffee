
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-3">

            <!-- Judul Dashboard -->
            <div class="dashboard-title-card mb-4">
                <h3>Dashboard Owner</h3>
                <p>Ringkasan informasi Imadji Coffee.</p>
            </div>

            <!-- Statistik Dashboard -->
            <div class="row">

                <!-- Total Pendapatan -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success dashboard-stat-card">
                        <div class="inner">
                            <h3>
                                Rp <?= number_format((float) $total_pendapatan, 0, ',', '.'); ?>
                            </h3>
                            <p>Total Pendapatan</p>
                        </div>

                        <div class="dashboard-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>

                <!-- Jumlah Pesanan -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary dashboard-stat-card">
                        <div class="inner">
                            <h3>
                                <?= number_format((int) $jumlah_pesanan); ?>
                            </h3>
                            <p>Jumlah Pesanan</p>
                        </div>

                        <div class="dashboard-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>

                <!-- Transaksi Hari Ini -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-warning dashboard-stat-card">
                        <div class="inner">
                            <h3>
                                <?= number_format((int) $transaksi_hari_ini); ?>
                            </h3>
                            <p>Transaksi Hari Ini</p>
                        </div>

                        <div class="dashboard-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>

                <!-- Menu Tersedia -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-info dashboard-stat-card">
                        <div class="inner">
                            <h3>
                                <?= number_format((int) $jumlah_menu); ?>
                            </h3>
                            <p>Menu Tersedia</p>
                        </div>

                        <div class="dashboard-icon">
                            <i class="fas fa-coffee"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Lima Transaksi Terbaru -->
            <div class="card mt-3 dashboard-table-card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Lima Transaksi Terbaru
                    </h5>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status Pesanan</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($transaksi_terbaru)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($transaksi_terbaru as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= html_escape($row->kode_pesanan); ?>
                                        </td>

                                        <td>
                                            <?= html_escape($row->nama_pelanggan ?: '-'); ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row->created_at)): ?>
                                                <?= date('d-m-Y H:i', strtotime($row->created_at)); ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format((float) $row->total, 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= html_escape(
                                                ucwords(str_replace('_', ' ', $row->status_pesanan))
                                            ); ?>
                                        </td>

                                        <td>
                                            <?= html_escape(
                                                ucwords(str_replace('_', ' ', $row->status_pembayaran))
                                            ); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada transaksi.
                                    </td>
                                </tr>

                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>

</main>
