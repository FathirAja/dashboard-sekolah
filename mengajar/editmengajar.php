<?php
include '../koneksi.php';

$q_guru = mysqli_query($db_link, "SELECT * FROM guru");
$q_kelas = mysqli_query($db_link, "SELECT * FROM kelas");
$q_prodi = mysqli_query($db_link, "SELECT * FROM prodi");
$q_mapel = mysqli_query($db_link, "SELECT * FROM mapel");

$id = $_GET['id'];
$sql = "SELECT * FROM mengajar WHERE id_mengajar='$id'";
$query = mysqli_query($db_link, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>EDIT DATA MENGAJAR</title>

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
        <h2 class="text-center">EDIT DATA MENGAJAR</h2>
        <hr>

        <form action="aksi_edit_mengajar.php?id=<?php echo $data['id_mengajar']; ?>" method="POST">

            <div class="mb-3">
                <label>ID MENGAJAR</label>
                <input type="text" name="id_mengajar" class="form-control"
                    value="<?php echo $data['id_mengajar']; ?>" readonly>
            </div>

            <div class="mb-3">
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

            <div class="mb-3">
                <label>KELAS</label>
                <select name="id_kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php while ($kelas = mysqli_fetch_assoc($q_kelas)) { ?>
                        <option value="<?= $kelas['nama_kelas']; ?>"
                            <?php if ($data['id_kelas'] == $kelas['nama_kelas']) echo "selected"; ?>>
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
                        <option value="<?= $prodi['nama_prodi']; ?>"
                            <?php if ($data['id_prodi'] == $prodi['nama_prodi']) echo "selected"; ?>>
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
                        <option value="<?= $mapel['nama_mapel']; ?>"
                            <?php if ($data['id_mapel'] == $mapel['nama_mapel']) echo "selected"; ?>>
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