<?php
include '../koneksi.php';

$q_guru = mysqli_query($db_link, "SELECT * FROM guru");
$q_kelas = mysqli_query($db_link, "SELECT * FROM kelas");
$q_prodi = mysqli_query($db_link, "SELECT * FROM prodi");
$q_mapel = mysqli_query($db_link, "SELECT * FROM mapel");
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>TAMBAH DATA MENGAJAR</title>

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
      color: #b00020;
      border-radius: 8px;
      padding: 8px 15px;
    }
  </style>
</head>

<body>

  <div class="box">
    <h2 class="text-center">TAMBAH DATA MENGAJAR</h2>
    <hr>

    <form action="aksi_tambah_mengajar.php" method="POST">

      <div class="mb-3">
        <label>ID MENGAJAR</label>
        <input type="text" name="id_mengajar" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>GURU</label>
        <select name="nip" class="form-select" required>
          <option value="">-- Pilih Guru --</option>
          <?php while ($guru = mysqli_fetch_assoc($q_guru)) { ?>
            <option value="<?= $guru['nama_guru']; ?>">
              <?= $guru['nama_guru']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label>KELAS</label>
        <select name="id_kelas" class="form-select" required>
          <option value="">-- Pilih Kelas --</option>
          <?php while ($kelas = mysqli_fetch_assoc($q_kelas)) { ?>
            <option value="<?= $kelas['nama_kelas']; ?>">
              <?= $kelas['nama_kelas']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label>PRODI</label>
        <select name="id_prodi" class="form-select" required>
          <option value="">-- Pilih Prodi --</option>
          <?php while ($prodi = mysqli_fetch_assoc($q_prodi)) { ?>
            <option value="<?= $prodi['nama_prodi']; ?>">
              <?= $prodi['nama_prodi']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label>MAPEL</label>
        <select name="id_mapel" class="form-select" required>
          <option value="">-- Pilih Mapel --</option>
          <?php while ($mapel = mysqli_fetch_assoc($q_mapel)) { ?>
            <option value="<?= $mapel['nama_mapel']; ?>">
              <?= $mapel['nama_mapel']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datamengajar.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>