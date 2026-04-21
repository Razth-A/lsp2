<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'functions.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM nilai WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    $akhir = hitungNilaiAkhir($tugas, $uts, $uas);
    $status = ($akhir >= 75) ? "LULUS" : "TIDAK LULUS";

    $query = "UPDATE nilai SET
              nama_siswa='$nama',
              tugas='$tugas',
              uts='$uts',
              uas='$uas',
              nilai_akhir='$akhir',
              status='$status'
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/bootstrap.css">

<style>
    body {
        background-color: #f5f5f5;
    }

    .card {
        border-radius: 10px;
    }

    .btn-ungu {
        background-color: #6f42c1;
        color: white;
    }

    .btn-ungu:hover {
        background-color: #5a32a3;
    }
</style>

<title>Edit Nilai</title>
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-5">
            <div class="card p-4 shadow-sm">

                <h4 class="text-center mb-3">Edit Nilai Siswa</h4>

                <form method="POST">

                    <label>Nama Siswa</label>
                    <input type="text" name="nama" class="form-control mb-2"
                        value="<?= $data['nama_siswa'] ?>" required>

                    <label>Nilai Tugas</label>
                    <input type="number" name="tugas" class="form-control mb-2"
                        value="<?= $data['tugas'] ?>" required>

                    <label>Nilai UTS</label>
                    <input type="number" name="uts" class="form-control mb-2"
                        value="<?= $data['uts'] ?>" required>

                    <label>Nilai UAS</label>
                    <input type="number" name="uas" class="form-control mb-3"
                        value="<?= $data['uas'] ?>" required>

                    <button name="update" class="btn btn-ungu w-100">
                        Update Data
                    </button>

                    <a href="index.php" class="btn btn-secondary w-100 mt-2">
                        Batal
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

</body>
</html>