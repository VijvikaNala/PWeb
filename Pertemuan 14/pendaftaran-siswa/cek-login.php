
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika bukan admin, periksa apakah pengguna adalah siswa
if (!isset($_SESSION['admin'])) {

    if (isset($_SESSION['siswa_id'])) {
        header("Location: dashboard-siswa.php");
    } else {
        header("Location: login.php");
    }

    exit;
}
?>
