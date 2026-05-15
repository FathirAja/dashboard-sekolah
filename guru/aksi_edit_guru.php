<?php
include "../koneksi.php";
$nip = $_POST['nip'];
$nama_guru = $_POST['nama_guru'];
$alamat = $_POST['alamat_guru'];
$jk = $_POST['jk_guru'];

$sql2 = "UPDATE guru SET nip = '$nip', nama_guru = '$nama_guru', alamat_guru = '$alamat', jk_guru = '$jk' WHERE nip = '$nip'";
$query = mysqli_query($db_link, $sql2);
if ($query) {
  header('location:dataguru.php');
} else {
  echo "Edit GURU gagal --> <a href='tambahguru.php'>KEMBALI";
}
