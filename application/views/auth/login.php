
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Imadji Coffee</title>

    <link rel="stylesheet"
          href="<?= base_url('assets/dist/css/adminlte.css'); ?>">

    <style>
        * {
            box-sizing: border-box;
        }

        body.login-page {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;

            background:
                linear-gradient(rgba(35, 19, 10, 0.48),
                                rgba(35, 19, 10, 0.48)),
                url("<?= base_url('assets/uploads/login-background.png'); ?>");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: rgba(255, 250, 243, 0.96);
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.35);
        }

        .login-header {
            padding: 30px 20px 15px;
            text-align: center;
            border-bottom: none;
        }

        .login-header h1 {
            color: #482817;
            font-family: Georgia, serif;
            font-size: 32px;
        }

        .login-header p {
            color: #8a6a52;
            font-size: 14px;
        }

        .login-card .card-body {
            padding: 25px 30px;
        }

        .login-box-msg {
            color: #67452f;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .form-control {
            height: 46px;
            border: 1px solid #ddc9b5;
            background: #fff;
        }

        .input-group-text {
            background: #f1e6d9;
            border: 1px solid #ddc9b5;
            color: #67452f;
        }

        .form-control:focus {
            border-color: #95613c;
            box-shadow: 0 0 0 0.15rem rgba(149, 97, 60, 0.15);
        }

        .btn-login {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 7px;
            background: #603719;
            color: white;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #422511;
            color: white;
        }

        .login-footer {
            padding: 15px;
            text-align: center;
            background: transparent;
            border-top: 1px solid #eadccd;
            color: #8a6a52;
        }

        @media (max-width: 480px) {
            .login-card .card-body {
                padding: 22px;
            }

            .login-header h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body class="login-page">

<div class="login-box">
    <div class="card login-card">

        <div class="card-header login-header">
            <h1 class="mb-1">
                <b>Imadji</b> Coffee
            </h1>
            <p class="mb-0">Sistem Pemesanan Kopi</p>
        </div>

        <div class="card-body">

            <p class="login-box-msg">
                Silakan login untuk melanjutkan
            </p>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('auth/proses_login'); ?>"
        method="POST">

        <input type="hidden"
            name="<?= $this->security->get_csrf_token_name(); ?>"
            value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="input-group">
                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Username"
                           autocomplete="username"
                           required>

                    <div class="input-group-text">
                        <span>👤</span>
                    </div>
                </div>

                <div class="input-group">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           autocomplete="current-password"
                           required>

                    <div class="input-group-text">
                        <span>🔒</span>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-login">
                        Login
                    </button>
                </div>

            </form>

        </div>

        <div class="card-footer login-footer">
            <small>
                &copy; <?= date('Y'); ?> Imadji Coffee
            </small>
        </div>

    </div>
</div>

<script src="<?= base_url('assets/dist/js/adminlte.js'); ?>"></script>

</body>
</html>
