<?php
include '../koneksi.php';

$nip = $_GET['id'];
$sql = "SELECT * FROM guru WHERE nip='$nip'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>EDIT DATA GURU</title>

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
      border: none;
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
    <h2 class="text-center">EDIT DATA GURU</h2>
    <hr>

    <form action="aksi_edit_guru.php?id=<?php echo $nip; ?>" method="POST">

      <div class="mb-3">
        <label>NIP</label>
        <input type="text" name="nip" class="form-control" value="<?php echo $data['nip']; ?>" readonly>
      </div>

      <div class="mb-3">
        <label>NAMA</label>
        <input type="text" name="nama_guru" class="form-control" value="<?php echo $data['nama_guru']; ?>" required>
      </div>

      <div class="mb-3">
        <label>ALAMAT</label>
        <input type="text" name="alamat_guru" class="form-control" value="<?php echo $data['alamat_guru']; ?>" required>
      </div>

      <div class="mb-3">
        <label>JENIS KELAMIN</label><br>
        <input type="text" name="jk_guru" id="jk_guru" value="<?php echo $data['jk_guru']; ?>" disabled>
        <input type="radio" name="jk_guru" id="jk_pria" value="Pria"
          <?php if ($data['jk_guru'] == "Pria") echo "checked"; ?>>
        <label for="jk_pria">Pria</label>

        <input type="radio" name="jk_guru" id="jk_wanita" value="Wanita"
          <?php if ($data['jk_guru'] == "Wanita") echo "checked"; ?>>
        <label for="jk_wanita">Wanita</label>
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="dataguru.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>