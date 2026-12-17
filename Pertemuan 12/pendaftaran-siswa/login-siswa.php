<?php
session_start();
include("koneksi.php");

$error = "";
$pesan = "";

if (isset($_GET['registrasi']) && $_GET['registrasi'] == 'berhasil') {
    $pesan = "Akun berhasil dibuat! Silakan login.";
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Mencari akun berdasarkan username
    $sql = "SELECT id, username, password
            FROM akun_siswa
            WHERE username = ?";

    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $siswa = mysqli_fetch_assoc($result);

    // Memeriksa password
    if ($siswa && password_verify($password, $siswa['password'])) {
        session_regenerate_id(true);

        $_SESSION['siswa_id'] = $siswa['id'];
        $_SESSION['siswa_username'] = $siswa['username'];

        header("Location: dashboard-siswa.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | SMK Nusantara</title>
    <link rel="stylesheet" href="/pendaftaran-siswa/css/style.css?v=2">
</head>

<body>

<main class="form-page">
    <div class="form-container">

        <div class="form-heading">
            <span class="subtitle">PPDB ONLINE SMK NUSANTARA</span>
            <h1>Login Siswa</h1>
            <p>Masuk menggunakan akun yang sudah kamu daftarkan.</p>
        </div>

        <?php if ($pesan != ""): ?>
            <p style="color:green; margin-bottom:15px;">
                <?php echo htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <p style="color:red; margin-bottom:15px;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" name="login" class="btn-primary">
                    Login
                </button>

                <a href="index.php" class="btn-outline">
                    Kembali
                </a>
            </div>

        </form>

        <p style="margin-top:20px;">
            Belum punya akun?
            <a href="registrasi-siswa.php">Registrasi di sini</a>
        </p>

    </div>
</main>

</body>
</html>
