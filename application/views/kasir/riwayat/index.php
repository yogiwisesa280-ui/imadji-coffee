
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-3">

            <!-- Judul Halaman -->
            <div class="page-heading-card">
                <h3>Riwayat Transaksi</h3>
                <p>Daftar transaksi kasir yang telah tercatat.</p>
            </div>

            <!-- Tabel Riwayat -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Daftar Transaksi Kasir
                    </h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Pesanan</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Kasir</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status Pesanan</th>
                                    <th>Status Pembayaran</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($transaksi)): ?>
                                    <?php $no = 1; ?>

                                    <?php foreach ($transaksi as $row): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($row->kode_pesanan); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->nama_pelanggan); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->nama_kasir ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y H:i', strtotime($row->created_at)); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($row->total, 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?= html_escape(
                                                    ucwords(str_replace('_', ' ', $row->status_pesanan))
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= html_escape(ucwords($row->status_pembayaran)); ?>
                                            </td>

                                            <td class="text-center">
                                                <a href="<?= site_url('riwayat/detail/' . $row->id); ?>"
                                                   class="btn btn-info btn-sm">
                                                    <i class="fa-solid fa-eye"></i>
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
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
    </div>

</main>

<?php $this->load->view('layouts/footer'); ?>
