<?php
    include "../koneksi.php";
    $idmengajar=$_POST['id_mengajar'];
    $nip=$_POST['nip'];
    $kelas=$_POST['id_kelas'];
    $idprodi=$_POST['id_prodi'];
    $mapel=$_POST['id_mapel'];
    $sql = "insert into mengajar (id_mengajar,nip,id_kelas,id_prodi,id_mapel)
    values('$idmengajar', '$nip', '$kelas', '$idprodi','$mapel')";
    $query =mysqli_query($db_link, $sql);
    if($query)
    {
        header('location: datamengajar.php');
    }
    else
    {
    echo "Gagal Disimpan --> <a href='tambahmengajar.php'>Kembali Ke Input Data";
    } 
?>