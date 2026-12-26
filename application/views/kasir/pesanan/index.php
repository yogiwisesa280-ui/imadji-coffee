
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-3">

            <div class="page-heading-card">
                <h3>Daftar Pesanan</h3>
                <p>Kelola dan pantau status pesanan pelanggan.</p>
            </div>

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

            <!-- Tabel Pesanan -->
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Data Pesanan</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status Pesanan</th>
                                    <th>Status Pembayaran</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($pesanan)): ?>
                                    <?php $no = 1; ?>

                                    <?php foreach ($pesanan as $row): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($row->kode_pesanan); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->nama_pelanggan); ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y H:i', strtotime($row->created_at)); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($row->total, 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?php
                                                $status = $row->status_pesanan;
                                                $warna = 'secondary';

                                                if ($status === 'menunggu') {
                                                    $warna = 'warning';
                                                } elseif ($status === 'diproses') {
                                                    $warna = 'primary';
                                                } elseif ($status === 'siap_diambil') {
                                                    $warna = 'info';
                                                } elseif ($status === 'selesai') {
                                                    $warna = 'success';
                                                } elseif ($status === 'dibatalkan') {
                                                    $warna = 'danger';
                                                }
                                                ?>

                                                <span class="badge text-bg-<?= $warna; ?>">
                                                    <?= html_escape(ucwords(str_replace('_', ' ', $status))); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= html_escape(ucwords($row->status_pembayaran)); ?>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-1">

                                                    <!-- Detail -->
                                                    <a href="<?= site_url('pesanan/detail/' . $row->id); ?>"
                                                       class="btn btn-primary btn-sm">
                                                        <i class="fa-solid fa-eye"></i>
                                                        Detail
                                                    </a>

                                                    <!-- Hapus khusus Administrator -->
                                                    <?php if ((int) $this->session->userdata('role_id') === 1): ?>

                                                        <?php
                                                        $csrf_name = $this->security->get_csrf_token_name();
                                                        $csrf_hash = $this->security->get_csrf_hash();
                                                        ?>

                                                        <form action="<?= site_url('pesanan/hapus/' . $row->id); ?>"
                                                              method="post"
                                                              class="m-0"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan ini? Data yang dihapus tidak dapat dikembalikan.');">

                                                            <input type="hidden"
                                                                   name="<?= html_escape($csrf_name); ?>"
                                                                   value="<?= html_escape($csrf_hash); ?>">

                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="fa-solid fa-trash"></i>
                                                                Hapus
                                                            </button>

                                                        </form>

                                                    <?php endif; ?>

                                                </div>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            Belum ada data pesanan.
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
