<?php
include '../koneksi.php';

$nip = $_GET['id'];
$sql = "DELETE FROM guru WHERE nip = '$nip'";
$result = mysqli_query($db_link, $sql);
if ($result) {
  header('Location: dataguru.php');
} else {
  echo "hapus GURU Gagal";
}
