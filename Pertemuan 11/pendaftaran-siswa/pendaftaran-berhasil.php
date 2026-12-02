<?php
session_start();

if (!isset($_SESSION['pendaftaran_baru'])) {
    header("Location: index.php");
    exit;
}

$data = $_SESSION['pendaftaran_baru'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil | SMK Nusantara</title>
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
                <a href="cek-status.php">Cek Status</a>
            </nav>
        </div>
    </header>

    <!-- Pendaftaran Berhasil -->
    <main class="form-page">
        <div class="form-container">

            <div class="form-heading">
                <span class="subtitle">PENERIMAAN SISWA BARU</span>

                <h1>Pendaftaran Berhasil!</h1>

                <p>
                    Terima kasih telah mendaftar di SMK Nusantara.
                    Data pendaftaran kamu berhasil disimpan.
                </p>
            </div>

            <div class="form-group">
                <label>Nomor Pendaftaran</label>
                <input
                    type="text"
                    value="<?php echo htmlspecialchars($data['nomor_pendaftaran']); ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Kode Akses</label>
                <input
                    type="text"
                    value="<?php echo htmlspecialchars($data['kode_akses']); ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Status Pendaftaran</label>
                <h3 style="color: orange;">Menunggu Verifikasi</h3>
            </div>

            <p>
                Simpan nomor pendaftaran dan kode akses tersebut.
                Keduanya diperlukan untuk mengecek hasil pendaftaran.
            </p>

            <div class="form-actions">
                <a href="cek-status.php" class="btn-primary">
                    Cek Status Pendaftaran
                </a>

                <a href="index.php" class="btn-outline">
                    Kembali ke Beranda
                </a>
            </div>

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
