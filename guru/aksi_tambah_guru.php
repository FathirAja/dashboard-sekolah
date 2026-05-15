<?php
include "../koneksi.php";
$nip = $_POST['nip'];
$nama_guru = $_POST['nama_guru'];
$alamat_guru = $_POST['alamat_guru'];
$jk_guru = $_POST['jk_guru'];
$sql = "insert into guru (nip, nama_guru, alamat_guru, jk_guru)
    values('$nip', '$nama_guru', '$alamat_guru', '$jk_guru')";
$query = mysqli_query($db_link, $sql);
if ($query) {
  header('location: dataguru.php');
} else {
  echo "Gagal Disimpan --> <a href='tambahguru.php'>Kembali Ke Input Data";
}
