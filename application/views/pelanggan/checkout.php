
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout | Imadji Coffee</title>

    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.css'); ?>">

    <style>
        body {
            background: #f8f5f0;
            font-family: Arial, sans-serif;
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

        .checkout-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .btn-coffee {
            background: #5b3825;
            color: white;
            border: none;
        }

        .btn-coffee:hover {
            background: #3b2418;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar-coffee">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="<?= site_url('katalog'); ?>" class="brand">
            ☕ Imadji Coffee
        </a>

        <a href="<?= site_url('keranjang'); ?>" class="btn btn-light btn-sm">
            Kembali ke Keranjang
        </a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold mb-4">Checkout Pesanan</h2>

    <div class="row">

        <div class="col-lg-7 mb-4">

            <div class="checkout-card">

                <h5 class="fw-bold mb-4">Informasi Pelanggan</h5>

                <form method="post" action="<?= site_url('checkout/proses'); ?>">

                <input type="hidden"
                    name="<?= $this->security->get_csrf_token_name(); ?>"
                    value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>

                        <input type="text"
                               name="nama_pelanggan"
                               class="form-control"
                               placeholder="Masukkan nama lengkap"
                               maxlength="100"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>

                        <input type="tel"
                               name="no_telepon"
                               class="form-control"
                               placeholder="Contoh: 081234567890"
                               maxlength="20"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Masukkan alamat email"
                               maxlength="100"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Pesanan (Opsional)</label>

                        <textarea name="catatan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Contoh: Tidak menggunakan gula"></textarea>
                    </div>

                    <button type="submit" class="btn btn-coffee w-100">
                        Lanjutkan ke Pembayaran
                    </button>

                </form>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="checkout-card">

                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

                <?php foreach ($items as $item): ?>

                    <div class="d-flex justify-content-between mb-3">

                        <div>
                            <strong>
                                <?= html_escape($item->nama_menu); ?>
                            </strong>

                            <br>

                            <small class="text-muted">
                                <?= (int) $item->jumlah; ?> x
                                Rp <?= number_format($item->harga, 0, ',', '.'); ?>
                            </small>
                        </div>

                        <strong>
                            Rp <?= number_format($item->subtotal, 0, ',', '.'); ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Total Pembayaran</strong>

                    <strong class="text-success">
                        Rp <?= number_format($total, 0, ',', '.'); ?>
                    </strong>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
