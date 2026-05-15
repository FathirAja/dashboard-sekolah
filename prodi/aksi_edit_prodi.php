<?php
include "../koneksi.php";
$id_prodi = $_POST['id_prodi'];
$nama_prodi = $_POST['nama_prodi'];

$sql2 = "UPDATE prodi SET id_prodi = '$id_prodi', nama_prodi = '$nama_prodi' WHERE id_prodi = '$id_prodi'";
$query = mysqli_query($db_link, $sql2);
if ($query) {
  header('location:dataprodi.php');
} else {
  echo "Edit PRODI gagal --> <a href='tambahprodi.php'>KEMBALI";
}
