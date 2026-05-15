<?php
include "../koneksi.php";
$id_kelas = $_POST['id_kelas'];
$nama_kelas = $_POST['nama_kelas'];
$sql = "insert into kelas (id_kelas, nama_kelas)
    values('$id_kelas', '$nama_kelas')";
$query = mysqli_query($db_link, $sql);
if ($query) {
  header('location: datakelas.php');
} else {
  echo "Gagal Disimpan --> <a href='tambahkelas.php'>Kembali Ke Input Data";
}
