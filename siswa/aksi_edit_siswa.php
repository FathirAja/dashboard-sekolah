<?php 
include "../koneksi.php";
$nis=$_POST['nis'];
$nama=$_POST['nama_siswa'];
$alamat=$_POST['alamat_siswa'];
$jk=$_POST['jk_siswa'];

$sql2 = "UPDATE siswa SET nis = '$nis', nama_siswa = '$nama', alamat_siswa = '$alamat', jk_siswa = '$jk' WHERE nis = '$nis'";
$query = mysqli_query($db_link,$sql2);
if($query)
  {
    header('location:datasiswa.php');
  }
  else
  {
    echo "Edit SISWA gagal --> <a href='tambahsiswa.php'>KEMBALI";
  }
?>