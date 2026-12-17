
<?php
include("cek-login-siswa.php");
include("koneksi.php");

$akun_siswa_id = (int) $_SESSION['siswa_id'];

$sql = "SELECT nama, nomor_pendaftaran, status, foto
        FROM calon_siswa
        WHERE akun_siswa_id = ?";

$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $akun_siswa_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$pendaftaran = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | SMK Nusantara</title>
    <link rel="stylesheet" href="/pendaftaran-siswa/css/style.css?v=2">

    <style>
        .foto-pendaftar {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="navbar-content">
        <a href="dashboard-siswa.php" class="logo">SMK Nusantara</a>

        <nav>
            <a href="dashboard-siswa.php" class="active">Dashboard</a>
            <?php if (!$pendaftaran): ?>
                <a href="form-daftar.php">Pendaftaran</a>
            <?php endif; ?>
            <a href="logout-siswa.php">Logout</a>
        </nav>
    </div>
</header>

<main class="information">
    <div class="section-heading">
        <span class="subtitle">DASHBOARD SISWA</span>
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['siswa_username']); ?>!</h2>
        <p>Selamat datang di dashboard PPDB Online SMK Nusantara.</p>
    </div>

    <div class="info-cards">
        <div class="info-card">
            <h3>Informasi Pendaftaran</h3>

            <?php if ($pendaftaran): ?>

                <?php if (!empty($pendaftaran['foto'])): ?>
                    <img
                        src="/pendaftaran-siswa/images/<?= rawurlencode(basename($pendaftaran['foto'])); ?>"
                        alt="Pas Foto <?= htmlspecialchars($pendaftaran['nama']); ?>"
                        class="foto-pendaftar"
                    >
                <?php else: ?>
                    <p>Foto belum tersedia.</p>
                <?php endif; ?>

                <p>Nama: <?= htmlspecialchars($pendaftaran['nama']); ?></p>

                <p>
                    Nomor Pendaftaran:
                    <?= htmlspecialchars($pendaftaran['nomor_pendaftaran']); ?>
                </p>

                <p>
                    Status:
                    <strong><?= htmlspecialchars($pendaftaran['status'] ?? 'Menunggu'); ?></strong>
                </p>

            <?php else: ?>

                <p>Kamu belum mengisi formulir pendaftaran.</p>

                <a href="form-daftar.php" class="btn-primary">
                    Isi Formulir Sekarang
                </a>

            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>
