<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['Role'] === 'Admin') {
        header("Location: admin_verif.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = preg_replace('/[^0-9]/', '', $_POST['username']);
    $password = md5($_POST['password']);
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password' AND Role='$role'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($query);
        if ($role === 'Admin') {
            header("Location: admin_verif.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Nomor induk, kata sandi, atau peran login tidak sesuai!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - MySPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center min-vh-100 p-3">

<div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 960px; width: 100%;">
    <div class="row g-0">
        <!-- Panel Kiri -->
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
                    <i class="bi bi-mortarboard-fill text-white fs-3"></i>
                    <span class="badge mt-1 text-dark fw-bold" style="background-color: var(--kuning-aksen); font-size: 9px;">MySPP</span>
                </div>
                <h5 class="fw-bold text-dark mb-2">Portal Pembayaran SPP</h5>
                <p class="text-muted small mb-0">Cek tagihan bulanan, unggah bukti transfer, dan unduh kwitansi resmi secara praktis.</p>
            </div>

            <div class="border-top pt-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted fw-semibold">TAHUN AJARAN</span>
                    <span class="fw-bold text-dark">2026 / 2027</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted fw-semibold">STATUS SERVER</span>
                    <span class="fw-bold text-success"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i>TERHUBUNG</span>
                </div>
            </div>
        </div>

        <!-- Panel Kanan -->
        <div class="col-md-7 bg-white p-4 p-md-5">
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Masuk ke MySPP</h4>
                <p class="text-muted small mb-0">Pilih peran Anda lalu masukkan nomor induk dan kata sandi.</p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger py-2 small rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="bg-light p-1 rounded-pill d-flex mb-4 border">
                <button type="button" id="btnRoleSiswa" onclick="pilihRole('Siswa')" class="btn btn-ungu rounded-pill w-50 fw-semibold small py-2">
                    <i class="bi bi-person-badge me-1"></i>Siswa / Ortu
                </button>
                <button type="button" id="btnRoleAdmin" onclick="pilihRole('Admin')" class="btn btn-light rounded-pill w-50 fw-semibold small py-2 text-muted">
                    <i class="bi bi-shield-lock me-1"></i>Admin / Staf TU
                </button>
            </div>

            <form method="post">
                <input type="hidden" name="role" id="inputRole" value="Siswa">

                <div class="mb-3">
                    <label id="labelNomor" class="form-label fw-semibold small">Nomor Induk Siswa (NIS)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person-vcard text-ungu"></i></span>
                        <input type="text" name="username" id="inputNomor" data-angka-only="true" inputmode="numeric" pattern="[0-9]+"
                               class="form-control" placeholder="Hanya angka (Contoh: 2024010892)" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key text-ungu"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                    </div>
                </div>

                <button type="submit" name="login" id="btnSubmit" class="btn btn-kuning w-100 py-2 fw-bold">
                    Masuk Sebagai Siswa <i class="bi bi-arrow-right ms-1"></i>
                </button>

                <div id="boxDaftar" class="text-center small mt-3">
                    Belum punya akun siswa? <a href="daftar.php" class="text-ungu fw-bold text-decoration-none">Buat akun baru &rarr;</a>
                </div>

                <div id="boxInfoAdmin" class="text-center small text-muted mt-3" style="display: none;">
                    <i class="bi bi-info-circle me-1"></i>Akun Staf TU dikelola secara internal oleh Tata Usaha.
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function pilihRole(role) {
    const inputRole    = document.getElementById('inputRole');
    const btnSiswa     = document.getElementById('btnRoleSiswa');
    const btnAdmin     = document.getElementById('btnRoleAdmin');
    const labelNomor   = document.getElementById('labelNomor');
    const inputNomor   = document.getElementById('inputNomor');
    const btnSubmit    = document.getElementById('btnSubmit');
    const boxDaftar    = document.getElementById('boxDaftar');
    const boxInfoAdmin = document.getElementById('boxInfoAdmin');

    inputRole.value = role;

    if (role === 'Admin') {
        btnAdmin.className = 'btn btn-ungu rounded-pill w-50 fw-semibold small py-2';
        btnSiswa.className = 'btn btn-light rounded-pill w-50 fw-semibold small py-2 text-muted';
        labelNomor.innerText = 'Nomor Induk Pegawai (NIP)';
        inputNomor.placeholder = 'Hanya angka (Contoh: 198504122010)';
        btnSubmit.innerHTML = 'Masuk Sebagai Admin TU <i class="bi bi-shield-check ms-1"></i>';
        boxDaftar.style.display = 'none';
        boxInfoAdmin.style.display = 'block';
    } else {
        btnSiswa.className = 'btn btn-ungu rounded-pill w-50 fw-semibold small py-2';
        btnAdmin.className = 'btn btn-light rounded-pill w-50 fw-semibold small py-2 text-muted';
        labelNomor.innerText = 'Nomor Induk Siswa (NIS)';
        inputNomor.placeholder = 'Hanya angka (Contoh: 2024010892)';
        btnSubmit.innerHTML = 'Masuk Sebagai Siswa <i class="bi bi-arrow-right ms-1"></i>';
        boxDaftar.style.display = 'block';
        boxInfoAdmin.style.display = 'none';
    }
}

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