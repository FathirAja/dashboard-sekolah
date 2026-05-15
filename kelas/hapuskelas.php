<?php
include '../koneksi.php';

$id_kelas = $_GET['id'];
$sql = "DELETE FROM kelas WHERE id_kelas = '$id_kelas'";
$result = mysqli_query($db_link, $sql);
if ($result) {
  header('Location: datakelas.php');
} else {
  echo "hapus KELAS Gagal";
}
