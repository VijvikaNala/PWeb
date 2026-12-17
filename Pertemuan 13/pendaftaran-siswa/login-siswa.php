
<?php
if (isset($_GET['registrasi']) && $_GET['registrasi'] == 'berhasil') {
    header("Location: login.php?registrasi=berhasil");
} else {
    header("Location: login.php");
}

exit;
?>
