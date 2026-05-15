<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TAMBAH DATA GURU</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f8f4;
      font-family: 'Segoe UI', sans-serif;
    }

    .box {
      width: 50%;
      margin: 50px auto;
      background: #ffffff;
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

    label {
      font-weight: 500;
      color: #4f6f5f;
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

    .btn-cancel {
      background-color: #ffcad4;
      border: none;
      color: #b00020;
      border-radius: 8px;
      padding: 8px 15px;
    }
  </style>
</head>

<body>

  <div class="box">
    <h2 class="text-center">TAMBAH DATA GURU</h2>
    <hr>

    <form action="aksi_tambah_guru.php" method="POST">

      <div class="mb-3">
        <label>NIP</label>
        <input type="text" name="nip" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>NAMA</label>
        <input type="text" name="nama_guru" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>ALAMAT</label>
        <input type="text" name="alamat_guru" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>JENIS KELAMIN</label><br>
        <input type="text" name="jk_guru" id="jk_guru" disabled>
        <input type="radio" name="jk_guru" value="Pria" required> Pria
        <input type="radio" name="jk_guru" value="Wanita"> Wanita
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="dataguru.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>