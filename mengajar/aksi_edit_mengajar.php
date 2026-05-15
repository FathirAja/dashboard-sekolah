<?php
include "../koneksi.php";
$idmengajar=$_POST['id_mengajar'];
$nip=$_POST['nip'];
$kelas=$_POST['id_kelas'];
$idprodi=$_POST['id_prodi'];
$mapel=$_POST['id_mapel'];


$sql2 = "UPDATE mengajar SET id_mengajar = '$idmengajar', nip = '$nip', id_kelas = '$kelas', id_prodi = '$idprodi', id_mapel = '$mapel' WHERE id_mengajar = '$idmengajar'";
$query = mysqli_query($db_link,$sql2);
if ($query) {
    header('location:datamengajar.php');
}
else
{
    echo "Edit MENGAJAR gagal --> <a href='tambahmengajar.php'>KEMBALI";
}