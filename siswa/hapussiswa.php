<?php 
include '../koneksi.php';

$nis = $_GET['id'];
$sql = "DELETE FROM siswa WHERE nis = '$nis'";
$result = mysqli_query($db_link, $sql);
if ($result) {
    header('Location: datasiswa.php');
} else {
    echo "hapus Siswa Gagal";
}

?>