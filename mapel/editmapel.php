<?php
include '../koneksi.php';

$id_mapel = $_GET['id'];
$sql = "SELECT * FROM mapel WHERE id_mapel='$id_mapel'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>EDIT DATA MAPEL</title>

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
    }
  </style>
</head>

<body>

  <div class="box">
    <h2 class="text-center">EDIT DATA MAPEL</h2>
    <hr>

    <form action="aksi_edit_mapel.php?id=<?php echo $id_mapel; ?>" method="POST">

      <div class="mb-3">
        <label>ID MAPEL</label>
        <input type="text" name="id_mapel" class="form-control"
          value="<?php echo $data['id_mapel']; ?>" readonly>
      </div>

      <div class="mb-3">
        <label>NAMA MAPEL</label>
        <input type="text" name="nama_mapel" class="form-control"
          value="<?php echo $data['nama_mapel']; ?>" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datamapel.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>