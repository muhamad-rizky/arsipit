<?php
session_start();
include "config.php";
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Header untuk download Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Surat_Keluar_" . date('Ymd_His') . ".xls");

// Ambil filter pencarian
$cari = $_GET['cari'] ?? '';

// Query data sesuai filter
$query = "SELECT * FROM surat_keluar 
          WHERE nomor_surat LIKE '%$cari%' OR kepada LIKE '%$cari%' 
          ORDER BY tanggal_surat DESC";

$result = mysqli_query($conn, $query);

// Cetak data ke Excel
echo "<table border='1'>
<tr>
<th>No</th>
<th>Tanggal Surat</th>
<th>Nomor Surat</th>
<th>Isi Singkat</th>
<th>Kepada</th>
<th>Keterangan</th>
</tr>";

$no = 1;
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$no}</td>
    <td>{$row['tanggal_surat']}</td>
    <td>{$row['nomor_surat']}</td>
    <td>{$row['isi_singkat']}</td>
    <td>{$row['kepada']}</td>
    <td>{$row['keterangan']}</td>
    </tr>";
    $no++;
}
echo "</table>";
?>
