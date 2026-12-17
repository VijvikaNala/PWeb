
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika bukan siswa, periksa apakah pengguna adalah admin
if (!isset($_SESSION['siswa_id'])) {

    if (isset($_SESSION['admin'])) {
        header("Location: dashboard.php");
    } else {
        header("Location: login.php");
    }

    exit;
}
?>
