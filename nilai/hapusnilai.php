<?php
include '../koneksi.php';

$id_nilai = $_GET['id'];
$sql = "DELETE FROM nilai WHERE id_nilai = '$id_nilai'";
$result = mysqli_query($db_link, $sql);
if ($result) {
  header('Location: datanilai.php');
} else {
  echo "hapus NILAI Gagal";
}
