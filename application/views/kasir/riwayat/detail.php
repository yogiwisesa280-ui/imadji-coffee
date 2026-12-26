
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<?php $pesanan = $detail[0]; ?>

<main class="app-main">

    <section class="app-content-header">
        <div class="container-fluid">

            <div class="page-heading-card d-flex justify-content-between align-items-center">
                <div>
                    <h3>Detail Transaksi</h3>
                    <p>Informasi lengkap riwayat transaksi pelanggan.</p>
                </div>

                <a href="<?= site_url('riwayat'); ?>" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fa-solid fa-receipt"></i>
                        Kode Pesanan:
                        <?= html_escape($pesanan->kode_pesanan); ?>
                    </h5>
                </div>

                <div class="card-body">

                    <!-- INFORMASI TRANSAKSI -->
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Nama Pelanggan:</strong><br>
                            <?= html_escape($pesanan->nama_pelanggan); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Nomor Telepon:</strong><br>
                            <?= html_escape($pesanan->no_telepon); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Kasir:</strong><br>
                            <?= html_escape($pesanan->nama_kasir ?? '-'); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Tanggal:</strong><br>
                            <?= date('d-m-Y H:i', strtotime($pesanan->created_at)); ?>
                        </div>

                    </div>

                    <hr>

                    <!-- RINCIAN TRANSAKSI -->
                    <h5 class="mb-3">
                        <i class="fa-solid fa-list"></i>
                        Rincian Transaksi
                    </h5>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Menu</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php $no = 1; ?>

                                <?php foreach ($detail as $item): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= html_escape($item->nama_menu); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($item->harga, 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= (int) $item->jumlah; ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($item->subtotal, 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">
                                        Total
                                    </th>

                                    <th>
                                        Rp <?= number_format($pesanan->total, 0, ',', '.'); ?>
                                    </th>
                                </tr>
                            </tfoot>

                        </table>

                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="mt-3">

                        <a href="<?= site_url('riwayat'); ?>" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="fa-solid fa-print"></i>
                            Cetak
                        </button>

                    </div>

                </div>

            </div>

        </div>
    </section>

</main>

<?php $this->load->view('layouts/footer'); ?>
