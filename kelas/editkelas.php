<?php
include '../koneksi.php';

$id_kelas = $_GET['id'];
$sql = "SELECT * FROM kelas WHERE id_kelas='$id_kelas'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);

// pecah nama kelas: contoh "10 RPL 1"
$pecah = explode(" ", $data['nama_kelas']);
$kelas_val = $pecah[0];
$jurusan_val = $pecah[1];
$nomor_val = $pecah[2];
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>EDIT DATA KELAS</title>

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
      border-radius: 8px;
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
    <h2 class="text-center">EDIT DATA KELAS</h2>
    <hr>

    <form action="aksi_edit_kelas.php?id=<?php echo $id_kelas; ?>" method="POST" onsubmit="gabungKelas()">

      <div class="mb-3">
        <label>ID KELAS</label>
        <input type="text" name="id_kelas" class="form-control" value="<?php echo $data['id_kelas']; ?>" readonly>
      </div>

      <div class="mb-3">
        <label>Pilih Kelas</label>

        <select id="kelas" class="form-select mb-2" onchange="gabungKelas()">
          <option value="10" <?php if ($kelas_val == "10") echo "selected"; ?>>10</option>
          <option value="11" <?php if ($kelas_val == "11") echo "selected"; ?>>11</option>
          <option value="12" <?php if ($kelas_val == "12") echo "selected"; ?>>12</option>
        </select>

        <select id="jurusan" class="form-select mb-2" onchange="gabungKelas()">
          <option value="RPL" <?php if ($jurusan_val == "RPL") echo "selected"; ?>>RPL</option>
          <option value="TKJ" <?php if ($jurusan_val == "TKJ") echo "selected"; ?>>TKJ</option>
          <option value="TAV" <?php if ($jurusan_val == "TAV") echo "selected"; ?>>TAV</option>
          <option value="ATPH" <?php if ($jurusan_val == "ATPH") echo "selected"; ?>>ATPH</option>
        </select>

        <select id="nomor" class="form-select" onchange="gabungKelas()">
          <option value="1" <?php if ($nomor_val == "1") echo "selected"; ?>>1</option>
          <option value="2" <?php if ($nomor_val == "2") echo "selected"; ?>>2</option>
          <option value="3" <?php if ($nomor_val == "3") echo "selected"; ?>>3</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Hasil Kelas</label>
        <input type="text" id="preview" class="form-control" readonly>
      </div>

      <input type="hidden" name="nama_kelas" id="nama_kelas">

      <div class="text-center">
        <button type="submit" class="btn-matcha">Simpan</button>
        <a href="datakelas.php" class="btn btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</body>

</html>