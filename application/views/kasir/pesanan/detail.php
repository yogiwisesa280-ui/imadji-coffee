
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <section class="app-content-header">
        <div class="container-fluid">

            <div class="page-heading-card d-flex justify-content-between align-items-center">
                <div>
                    <h3>Detail Pesanan</h3>
                    <p>Informasi lengkap pesanan pelanggan.</p>
                </div>

                <a href="<?= site_url('pesanan'); ?>" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- NOTIFIKASI -->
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

            <!-- INFORMASI PESANAN -->
            <div class="card mb-3">

                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fa-solid fa-receipt"></i>
                        Informasi Pesanan
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Kode Pesanan:</strong><br>
                            <?= html_escape($pesanan->kode_pesanan); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Nama Pelanggan:</strong><br>
                            <?= html_escape($pesanan->nama_pelanggan); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>No. Telepon:</strong><br>
                            <?= html_escape($pesanan->no_telepon ?: '-'); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Pesanan:</strong><br>
                            <?= date('d-m-Y H:i', strtotime($pesanan->created_at)); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Status Pesanan:</strong><br>
                            <?= html_escape(ucwords(str_replace('_', ' ', $pesanan->status_pesanan))); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Status Pembayaran:</strong><br>
                            <?= html_escape(ucwords(str_replace('_', ' ', $pesanan->status_pembayaran))); ?>
                        </div>

                        <div class="col-12">
                            <strong>Catatan:</strong><br>
                            <?= nl2br(html_escape($pesanan->catatan ?: '-')); ?>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RINCIAN PESANAN -->
            <div class="card mb-3">

                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fa-solid fa-list"></i>
                        Rincian Pesanan
                    </h5>
                </div>

                <div class="card-body">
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

                                <?php if (!empty($detail)): ?>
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
                                                <?= number_format($item->jumlah); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($item->subtotal, 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tidak ada rincian pesanan.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <div class="text-end mt-3">
                        <h5>
                            Total:
                            <strong>
                                Rp <?= number_format($pesanan->total, 0, ',', '.'); ?>
                            </strong>
                        </h5>
                    </div>

                </div>

            </div>

            <!-- PENGELOLAAN PESANAN -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fa-solid fa-gear"></i>
                        Pengelolaan Pesanan
                    </h5>
                </div>

                <div class="card-body">

                    <?php
                    $status_berikutnya = array(
                        'menunggu' => 'diproses',
                        'diproses' => 'siap_diambil',
                        'siap_diambil' => 'selesai'
                    );

                    $status_sekarang = $pesanan->status_pesanan;
                    $status_bayar = $pesanan->status_pembayaran;

                    $boleh_batal = (
                        $status_bayar === 'berhasil' &&
                        in_array(
                            $status_sekarang,
                            array('menunggu', 'diproses', 'siap_diambil'),
                            TRUE
                        )
                    );
                    ?>

                    <!-- REFUND SUDAH SELESAI -->
                    <?php if ($status_bayar === 'dikembalikan'): ?>

                        <div class="alert alert-success">
                            <strong>Pengembalian uang sudah dicatat.</strong><br>
                            Status pembayaran pesanan ini adalah Dikembalikan.
                        </div>

                    <!-- PESANAN DIBATALKAN -->
                    <?php elseif ($status_sekarang === 'dibatalkan'): ?>

                        <div class="alert alert-danger">
                            <strong>Pesanan sudah dibatalkan.</strong><br>
                            Stok menu telah disesuaikan.
                        </div>

                        <?php if ($status_bayar === 'berhasil'): ?>

                            <hr>

                            <h6 class="mb-3">Konfirmasi Pengembalian Uang</h6>

                            <div class="alert alert-warning">
                                <strong>Perhatian!</strong><br>
                                Pastikan uang benar-benar sudah diserahkan kembali kepada pelanggan sebelum menekan tombol konfirmasi.
                            </div>

                            <form method="post"
                                  action="<?= site_url('pesanan/refund/' . $pesanan->id); ?>">

                                <input type="hidden"
                                       name="<?= $this->security->get_csrf_token_name(); ?>"
                                       value="<?= $this->security->get_csrf_hash(); ?>">

                                <div class="mb-3">
                                    <label for="catatan_pengembalian" class="form-label">
                                        Catatan Pengembalian Uang
                                    </label>

                                    <textarea
                                        name="catatan_pengembalian"
                                        id="catatan_pengembalian"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Contoh: Uang dikembalikan secara tunai kepada pelanggan."
                                        required></textarea>
                                </div>

                                <button type="submit"
                                        class="btn btn-success"
                                        onclick="return confirm('Pastikan uang sudah benar-benar dikembalikan kepada pelanggan. Lanjutkan konfirmasi?');">
                                    <i class="fa-solid fa-money-bill-transfer"></i>
                                    Konfirmasi Pengembalian Uang
                                </button>

                            </form>

                        <?php else: ?>

                            <div class="alert alert-secondary">
                                Tidak diperlukan konfirmasi refund untuk status pembayaran ini.
                            </div>

                        <?php endif; ?>

                    <!-- PESANAN SELESAI -->
                    <?php elseif ($status_sekarang === 'selesai'): ?>

                        <div class="alert alert-success">
                            Pesanan sudah selesai.
                        </div>

                    <!-- PEMBAYARAN BELUM BERHASIL -->
                    <?php elseif ($status_bayar !== 'berhasil'): ?>

                        <div class="alert alert-warning">
                            Pesanan belum dibayar. Pesanan belum dapat diproses.
                        </div>

                    <!-- ALUR STATUS PESANAN -->
                    <?php elseif (isset($status_berikutnya[$status_sekarang])): ?>

                        <p>
                            Status saat ini:
                            <strong>
                                <?= html_escape(ucwords(str_replace('_', ' ', $status_sekarang))); ?>
                            </strong>
                        </p>

                        <form method="post"
                              action="<?= site_url('pesanan/ubah_status/' . $pesanan->id); ?>"
                              class="mb-3">

                            <input type="hidden"
                                   name="<?= $this->security->get_csrf_token_name(); ?>"
                                   value="<?= $this->security->get_csrf_hash(); ?>">

                            <input type="hidden"
                                   name="status_pesanan"
                                   value="<?= $status_berikutnya[$status_sekarang]; ?>">

                            <button type="submit"
                                    class="btn btn-primary"
                                    onclick="return confirm('Yakin ingin mengubah status pesanan?');">
                                <i class="fa-solid fa-arrow-right"></i>
                                Ubah Menjadi
                                <?= ucwords(str_replace('_', ' ', $status_berikutnya[$status_sekarang])); ?>
                            </button>

                        </form>

                    <?php endif; ?>

                    <!-- TOMBOL BATALKAN PESANAN -->
                    <?php if ($boleh_batal): ?>

                        <hr>

                        <div class="alert alert-warning">
                            <strong>Perhatian!</strong><br>
                            Pembatalan akan mengembalikan stok menu. Pengembalian uang harus dilakukan secara terpisah.
                        </div>

                        <form method="post"
                              action="<?= site_url('pesanan/batalkan/' . $pesanan->id); ?>">

                            <input type="hidden"
                                   name="<?= $this->security->get_csrf_token_name(); ?>"
                                   value="<?= $this->security->get_csrf_hash(); ?>">

                            <button type="submit"
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin membatalkan pesanan ini?');">
                                <i class="fa-solid fa-ban"></i>
                                Batalkan Pesanan
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>
    </section>

</main>

<?php $this->load->view('layouts/footer'); ?>
