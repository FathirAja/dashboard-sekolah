<?php
include '../koneksi.php';

$nis = $_GET['id'];
$sql = "SELECT * FROM siswa WHERE nis='$nis'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>EDIT DATA SISWA</title>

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

    .btn-matcha {
      background-color: #a8cbb7;
      color: white;
      border-radius: 8px;
    }

    .btn-cancel {
      background-color: #ffcad4;
      color: #b00020;
    }
  </style>
</head>

<body>

  <div class="box">
    <h2 class="text-center">EDIT DATA SISWA</h2>
    <hr>

    <form action="aksi_edit_siswa.php?id=<?php echo $nis; ?>" method="POST">

      <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control"
          value="<?php echo $data['nis']; ?>" readonly>
      </div>

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama_siswa" class="form-control"
          value="<?php echo $data['nama_siswa']; ?>" required>
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat_siswa" class="form-control"
          value="<?php echo $data['alamat_siswa']; ?>" required>
      </div>

      <div class="mb-3">
        <label>Jenis Kelamin</label><br>
        <input type="text" name="jk_siswa" class="form-control"
          value="<?php echo $data['jk_siswa']; ?>" disabled>
        <input type="radio" name="jk_siswa" value="Pria"
          <?php if ($data['jk_siswa'] == "Pria") echo "checked"; ?>> Pria

        <input type="radio" name="jk_siswa" value="Wanita"
          <?php if ($data['jk_siswa'] == "Wanita") echo "checked"; ?>> Wanita

      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datasiswa.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>