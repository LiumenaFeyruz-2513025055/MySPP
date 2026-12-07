<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['user']['Role'] === 'Admin') {
    header("Location: admin_verif.php");
    exit;
}

$user = $_SESSION['user'];
$nis  = $user['username'];

// Hitung ringkasan tagihan siswa dari database
$q_tagihan = mysqli_query($koneksi, "SELECT * FROM tagihan_spp WHERE nis_siswa='$nis' ORDER BY id_tagihan ASC");
$total_belum_lunas = 0;
$jumlah_bulan_tunggakan = 0;
$jumlah_lunas = 0;
$data_tagihan = [];

while ($row = mysqli_fetch_assoc($q_tagihan)) {
    $data_tagihan[] = $row;
    if ($row['status_bayar'] === 'Belum Lunas' || $row['status_bayar'] === 'Ditolak') {
        $total_belum_lunas += $row['nominal'];
        $jumlah_bulan_tunggakan++;
    } elseif ($row['status_bayar'] === 'Lunas') {
        $jumlah_lunas++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tagihan SPP - Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="sidebar p-3 d-none d-md-flex flex-column justify-content-between" style="width: 260px;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-4 px-2">
                <div class="p-2 rounded-3" style="background-color: var(--kuning-aksen); color: var(--ungu-tua);">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-white lh-1">PORTAL SPP</div>
                    <small class="text-white-50" style="font-size: 11px;">Sekolah Terpadu</small>
                </div>
            </div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link active" href="index.php"><i class="bi bi-receipt-cutoff me-2"></i>Tagihan SPP</a>
                <a class="nav-link" href="riwayat.php"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</a>
            </nav>
        </div>
        <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
            <small class="text-white-50 d-block">NIS Siswa</small>
            <strong class="text-white"><?= htmlspecialchars($nis) ?></strong>
            <small class="text-warning d-block mt-1"><?= htmlspecialchars($user['kelas'] ?? 'XII IPA 1') ?></small>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 p-3 p-md-4 bg-light">
        <div class="d-flex flex-wrap justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
            <div>
                <h5 class="fw-bold mb-0">Portal Tagihan SPP</h5>
                <small class="text-muted">Tahun Ajaran 2026/2027 &bull; Wali: <?= htmlspecialchars($user['nama_wali'] ?? '-') ?></small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="riwayat.php" class="btn btn-outline-secondary btn-sm d-md-none"><i class="bi bi-clock-history"></i> Riwayat</a>
                <span class="badge bg-ungu-lembut text-ungu px-3 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['nama']) ?>
                </span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>

        <!-- Ringkasan Kartu -->
        <div class="row g-3 mb-4">
            <div class="col-md-7">
                <div class="card border-0 rounded-4 shadow-sm text-white h-100" style="background: linear-gradient(135deg, var(--ungu-tua), #6b3564);">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge text-dark fw-bold mb-2" style="background-color: var(--kuning-aksen);">TOTAL TAGIHAN AKTIF</span>
                            <h2 class="fw-bold mb-1">Rp <?= number_format($total_belum_lunas, 0, ',', '.') ?></h2>
                            <p class="text-white-50 small mb-0"><?= $jumlah_bulan_tunggakan ?> bulan menunggu pembayaran &bull; <?= $jumlah_lunas ?> bulan sudah lunas</p>
                        </div>
                        <div class="mt-3 pt-3 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center">
                            <small class="text-white-50">VA Mandiri: <strong class="text-white">88012<?= htmlspecialchars($nis) ?></strong></small>
                            <button onclick="navigator.clipboard.writeText('88012<?= $nis ?>'); alert('Nomor VA berhasil disalin!');" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold">
                                <i class="bi bi-copy me-1"></i>Salin VA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card border-0 rounded-4 shadow-sm h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold text-ungu mb-2"><i class="bi bi-info-circle-fill me-1"></i>Alur Pembayaran Digital</h6>
                            <ol class="small text-muted ps-3 mb-0">
                                <li>Pilih bulan tagihan yang berstatus <strong>Belum Lunas</strong>.</li>
                                <li>Transfer sesuai nominal & unggah foto bukti transfer.</li>
                                <li>Tunggu verifikasi Staf TU untuk mengunduh <strong>Kwitansi Resmi</strong>.</li>
                            </ol>
                        </div>
                        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm rounded-pill mt-3">
                            <i class="bi bi-printer me-1"></i>Cetak Ringkasan Tagihan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Tagihan dari Database -->
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Daftar Tagihan SPP Anda</h6>
                <span class="badge bg-light text-dark border"><?= count($data_tagihan) ?> Periode</span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Bulan Tagihan</th>
                                <th>Jatuh Tempo</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data_tagihan)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data tagihan untuk NIS ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($data_tagihan as $t): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($t['bulan']) ?></td>
                                    <td class="small text-muted"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                                    <td class="fw-semibold">Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if ($t['status_bayar'] === 'Lunas'): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Lunas</span>
                                        <?php elseif ($t['status_bayar'] === 'Menunggu Verifikasi'): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Menunggu Verifikasi</span>
                                        <?php elseif ($t['status_bayar'] === 'Ditolak'): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Ditolak (Unggah Ulang)</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Belum Lunas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($t['status_bayar'] === 'Lunas'): ?>
                                            <a href="kwitansi.php?id_tagihan=<?= $t['id_tagihan'] ?>" class="btn btn-sm btn-ungu rounded-pill px-3">
                                                <i class="bi bi-file-earmark-check me-1"></i>Kwitansi
                                            </a>
                                        <?php elseif ($t['status_bayar'] === 'Menunggu Verifikasi'): ?>
                                            <a href="riwayat.php" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3">
                                                <i class="bi bi-hourglass-split me-1"></i>Diproses TU
                                            </a>
                                        <?php else: ?>
                                            <a href="bayar.php?id_tagihan=<?= $t['id_tagihan'] ?>" class="btn btn-sm btn-kuning rounded-pill px-3 fw-bold">
                                                Bayar Sekarang &rarr;
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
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