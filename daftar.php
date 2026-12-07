<?php
session_start();
include "koneksi.php";

$daftar_kelas = [];
foreach (['X', 'XI', 'XII'] as $tingkat) {
    for ($i = 1; $i <= 6; $i++) $daftar_kelas[$tingkat][] = "$tingkat IPA $i";
    for ($i = 1; $i <= 4; $i++) $daftar_kelas[$tingkat][] = "$tingkat IPS $i";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - MySPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center min-vh-100 p-3">

<?php
if (isset($_POST['username'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username  = preg_replace('/[^0-9]/', '', $_POST['username']);
    $password  = md5($_POST['password']);
    $role      = 'Siswa';
    $kelas     = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $nama_wali = mysqli_real_escape_string($koneksi, $_POST['nama_wali']);
    $no_wa     = preg_replace('/[^0-9]/', '', $_POST['no_wa']);

    if (!ctype_digit($_POST['username']) || !ctype_digit($_POST['no_wa'])) {
        echo '<script>alert("NIS dan Nomor WhatsApp hanya boleh diisi angka!");</script>';
    } else {
        $cek = mysqli_query($koneksi, "SELECT username FROM user WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            echo '<script>alert("NIS sudah terdaftar! Silakan langsung masuk.");</script>';
        } else {
            $query = mysqli_query($koneksi, "INSERT INTO user (nama, username, password, Role, kelas, nama_wali, no_wa) VALUES ('$nama', '$username', '$password', '$role', '$kelas', '$nama_wali', '$no_wa')");

            if ($query) {
                mysqli_query($koneksi, "INSERT INTO tagihan_spp (nis_siswa, bulan, tahun_ajaran, nominal, jatuh_tempo, status_bayar) VALUES
                    ('$username', 'Januari 2027', '2026/2027', 350000, '2027-01-10', 'Belum Lunas'),
                    ('$username', 'Februari 2027', '2026/2027', 350000, '2027-02-10', 'Belum Lunas'),
                    ('$username', 'Maret 2027', '2026/2027', 350000, '2027-03-10', 'Belum Lunas')
                ");
                echo '<script>alert("Pendaftaran akun MySPP berhasil! Silakan masuk menggunakan NIS Anda."); location.href="login.php";</script>';
            } else {
                echo '<script>alert("Pendaftaran gagal, silakan coba lagi.");</script>';
            }
        }
    }
}
?>

<div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 960px; width: 100%;">
    <div class="row g-0">
        <div class="col-md-5 bg-ungu-lembut p-4 p-md-5 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 text-ungu fw-bold fs-5 mb-1">
                    <i class="bi bi-wallet2"></i>
                    <span>MySPP</span>
                </div>
                <div style="width: 36px; height: 3px; background-color: var(--kuning-aksen); border-radius: 2px;"></div>
            </div>

            <div class="text-center my-5">
                <div class="mx-auto mb-3 d-flex flex-column align-items-center justify-content-center shadow-sm"
                     style="width: 84px; height: 84px; background-color: var(--ungu-tua); border-radius: 20px; border: 2px solid var(--kuning-aksen);">
                    <i class="bi bi-person-plus-fill text-white fs-3"></i>
                    <span class="badge mt-1 text-dark fw-bold" style="background-color: var(--kuning-aksen); font-size: 9px;">MySPP</span>
                </div>
                <h5 class="fw-bold text-dark mb-2">Aktivasi Akun Siswa</h5>
                <p class="text-muted small mb-0">Daftarkan Nomor Induk Siswa (NIS) untuk memantau tagihan bulanan dan bukti pembayaran SPP.</p>
            </div>

            <div class="border-top pt-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted fw-semibold">AKSES REGISTRASI</span>
                    <span class="fw-bold text-dark">KHUSUS SISWA</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted fw-semibold">AKUN ADMIN TU</span>
                    <span class="fw-bold text-ungu"><i class="bi bi-shield-lock-fill me-1"></i>INTERNAL</span>
                </div>
            </div>
        </div>

        <div class="col-md-7 bg-white p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="fw-bold mb-1">Buat Akun MySPP</h4>
                    <p class="text-muted small mb-0">Lengkapi data siswa di bawah ini dengan benar.</p>
                </div>
                <span class="badge bg-ungu-lembut text-ungu rounded-pill px-3 py-2">SISWA</span>
            </div>

            <form method="post">
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Ahmad Fadhil" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="username" data-angka-only="true" inputmode="numeric" pattern="[0-9]+"
                               class="form-control" placeholder="Hanya angka (Contoh: 2024010892)" required>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Kelas / Rombel</label>
                        <select name="kelas" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            <?php foreach ($daftar_kelas as $tingkat => $list_rombel): ?>
                                <optgroup label="Kelas <?= $tingkat ?>">
                                    <?php foreach ($list_rombel as $kls): ?>
                                        <option value="<?= $kls ?>"><?= $kls ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Nama Orang Tua / Wali</label>
                        <input type="text" name="nama_wali" class="form-control" placeholder="Contoh: Hendra Wijaya" required>
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">No. WhatsApp Aktif</label>
                        <input type="text" name="no_wa" data-angka-only="true" inputmode="numeric" pattern="[0-9]{9,15}"
                               class="form-control" placeholder="Hanya angka (Contoh: 08123456789)" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Buat Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" minlength="5" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-kuning w-100 py-2 mb-3 fw-bold">
                    Daftarkan Akun <i class="bi bi-check-circle ms-1"></i>
                </button>

                <div class="text-center small">
                    Sudah punya akun MySPP? <a href="login.php" class="text-ungu fw-bold text-decoration-none">Masuk di sini &rarr;</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[data-angka-only="true"]').forEach(function(el) {
    el.addEventListener('keypress', function(e) {
        if (e.key < '0' || e.key > '9') e.preventDefault();
    });
    el.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    el.addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text');
        this.value += text.replace(/[^0-9]/g, '');
    });
});
</script>
</body>
</html>