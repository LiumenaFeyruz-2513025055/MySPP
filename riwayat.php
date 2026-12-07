<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$nis  = $user['username'];
$q_riwayat = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE nis_siswa='$nis' ORDER BY id_pembayaran DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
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
                <a class="nav-link" href="index.php"><i class="bi bi-receipt-cutoff me-2"></i>Tagihan SPP</a>
                <a class="nav-link active" href="riwayat.php"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</a>
            </nav>
        </div>
        <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </aside>

    <main class="flex-grow-1 p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
            <div>
                <h5 class="fw-bold mb-0">Riwayat & Status Verifikasi Pembayaran</h5>
                <small class="text-muted">Pantau status bukti transfer yang dikirim ke Tata Usaha</small>
            </div>
            <a href="index.php" class="btn btn-kuning btn-sm rounded-pill px-3 fw-bold">&larr; Kembali ke Tagihan</a>
        </div>

        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Kode TRX</th>
                                <th>Periode</th>
                                <th>Tanggal Transfer</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status Verifikasi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_riwayat) === 0): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat unggah pembayaran.</td></tr>
                            <?php else: ?>
                                <?php while ($r = mysqli_fetch_assoc($q_riwayat)): ?>
                                <tr>
                                    <td class="fw-bold text-ungu"><?= htmlspecialchars($r['kode_trx']) ?></td>
                                    <td><?= htmlspecialchars($r['bulan_bayar']) ?></td>
                                    <td class="small"><?= date('d M Y', strtotime($r['tgl_transfer'])) ?></td>
                                    <td class="small"><?= htmlspecialchars($r['metode_bayar']) ?></td>
                                    <td class="fw-semibold">Rp <?= number_format($r['nominal_bayar'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if ($r['status_verif'] === 'Terverifikasi'): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Terverifikasi (Lunas)</span>
                                        <?php elseif ($r['status_verif'] === 'Ditolak'): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Menunggu Verifikasi</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($r['status_verif'] === 'Terverifikasi'): ?>
                                            <a href="kwitansi.php?id_tagihan=<?= $r['id_tagihan'] ?>" class="btn btn-sm btn-ungu rounded-pill px-3">
                                                <i class="bi bi-printer me-1"></i>Kwitansi
                                            </a>
                                        <?php else: ?>
                                            <a href="konfirmasi.php?id_pembayaran=<?= $r['id_pembayaran'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                Detail
                                            </a>
                                        <?php endif; ?>
                                    </td>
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