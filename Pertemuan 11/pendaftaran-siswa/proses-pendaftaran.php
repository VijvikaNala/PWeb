
<?php
session_start();

include("koneksi.php");

if (isset($_POST['daftar'])) {

    // Mengambil data dari formulir
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = $_POST['sekolah_asal'];

    // Membuat nomor pendaftaran otomatis
    $nomor_pendaftaran = "PPDB-" . date("Y") . "-" . random_int(100000, 999999);

    // Membuat kode akses acak
    $kode_akses = bin2hex(random_bytes(16));

    // Status awal pendaftaran
    $status = "Menunggu";

    // Query penyimpanan data
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal,
             status, nomor_pendaftaran, kode_akses)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssss",
        $nama,
        $alamat,
        $jenis_kelamin,
        $agama,
        $sekolah_asal,
        $status,
        $nomor_pendaftaran,
        $kode_akses
    );

    if (mysqli_stmt_execute($stmt)) {

        // Menyimpan informasi pendaftaran sementara
        $_SESSION['pendaftaran_baru'] = [
            'nomor_pendaftaran' => $nomor_pendaftaran,
            'kode_akses' => $kode_akses
        ];

        header('Location: pendaftaran-berhasil.php');
        exit;

    } else {
        echo "Pendaftaran gagal: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {
    die("Akses dilarang...");
}
?>
