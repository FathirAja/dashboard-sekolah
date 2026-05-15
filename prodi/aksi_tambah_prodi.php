<?php
include "../koneksi.php";
$id_prodi = $_POST['id_prodi'];
$nama_prodi = $_POST['nama_prodi'];
$sql = "insert into prodi (id_prodi, nama_prodi)
    values('$id_prodi', '$nama_prodi')";
$query = mysqli_query($db_link, $sql);
if ($query) {
  header('location: dataprodi.php');
} else {
  echo "Gagal Disimpan --> <a href='tambahprodi.php'>Kembali Ke Input Data";
}
