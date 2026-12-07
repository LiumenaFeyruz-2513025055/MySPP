<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['Role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Daftar Kelas Lengkap: X, XI, XII (IPA 1-6 & IPS 1-4)
$daftar_kelas = [];
foreach (['X', 'XI', 'XII'] as $tingkat) {
    for ($i = 1; $i <= 6; $i++) $daftar_kelas[$tingkat][] = "$tingkat IPA $i";
    for ($i = 1; $i <= 4; $i++) $daftar_kelas[$tingkat][] = "$tingkat IPS $i";
}

// INSERT: Tambah Siswa Baru + Otomatis 3 Tagihan Awal
if (isset($_POST['tambah_siswa'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username  = preg_replace('/[^0-9]/', '', $_POST['username']);
    $password  = md5($_POST['password']);
    $kelas     = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $nama_wali = mysqli_real_escape_string($koneksi, $_POST['nama_wali']);
    $no_wa     = preg_replace('/[^0-9]/', '', $_POST['no_wa']);

    if (!ctype_digit($_POST['username']) || !ctype_digit($_POST['no_wa'])) {
        echo "<script>alert('NIS dan No. WhatsApp wajib berupa angka!'); location.href='admin_siswa.php';</script>";
        exit;
    }

    $cek = mysqli_query($koneksi, "SELECT username FROM user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NIS sudah terdaftar!'); location.href='admin_siswa.php';</script>";
        exit;
    }

    mysqli_query($koneksi, "INSERT INTO user (nama, username, password, Role, kelas, nama_wali, no_wa) VALUES ('$nama', '$username', '$password', 'Siswa', '$kelas', '$nama_wali', '$no_wa')");
    mysqli_query($koneksi, "INSERT INTO tagihan_spp (nis_siswa, bulan, tahun_ajaran, nominal, jatuh_tempo, status_bayar) VALUES
        ('$username', 'Januari 2027', '2026/2027', 350000, '2027-01-10', 'Belum Lunas'),
        ('$username', 'Februari 2027', '2026/2027', 350000, '2027-02-10', 'Belum Lunas'),
        ('$username', 'Maret 2027', '2026/2027', 350000, '2027-03-10', 'Belum Lunas')");
    echo "<script>alert('Data siswa baru & tagihan awal berhasil ditambahkan!'); location.href='admin_siswa.php';</script>";
    exit;
}

// INSERT TAGIHAN: Tambah Bulan Tagihan Baru untuk Siswa Tertentu
if (isset($_POST['tambah_tagihan'])) {
    $nis_t   = preg_replace('/[^0-9]/', '', $_POST['nis_siswa']);
    $bulan_t = mysqli_real_escape_string($koneksi, $_POST['bulan']);
    $nom_t   = intval($_POST['nominal']);
    $tempo_t = mysqli_real_escape_string($koneksi, $_POST['jatuh_tempo']);

    mysqli_query($koneksi, "INSERT INTO tagihan_spp (nis_siswa, bulan, tahun_ajaran, nominal, jatuh_tempo, status_bayar) VALUES ('$nis_t', '$bulan_t', '2026/2027', '$nom_t', '$tempo_t', 'Belum Lunas')");
    echo "<script>alert('Tagihan bulan $bulan_t berhasil ditambahkan!'); location.href='admin_siswa.php';</script>";
    exit;
}

// UPDATE: Edit Data Siswa berdasarkan NIS (username)
if (isset($_POST['edit_siswa'])) {
    $nis_edit  = preg_replace('/[^0-9]/', '', $_POST['username_lama']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas     = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $nama_wali = mysqli_real_escape_string($koneksi, $_POST['nama_wali']);
    $no_wa     = preg_replace('/[^0-9]/', '', $_POST['no_wa']);

    mysqli_query($koneksi, "UPDATE user SET nama='$nama', kelas='$kelas', nama_wali='$nama_wali', no_wa='$no_wa' WHERE username='$nis_edit' AND Role='Siswa'");
    echo "<script>alert('Data siswa berhasil diperbarui!'); location.href='admin_siswa.php';</script>";
    exit;
}

// DELETE: Hapus Siswa beserta Tagihannya berdasarkan NIS (username)
if (isset($_GET['hapus_nis'])) {
    $nis_hapus = preg_replace('/[^0-9]/', '', $_GET['hapus_nis']);
    mysqli_query($koneksi, "DELETE FROM tagihan_spp WHERE nis_siswa='$nis_hapus'");
    mysqli_query($koneksi, "DELETE FROM pembayaran WHERE nis_siswa='$nis_hapus'");
    mysqli_query($koneksi, "DELETE FROM user WHERE username='$nis_hapus' AND Role='Siswa'");
    echo "<script>alert('Data siswa dan seluruh riwayat tagihannya berhasil dihapus.'); location.href='admin_siswa.php';</script>";
    exit;
}

$q_siswa = mysqli_query($koneksi, "SELECT * FROM user WHERE Role='Siswa' ORDER BY nama ASC");
$daftar_siswa = [];
while ($row = mysqli_fetch_assoc($q_siswa)) {
    $daftar_siswa[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa & Tagihan - MySPP Admin</title>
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
                    <i class="bi bi-wallet2 fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-white lh-1">MySPP</div>
                    <small class="text-white-50" style="font-size: 11px;">Panel Tata Usaha</small>
                </div>
            </div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link" href="admin_verif.php"><i class="bi bi-check2-square me-2"></i>Verifikasi Bayar</a>
                <a class="nav-link active" href="admin_siswa.php"><i class="bi bi-people me-2"></i>Data Siswa & Tagihan</a>
                <a class="nav-link" href="admin_laporan.php"><i class="bi bi-journal-text me-2"></i>Laporan Keuangan</a>
            </nav>
        </div>
        <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </aside>

    <main class="flex-grow-1 p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4 gap-2">
            <div>
                <h5 class="fw-bold mb-0">Data Induk Siswa & Perwalian</h5>
                <small class="text-muted">Kelola akun siswa, terbitkan tagihan bulanan, ubah, atau hapus data</small>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-ungu btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTagihan">
                    <i class="bi bi-plus-circle me-1"></i>Buat Tagihan Baru
                </button>
                <button type="button" class="btn btn-kuning btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                    <i class="bi bi-person-plus me-1"></i>Siswa Baru
                </button>
            </div>
        </div>

        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>Kelas</th>
                                <th>Orang Tua / Wali</th>
                                <th>No. WhatsApp</th>
                                <th class="text-end">Aksi CRUD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar_siswa as $idx => $s): ?>
                            <tr>
                                <td class="fw-bold text-ungu"><?= htmlspecialchars($s['username']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($s['nama']) ?></td>
                                <td><span class="badge bg-ungu-lembut text-ungu"><?= htmlspecialchars($s['kelas'] ?? 'XII IPA 1') ?></span></td>
                                <td class="small"><?= htmlspecialchars($s['nama_wali'] ?? '-') ?></td>
                                <td class="small"><?= htmlspecialchars($s['no_wa'] ?? '-') ?></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $idx ?>">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <a href="admin_siswa.php?hapus_nis=<?= urlencode($s['username']) ?>" onclick="return confirm('Yakin ingin menghapus siswa <?= htmlspecialchars($s['nama']) ?> beserta seluruh tagihannya?')" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Semua Modal Diletakkan Di Luar Tabel -->
<?php foreach ($daftar_siswa as $idx => $s): ?>
<div class="modal fade" id="modalEdit<?= $idx ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="post">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Data Siswa (NIS: <?= htmlspecialchars($s['username']) ?>)</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="username_lama" value="<?= htmlspecialchars($s['username']) ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($s['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kelas / Rombel</label>
                        <select name="kelas" class="form-select" required>
                            <?php $kls_aktif = $s['kelas'] ?? 'XII IPA 1'; ?>
                            <?php foreach ($daftar_kelas as $tingkat => $list_rombel): ?>
                                <optgroup label="Kelas <?= $tingkat ?>">
                                    <?php foreach ($list_rombel as $kls): ?>
                                        <option value="<?= $kls ?>" <?= $kls === $kls_aktif ? 'selected' : '' ?>><?= $kls ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Orang Tua / Wali</label>
                        <input type="text" name="nama_wali" class="form-control" value="<?= htmlspecialchars($s['nama_wali'] ?? '-') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" data-angka-only="true" inputmode="numeric" pattern="[0-9]{9,15}"
                               class="form-control" value="<?= htmlspecialchars(preg_replace('/[^0-9]/', '', $s['no_wa'] ?? '')) ?>"
                               placeholder="Hanya angka (Contoh: 08123456789)" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit_siswa" class="btn btn-kuning rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Tambah Siswa Baru -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="post">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Siswa Baru (+3 Tagihan Awal)</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">NIS Siswa</label>
                        <input type="text" name="username" data-angka-only="true" inputmode="numeric" pattern="[0-9]+"
                               class="form-control" placeholder="Hanya angka (Contoh: 2024010999)" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap siswa" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Password Login Awal</label>
                        <input type="text" name="password" class="form-control" value="siswa123" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kelas</label>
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
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Wali</label>
                        <input type="text" name="nama_wali" class="form-control" placeholder="Nama orang tua / wali" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">No. WhatsApp</label>
                        <input type="text" name="no_wa" data-angka-only="true" inputmode="numeric" pattern="[0-9]{9,15}"
                               class="form-control" placeholder="Hanya angka (Contoh: 08123456789)" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_siswa" class="btn btn-kuning rounded-pill px-4 fw-bold">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Buat Tagihan Baru -->
<div class="modal fade" id="modalTagihan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="post">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Terbitkan Tagihan SPP Bulanan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Siswa</label>
                        <select name="nis_siswa" class="form-select" required>
                            <?php foreach ($daftar_siswa as $opt): ?>
                                <option value="<?= htmlspecialchars($opt['username']) ?>">
                                    <?= htmlspecialchars($opt['nama']) ?> (<?= htmlspecialchars($opt['username']) ?> - <?= htmlspecialchars($opt['kelas'] ?? 'XII IPA 1') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Bulan Tagihan</label>
                        <input type="text" name="bulan" class="form-control" placeholder="Contoh: April 2027" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-control" value="350000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jatuh Tempo</label>
                        <input type="date" name="jatuh_tempo" class="form-control" value="2027-04-10" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_tagihan" class="btn btn-ungu rounded-pill px-4">Terbitkan Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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