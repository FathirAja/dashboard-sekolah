<?php
include '../koneksi.php';

$id_mapel = $_GET['id'];
$sql = "DELETE FROM mapel WHERE id_mapel = '$id_mapel'";
$result = mysqli_query($db_link, $sql);
if ($result) {
  header('Location: datamapel.php');
} else {
  echo "hapus MAPEL Gagal";
}
