<?php
// Konfigurasi database
$host = "localhost";       // biasanya localhost
$user = "root";            // default user XAMPP
$pass = "";                // default XAMPP kosong
$db   = "arsipit";         // ganti sesuai nama database kamu

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit;
}
?>
