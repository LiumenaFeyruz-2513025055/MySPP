<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['Role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

$admin = $_SESSION['user'];

// Aksi 1: Verifikasi Pembayaran (UPDATE)
if (isset($_GET['verif'])) {
    $id_p = intval($_GET['verif']);
    $q_p = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembayaran='$id_p'");
    if ($trx = mysqli_fetch_assoc($q_p)) {
        $id_tagihan = $trx['id_tagihan'];
        $no_kwt = "KWT-" . date("Ym") . "-" . str_pad($id_p, 3, "0", STR_PAD_LEFT);

        mysqli_query($koneksi, "UPDATE pembayaran SET status_verif='Terverifikasi' WHERE id_pembayaran='$id_p'");
        mysqli_query($koneksi, "UPDATE tagihan_spp SET status_bayar='Lunas', no_kwitansi='$no_kwt', tgl_lunas=NOW() WHERE id_tagihan='$id_tagihan'");
        echo "<script>alert('Pembayaran berhasil diverifikasi! Kwitansi $no_kwt telah diterbitkan.'); location.href='admin_verif.php';</script>";
        exit;
    }
}

// Aksi 2: Tolak Pembayaran (UPDATE)
if (isset($_GET['tolak'])) {
    $id_p = intval($_GET['tolak']);
    $q_p = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembayaran='$id_p'");
    if ($trx = mysqli_fetch_assoc($q_p)) {
        $id_tagihan = $trx['id_tagihan'];
        mysqli_query($koneksi, "UPDATE pembayaran SET status_verif='Ditolak' WHERE id_pembayaran='$id_p'");
        mysqli_query($koneksi, "UPDATE tagihan_spp SET status_bayar='Ditolak' WHERE id_tagihan='$id_tagihan'");
        echo "<script>alert('Pembayaran ditolak. Siswa dapat mengunggah ulang bukti transfer.'); location.href='admin_verif.php';</script>";
        exit;
    }
}

// Aksi 3: Hapus Data Transaksi (DELETE)
if (isset($_GET['hapus'])) {
    $id_p = intval($_GET['hapus']);
    $q_p = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembayaran='$id_p'");
    if ($trx = mysqli_fetch_assoc($q_p)) {
        // Hapus file fisik jika ada
        if (!empty($trx['bukti_file']) && file_exists("uploads/" . $trx['bukti_file'])) {
            unlink("uploads/" . $trx['bukti_file']);
        }
        // Kembalikan status tagihan ke Belum Lunas jika belum lunas
        if ($trx['status_verif'] !== 'Terverifikasi') {
            $id_tagihan = $trx['id_tagihan'];
            mysqli_query($koneksi, "UPDATE tagihan_spp SET status_bayar='Belum Lunas' WHERE id_tagihan='$id_tagihan'");
        }
        mysqli_query($koneksi, "DELETE FROM pembayaran WHERE id_pembayaran='$id_p'");
        echo "<script>alert('Data transaksi berhasil dihapus dari database.'); location.href='admin_verif.php';</script>";
        exit;
    }
}

// Hitung statistik antrean
$q_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pembayaran WHERE status_verif='Menunggu Verifikasi'"))['jml'];
$q_lunas    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pembayaran WHERE status_verif='Terverifikasi'"))['jml'];
$q_total    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(nominal_bayar),0) AS tot FROM pembayaran WHERE status_verif='Terverifikasi'"))['tot'];

$q_antrean = mysqli_query($koneksi, "SELECT * FROM pembayaran ORDER BY FIELD(status_verif, 'Menunggu Verifikasi', 'Ditolak', 'Terverifikasi'), id_pembayaran DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Admin TU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <!-- Sidebar Admin -->
    <aside class="sidebar p-3 d-none d-md-flex flex-column justify-content-between" style="width: 260px;">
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
                <a class="nav-link active" href="admin_verif.php"><i class="bi bi-check2-square me-2"></i>Verifikasi Bayar</a>
                <a class="nav-link" href="admin_siswa.php"><i class="bi bi-people me-2"></i>Data Siswa & Tagihan</a>
                <a class="nav-link" href="admin_laporan.php"><i class="bi bi-journal-text me-2"></i>Laporan Keuangan</a>
            </nav>
        </div>
        <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
            <small class="text-white-50 d-block">Petugas Aktif</small>
            <strong class="text-white small"><?= htmlspecialchars($admin['nama']) ?></strong>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
            <div>
                <h5 class="fw-bold mb-0">Verifikasi Pembayaran Masuk</h5>
                <small class="text-muted">Periksa bukti transfer unggahan siswa dan terbitkan kwitansi</small>
            </div>
            <div class="d-flex gap-2">
                <a href="admin_siswa.php" class="btn btn-outline-secondary btn-sm d-md-none">Siswa</a>
                <a href="admin_laporan.php" class="btn btn-outline-secondary btn-sm d-md-none">Laporan</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
            </div>
        </div>

        <!-- Kartu Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-3">
                    <small class="text-muted fw-semibold">MENUNGGU VERIFIKASI</small>
                    <h3 class="fw-bold text-warning-emphasis mb-0 mt-1"><?= $q_menunggu ?> <span class="fs-6 fw-normal text-muted">Transaksi</span></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-3">
                    <small class="text-muted fw-semibold">TERVERIFIKASI LUNAS</small>
                    <h3 class="fw-bold text-success mb-0 mt-1"><?= $q_lunas ?> <span class="fs-6 fw-normal text-muted">Kwitansi</span></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-3 text-white" style="background-color: var(--ungu-tua);">
                    <small class="text-white-50 fw-semibold">TOTAL DANA MASUK SAH</small>
                    <h3 class="fw-bold text-warning mb-0 mt-1">Rp <?= number_format($q_total, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <!-- Tabel Antrean Pembayaran -->
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Kode & Tanggal</th>
                                <th>Siswa (NIS)</th>
                                <th>Periode & Nominal</th>
                                <th>Metode & Pengirim</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th class="text-end">Aksi CRUD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_antrean) === 0): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pembayaran yang masuk dari siswa.</td></tr>
                            <?php else: ?>
                                <?php while ($row = mysqli_fetch_assoc($q_antrean)): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-ungu small"><?= htmlspecialchars($row['kode_trx']) ?></div>
                                        <small class="text-muted"><?= date('d M Y', strtotime($row['tgl_transfer'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                                        <small class="text-muted">NIS: <?= htmlspecialchars($row['nis_siswa']) ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($row['bulan_bayar']) ?></div>
                                        <small class="text-success fw-bold">Rp <?= number_format($row['nominal_bayar'], 0, ',', '.') ?></small>
                                    </td>
                                    <td class="small">
                                        <div><?= htmlspecialchars($row['metode_bayar']) ?></div>
                                        <span class="text-muted">a.n. <?= htmlspecialchars($row['nama_pengirim']) ?></span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                data-bs-toggle="modal" data-bs-target="#modalBukti<?= $row['id_pembayaran'] ?>">
                                            <i class="bi bi-image me-1"></i>Periksa
                                        </button>
                                    </td>
                                    <td>
                                        <?php if ($row['status_verif'] === 'Terverifikasi'): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Terverifikasi</span>
                                        <?php elseif ($row['status_verif'] === 'Ditolak'): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Menunggu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($row['status_verif'] !== 'Terverifikasi'): ?>
                                                <a href="admin_verif.php?verif=<?= $row['id_pembayaran'] ?>" onclick="return confirm('Verifikasi pembayaran ini dan terbitkan kwitansi?')" class="btn btn-kuning fw-bold" title="Verifikasi">
                                                    <i class="bi bi-check-lg"></i>
                                                </a>
                                                <a href="admin_verif.php?tolak=<?= $row['id_pembayaran'] ?>" onclick="return confirm('Tolak bukti pembayaran ini?')" class="btn btn-outline-warning text-dark" title="Tolak">
                                                    <i class="bi bi-x-lg"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="admin_verif.php?hapus=<?= $row['id_pembayaran'] ?>" onclick="return confirm('Hapus permanen data transaksi ini dari database?')" class="btn btn-outline-danger" title="Hapus Transaksi">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Pratinjau Bukti Transfer -->
                                <div class="modal fade" id="modalBukti<?= $row['id_pembayaran'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0">
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Detail Bukti Transfer (<?= htmlspecialchars($row['kode_trx']) ?>)</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <p class="small text-muted text-start mb-2">
                                                    <strong>Siswa:</strong> <?= htmlspecialchars($row['nama_siswa']) ?> (<?= htmlspecialchars($row['nis_siswa']) ?>)<br>
                                                    <strong>Pengirim:</strong> <?= htmlspecialchars($row['nama_pengirim']) ?> via <?= htmlspecialchars($row['metode_bayar']) ?><br>
                                                    <strong>Catatan:</strong> <?= htmlspecialchars($row['catatan'] ?: '-') ?>
                                                </p>
                                                <div class="border rounded-3 p-2 bg-light">
                                                    <img src="uploads/<?= htmlspecialchars($row['bukti_file']) ?>" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 360px;">
                                                </div>
                                                <a href="uploads/<?= htmlspecialchars($row['bukti_file']) ?>" target="_blank" class="btn btn-link btn-sm mt-2">Buka file ukuran penuh &nearr;</a>
                                            </div>
                                            <div class="modal-footer">
                                                <?php if ($row['status_verif'] !== 'Terverifikasi'): ?>
                                                    <a href="admin_verif.php?tolak=<?= $row['id_pembayaran'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">Tolak Pembayaran</a>
                                                    <a href="admin_verif.php?verif=<?= $row['id_pembayaran'] ?>" class="btn btn-kuning btn-sm rounded-pill px-4 fw-bold">Verifikasi & Terbitkan Kwitansi</a>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>