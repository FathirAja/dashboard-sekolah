<?php
include '../koneksi.php';

$id_prodi = $_GET['id'];
$sql = "DELETE FROM prodi WHERE id_prodi = '$id_prodi'";
$result = mysqli_query($db_link, $sql);
if ($result) {
  header('Location: dataprodi.php');
} else {
  echo "hapus PRODI Gagal";
}
