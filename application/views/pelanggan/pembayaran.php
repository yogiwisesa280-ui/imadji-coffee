
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran | Imadji Coffee</title>

    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/imadji-background.css'); ?>">
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h4 class="mb-0">Pembayaran Pesanan</h4>
                </div>

                <div class="card-body text-center">

                    <h5>Imadji Coffee</h5>

                    <p class="text-muted">
                        Kode Pesanan:
                        <strong><?= html_escape($pesanan->kode_pesanan); ?></strong>
                    </p>

                    <hr>

                    <h6>Total Pembayaran</h6>

                    <h3 class="text-success">
                        Rp <?= number_format($pesanan->total, 0, ',', '.'); ?>
                    </h3>

                    <hr>

                    <p>
                        Klik tombol di bawah untuk melanjutkan pembayaran
                        melalui Midtrans.
                    </p>

                    <button type="button" id="pay-button"
                        class="btn btn-primary btn-lg btn-block">
                        Bayar Sekarang
                    </button>

                    <a href="<?= site_url('checkout/konfirmasi/' . rawurlencode($pesanan->kode_pesanan)); ?>"
                       class="btn btn-secondary btn-block mt-2">
                        Kembali
                    </a>

                    <div id="payment-message"
                         class="alert alert-danger mt-3"
                         style="display:none;">
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="<?= html_escape($client_key); ?>">
</script>

<script>
document.getElementById('pay-button').addEventListener('click', function () {

    const button = this;
    const message = document.getElementById('payment-message');

    button.disabled = true;
    button.innerText = 'Memproses...';
    message.style.display = 'none';

    snap.pay('<?= html_escape($snap_token); ?>', {

        onSuccess: function () {
            window.location.href =
                '<?= site_url('checkout/konfirmasi/' . rawurlencode($pesanan->kode_pesanan)); ?>';
        },

        onPending: function () {
            window.location.href =
                '<?= site_url('checkout/konfirmasi/' . rawurlencode($pesanan->kode_pesanan)); ?>';
        },

        onError: function () {
            message.innerText = 'Pembayaran gagal diproses. Silakan coba kembali.';
            message.style.display = 'block';

            button.disabled = false;
            button.innerText = 'Bayar Sekarang';
        },

        onClose: function () {
            button.disabled = false;
            button.innerText = 'Bayar Sekarang';
        }

    });
});
</script>

</body>
</html>
