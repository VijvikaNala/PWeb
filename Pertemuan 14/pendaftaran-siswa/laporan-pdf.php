
<?php
include("koneksi.php");
require("fpdf/fpdf.php");

// Membuat objek PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Judul laporan
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, 'LAPORAN DATA CALON SISWA', 0, 1, 'C');

$pdf->Ln(5);

// Header tabel
$pdf->SetFont('Arial', 'B', 9);

$pdf->Cell(10, 10, 'No', 1, 0, 'C');
$pdf->Cell(45, 10, 'Nama', 1, 0, 'C');
$pdf->Cell(35, 10, 'Jenis Kelamin', 1, 0, 'C');
$pdf->Cell(35, 10, 'Agama', 1, 0, 'C');
$pdf->Cell(65, 10, 'Sekolah Asal', 1, 1, 'C');

// Mengambil data dari database
$query = mysqli_query($db, "SELECT * FROM calon_siswa");

$pdf->SetFont('Arial', '', 9);

$no = 1;

while ($data = mysqli_fetch_assoc($query)) {
    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    $pdf->Cell(45, 10, $data['nama'], 1, 0);
    $pdf->Cell(35, 10, $data['jenis_kelamin'], 1, 0);
    $pdf->Cell(35, 10, $data['agama'], 1, 0);
    $pdf->Cell(65, 10, $data['sekolah_asal'], 1, 1);
}

// Menghasilkan PDF
$pdf->Output('I', 'laporan-calon-siswa.pdf');
?>
