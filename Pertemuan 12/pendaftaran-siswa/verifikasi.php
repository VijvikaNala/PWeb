<?php
include("cek-login.php");
include("koneksi.php");

if (!isset($_GET['id'])) {
    header("Location: list-siswa.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM calon_siswa WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$siswa) {
    die("Data siswa tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Siswa | SMK Nusantara</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="navbar">
    <div class="navbar-content">
        <a href="index.php" class="logo">SMK Nusantara</a>
        <nav>
            <a href="list-siswa.php">Daftar Pendaftar</a>
            <a href="logout.php" class="login-link">Logout</a>
        </nav>
    </div>
</header>

<main class="form-page">
    <div class="form-container">

        <div class="form-heading">
            <span class="subtitle">ADMINISTRASI PPDB</span>
            <h1>Verifikasi Calon Siswa</h1>
            <p>Periksa data calon siswa sebelum menentukan hasil seleksi.</p>
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <p><?php echo htmlspecialchars($siswa['nama']); ?></p>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <p><?php echo htmlspecialchars($siswa['alamat']); ?></p>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <p><?php echo htmlspecialchars($siswa['jenis_kelamin']); ?></p>
        </div>

        <div class="form-group">
            <label>Agama</label>
            <p><?php echo htmlspecialchars($siswa['agama']); ?></p>
        </div>

        <div class="form-group">
            <label>Sekolah Asal</label>
            <p><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></p>
        </div>

        <form action="proses-verifikasi.php" method="POST">

            <input type="hidden" name="id"
                   value="<?php echo $siswa['id']; ?>">

            <div class="form-group">
                <label for="status">Hasil Verifikasi</label>

                <select name="status" id="status" required>
                    <option value="Menunggu"
                        <?php echo ($siswa['status'] == 'Menunggu') ? 'selected' : ''; ?>>
                        Menunggu
                    </option>

                    <option value="Diterima"
                        <?php echo ($siswa['status'] == 'Diterima') ? 'selected' : ''; ?>>
                        Diterima
                    </option>

                    <option value="Ditolak"
                        <?php echo ($siswa['status'] == 'Ditolak') ? 'selected' : ''; ?>>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" name="verifikasi">
                    Simpan Hasil Verifikasi
                </button>

                <a href="list-siswa.php" class="btn-outline">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</main>

</body>
</html>
