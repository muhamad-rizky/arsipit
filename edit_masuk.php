<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// ambil id dari URL dan pastikan integer
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    echo "<script>alert('ID tidak valid'); window.location='surat_masuk.php';</script>";
    exit;
}

// ambil data surat berdasarkan id menggunakan prepared statement
$stmt = $koneksi->prepare("SELECT * FROM surat_masuk WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// cek apakah data ada
if(!$data){
    echo "<script>alert('Data tidak ditemukan'); window.location='surat_masuk.php';</script>";
    exit;
}

// jika tombol update ditekan
if(isset($_POST['update'])) {

    // ambil input dan bersihkan
    $tanggal_surat = $_POST['tanggal_surat'];
    $nomor_surat = trim($_POST['nomor_surat']);
    $sifat_surat = $_POST['sifat_surat'];
    $disposisi_dari = trim($_POST['disposisi_dari']);
    $nomor_agenda_disposisi = trim($_POST['nomor_agenda_disposisi']);
    $tanggal_disposisi = $_POST['tanggal_disposisi'];
    $isi_singkat = trim($_POST['isi_singkat']);
    $catatan = trim($_POST['catatan']);
    $tindak_lanjut_katim = trim($_POST['tindak_lanjut_katim']);

    // File Upload
    $target_dir = "uploads/";
    $file_name = basename($_FILES["pdf_file"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // validasi sifat surat
    $allowed_sifat = ['Biasa','Penting','Segera','Rahasia'];
    if(!in_array($sifat_surat, $allowed_sifat)){
        echo "<script>alert('Sifat surat tidak valid');</script>";
    } else {

        // update menggunakan prepared statement
        $stmt_update = $koneksi->prepare("UPDATE surat_masuk SET 
            tanggal_surat=?, nomor_surat=?, sifat_surat=?, disposisi_dari=?, 
            nomor_agenda_disposisi=?, tanggal_disposisi=?, isi_singkat=?, 
            catatan=?, tindak_lanjut_katim=? WHERE id=?");

        $stmt_update->bind_param("sssssssssi",
            $tanggal_surat, $nomor_surat, $sifat_surat, $disposisi_dari,
            $nomor_agenda_disposisi, $tanggal_disposisi, $isi_singkat,
            $catatan, $tindak_lanjut_katim, $id
        );

        if($stmt_update->execute()){
            echo "<script>alert('Data surat berhasil diupdate!'); window.location='surat_masuk.php';</script>";
        } else {
            echo "<script>alert('Gagal mengupdate data surat!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Surat Masuk</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4 mb-4">
    <div class="card shadow p-3 p-md-4">
        <h4 class="mb-4 text-center">Edit Surat Masuk</h4>
        <form method="POST">
            <div class="row mb-3">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <label>Tanggal Surat</label>
                    <input type="date" name="tanggal_surat" class="form-control" value="<?= htmlspecialchars($data['tanggal_surat']); ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label>Nomor Surat</label>
                    <input type="text" name="nomor_surat" class="form-control" value="<?= htmlspecialchars($data['nomor_surat']); ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <label>Sifat Surat</label>
                    <select name="sifat_surat" class="form-control" required>
                        <option value="Biasa" <?= ($data['sifat_surat']=='Biasa')?'selected':''; ?>>Biasa</option>
                        <option value="Penting" <?= ($data['sifat_surat']=='Penting')?'selected':''; ?>>Penting</option>
                        <option value="Segera" <?= ($data['sifat_surat']=='Segera')?'selected':''; ?>>Segera</option>
                        <option value="Rahasia" <?= ($data['sifat_surat']=='Rahasia')?'selected':''; ?>>Rahasia</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label>Disposisi Dari</label>
                    <input type="text" name="disposisi_dari" class="form-control" value="<?= htmlspecialchars($data['disposisi_dari']); ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <label>Nomor Agenda Disposisi</label>
                    <input type="text" name="nomor_agenda_disposisi" class="form-control" value="<?= htmlspecialchars($data['nomor_agenda_disposisi']); ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label>Tanggal Disposisi</label>
                    <input type="date" name="tanggal_disposisi" class="form-control" value="<?= htmlspecialchars($data['tanggal_disposisi']); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label>Isi Singkat / Tujuan</label>
                <textarea name="isi_singkat" class="form-control"><?= htmlspecialchars($data['isi_singkat']); ?></textarea>
            </div>

            <div class="mb-3">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control"><?= htmlspecialchars($data['catatan']); ?></textarea>
            </div>

            <div class="mb-3">
                <label>Tindak Lanjut Katim</label>
                <input type="text" name="tindak_lanjut_katim" class="form-control" value="<?= htmlspecialchars($data['tindak_lanjut_katim']); ?>">
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" name="update" class="btn btn-success">Update</button>
                <a href="surat_masuk.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
