<?php 
include('koneksi.php');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// ===============================
// JUDUL LAPORAN
// ===============================

// Merge A1 sampai G1
$sheet->mergeCells('A1:G1');

// Isi judul
$sheet->setCellValue('A1', 'LAPORAN BUKU TAMU');

// Atur posisi judul ke tengah
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

// Tebalkan judul
$sheet->getStyle('A1')->getFont()->setBold(true);
$sheet->getStyle('A1')->getFont()->setSize(14);

// Tinggi baris judul
$sheet->getRowDimension(1)->setRowHeight(30);


// ===============================
// HEADER TABEL
// ===============================

$sheet->setCellValue('A2', 'No');
$sheet->setCellValue('B2', 'TANGGAL');
$sheet->setCellValue('C2', 'NAMA TAMU');
$sheet->setCellValue('D2', 'ALAMAT');
$sheet->setCellValue('E2', 'NO TELEPON/HP');
$sheet->setCellValue('F2', 'BERTEMU DENGAN');
$sheet->setCellValue('G2', 'KEPENTINGAN');

// Header dibuat center
$sheet->getStyle('A2:G2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2:G2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

// Header dibuat bold
$sheet->getStyle('A2:G2')->getFont()->setBold(true);

// Warna background header
$sheet->getStyle('A2:G2')->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('D9EAF7');

// Tinggi baris header
$sheet->getRowDimension(2)->setRowHeight(25);


// ===============================
// MENGAMBIL DATA
// ===============================

if (isset($_GET['cari'])) {

    $p_awal = $_GET['p_awal'];
    $p_akhir = $_GET['p_akhir'];

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku_tamu 
         WHERE tanggal BETWEEN '$p_awal' AND '$p_akhir'"
    );

} else {

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku_tamu"
    );
}


// ===============================
// MEMASUKKAN DATA KE EXCEL
// ===============================

$i = 3;
$no = 1;

while ($d = mysqli_fetch_array($data)) {

    $sheet->setCellValue('A' . $i, $no++);
    $sheet->setCellValue('B' . $i, $d['tanggal']);
    $sheet->setCellValue('C' . $i, $d['nama_tamu']);
    $sheet->setCellValue('D' . $i, $d['alamat']);
    $sheet->setCellValue('E' . $i, $d['no_hp']);
    $sheet->setCellValue('F' . $i, $d['bertemu']);
    $sheet->setCellValue('G' . $i, $d['kepentingan']);

    $i++;
}


// ===============================
// BORDER TABEL
// ===============================

$barisTerakhir = $i - 1;

$sheet->getStyle('A2:G' . $barisTerakhir)
    ->getBorders()
    ->getAllBorders()
    ->setBorderStyle(Border::BORDER_THIN);


// ===============================
// PERATAAN DATA
// ===============================

// Kolom No di tengah
$sheet->getStyle('A3:A' . $barisTerakhir)
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Kolom tanggal di tengah
$sheet->getStyle('B3:B' . $barisTerakhir)
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Kolom No HP di tengah
$sheet->getStyle('E3:E' . $barisTerakhir)
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);


// ===============================
// LEBAR KOLOM
// ===============================

$sheet->getColumnDimension('A')->setWidth(8);
$sheet->getColumnDimension('B')->setWidth(15);
$sheet->getColumnDimension('C')->setWidth(25);
$sheet->getColumnDimension('D')->setWidth(30);
$sheet->getColumnDimension('E')->setWidth(20);
$sheet->getColumnDimension('F')->setWidth(25);
$sheet->getColumnDimension('G')->setWidth(30);


// ===============================
// WRAP TEXT
// ===============================

$sheet->getStyle('A2:G' . $barisTerakhir)
    ->getAlignment()
    ->setVertical(Alignment::VERTICAL_CENTER);

$sheet->getStyle('C3:G' . $barisTerakhir)
    ->getAlignment()
    ->setWrapText(true);


// ===============================
// NAMA FILE
// ===============================

$writer = new Xlsx($spreadsheet);

$writer->save('Laporan Buku Tamu.xlsx');

echo "<script>
        window.location = 'Laporan Buku Tamu.xlsx';
      </script>";
?>