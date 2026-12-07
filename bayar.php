<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$nis  = $user['username'];
$id_tagihan = isset($_GET['id_tagihan']) ? intval($_GET['id_tagihan']) : 0;

$q_t = mysqli_query($koneksi, "SELECT * FROM tagihan_spp WHERE id_tagihan='$id_tagihan' AND nis_siswa='$nis'");
$tagihan = mysqli_fetch_assoc($q_t);

if (!$tagihan) {
    echo "<script>alert('Data tagihan tidak ditemukan!'); location.href='index.php';</script>";
    exit;
}

if (isset($_POST['kirim_bayar'])) {
    $metode        = mysqli_real_escape_string($koneksi, $_POST['metode_bayar']);
    $tgl_transfer  = mysqli_real_escape_string($koneksi, $_POST['tgl_transfer']);
    $nama_pengirim = mysqli_real_escape_string($koneksi, $_POST['nama_pengirim']);
    $catatan       = mysqli_real_escape_string($koneksi, $_POST['catatan']);
    $kode_trx      = "TRX-" . date("Ymd") . "-" . rand(100, 999);
    $nominal       = $tagihan['nominal'];
    $bulan_bayar   = $tagihan['bulan'];
    $nama_siswa    = mysqli_real_escape_string($koneksi, $user['nama']);

    // Pastikan folder uploads ada
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Format file harus JPG, PNG, atau PDF!');</script>";
    } else {
        $nama_file_baru = $kode_trx . "_" . time() . "." . $ext;
        $tujuan = "uploads/" . $nama_file_baru;

        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $tujuan)) {
            // Simpan transaksi pembayaran ke database
            $ins = mysqli_query($koneksi, "INSERT INTO pembayaran (kode_trx, id_tagihan, nis_siswa, nama_siswa, bulan_bayar, nominal_bayar, metode_bayar, nama_pengirim, tgl_transfer, bukti_file, catatan, status_verif)
                VALUES ('$kode_trx', '$id_tagihan', '$nis', '$nama_siswa', '$bulan_bayar', '$nominal', '$metode', '$nama_pengirim', '$tgl_transfer', '$nama_file_baru', '$catatan', 'Menunggu Verifikasi')");

            // Update status tagihan menjadi Menunggu Verifikasi
            mysqli_query($koneksi, "UPDATE tagihan_spp SET status_bayar='Menunggu Verifikasi' WHERE id_tagihan='$id_tagihan'");

            if ($ins) {
                $id_baru = mysqli_insert_id($koneksi);
                header("Location: konfirmasi.php?id_pembayaran=" . $id_baru);
                exit;
            }
        } else {
            echo "<script>alert('Gagal mengunggah bukti transfer. Pastikan izin folder uploads aktif.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran SPP Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="bi bi-arrow-left me-1"></i>Kembali ke Tagihan</a>
        <span class="badge bg-ungu-lembut text-ungu px-3 py-2 rounded-pill">FORMULIR KONFIRMASI TRANSFER</span>
    </div>

    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
        <div class="p-4 text-white" style="background-color: var(--ungu-tua);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-warning fw-bold">PEMBAYARAN PERIODE</small>
                    <h4 class="fw-bold mb-0"><?= htmlspecialchars($tagihan['bulan']) ?> (TA <?= htmlspecialchars($tagihan['tahun_ajaran']) ?>)</h4>
                </div>
                <div class="text-end">
                    <small class="text-white-50">Nominal Tagihan</small>
                    <h4 class="fw-bold text-warning mb-0">Rp <?= number_format($tagihan['nominal'], 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="alert alert-warning border-0 small mb-4">
                <strong>Rekening Resmi Sekolah:</strong><br>
                &bull; Bank Mandiri: <code>114-00-9876543-2</code> a.n. Yayasan Sekolah Terpadu<br>
                &bull; Bank BCA: <code>890-1234567</code> a.n. Yayasan Sekolah Terpadu
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Metode / Bank Tujuan</label>
                        <select name="metode_bayar" class="form-select" required>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                            <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                            <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tanggal Transfer</label>
                        <input type="date" name="tgl_transfer" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Pemilik Rekening / Pengirim</label>
                    <input type="text" name="nama_pengirim" class="form-control" placeholder="Contoh: Hendra Wijaya" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Unggah Bukti Transfer (JPG, PNG, atau PDF)</label>
                    <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: Pembayaran SPP bulan <?= htmlspecialchars($tagihan['bulan']) ?>">
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="sahCheck" required>
                    <label class="form-check-label small text-muted" for="sahCheck">
                        Saya menyatakan bukti transfer yang diunggah adalah asli dan sesuai dengan nominal tagihan.
                    </label>
                </div>

                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-light border px-4 rounded-pill">Batalkan</a>
                    <button type="submit" name="kirim_bayar" class="btn btn-kuning flex-grow-1 fw-bold rounded-pill py-2">
                        <i class="bi bi-cloud-upload me-1"></i>Kirim Pembayaran & Unggah Bukti
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>