
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| DATA GRAFIK PENJUALAN
|--------------------------------------------------------------------------
*/

$grafik_penjualan = [];

if (!empty($transaksi)) {
    foreach ($transaksi as $row) {
        if (!empty($row->created_at)) {
            $tanggal = date('Y-m-d', strtotime($row->created_at));

            if (!isset($grafik_penjualan[$tanggal])) {
                $grafik_penjualan[$tanggal] = 0;
            }

            $grafik_penjualan[$tanggal] += (float) $row->total;
        }
    }
}

ksort($grafik_penjualan);

$grafik_labels = array_map(function ($tanggal) {
    return date('d-m-Y', strtotime($tanggal));
}, array_keys($grafik_penjualan));

$grafik_values = array_values($grafik_penjualan);
?>

<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<style>
    /* KHUSUS CETAK LAPORAN */
    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        body {
            background: #ffffff !important;
            color: #000000 !important;
        }

        .no-print,
        .app-sidebar,
        .app-header,
        .app-footer {
            display: none !important;
        }

        .app-wrapper {
            display: block !important;
        }

        .app-main {
            margin: 0 !important;
            width: 100% !important;
            padding: 0 !important;
        }

        .app-content,
        .app-content .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
        }

        .card {
            border: 1px solid #cccccc !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .table {
            width: 100% !important;
        }

        .table thead th {
            background: #76563f !important;
            color: #ffffff !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .table tbody td {
            color: #000000 !important;
        }

        canvas {
            max-width: 100% !important;
        }
    }
</style>

<main class="app-main">

    <div class="app-content">
        <div class="container-fluid py-4">

            <!-- JUDUL HALAMAN -->
            <div class="page-heading-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h3>Laporan Penjualan</h3>
                        <p>Laporan transaksi penjualan Imadji Coffee.</p>
                    </div>

                    <button type="button"
                            onclick="window.print()"
                            class="btn btn-primary no-print">
                        <i class="fa-solid fa-print me-1"></i>
                        Cetak Laporan
                    </button>

                </div>

            </div>

            <!-- FILTER PERIODE -->
            <div class="card mb-4 no-print">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Filter Periode Laporan
                    </h5>
                </div>

                <div class="card-body">

                    <form method="get" action="<?= site_url('owner/laporan'); ?>">

                        <div class="row align-items-end g-3">

                            <div class="col-lg-4 col-md-6">
                                <label for="tanggal_awal" class="form-label">
                                    Tanggal Awal
                                </label>

                                <input
                                    type="date"
                                    id="tanggal_awal"
                                    name="tanggal_awal"
                                    class="form-control"
                                    value="<?= html_escape($tanggal_awal); ?>"
                                    max="<?= html_escape($tanggal_akhir); ?>"
                                    required
                                >
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <label for="tanggal_akhir" class="form-label">
                                    Tanggal Akhir
                                </label>

                                <input
                                    type="date"
                                    id="tanggal_akhir"
                                    name="tanggal_akhir"
                                    class="form-control"
                                    value="<?= html_escape($tanggal_akhir); ?>"
                                    min="<?= html_escape($tanggal_awal); ?>"
                                    required
                                >
                            </div>

                            <div class="col-lg-4 col-md-12">
                                <div class="d-flex flex-wrap gap-2">

                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-filter me-1"></i>
                                        Tampilkan
                                    </button>

                                    <a href="<?= site_url('owner/laporan'); ?>"
                                       class="btn btn-secondary">
                                        <i class="fa-solid fa-rotate-left me-1"></i>
                                        Reset
                                    </a>

                                </div>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

            <!-- RINGKASAN LAPORAN -->
            <div class="row g-3 mb-4">

                <div class="col-lg-6 col-md-6 col-12">

                    <div class="small-box text-bg-success h-100 mb-0">

                        <div class="inner">

                            <h4>
                                Rp <?= number_format(
                                    (float) $total_pendapatan,
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </h4>

                            <p>Total Pendapatan</p>

                        </div>

                        <div class="icon">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>

                    </div>

                </div>

                <div class="col-lg-6 col-md-6 col-12">

                    <div class="small-box text-bg-primary h-100 mb-0">

                        <div class="inner">

                            <h3>
                                <?= number_format((int) $jumlah_transaksi); ?>
                            </h3>

                            <p>Jumlah Transaksi Berhasil</p>

                        </div>

                        <div class="icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                    </div>

                </div>

            </div>

            <!-- GRAFIK PENJUALAN -->
            <div class="card mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Grafik Pendapatan Harian
                    </h5>
                </div>

                <div class="card-body">

                    <?php if (!empty($grafik_labels)): ?>

                        <div style="position: relative; height: 350px; width: 100%;">
                            <canvas id="grafikPenjualan"></canvas>
                        </div>

                    <?php else: ?>

                        <p class="text-center text-muted mb-0 py-4">
                            Belum ada data penjualan untuk ditampilkan.
                        </p>

                    <?php endif; ?>

                </div>
            </div>

            <!-- DATA PENJUALAN -->
            <div class="card mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Data Penjualan
                    </h5>
                </div>

                <div class="card-body">

                    <!-- IDENTITAS LAPORAN -->
                    <div class="mb-4 p-3 rounded"
                         style="background: #faf7f2; border: 1px solid #e2d5c7;">

                        <h5 class="fw-bold mb-2">
                            IMADJI COFFEE
                        </h5>

                        <p class="mb-2">
                            <strong>Laporan Penjualan</strong>
                        </p>

                        <p class="mb-0">
                            <strong>Periode:</strong>
                            <?= date('d-m-Y', strtotime($tanggal_awal)); ?>
                            sampai
                            <?= date('d-m-Y', strtotime($tanggal_akhir)); ?>
                        </p>

                    </div>

                    <!-- TABEL PENJUALAN -->
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th style="width: 60px;">No.</th>
                                    <th>Kode Pesanan</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status Pembayaran</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($transaksi)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($transaksi as $row): ?>

                                        <tr>

                                            <td class="text-center">
                                                <?= $no++; ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->kode_pesanan); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($row->nama_pelanggan ?: '-'); ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($row->created_at)): ?>
                                                    <?= date(
                                                        'd-m-Y H:i',
                                                        strtotime($row->created_at)
                                                    ); ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format(
                                                    (float) $row->total,
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= html_escape(
                                                    ucwords(
                                                        str_replace(
                                                            '_',
                                                            ' ',
                                                            $row->status_pembayaran
                                                        )
                                                    )
                                                ); ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            Tidak ada transaksi berhasil pada periode ini.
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

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const grafikLabels = <?= json_encode($grafik_labels); ?>;
const grafikValues = <?= json_encode($grafik_values); ?>;

const canvasGrafik = document.getElementById('grafikPenjualan');

if (canvasGrafik && grafikLabels.length > 0) {

    new Chart(canvasGrafik, {
        type: 'line',

        data: {
            labels: grafikLabels,

            datasets: [{
                label: 'Pendapatan',

                data: grafikValues,

                borderColor: '#9b704d',
                backgroundColor: 'rgba(198, 154, 107, 0.2)',

                borderWidth: 3,
                fill: true,
                tension: 0.35,

                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Pendapatan: Rp ' +
                                context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
}
</script>
