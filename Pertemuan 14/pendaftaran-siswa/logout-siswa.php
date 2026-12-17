
<?php
session_start();

// Menghapus seluruh data session
$_SESSION = [];

// Menghapus session
session_destroy();

// Kembali ke halaman login utama
header("Location: login.php");
exit;
?>
