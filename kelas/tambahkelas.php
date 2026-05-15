<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TAMBAH DATA KELAS</title>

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
      border: none;
      color: white;
      border-radius: 8px;
      padding: 8px 15px;
    }

    .btn-cancel {
      background-color: #ffcad4;
      border: none;
      color: #b00020;
      border-radius: 8px;
      padding: 8px 15px;
    }
  </style>

  <script>
    function gabungKelas() {
      var kelas = document.getElementById("kelas").value;
      var jurusan = document.getElementById("jurusan").value;
      var nomor = document.getElementById("nomor").value;

      var hasil = kelas + " " + jurusan + " " + nomor;

      document.getElementById("nama_kelas").value = hasil;
      document.getElementById("preview").value = hasil;
    }

    window.onload = gabungKelas;
  </script>
</head>

<body>

  <div class="box">
    <h2 class="text-center">TAMBAH DATA KELAS</h2>
    <hr>

    <form action="aksi_tambah_kelas.php" method="POST" onsubmit="gabungKelas()">

      <div class="mb-3">
        <label>ID KELAS</label>
        <input type="text" name="id_kelas" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Pilih Kelas</label><br>

        <select id="kelas" class="form-select mb-2" onchange="gabungKelas()">
          <option value="10">10</option>
          <option value="11">11</option>
          <option value="12">12</option>
        </select>

        <select id="jurusan" class="form-select mb-2" onchange="gabungKelas()">
          <option value="RPL">RPL</option>
          <option value="TKJ">TKJ</option>
          <option value="TAV">TAV</option>
          <option value="ATPH">ATPH</option>
        </select>

        <select id="nomor" class="form-select" onchange="gabungKelas()">
          <option value="1">1</option>
          <option value="2">2</option>
          <option value="3">3</option>
        </select>
      </div>

      <!-- preview biar user lihat -->
      <div class="mb-3">
        <label>Hasil Kelas</label>
        <input type="text" id="preview" class="form-control" readonly>
      </div>

      <!-- ini yang dikirim ke database -->
      <input type="hidden" name="nama_kelas" id="nama_kelas">

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datakelas.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>