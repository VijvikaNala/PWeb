<?php
include("koneksi.php");

$username = "admin";
$password = password_hash("vika", PASSWORD_DEFAULT);

$sql = "UPDATE admin SET password = ? WHERE username = ?";
$stmt = mysqli_prepare($db, $sql);

mysqli_stmt_bind_param($stmt, "ss", $password, $username);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        echo "Password admin berhasil diperbarui!";
    }
} else {
    echo "Gagal: " . mysqli_error($db);
}

mysqli_stmt_close($stmt);
mysqli_close($db);
?>
