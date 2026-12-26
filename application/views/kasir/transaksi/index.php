
<style>
    .menu-photo {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
    }

    .menu-card {
        height: 100%;
    }

    .quantity-input {
        max-width: 100px;
    }

    @media print {
        .app-header,
        .app-sidebar,
        .app-footer,
        .page-heading-card,
        #btn-simpan,
        .btn-secondary {
            display: none !important;
        }
    }
</style>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<main class="app-main">

    <!-- JUDUL HALAMAN -->
    <section class="app-content-header">
        <div class="container-fluid">

            <div class="page-heading-card">
                <h3>
                    <i class="fa-solid fa-cash-register"></i>
                    Transaksi Kasir
                </h3>
                <p>Pilih menu dan masukkan jumlah pesanan pelanggan.</p>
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

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <form action="<?= site_url('transaksi/simpan'); ?>" method="post">

                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden"
                           name="<?= $this->security->get_csrf_token_name(); ?>"
                           value="<?= $this->security->get_csrf_hash(); ?>">
                <?php endif; ?>

                <!-- DATA PELANGGAN -->
                <div class="card mb-4">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa-solid fa-user"></i>
                            Data Pelanggan
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="nama_pelanggan">Nama Pelanggan</label>

                                <input
                                    type="text"
                                    name="nama_pelanggan"
                                    id="nama_pelanggan"
                                    class="form-control"
                                    placeholder="Masukkan nama pelanggan"
                                    value="<?= html_escape(set_value('nama_pelanggan')); ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="no_telepon">Nomor Telepon</label>

                                <input
                                    type="text"
                                    name="no_telepon"
                                    id="no_telepon"
                                    class="form-control"
                                    placeholder="Masukkan nomor telepon"
                                    value="<?= html_escape(set_value('no_telepon')); ?>"
                                    required
                                >
                            </div>

                        </div>
                    </div>

                </div>

                <!-- DAFTAR MENU -->
                <div class="card mb-4">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa-solid fa-mug-hot"></i>
                            Daftar Menu
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <?php if (!empty($menus)): ?>

                                <?php foreach ($menus as $m): ?>

                                    <div class="col-md-4 col-lg-3 mb-4">

                                        <div class="card menu-card shadow-sm">

                                            <?php if (!empty($m->foto)): ?>

                                                <img
                                                    src="<?= base_url('assets/uploads/' . rawurlencode($m->foto)); ?>"
                                                    class="menu-photo"
                                                    alt="<?= html_escape($m->nama_menu); ?>"
                                                >

                                            <?php else: ?>

                                                <div class="menu-photo bg-light d-flex align-items-center justify-content-center">
                                                    <span class="text-secondary">
                                                        <i class="fa-solid fa-image"></i>
                                                        Belum ada foto
                                                    </span>
                                                </div>

                                            <?php endif; ?>

                                            <div class="card-body">

                                                <h5 class="fw-bold">
                                                    <?= html_escape($m->nama_menu); ?>
                                                </h5>

                                                <p class="text-secondary mb-1">
                                                    <?= html_escape($m->nama_kategori); ?>
                                                </p>

                                                <p class="text-primary fw-bold">
                                                    Rp <?= number_format($m->harga, 0, ',', '.'); ?>
                                                </p>

                                                <p class="small text-secondary">
                                                    Stok: <?= (int) $m->stok; ?>
                                                </p>

                                                <label for="jumlah_<?= (int) $m->id; ?>">
                                                    Jumlah
                                                </label>

                                                <input
                                                    type="number"
                                                    name="jumlah[<?= (int) $m->id; ?>]"
                                                    id="jumlah_<?= (int) $m->id; ?>"
                                                    class="form-control quantity-input jumlah-menu"
                                                    min="0"
                                                    max="<?= (int) $m->stok; ?>"
                                                    value="<?= html_escape(set_value('jumlah[' . (int) $m->id . ']', '0')); ?>"
                                                    data-harga="<?= (float) $m->harga; ?>"
                                                >

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="col-12">
                                    <div class="alert alert-warning">
                                        Belum ada menu yang tersedia atau stok menu habis.
                                    </div>
                                </div>

                            <?php endif; ?>

                        </div>
                    </div>

                </div>

                <!-- RINGKASAN TRANSAKSI -->
                <div class="card mb-4">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa-solid fa-calculator"></i>
                            Ringkasan Transaksi
                        </h3>
                    </div>

                    <div class="card-body">

                        <h4 class="fw-bold">
                            Total Pembayaran:
                        </h4>

                        <h2 class="text-success fw-bold" id="total">
                            Rp 0
                        </h2>

                        <input type="hidden" id="total_value" value="0">

                        <p class="text-secondary">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            Metode pembayaran: Tunai
                        </p>

                        <button
                            type="submit"
                            class="btn btn-success"
                            id="btn-simpan"
                            <?= empty($menus) ? 'disabled' : ''; ?>
                            onclick="return confirm('Simpan transaksi ini?')"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Transaksi
                        </button>

                        <a href="<?= site_url('auth/dashboard'); ?>"
                           class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left"></i>
                            Kembali
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </section>

</main>

<script>
    const inputs = document.querySelectorAll('.jumlah-menu');
    const totalElement = document.getElementById('total');
    const totalValue = document.getElementById('total_value');

    function hitungTotal() {
        let total = 0;

        inputs.forEach(function(input) {
            let jumlah = parseInt(input.value) || 0;
            let harga = parseFloat(input.dataset.harga) || 0;
            let stokMaksimal = parseInt(input.max);

            if (jumlah < 0) {
                jumlah = 0;
                input.value = 0;
            }

            if (jumlah > stokMaksimal) {
                jumlah = stokMaksimal;
                input.value = jumlah;
            }

            total += jumlah * harga;
        });

        totalElement.textContent = 'Rp ' +
            new Intl.NumberFormat('id-ID').format(total);

        totalValue.value = total;
    }

    inputs.forEach(function(input) {
        input.addEventListener('input', hitungTotal);
    });

    hitungTotal();
</script>

<?php $this->load->view('layouts/footer'); ?>
