<?php
session_start();
include("koneksi.php");

$error = "";

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // Memeriksa apakah username sudah digunakan
        $sql = "SELECT id FROM akun_siswa WHERE username = ?";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Mengamankan password menggunakan hash
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO akun_siswa (username, password)
                    VALUES (?, ?)";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login-siswa.php?registrasi=berhasil");
                exit;
            } else {
                $error = "Registrasi gagal. Silakan coba lagi.";
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa | SMK Nusantara</title>
    <link rel="stylesheet" href="/pendaftaran-siswa/css/style.css?v=2">
</head>

<body>

<main class="form-page">
    <div class="form-container">

        <div class="form-heading">
            <span class="subtitle">PPDB ONLINE SMK NUSANTARA</span>
            <h1>Registrasi Akun Siswa</h1>
            <p>Buat akun terlebih dahulu untuk melanjutkan proses pendaftaran.</p>
        </div>

        <?php if ($error != ""): ?>
            <p style="color:red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username"
                       placeholder="Buat username"
                       required maxlength="50">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password"
                       placeholder="Buat password"
                       required>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password"
                       id="konfirmasi_password"
                       placeholder="Ulangi password"
                       required>
            </div>

            <div class="form-actions">
                <button type="submit" name="daftar" class="btn-primary">
                    Buat Akun
                </button>

                <a href="index.php" class="btn-outline">Kembali</a>
            </div>

        </form>

        <p style="margin-top:20px;">
            Sudah punya akun?
            <a href="login-siswa.php">Login di sini</a>
        </p>

    </div>
</main>

</body>
</html>
