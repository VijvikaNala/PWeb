<?php
session_start();

// Menghapus session khusus siswa
unset($_SESSION['siswa_id']);
unset($_SESSION['siswa_username']);
unset($_SESSION['pendaftaran_baru']);

// Membuat ID session baru
session_regenerate_id(true);

// Kembali ke halaman login siswa
header("Location: login-siswa.php");
exit;
?>
