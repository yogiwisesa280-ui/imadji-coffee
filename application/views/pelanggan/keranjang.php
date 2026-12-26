
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang | Imadji Coffee</title>

    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.css'); ?>">

    <style>
        body {
            background: #f8f5f0;
        }

        .navbar-coffee {
            background: #3b2418;
            padding: 18px 0;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .cart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .btn-coffee {
            background: #5b3825;
            color: white;
        }

        .btn-coffee:hover {
            background: #3b2418;
            color: white;
        }

        .total-box {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }
    </style>
</head>

<body>

<nav class="navbar-coffee">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="<?= site_url('katalog'); ?>" class="brand">
            ☕ Imadji Coffee
        </a>

        <a href="<?= site_url('katalog'); ?>" class="btn btn-light btn-sm">
            Kembali ke Menu
        </a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold mb-4">Keranjang Belanja</h2>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($keranjang)): ?>

        <div class="row">

            <div class="col-lg-8">

                <?php foreach ($keranjang as $m): ?>

                    <div class="cart-card">

                        <div class="row align-items-center">

                            <div class="col-md-3 mb-3 mb-md-0">

                                <?php if (!empty($m->foto)): ?>

                                    <img
                                        src="<?= base_url('assets/uploads/'.rawurlencode($m->foto)); ?>"
                                        class="img-fluid rounded"
                                        alt="<?= html_escape($m->nama_menu); ?>"
                                        style="height:110px;width:100%;object-fit:cover;"
                                    >

                                <?php else: ?>

                                    <div class="bg-light rounded d-flex justify-content-center align-items-center"
                                         style="height:110px;">
                                        Foto tidak tersedia
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="col-md-9">

                                <h5 class="fw-bold">
                                    <?= html_escape($m->nama_menu); ?>
                                </h5>

                                <p class="text-muted mb-2">
                                    Rp <?= number_format($m->harga, 0, ',', '.'); ?>
                                </p>

                                <div class="d-flex flex-wrap gap-2 align-items-center">

                                    <!-- FORM UPDATE -->
                                    <?= form_open('keranjang/update', [
                                        'class' => 'd-flex gap-2'
                                    ]); ?>

                                        <input type="hidden"
                                               name="menu_id"
                                               value="<?= (int) $m->id; ?>">

                                        <input type="number"
                                               name="jumlah"
                                               value="<?= (int) $m->jumlah; ?>"
                                               min="1"
                                               max="<?= (int) $m->stok; ?>"
                                               class="form-control"
                                               style="width:85px;"
                                               required>

                                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                                            Ubah
                                        </button>

                                    <?= form_close(); ?>

                                    <!-- FORM HAPUS -->
                                    <?= form_open(
                                        'keranjang/hapus/' . (int) $m->id,
                                        [
                                            'onsubmit' => "return confirm('Hapus menu ini dari keranjang?');"
                                        ]
                                    ); ?>

                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>

                                    <?= form_close(); ?>

                                </div>

                                <div class="fw-bold mt-2">
                                    Subtotal: Rp <?= number_format($m->subtotal, 0, ',', '.'); ?>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="col-lg-4">

                <div class="total-box">

                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Belanja</span>

                        <strong>
                            Rp <?= number_format($total, 0, ',', '.'); ?>
                        </strong>
                    </div>

                    <a href="<?= site_url('checkout'); ?>"
                       class="btn btn-coffee w-100">
                        Lanjutkan Checkout
                    </a>

                    <a href="<?= site_url('katalog'); ?>"
                       class="btn btn-outline-secondary w-100 mt-2">
                        Tambah Menu
                    </a>

                </div>

            </div>

        </div>

    <?php else: ?>

        <div class="alert alert-info text-center p-5">
            <h4>Keranjang masih kosong</h4>

            <p>Silakan pilih menu favoritmu terlebih dahulu.</p>

            <a href="<?= site_url('katalog'); ?>" class="btn btn-coffee">
                Lihat Menu
            </a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
