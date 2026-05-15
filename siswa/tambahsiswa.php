<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>TAMBAH DATA SISWA</title>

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
    <h2 class="text-center">TAMBAH DATA SISWA</h2>
    <hr>

    <form action="aksi_tambah_siswa.php" method="POST">

      <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>NAMA</label>
        <input type="text" name="nama_siswa" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>ALAMAT</label>
        <textarea name="alamat_siswa" class="form-control" required></textarea>
      </div>

      <div class="mb-3">
        <label>JENIS KELAMIN</label><br>
        <input type="text" name="jk_siswa" id="jk_siswa" disabled>
        <input type="radio" name="jk_siswa" id="jk_pria" value="Pria" required>
        <label for="jk_pria">Pria</label>

        <input type="radio" name="jk_siswa" id="jk_wanita" value="Wanita">
        <label for="jk_wanita">Wanita</label>
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datasiswa.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>