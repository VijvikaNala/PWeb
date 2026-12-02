<?php
include("koneksi.php");

$hasil = null;
$error = "";

if (isset($_POST['cek'])) {
    $nomor = trim($_POST['nomor_pendaftaran']);
    $kode = trim($_POST['kode_akses']);

    $sql = "SELECT nama, nomor_pendaftaran, status
            FROM calon_siswa
            WHERE nomor_pendaftaran = ? AND kode_akses = ?";

    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $nomor, $kode);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $hasil = mysqli_fetch_assoc($result);
    } else {
        $error = "Nomor pendaftaran atau kode akses salah.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran | SMK Nusantara</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="logo">SMK Nusantara</a>

            <nav>
                <a href="index.php">Beranda</a>
                <a href="form-daftar.php">Pendaftaran</a>
                <a href="cek-status.php" class="active">Cek Status</a>
            </nav>
        </div>
    </header>

    <!-- Cek Status -->
    <main class="form-page">
        <div class="form-container">

            <div class="form-heading">
                <span class="subtitle">PENERIMAAN SISWA BARU</span>
                <h1>Cek Status Pendaftaran</h1>
                <p>
                    Masukkan nomor pendaftaran dan kode akses
                    untuk mengetahui hasil verifikasi pendaftaranmu.
                </p>
            </div>

            <form method="POST">

                <div class="form-group">
                    <label for="nomor_pendaftaran">
                        Nomor Pendaftaran
                    </label>

                    <input
                        type="text"
                        name="nomor_pendaftaran"
                        id="nomor_pendaftaran"
                        placeholder="Masukkan nomor pendaftaran"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kode_akses">Kode Akses</label>

                    <input
                        type="text"
                        name="kode_akses"
                        id="kode_akses"
                        placeholder="Masukkan kode akses"
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" name="cek" class="btn-primary">
                        Cek Status
                    </button>

                    <a href="index.php" class="btn-outline">
                        Kembali
                    </a>
                </div>

            </form>

            <!-- Pesan Error -->
            <?php if ($error != ""): ?>
                <p style="color: red; margin-top: 20px;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- Hasil Pendaftaran -->
            <?php if ($hasil): ?>

                <div class="form-heading" style="margin-top: 30px;">
                    <span class="subtitle">HASIL PENDAFTARAN</span>
                    <h2>Informasi Pendaftaran</h2>

                    <p>
                        Nama:
                        <strong><?php echo htmlspecialchars($hasil['nama']); ?></strong>
                    </p>

                    <p>
                        Nomor Pendaftaran:
                        <strong><?php echo htmlspecialchars($hasil['nomor_pendaftaran']); ?></strong>
                    </p>

                    <p>Status Pendaftaran:</p>

                    <?php if ($hasil['status'] == 'Diterima'): ?>
                        <h2 style="color: green;">DITERIMA</h2>

                    <?php elseif ($hasil['status'] == 'Ditolak'): ?>
                        <h2 style="color: red;">DITOLAK</h2>

                    <?php else: ?>
                        <h2 style="color: orange;">MENUNGGU VERIFIKASI</h2>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <h3>SMK Nusantara</h3>
            <p>Belajar, Berkembang, dan Berkarya.</p>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 SMK Nusantara. Pendaftaran Siswa Baru.</p>
        </div>
    </footer>

</body>
</html>
