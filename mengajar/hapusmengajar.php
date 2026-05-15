<?php
    include "../koneksi.php";

    $idmengajar = $_GET['id'];
    $sql = "DELETE FROM mengajar WHERE id_mengajar = '$idmengajar'";
    $query = mysqli_query($db_link,$sql);
    if($query)
    {
        header('location:datamengajar.php');
    }
    else
    {
        echo "hapus Mengajar Gagal";
    }
?>