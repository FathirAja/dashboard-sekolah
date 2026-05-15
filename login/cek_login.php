<?php
session_start();
include '../koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username == '' || $password == '') {
  echo "<script>
            alert('Username dan password wajib diisi!');
            window.location='login.php';
          </script>";
  exit;
}

// gunakan prepared statement
$stmt = mysqli_prepare($db_link, "SELECT * FROM login WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($data = mysqli_fetch_assoc($result)) {

  // kalau password masih plain text
  if ($password === $data['password']) {

    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: ../dashboard.php");
    exit;
  } else {
    echo "<script>
                alert('Password salah!');
                window.location='login.php';
              </script>";
  }
} else {
  echo "<script>
            alert('Username tidak ditemukan!');
            window.location='login.php';
          </script>";
}
