<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login/login.php");
  exit;
}
include 'koneksi.php';

// total data
$total_guru      = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM guru"));
$total_siswa     = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM siswa"));
$total_kelas     = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM kelas"));
$total_prodi     = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM prodi"));
$total_mapel     = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM mapel"));
$total_mengajar  = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM mengajar"));
$total_nilai     = mysqli_num_rows(mysqli_query($db_link, "SELECT * FROM nilai"));
?>
<!DOCTYPE html>
<html>

<head>
  <title>Dashboard Sekolah</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f7f1;
    }

    .main-layout {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 260px;
      background: white;
      padding: 25px;
      box-sizing: border-box;
      border-right: 1px solid #e6eee0;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.03);
    }

    .sidebar h1 {
      color: #3f4d3a;
      margin: 0;
      font-size: 28px;
      margin-bottom: 10px;
    }

    #datetime {
      color: #4e6148;
      margin-top: 10px;
      font-size: 14px;
    }

    .sidebar-menu a {
      display: block;
      text-decoration: none;
      color: #4e6148;
      background: #eef5ea;
      padding: 14px;
      border-radius: 10px;
      margin-bottom: 12px;
      transition: 0.2s ease;
      font-weight: 600;
    }

    .sidebar-menu a:hover {
      background: #dce8d3;
    }

    .logout-box {
      margin-top: 15px;
      padding-top: 10px;
    }

    .logout-box a {
      display: block;
      text-align: center;
      background: linear-gradient(135deg, #ff4d4d, #c0392b);
      color: white;
      padding: 10px;
      border-radius: 10px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .logout-box a:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, #ff6b6b, #e74c3c);
    }

    .content {
      flex: 1;
      padding: 40px;
      background: #f7faf5;
    }

    .content-header {
      margin-bottom: 25px;
    }

    .content-header h2 {
      margin: 0;
      font-size: 32px;
      color: #3f4d3a;
    }

    .content-header p {
      margin-top: 6px;
      color: #7a8b73;
      font-size: 15px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 25px;
    }

    .card {
      background: white;
      border-radius: 16px;
      padding: 25px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: 0.25s ease;
      border: 1px solid #edf2e8;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .card h3 {
      margin: 0;
      font-size: 18px;
      color: #6b7d63;
      font-weight: 600;
    }

    .card h2 {
      margin-top: 15px;
      font-size: 42px;
      color: #3f4d3a;
      font-weight: bold;
    }

    .profile-sidebar {
      display: block;
      text-decoration: none;
      color: inherit;
      cursor: pointer;
      transition: 0.2s;
      padding: 10px;
      border-radius: 10px;
      text-align: center;
    }

    .profile-sidebar:hover {
      background: #eef5ea;
    }

    .profile-sidebar img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 8px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    .profile-sidebar h4 {
      margin: 5px 0 2px;
      font-size: 15px;
      color: #3f4d3a;
    }

    .profile-sidebar p {
      font-size: 12px;
      color: #7a8b73;
      margin: 0;
    }


  </style>

  <script>
    function updateDateTime() {
      const now = new Date();
      const hari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
      const bulan = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
      let hasil = `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()} | ${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}:${String(now.getSeconds()).padStart(2,'0')}`;
      document.getElementById("datetime").innerHTML = hasil;
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();
  </script>
</head>

<body>
  <div class="main-layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
      <h1>DASHBOARD DATA SEKOLAH</h1>
      <p id="datetime"></p>

      <div class="sidebar-menu">
        <a href="guru/dataguru.php">Data Guru</a>
        <a href="siswa/datasiswa.php">Data Siswa</a>
        <a href="kelas/datakelas.php">Data Kelas</a>
        <a href="prodi/dataprodi.php">Data Prodi</a>
        <a href="mapel/datamapel.php">Data Mapel</a>
        <a href="mengajar/datamengajar.php">Data Mengajar</a>
        <a href="nilai/datanilai.php">Data Nilai</a>

        <a href="developer.php" class="profile-sidebar" style="background:transparent;">
          <img src="profile.JPG" alt="foto profil">
          <h4>Fathir</h4>
          <p>Developer</p>
        </a>

        <div class="logout-box">
          <a href="login/logout.php" onclick="return confirm('Yakin mau logout?')">Logout</a>
        </div>
      </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
      <div class="content-header">
        <h2>Ringkasan Data</h2>
        <p>Informasi jumlah data sekolah saat ini</p>
      </div>

      <div class="cards">
        <div class="card"><h3>Guru</h3><h2><?php echo $total_guru; ?></h2></div>
        <div class="card"><h3>Siswa</h3><h2><?php echo $total_siswa; ?></h2></div>
        <div class="card"><h3>Kelas</h3><h2><?php echo $total_kelas; ?></h2></div>
        <div class="card"><h3>Prodi</h3><h2><?php echo $total_prodi; ?></h2></div>
        <div class="card"><h3>Mapel</h3><h2><?php echo $total_mapel; ?></h2></div>
        <div class="card"><h3>Mengajar</h3><h2><?php echo $total_mengajar; ?></h2></div>
        <div class="card"><h3>Nilai</h3><h2><?php echo $total_nilai; ?></h2></div>
      </div>


    </div>

  </div>
</body>

</html>
