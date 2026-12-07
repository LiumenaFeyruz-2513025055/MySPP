<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['Role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

$q_lunas = mysqli_query($koneksi, "SELECT p.*, u.kelas FROM pembayaran p LEFT JOIN user u ON p.nis_siswa = u.username WHERE p.status_verif='Terverifikasi' ORDER BY p.id_pembayaran DESC");
$total_kas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(nominal_bayar),0) AS tot FROM pembayaran WHERE status_verif='Terverifikasi'"))['tot'];
$total_piutang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(nominal),0) AS tot FROM tagihan_spp WHERE status_bayar!='Lunas'"))['tot'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan SPP - Admin TU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <aside class="sidebar p-3 d-none d-md-flex flex-column justify-content-between no-print" style="width: 260px;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-4 px-2">
                <div class="p-2 rounded-3" style="background-color: var(--kuning-aksen); color: var(--ungu-tua);">
                    <i class="bi bi-shield-check fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-white lh-1">ADMIN TU SPP</div>
                    <small class="text-white-50" style="font-size: 11px;">Panel Tata Usaha</small>
                </div>
            </div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link" href="admin_verif.php"><i class="bi bi-check2-square me-2"></i>Verifikasi Bayar</a>
                <a class="nav-link" href="admin_siswa.php"><i class="bi bi-people me-2"></i>Data Siswa & Tagihan</a>
                <a class="nav-link active" href="admin_laporan.php"><i class="bi bi-journal-text me-2"></i>Laporan Keuangan</a>
            </nav>
        </div>
        <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </aside>

    <main class="flex-grow-1 p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4 no-print">
            <div>
                <h5 class="fw-bold mb-0">Rekap Kasir & Laporan Penerimaan SPP</h5>
                <small class="text-muted">Data real-time transaksi yang telah terverifikasi sah</small>
            </div>
            <button onclick="window.print()" class="btn btn-ungu btn-sm rounded-pill px-4">
                <i class="bi bi-printer me-1"></i>Cetak Laporan PDF
            </button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card border-0 rounded-4 shadow-sm p-4 text-white" style="background-color: var(--ungu-tua);">
                    <small class="text-white-50 fw-semibold">TOTAL PENERIMAAN SPP TERVERIFIKASI</small>
                    <h2 class="fw-bold text-warning mb-0 mt-1">Rp <?= number_format($total_kas, 0, ',', '.') ?></h2>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <small class="text-muted fw-semibold">SISA TAGIHAN SISWA BELUM LUNAS</small>
                    <h2 class="fw-bold text-dark mb-0 mt-1">Rp <?= number_format($total_piutang, 0, ',', '.') ?></h2>
                </div>
            </div>
        </div>

        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Buku Besar Penerimaan SPP</h6>
                <div class="table-responsive">
                    <table class="table align-middle table-bordered">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Tanggal Transfer</th>
                                <th>NIS & Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Periode</th>
                                <th>Metode</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_lunas) === 0): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi terverifikasi.</td></tr>
                            <?php else: ?>
                                <?php while ($l = mysqli_fetch_assoc($q_lunas)): ?>
                                <tr>
                                    <td class="fw-bold text-ungu small"><?= htmlspecialchars($l['kode_trx']) ?></td>
                                    <td class="small"><?= date('d/m/Y', strtotime($l['tgl_transfer'])) ?></td>
                                    <td><?= htmlspecialchars($l['nama_siswa']) ?> <small class="text-muted">(<?= htmlspecialchars($l['nis_siswa']) ?>)</small></td>
                                    <td class="small"><?= htmlspecialchars($l['kelas'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($l['bulan_bayar']) ?></td>
                                    <td class="small"><?= htmlspecialchars($l['metode_bayar']) ?></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format($l['nominal_bayar'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>