<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f8f4;
            font-family: 'Segoe UI', sans-serif;
        }

        .box {
            width: 90%;
            margin: 40px auto;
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

        table {
            margin-top: 15px;
        }

        thead {
            background-color: #cfe3d5;
            color: #4f6f5f;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f7fbf8;
        }

        td {
            text-align: center;
        }

        a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 13px;
        }

        a[href*="edit"] {
            background-color: #b7e4c7;
            color: #2d6a4f;
        }

        a[href*="hapus"] {
            background-color: #ffcad4;
            color: #b00020;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2 class="text-center">DATA MENGAJAR</h2>
        <hr>

        <div class="text-center mb-3">
            <a href="../dashboard.php" class="btn btn-success">
                Dashboard
            </a>
            <input type="button" value="Tambah Data" class="btn btn-success" onClick="location.href='tambahmengajar.php'">
        </div>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <td>ID MENGAJAR</td>
                    <td>NAMA GURU</td>
                    <td>NAMA KELAS</td>
                    <td>NAMA PRODI</td>
                    <td>NAMA MAPEL</td>
                    <td>AKSI</td>
                </tr>
            </thead>

            <?php
            $sql = "SELECT * FROM mengajar";
            $query = mysqli_query($db_link, $sql);
            while ($data = mysqli_fetch_array($query)) {
            ?>
                <tr>
                    <td><?php echo $data['id_mengajar']; ?></td>
                    <td><?php echo $data['nip']; ?></td>
                    <td><?php echo $data['id_kelas']; ?></td>
                    <td><?php echo $data['id_prodi']; ?></td>
                    <td><?php echo $data['id_mapel']; ?></td>
                    <td>
                        <a href="editmengajar.php?id=<?php echo $data['id_mengajar']; ?>">EDIT</a>
                        <a href="hapusmengajar.php?id=<?php echo $data['id_mengajar']; ?>" onClick="return confirm('Anda yakin?')">HAPUS</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>