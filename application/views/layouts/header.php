
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= html_escape($judul ?? 'Imadji Coffee'); ?> | Imadji Coffee</title>

    <!-- FONT AWESOME -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <!-- ADMINLTE -->
    <link
        rel="stylesheet"
        href="<?= base_url('assets/dist/css/adminlte.css'); ?>"
    >

    <!-- BACKGROUND IMADJI COFFEE -->
    <link
        rel="stylesheet"
        href="<?= base_url('assets/css/imadji-background.css'); ?>"
    >
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <span class="navbar-brand fw-bold">
                <i class="fa-solid fa-mug-hot"></i>
                Imadji Coffee
            </span>

            <div class="ms-auto d-flex align-items-center gap-3">

                <span>
                    <i class="fa-solid fa-user"></i>
                    <?= html_escape(
                        $nama ??
                        $this->session->userdata('nama_lengkap') ??
                        ''
                    ); ?>
                </span>

                <a
                    href="<?= site_url('auth/logout'); ?>"
                    class="btn btn-danger btn-sm"
                >
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>

            </div>

        </div>

    </nav>
