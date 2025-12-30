<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM surat_masuk ORDER BY id DESC");

echo '<table class="table table-bordered table-striped align-middle">';
echo '<thead class="table-dark">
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
            <th>File</th>
            <th>Aksi</th>
        </tr>
      </thead>';
echo '<tbody>';

$no = 1;
while($data = mysqli_fetch_assoc($query)){
    echo '<tr>';
    echo '<td>'.$no++.'</td>';
    echo '<td>'.$data['tanggal_surat'].'</td>';
    echo '<td>'.$data['nomor_surat'].'</td>';
    echo '<td>'.$data['sifat_surat'].'</td>';
    echo '<td>'.$data['disposisi_dari'].'</td>';
    echo '<td>'.$data['nomor_agenda'].'</td>';
    echo '<td>'.$data['tanggal_disposisi'].'</td>';
    echo '<td>'.$data['isi_singkat'].'</td>';
    echo '<td>'.$data['catatan'].'</td>';
    echo '<td>'.$data['tindak_lanjut'].'</td>';
    echo '<td>';
    if (!empty($data['link_drive'])) {
        echo '<a href="'.$data['link_drive'].'" target="_blank">Lihat</a>';
    } else {
        echo '-';
    }
    echo '</td>';
    echo '<td>
            <a href="edit_masuk.php?id='.$data['id'].'" class="btn btn-sm btn-warning">Edit</a>
            <a href="hapus_masuk.php?id='.$data['id'].'" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin hapus?\')">Hapus</a>
          </td>';
    echo '</tr>';
}
echo '</tbody>';
echo '</table>';
?>
