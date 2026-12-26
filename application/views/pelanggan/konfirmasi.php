
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Konfirmasi Pesanan | Imadji Coffee</title>

    <link rel="stylesheet"
          href="<?= base_url('assets/dist/css/adminlte.css'); ?>">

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

        .confirm-card {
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
    <div class="container">
        <a href="<?= site_url('katalog'); ?>" class="brand">
            ☕ Imadji Coffee
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="confirm-card">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Pesanan Berhasil Dibuat!</h2>
            <p class="text-muted">
                Silakan periksa kembali rincian pesananmu.
            </p>
        </div>

        <hr>

        <p>
            <strong>Kode Pesanan:</strong><br>
            <?= html_escape($pesanan->kode_pesanan); ?>
        </p>

        <p>
            <strong>Nama Pelanggan:</strong><br>
            <?= html_escape($pelanggan->nama_pelanggan ?? '-'); ?>
        </p>

        <p>
            <strong>Nomor Telepon:</strong><br>
            <?= html_escape($pelanggan->no_telepon ?? '-'); ?>
        </p>

        <hr>

        <h5 class="fw-bold mb-3">Detail Pesanan</h5>

        <?php foreach ($detail as $item): ?>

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

        <div class="d-flex justify-content-between mb-3">
            <strong>Total Pembayaran</strong>

            <strong class="text-success">
                Rp <?= number_format($pesanan->total, 0, ',', '.'); ?>
            </strong>
        </div>

        <div class="alert alert-warning">
            Status pembayaran:
            <strong>
                <?= html_escape(ucfirst($pesanan->status_pembayaran)); ?>
            </strong>
        </div>

        <?php if (
            $pembayaran &&
            $pembayaran->status_pembayaran === 'pending'
        ): ?>

            <?php if (!empty($pembayaran->snap_token)): ?>

                <button type="button"
                        id="bayar-sekarang"
                        class="btn btn-coffee w-100">
                    Lanjutkan Pembayaran
                </button>

            <?php else: ?>

                <a href="<?= site_url('checkout/bayar/' . rawurlencode($pesanan->kode_pesanan)); ?>"
                   class="btn btn-coffee w-100">
                    Buat Pembayaran Midtrans
                </a>

            <?php endif; ?>

        <?php else: ?>

            <button type="button" class="btn btn-secondary w-100" disabled>
                Pesanan tidak menunggu pembayaran
            </button>

        <?php endif; ?>

        <a href="<?= site_url('katalog'); ?>"
           class="btn btn-outline-secondary w-100 mt-2">
            Kembali ke Katalog
        </a>

    </div>

</div>

<?php if (
    $pembayaran &&
    $pembayaran->status_pembayaran === 'pending' &&
    !empty($pembayaran->snap_token)
): ?>

    <script
        src="<?= $midtrans_is_production
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js'; ?>"
        data-client-key="<?= html_escape($midtrans_client_key); ?>">
    </script>

    <script>
        document.getElementById('bayar-sekarang')
            .addEventListener('click', function () {

                window.snap.pay(
                    <?= json_encode($pembayaran->snap_token); ?>,
                    {
                        onSuccess: function(result) {
                            alert('Pembayaran berhasil diproses.');
                            location.reload();
                        },

                        onPending: function(result) {
                            alert('Pembayaran masih menunggu.');
                            location.reload();
                        },

                        onError: function(result) {
                            alert('Pembayaran gagal. Silakan coba kembali.');
                        },

                        onClose: function() {
                            console.log('Popup pembayaran ditutup.');
                        }
                    }
                );

            });
    </script>

<?php endif; ?>

</body>
</html>
