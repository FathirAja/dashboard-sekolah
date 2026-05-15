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
$sql2 = "UPDATE nilai SET id_nilai = '$idnilai', nip = '$nip', id_kelas = '$id_kelas', id_prodi = '$id_prodi', id_mapel = '$id_mapel', nis = '$nis', UH = '$UH', UTS = '$UTS', UAS = '$UAS', NA = '$Nilai_Akhir' WHERE id_nilai = '$idnilai'";
$query = mysqli_query($db_link,$sql2);
if ($query) {
  header('location:datanilai.php');
} else {
  echo "Edit NILAI gagal --> <a href='tambahnilai.php'>KEMBALI";
}
