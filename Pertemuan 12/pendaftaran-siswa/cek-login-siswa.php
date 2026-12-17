<?php
session_start();

// Memeriksa apakah siswa sudah login
if (!isset($_SESSION['siswa_id'])) {
    header("Location: login-siswa.php");
    exit;
}
?>
