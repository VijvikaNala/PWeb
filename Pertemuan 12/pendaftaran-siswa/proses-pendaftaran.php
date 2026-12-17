<?php
include("cek-login-siswa.php");
include("koneksi.php");

if (isset($_POST['daftar'])) {

    // Mengambil ID akun siswa yang sedang login
    $akun_siswa_id = (int) $_SESSION['siswa_id'];

    // Memeriksa apakah akun sudah pernah mendaftar
    $cek_sql = "SELECT id FROM calon_siswa WHERE akun_siswa_id = ?";
    $cek_stmt = mysqli_prepare($db, $cek_sql);
    mysqli_stmt_bind_param($cek_stmt, "i", $akun_siswa_id);
    mysqli_stmt_execute($cek_stmt);

    $cek_result = mysqli_stmt_get_result($cek_stmt);

    if (mysqli_num_rows($cek_result) > 0) {
        die("Akun ini sudah memiliki data pendaftaran.");
    }

    mysqli_stmt_close($cek_stmt);

    // Mengambil data dari formulir
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = trim($_POST['sekolah_asal']);

    // Memeriksa apakah foto sudah dipilih
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        die("Foto gagal diunggah. Silakan pilih foto kembali.");
    }

    $foto = $_FILES['foto'];

    // Memeriksa ukuran foto (maksimal 2 MB)
    if ($foto['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    // Memeriksa apakah file benar-benar gambar
    $info_gambar = getimagesize($foto['tmp_name']);

    if ($info_gambar === false) {
        die("File yang diunggah bukan gambar yang valid.");
    }

    // Memeriksa format gambar berdasarkan MIME type
    $format_diizinkan = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    $mime = $info_gambar['mime'];

    if (!isset($format_diizinkan[$mime])) {
        die("Format foto harus JPG, JPEG, atau PNG.");
    }

    // Membuat nama file foto secara acak
    $ekstensi = $format_diizinkan[$mime];
    $nama_foto = bin2hex(random_bytes(16)) . "." . $ekstensi;

    // Menentukan lokasi penyimpanan foto
    $folder_foto = __DIR__ . "/images/";
    $lokasi_foto = $folder_foto . $nama_foto;

    // Memastikan folder images tersedia
    if (!is_dir($folder_foto)) {
        die("Folder penyimpanan foto tidak ditemukan.");
    }

    // Memindahkan foto ke folder images
    if (!move_uploaded_file($foto['tmp_name'], $lokasi_foto)) {
        die("Foto gagal disimpan ke folder images.");
    }

    // Membuat nomor pendaftaran dan kode akses
    $nomor_pendaftaran = "PPDB-" . date("Y") . "-" . random_int(100000, 999999);
    $kode_akses = bin2hex(random_bytes(16));
    $status = "Menunggu";

    // Menyimpan data pendaftaran beserta nama foto
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal,
             status, nomor_pendaftaran, kode_akses, foto, akun_siswa_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssi",
        $nama,
        $alamat,
        $jenis_kelamin,
        $agama,
        $sekolah_asal,
        $status,
        $nomor_pendaftaran,
        $kode_akses,
        $nama_foto,
        $akun_siswa_id
    );

    if (mysqli_stmt_execute($stmt)) {

        // Menyimpan informasi pendaftaran ke session
        $_SESSION['pendaftaran_baru'] = [
            'nomor_pendaftaran' => $nomor_pendaftaran,
            'kode_akses' => $kode_akses
        ];

        header("Location: pendaftaran-berhasil.php");
        exit;

    } else {

        // Menghapus foto jika data gagal disimpan
        if (file_exists($lokasi_foto)) {
            unlink($lokasi_foto);
        }

        echo "Pendaftaran gagal: " .
             htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

} else {
    die("Akses tidak diizinkan.");
}
?>
