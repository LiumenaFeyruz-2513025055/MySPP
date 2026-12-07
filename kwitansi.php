<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_tagihan = isset($_GET['id_tagihan']) ? intval($_GET['id_tagihan']) : 0;
$q = mysqli_query($koneksi, "SELECT t.*, u.nama, u.kelas FROM tagihan_spp t JOIN user u ON t.nis_siswa = u.username WHERE t.id_tagihan='$id_tagihan' AND t.status_bayar='Lunas'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Kwitansi belum tersedia karena tagihan belum berstatus Lunas.'); location.href='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi <?= htmlspecialchars($data['no_kwitansi']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } }
    </style>
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 720px;">
    <div class="d-flex justify-content-between mb-3 no-print">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">&larr; Kembali ke Portal</a>
        <button onclick="window.print()" class="btn btn-kuning btn-sm rounded-pill px-4 fw-bold"><i class="bi bi-printer me-1"></i>Cetak / Simpan PDF</button>
    </div>

    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h5 class="fw-bold text-ungu mb-0">SEKOLAH TERPADU NUSANTARA</h5>
                <small class="text-muted">Bukti Pembayaran Sumbangan Pembinaan Pendidikan (SPP)</small>
            </div>
            <div class="text-end">
                <span class="badge bg-success px-3 py-2">LUNAS / TERVERIFIKASI</span>
                <div class="small fw-bold mt-1"><?= htmlspecialchars($data['no_kwitansi']) ?></div>
            </div>
        </div>

        <div class="row mb-4 small">
            <div class="col-6">
                <div class="text-muted">Telah Diterima Dari:</div>
                <div class="fw-bold fs-6"><?= htmlspecialchars($data['nama']) ?></div>
                <div>NIS: <?= htmlspecialchars($data['nis_siswa']) ?> &bull; Kelas: <?= htmlspecialchars($data['kelas']) ?></div>
            </div>
            <div class="col-6 text-end">
                <div class="text-muted">Tanggal Lunas:</div>
                <div class="fw-bold"><?= $data['tgl_lunas'] ? date('d M Y, H:i', strtotime($data['tgl_lunas'])) : date('d M Y') ?> WIB</div>
                <div>Tahun Ajaran: <?= htmlspecialchars($data['tahun_ajaran']) ?></div>
            </div>
        </div>

        <table class="table table-bordered mb-4">
            <thead class="table-light">
                <tr>
                    <th>Keterangan Pembayaran</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Iuran SPP Bulanan — Periode <strong><?= htmlspecialchars($data['bulan']) ?></strong></td>
                    <td class="text-end fw-bold">Rp <?= number_format($data['nominal'], 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-end pt-3">
            <small class="text-muted">Dokumen ini diterbitkan secara sah oleh Sistem Administrasi SPP Digital.</small>
            <div class="text-center">
                <small class="d-block text-muted mb-4">Bendahara / Staf Tata Usaha</small>
                <strong class="border-top pt-1 px-3">Administrasi Keuangan</strong>
            </div>
        </div>
    </div>
</div>
</body>
</html>