<?php
include("cek-login.php");
include("koneksi.php");

// Menghitung total pendaftar
$sql_total = "SELECT COUNT(*) AS total FROM calon_siswa";
$query_total = mysqli_query($db, $sql_total);
$data_total = mysqli_fetch_assoc($query_total);
$total = $data_total['total'];

// Menghitung pendaftar yang menunggu verifikasi
$sql_menunggu = "SELECT COUNT(*) AS total FROM calon_siswa
                 WHERE status = 'Menunggu' OR status IS NULL OR status = ''";
$query_menunggu = mysqli_query($db, $sql_menunggu);
$data_menunggu = mysqli_fetch_assoc($query_menunggu);
$menunggu = $data_menunggu['total'];

// Menghitung pendaftar yang diterima
$sql_diterima = "SELECT COUNT(*) AS total FROM calon_siswa
                 WHERE status = 'Diterima'";
$query_diterima = mysqli_query($db, $sql_diterima);
$data_diterima = mysqli_fetch_assoc($query_diterima);
$diterima = $data_diterima['total'];

// Menghitung pendaftar yang ditolak
$sql_ditolak = "SELECT COUNT(*) AS total FROM calon_siswa
                WHERE status = 'Ditolak'";
$query_ditolak = mysqli_query($db, $sql_ditolak);
$data_ditolak = mysqli_fetch_assoc($query_ditolak);
$ditolak = $data_ditolak['total'];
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

    <!-- Navbar -->
    <header class="navbar">
        <div class="navbar-content">
            <a href="dashboard.php" class="logo">SMK Nusantara</a>

            <nav>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="list-siswa.php">Daftar Pendaftar</a>
                <a href="logout.php" class="login-link">Logout</a>
            </nav>
        </div>
    </header>

    <!-- Dashboard -->
    <main class="dashboard-page">

        <div class="dashboard-container">

            <div class="dashboard-heading">
                <span class="subtitle">PANEL ADMINISTRATOR</span>
                <h1>Dashboard</h1>
                <p>
                    Selamat datang, <?php echo htmlspecialchars($_SESSION['admin']); ?>!
                    Berikut ringkasan data pendaftaran siswa baru SMK Nusantara.
                </p>
            </div>

            <!-- Statistik Pendaftar -->
            <div class="dashboard-cards">

                <div class="dashboard-card total">
                    <div class="dashboard-card-icon">👥</div>
                    <div>
                        <p>Total Pendaftar</p>
                        <h2><?php echo $total; ?></h2>
                    </div>
                </div>

                <div class="dashboard-card waiting">
                    <div class="dashboard-card-icon">⏳</div>
                    <div>
                        <p>Menunggu Verifikasi</p>
                        <h2><?php echo $menunggu; ?></h2>
                    </div>
                </div>

                <div class="dashboard-card accepted">
                    <div class="dashboard-card-icon">✓</div>
                    <div>
                        <p>Diterima</p>
                        <h2><?php echo $diterima; ?></h2>
                    </div>
                </div>

                <div class="dashboard-card rejected">
                    <div class="dashboard-card-icon">✕</div>
                    <div>
                        <p>Ditolak</p>
                        <h2><?php echo $ditolak; ?></h2>
                    </div>
                </div>

            </div>

            <!-- Menu Admin -->
            <div class="dashboard-menu">

                <h2>Menu Pengelolaan</h2>

                <div class="dashboard-menu-card">
                    <div>
                        <h3>Daftar Pendaftar</h3>
                        <p>
                            Lihat, edit, hapus, dan kelola data
                            calon siswa yang telah mendaftar.
                        </p>
                    </div>

                    <a href="list-siswa.php" class="btn-primary">
                        Kelola Pendaftar
                    </a>
                </div>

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
