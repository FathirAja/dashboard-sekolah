<?php
include '../koneksi.php';

$q_guru = mysqli_query($db_link, "SELECT * FROM guru");
$q_kelas = mysqli_query($db_link, "SELECT * FROM kelas");
$q_prodi = mysqli_query($db_link, "SELECT * FROM prodi");
$q_mapel = mysqli_query($db_link, "SELECT * FROM mapel");
$q_siswa = mysqli_query($db_link, "SELECT * FROM siswa");

$id = $_GET['id'];
$sql = "SELECT * FROM nilai WHERE id_nilai='$id'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>EDIT DATA NILAI</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f8f4;
      font-family: 'Segoe UI', sans-serif;
    }

    .box {
      width: 60%;
      margin: 40px auto;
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

  <script>
    function hitungNA() {
      var UH = parseFloat(document.getElementById("UH").value) || 0;
      var UTS = parseFloat(document.getElementById("UTS").value) || 0;
      var UAS = parseFloat(document.getElementById("UAS").value) || 0;

      var NA = (UH + UTS + UAS) / 3;
      document.getElementById("NA").value = NA.toFixed(2);
    }

    window.onload = hitungNA;
  </script>

</head>

<body>

  <div class="box">
    <h2 class="text-center">EDIT DATA NILAI</h2>
    <hr>

    <form action="aksi_edit_nilai.php?id=<?php echo $id; ?>" method="POST">

      <div class="mb-2">
        <label>ID NILAI</label>
        <input type="text" name="id_nilai" class="form-control"
          value="<?php echo $data['id_nilai']; ?>" readonly>
      </div>

      <div class="mb-2">
        <label>GURU</label>
        <select name="nip" class="form-select" required>
          <option value="">-- Pilih Guru --</option>
          <?php while ($guru = mysqli_fetch_assoc($q_guru)) { ?>
            <option value="<?= $guru['nama_guru']; ?>"
              <?php if ($data['nip'] == $guru['nama_guru']) echo "selected"; ?>>
              <?= $guru['nama_guru']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-2">
        <label>KELAS</label>
        <select name="id_kelas" class="form-select" required>
          <?php while ($kelas = mysqli_fetch_assoc($q_kelas)) { ?>
            <option value="<?= $kelas['nama_kelas']; ?>"
              <?php if ($data['id_kelas'] == $kelas['nama_kelas']) echo "selected"; ?>>
              <?= $kelas['nama_kelas']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-2">
        <label>PRODI</label>
        <select name="id_prodi" class="form-select" required>
          <?php while ($prodi = mysqli_fetch_assoc($q_prodi)) { ?>
            <option value="<?= $prodi['nama_prodi']; ?>"
              <?php if ($data['id_prodi'] == $prodi['nama_prodi']) echo "selected"; ?>>
              <?= $prodi['nama_prodi']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-2">
        <label>MAPEL</label>
        <select name="id_mapel" class="form-select" required>
          <?php while ($mapel = mysqli_fetch_assoc($q_mapel)) { ?>
            <option value="<?= $mapel['nama_mapel']; ?>"
              <?php if ($data['id_mapel'] == $mapel['nama_mapel']) echo "selected"; ?>>
              <?= $mapel['nama_mapel']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-2">
        <label>SISWA</label>
        <select name="nis" class="form-select" required>
          <?php while ($siswa = mysqli_fetch_assoc($q_siswa)) { ?>
            <option value="<?= $siswa['nama_siswa']; ?>"
              <?php if ($data['nis'] == $siswa['nama_siswa']) echo "selected"; ?>>
              <?= $siswa['nama_siswa']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-2">
        <label>UH</label>
        <input type="number" id="UH" name="UH" class="form-control"
          value="<?php echo $data['UH']; ?>" oninput="hitungNA()">
      </div>

      <div class="mb-2">
        <label>UTS</label>
        <input type="number" id="UTS" name="UTS" class="form-control"
          value="<?php echo $data['UTS']; ?>" oninput="hitungNA()">
      </div>

      <div class="mb-2">
        <label>UAS</label>
        <input type="number" id="UAS" name="UAS" class="form-control"
          value="<?php echo $data['UAS']; ?>" oninput="hitungNA()">
      </div>

      <div class="mb-3">
        <label>Nilai Akhir</label>
        <input type="text" id="NA" name="NA" class="form-control"
          value="<?php echo $data['NA']; ?>" readonly>
      </div>

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datanilai.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>