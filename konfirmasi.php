<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_p = isset($_GET['id_pembayaran']) ? intval($_GET['id_pembayaran']) : 0;
$q = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembayaran='$id_p'");
$trx = mysqli_fetch_assoc($q);

if (!$trx) {
    header("Location: riwayat.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran Terkirim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
<div class="container" style="max-width: 680px;">
    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 text-center">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success" style="width: 72px; height: 72px;">
            <i class="bi bi-check-circle-fill fs-1"></i>
        </div>
        <h4 class="fw-bold mb-1">Bukti Pembayaran Berhasil Dikirim!</h4>
        <p class="text-muted small mb-4">Data transaksi telah masuk ke antrean verifikasi Staf Tata Usaha.</p>

        <div class="bg-light rounded-4 p-3 text-start mb-4 small">
            <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Kode Referensi</span>
                <strong class="text-ungu"><?= htmlspecialchars($trx['kode_trx']) ?></strong>
            </div>
            <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Periode Tagihan</span>
                <strong><?= htmlspecialchars($trx['bulan_bayar']) ?></strong>
            </div>
            <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Nominal Transfer</span>
                <strong>Rp <?= number_format($trx['nominal_bayar'], 0, ',', '.') ?></strong>
            </div>
            <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Metode & Pengirim</span>
                <strong><?= htmlspecialchars($trx['metode_bayar']) ?> (<?= htmlspecialchars($trx['nama_pengirim']) ?>)</strong>
            </div>
            <div class="d-flex justify-content-between py-1 align-items-center">
                <span class="text-muted">Lampiran Bukti</span>
                <a href="uploads/<?= htmlspecialchars($trx['bukti_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-3">
                    <i class="bi bi-eye me-1"></i>Pratinjau Bukti
                </a>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">&larr; Dashboard Tagihan</a>
            <a href="riwayat.php" class="btn btn-ungu rounded-pill px-4">Lihat Status di Riwayat &rarr;</a>
        </div>
    </div>
</div>
</body>
</html>