<?php
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO login (username, password)
        VALUES ('$username', '$password')";

if (mysqli_query($db_link, $sql)) {
  echo "<script>
            alert('Akun berhasil dibuat!');
            window.location='login.php';
          </script>";
} else {
  echo "Gagal daftar";
}
