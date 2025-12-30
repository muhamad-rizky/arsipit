<?php
session_start();
include "config.php";
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Surat_Masuk_" . date('Ymd_His') . ".xls");

// ambil filter yang sama dengan halaman utama
$cari_nomor = $_GET['cari_nomor'] ?? '';
$sifat = $_GET['sifat'] ?? '';
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$tindak = $_GET['tindak'] ?? '';

$query = "SELECT * FROM surat_masuk WHERE 1";
if($cari_nomor != '') $query .= " AND nomor_surat LIKE '%$cari_nomor%'";
if($sifat != '') $query .= " AND sifat_surat = '$sifat'";
if($dari != '' && $sampai != '') $query .= " AND tanggal_disposisi BETWEEN '$dari' AND '$sampai'";
if($tindak == 'kosong') $query .= " AND (tindak_lanjut_katim IS NULL OR tindak_lanjut_katim = '')";
elseif($tindak == 'isi') $query .= " AND (tindak_lanjut_katim IS NOT NULL AND tindak_lanjut_katim <> '')";

// ✅ Urutkan dari nomor agenda terkecil ke terbesar
$query .= " ORDER BY nomor_agenda_disposisi ASC";
$result = mysqli_query($conn, $query);

// tampilkan data dalam format tabel HTML (dibaca Excel otomatis)
echo "<table border='1'>
<tr>
<th>No</th>
<th>Tanggal Surat</th>
<th>Nomor Surat</th>
<th>Sifat Surat</th>
<th>Disposisi Dari</th>
<th>Nomor Agenda</th>
<th>Tanggal Disposisi</th>
<th>Isi Singkat</th>
<th>Catatan</th>
<th>Tindak Lanjut Katim</th>
</tr>";

$no = 1;
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$no}</td>
    <td>{$row['tanggal_surat']}</td>
    <td>{$row['nomor_surat']}</td>
    <td>{$row['sifat_surat']}</td>
    <td>{$row['disposisi_dari']}</td>
    <td>{$row['nomor_agenda_disposisi']}</td>
    <td>{$row['tanggal_disposisi']}</td>
    <td>{$row['isi_singkat']}</td>
    <td>{$row['catatan']}</td>
    <td>{$row['tindak_lanjut_katim']}</td>
    </tr>";
    $no++;
}
echo "</table>";
?>
