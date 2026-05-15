<?php
$host = "localhost";
$usename = "root";
$password = "";
$database_name = "smk";
$db_link = mysqli_connect($host, $usename, $password, $database_name);
if ($db_link) {
  echo "";
} else {
  echo "Tidak Terhubung";
}
