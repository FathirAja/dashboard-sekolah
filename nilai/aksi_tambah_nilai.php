<?php
include "../koneksi.php";
$idnilai = $_POST['id_nilai'];
$nip = $_POST['nip'];
$id_kelas = $_POST['id_kelas'];
$id_prodi = $_POST['id_prodi'];
$id_mapel = $_POST['id_mapel'];
$nis = $_POST['nis'];
$UH = $_POST['UH'];
$UTS = $_POST['UTS'];
$UAS = $_POST['UAS'];
$Nilai_Akhir = $_POST['NA'];
$sql = "insert into nilai (id_nilai, nip, id_kelas, id_prodi, id_mapel, nis, UH, UTS, UAS, NA)
    values($idnilai, '$nip', '$id_kelas', '$id_prodi', '$id_mapel', '$nis', '$UH', '$UTS', '$UAS', '$Nilai_Akhir')";
$query = mysqli_query($db_link, $sql);
if ($query) {
  header('location: datanilai.php');
} else {
  echo "Gagal Disimpan --> <a href='tambahnilai.php'>Kembali Ke Input Data";
}
