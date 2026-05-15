<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f8f4;
      font-family: 'Segoe UI', sans-serif;
    }

    .box {
      width: 85%;
      margin: 40px auto;
      background-color: #ffffff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    h2 {
      color: #5f7f6b;
    }

    hr {
      border: 1px solid #cfe3d5;
    }

    .btn-matcha {
      background-color: #a8cbb7;
      border: none;
      color: white;
      border-radius: 8px;
      padding: 8px 15px;
      transition: 0.3s;
    }

    .btn-matcha:hover {
      background-color: #8fb8a5;
    }

    table {
      margin-top: 15px;
    }

    thead {
      background-color: #cfe3d5;
      color: #4f6f5f;
    }

    tr:nth-child(even) {
      background-color: #f7fbf8;
    }

    a {
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 6px;
    }

    a[href*="edit"] {
      background-color: #b7e4c7;
      color: #2d6a4f;
    }

    a[href*="hapus"] {
      background-color: #ffcad4;
      color: #b00020;
    }
  </style>
</head>

<body>

  <div class="box">
    <h2 class="text-center">DATA GURU</h2>
    <hr>

    <div class="text-center mb-3">
      <a href="../dashboard.php" class="btn btn-success">
        Dashboard
      </a>
      <input type="button" value="Tambah Data" class="btn btn-success" onClick="location.href='tambahguru.php'">
    </div>

    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <td>NIP</td>
          <td>NAMA</td>
          <td>ALAMAT</td>
          <td>JENIS KELAMIN</td>
          <td>AKSI</td>
        </tr>
      </thead>

      <?php
      $sql = "SELECT * FROM guru";
      $query = mysqli_query($db_link, $sql);
      while ($data = mysqli_fetch_array($query)) {
      ?>
        <tr>
          <td><?php echo $data['nip']; ?></td>
          <td><?php echo $data['nama_guru']; ?></td>
          <td><?php echo $data['alamat_guru']; ?></td>
          <td><?php echo $data['jk_guru']; ?></td>
          <td>
            <a href="editguru.php?id=<?php echo $data['nip']; ?>">EDIT</a>
            <a href="hapusguru.php?id=<?php echo $data['nip']; ?>" onClick="return confirm('Anda yakin?')">HAPUS</a>
          </td>
        </tr>
      <?php } ?>
    </table>
  </div>

</body>

</html>