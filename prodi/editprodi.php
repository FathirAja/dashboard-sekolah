<?php
include '../koneksi.php';

$id_prodi = $_GET['id'];
$sql = "SELECT * FROM prodi WHERE id_prodi='$id_prodi'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>EDIT DATA PRODI</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f8f4;
      font-family: 'Segoe UI', sans-serif;
    }

    .box {
      width: 50%;
      margin: 50px auto;
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    h2 {
      color: #5f7f6b;
    }

    .btn-matcha {
      background-color: #a8cbb7;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 15px;
    }

    .btn-cancel {
      background-color: #ffcad4;
      color: #b00020;
      border-radius: 8px;
      padding: 8px 15px;
    }
  </style>
</head>

<body>

  <div class="box">
    <h2 class="text-center">EDIT DATA PRODI</h2>
    <hr>

    <form action="aksi_edit_prodi.php?id=<?php echo $id_prodi; ?>" method="POST">

      <div class="mb-3">
        <label>ID PRODI</label>
        <input type="text" name="id_prodi" class="form-control"
          value="<?php echo $data['id_prodi']; ?>" readonly>
      </div>

      <div class="mb-3">
        <label>NAMA PRODI</label>
        <input type="text" name="nama_prodi" class="form-control"
          value="<?php echo $data['nama_prodi']; ?>" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="dataprodi.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>