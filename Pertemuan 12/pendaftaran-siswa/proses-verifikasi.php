<?php
include("cek-login.php");
include("koneksi.php");

if (!isset($_POST['verifikasi'])) {
    die("Akses tidak diizinkan.");
}

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

$status_valid = ['Menunggu', 'Diterima', 'Ditolak'];

if ($id <= 0 || !in_array($status, $status_valid, true)) {
    die("Data verifikasi tidak valid.");
}

$sql = "UPDATE calon_siswa SET status = ? WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);

mysqli_stmt_bind_param($stmt, "si", $status, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: list-siswa.php?verifikasi=berhasil");
    exit;
} else {
    echo "Verifikasi gagal: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
?>
