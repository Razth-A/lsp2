<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <link rel="stylesheet" href="css/bootstrap.css">
        <style>
            body {
                background-color: #f5f5f5;
            }
            .card {
                border-radius: 10px;
            }
            .bg-ungu {
                background-color: #6f42c1;
            }
            .btn-ungu {
                background-color: #6f42c1;
                color: white;
            }
            .btn-ungu:hover {
                background-color: #5a32a3;
            }
        </style>
        <title>Kirim Laporan</title>
    </head>
    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-ungu text-white text-center"><h5 class="mb-0">Kirim Laporan Nilai</h5></div>
                        <div class="card-body">
                            <form action="proses_kirim_file.php" method="POST" enctype="multipart/form-data">
                                <label>Email Wali Kelas</label>
                                    <input type="email" name="email_wali" class="form-control mb-3" placeholder="contoh: wali@sekolah.com" required>
                                <label>File Laporan</label>
                                    <input type="file" name="file_nilai" class="form-control mb-3" accept=".pdf,.xlsx,.xls" required>
                                <label>Pesan (Opsional)</label>
                                    <textarea name="pesan" class="form-control mb-3" rows="3" placeholder="Pesan tambahan..."></textarea>
                                <button type="submit" name="kirim" class="btn btn-ungu w-100 mb-2">Kirim Email</button>
                                <a href="index.php" class="btn btn-secondary w-100">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>