
<?php
include("cek-login.php");
include("koneksi.php");

// Menghitung total pendaftar
$total_sql = "SELECT COUNT(*) AS total FROM calon_siswa";
$total_result = mysqli_query($db, $total_sql);
$total = mysqli_fetch_assoc($total_result)['total'];

// Menghitung pendaftar yang menunggu
$menunggu_sql = "SELECT COUNT(*) AS total
                 FROM calon_siswa
                 WHERE status = 'Menunggu'
                 OR status IS NULL
                 OR status = ''";
$menunggu_result = mysqli_query($db, $menunggu_sql);
$menunggu = mysqli_fetch_assoc($menunggu_result)['total'];

// Menghitung pendaftar diterima
$diterima_sql = "SELECT COUNT(*) AS total
                 FROM calon_siswa
                 WHERE status = 'Diterima'";
$diterima_result = mysqli_query($db, $diterima_sql);
$diterima = mysqli_fetch_assoc($diterima_result)['total'];

// Menghitung pendaftar ditolak
$ditolak_sql = "SELECT COUNT(*) AS total
                FROM calon_siswa
                WHERE status = 'Ditolak'";
$ditolak_result = mysqli_query($db, $ditolak_sql);
$ditolak = mysqli_fetch_assoc($ditolak_result)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SMK Nusantara</title>
    <link rel="stylesheet" href="/pendaftaran-siswa/css/style.css?v=2">
</head>

<body>

<header class="navbar">
    <div class="navbar-content">
        <a href="dashboard.php" class="logo">SMK Nusantara</a>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="list-siswa.php">Data Pendaftar</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="information">
    <div class="section-heading">
        <span class="subtitle">HALAMAN ADMINISTRATOR</span>
        <h2>Dashboard Admin</h2>
        <p>
            Selamat datang, <?= htmlspecialchars($_SESSION['admin']); ?>!
            Kelola data pendaftaran siswa SMK Nusantara di sini.
        </p>
    </div>

    <div class="info-cards">

        <div class="info-card">
            <h3>Total Pendaftar</h3>
            <p><?= $total; ?></p>
        </div>

        <div class="info-card">
            <h3>Menunggu Verifikasi</h3>
            <p><?= $menunggu; ?></p>
        </div>

        <div class="info-card">
            <h3>Diterima</h3>
            <p><?= $diterima; ?></p>
        </div>

        <div class="info-card">
            <h3>Ditolak</h3>
            <p><?= $ditolak; ?></p>
        </div>

    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="list-siswa.php" class="btn-primary">
            Lihat Data Pendaftar
        </a>

        <a href="laporan-pdf.php" class="btn-primary">
            Cetak Laporan PDF
        </a>
    </div>
</main>

</body>
</html>