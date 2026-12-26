
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= html_escape($judul); ?></title>

    <!-- ADMINLTE -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.css'); ?>">

    <!-- CSS KATALOG -->
    <link rel="stylesheet" href="<?= base_url('assets/css/katalog.css?v=4'); ?>">
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar-coffee">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="<?= site_url('katalog'); ?>" class="brand">
            <img src="<?= base_url('assets/uploads/Imadji-Coffee.png'); ?>"
                alt="Logo Imadji Coffee"
                class="logo-imadji">
            <span>Imadji Coffee</span>
        </a>

        <div class="d-flex align-items-center gap-2">

            <a href="<?= site_url('keranjang'); ?>" class="btn btn-light">
                🛒 Keranjang
            </a>
            <div class="login-dropdown">
                <button
                    type="button"
                    class="btn btn-login"
                    id="loginButton"
                    aria-expanded="false">

                    👤 Login Staff

                </button>
                <div class="login-menu" id="loginMenu">
                    <div class="login-menu-title">
                        LOGIN BERDASARKAN ROLE
                    </div>

                    <a href="<?= site_url('auth'); ?>">👨‍💼 Admin</a>
                    <a href="<?= site_url('auth'); ?>">💰 Kasir</a>
                    <a href="<?= site_url('auth'); ?>">📊 Owner</a>
                </div>
            </div>
        </div>
    </div>
</nav>


<!-- ================= SLIDER ================= -->
<section class="coffee-slider" id="coffeeSlider">

    <div class="coffee-slide active">

        <img
            src="<?= base_url('assets/uploads/slide1.jpg'); ?>"
            alt="Kopi Imadji Coffee">

        <div class="slide-caption">
            <h2>Welcome to Imadji Coffee</h2>
            <p>Nikmati kopi terbaik dengan cita rasa istimewa.</p>
        </div>

    </div>

    <div class="coffee-slide">

        <img
            src="<?= base_url('assets/uploads/slide2.jpg'); ?>"
            alt="Menu Imadji Coffee">

        <div class="slide-caption">
            <h2>Fresh Coffee & Delicious Food</h2>
            <p>Temukan menu favoritmu di Imadji Coffee.</p>
        </div>

    </div>

    <div class="coffee-slide">

        <img
            src="<?= base_url('assets/uploads/slide3.jpg'); ?>"
            alt="Suasana Imadji Coffee">

        <div class="slide-caption">
            <h2>Your Favorite Coffee Place</h2>
            <p>Tempat terbaik untuk menikmati waktu santai.</p>
        </div>

    </div>

    <button
        type="button"
        class="slider-control slider-prev"
        id="sliderPrev"
        aria-label="Gambar sebelumnya">
        &#10094;
    </button>

    <button
        type="button"
        class="slider-control slider-next"
        id="sliderNext"
        aria-label="Gambar berikutnya">
        &#10095;
    </button>

    <div class="slider-dots">

        <button type="button" class="slider-dot active" data-slide="0"></button>
        <button type="button" class="slider-dot" data-slide="1"></button>
        <button type="button" class="slider-dot" data-slide="2"></button>

    </div>

</section>


<!-- ================= HERO ================= -->
<section class="hero">

    <h1>Selamat Datang di Imadji Coffee</h1>

    <p>
        Nikmati berbagai pilihan kopi dan makanan favoritmu.
    </p>

</section>


<!-- ================= KATALOG ================= -->
<div class="container py-5">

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


    <!-- JUDUL -->
    <div class="text-center mb-4">

        <h2 class="section-title">Daftar Menu</h2>

        <p class="section-description">
            Pilih menu favoritmu dari Imadji Coffee.
        </p>

    </div>


<!-- FILTER KATEGORI OTOMATIS -->
    <?php
    $kategori_list = array();

    if (!empty($menu)) {
        foreach ($menu as $item) {
            $nama_kategori = trim((string) ($item->nama_kategori ?? ''));

            if ($nama_kategori !== '') {
                $key = strtolower($nama_kategori);
                $kategori_list[$key] = $nama_kategori;
            }
        }
    }
    ?>

    <div class="category-filter mb-4">

        <button
            type="button"
            class="category-btn active"
            data-filter="all">
            Semua Menu
        </button>

        <?php foreach ($kategori_list as $key => $nama_kategori): ?>

            <button
                type="button"
                class="category-btn"
                data-filter="<?= html_escape($key); ?>">

                <?= html_escape($nama_kategori); ?>

            </button>

        <?php endforeach; ?>

    </div>


    <!-- DAFTAR MENU -->
    <div class="row g-4" id="menuContainer">

        <?php if (!empty($menu)): ?>

            <?php foreach ($menu as $m): ?>

                <div class="col-12 col-sm-6 col-lg-4 menu-item">

                    <div
                        class="menu-card"
                        data-category="<?= html_escape(strtolower(trim($m->nama_kategori ?? ''))); ?>">

                        <!-- FOTO MENU -->
                        <div class="menu-image-wrapper">

                            <?php if (!empty($m->foto)): ?>

                                <img
                                    src="<?= base_url('assets/uploads/'.rawurlencode($m->foto)); ?>"
                                    class="menu-image"
                                    alt="<?= html_escape($m->nama_menu); ?>">

                            <?php else: ?>

                                <div class="menu-image d-flex align-items-center justify-content-center">

                                    <span class="stock-text">
                                        Foto belum tersedia
                                    </span>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- INFORMASI MENU -->
                        <div class="menu-content">

                            <span class="category-label">
                                <?= html_escape($m->nama_kategori ?? 'Tanpa kategori'); ?>
                            </span>

                            <h3 class="menu-name mt-3">
                                <?= html_escape($m->nama_menu); ?>
                            </h3>

                            <p class="menu-description">
                                <?= html_escape($m->deskripsi ?? 'Menu Imadji Coffee'); ?>
                            </p>

                            <div class="menu-price mb-1">
                                Rp <?= number_format($m->harga, 0, ',', '.'); ?>
                            </div>

                            <small class="stock-text d-block mb-3">
                                Stok tersedia: <?= (int) $m->stok; ?>
                            </small>


                            <!-- FORM KERANJANG -->
                            <form
                                method="post"
                                action="<?= site_url('keranjang/tambah'); ?>">

                                <input
                                    type="hidden"
                                    name="<?= $this->security->get_csrf_token_name(); ?>"
                                    value="<?= $this->security->get_csrf_hash(); ?>">

                                <input
                                    type="hidden"
                                    name="menu_id"
                                    value="<?= (int) $m->id; ?>">

                                <label class="form-label">
                                    Jumlah pesanan
                                </label>

                                <input
                                    type="number"
                                    name="jumlah"
                                    class="form-control mb-3"
                                    value="1"
                                    min="1"
                                    max="<?= (int) $m->stok; ?>"
                                    required
                                    <?= (int) $m->stok <= 0 ? 'disabled' : ''; ?>>

                                <button
                                    type="submit"
                                    class="btn btn-coffee w-100"
                                    <?= (int) $m->stok <= 0 ? 'disabled' : ''; ?>>

                                    <?= (int) $m->stok <= 0
                                        ? 'Stok Habis'
                                        : '+ Tambah ke Keranjang'; ?>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada menu yang tersedia saat ini.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>


<!-- ================= FOOTER ================= -->
<footer>

    <p class="mb-0">
        &copy; <?= date('Y'); ?> Imadji Coffee. All Rights Reserved.
    </p>

</footer>


<!-- ================= JAVASCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* DROPDOWN LOGIN */
    const loginButton = document.getElementById('loginButton');
    const loginMenu = document.getElementById('loginMenu');

    if (loginButton && loginMenu) {

        loginButton.addEventListener('click', function (event) {

            event.stopPropagation();

            loginMenu.classList.toggle('show');

            loginButton.setAttribute(
                'aria-expanded',
                loginMenu.classList.contains('show') ? 'true' : 'false'
            );

        });

        document.addEventListener('click', function (event) {

            if (
                !loginMenu.contains(event.target) &&
                !loginButton.contains(event.target)
            ) {
                loginMenu.classList.remove('show');
                loginButton.setAttribute('aria-expanded', 'false');
            }

        });

    }


    /* FILTER KATEGORI */
    const categoryButtons = document.querySelectorAll('.category-btn');
    const menuItems = document.querySelectorAll('.menu-item');

    categoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const selectedCategory = this.dataset.filter;

            categoryButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            menuItems.forEach(function (item) {

                const card = item.querySelector('.menu-card');

                const menuCategory = card
                    ? card.dataset.category.trim().toLowerCase()
                    : '';

                if (
                    selectedCategory === 'all' ||
                    menuCategory === selectedCategory
                ) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }

            });

        });

    });


    /* SLIDER GAMBAR */
    const slider = document.getElementById('coffeeSlider');

    if (slider) {

        const slides = slider.querySelectorAll('.coffee-slide');
        const dots = slider.querySelectorAll('.slider-dot');

        const prevButton = document.getElementById('sliderPrev');
        const nextButton = document.getElementById('sliderNext');

        let currentSlide = 0;
        let sliderTimer;


        function showSlide(index) {

            slides[currentSlide].classList.remove('active');

            if (dots[currentSlide]) {
                dots[currentSlide].classList.remove('active');
            }

            currentSlide = (index + slides.length) % slides.length;

            slides[currentSlide].classList.add('active');

            if (dots[currentSlide]) {
                dots[currentSlide].classList.add('active');
            }

        }


        function nextSlide() {
            showSlide(currentSlide + 1);
        }


        function previousSlide() {
            showSlide(currentSlide - 1);
        }


        function startSlider() {

            clearInterval(sliderTimer);

            if (slides.length > 1) {
                sliderTimer = setInterval(nextSlide, 4000);
            }

        }


        if (nextButton) {
            nextButton.addEventListener('click', function () {
                nextSlide();
                startSlider();
            });
        }


        if (prevButton) {
            prevButton.addEventListener('click', function () {
                previousSlide();
                startSlider();
            });
        }


        dots.forEach(function (dot) {

            dot.addEventListener('click', function () {

                const index = parseInt(this.dataset.slide, 10);

                if (!Number.isNaN(index) && index < slides.length) {
                    showSlide(index);
                    startSlider();
                }

            });

        });


        if (slides.length > 0) {
            startSlider();
        }

    }

});
</script>

<script src="<?= base_url('assets/dist/js/adminlte.js'); ?>"></script>

</body>
</html>
