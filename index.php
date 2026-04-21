<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'functions.php';

// Proses Simpan Data
if (isset($_POST['hitung'])) {
    $nama = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];
    $akhir = hitungNilaiAkhir($tugas, $uts, $uas);
    $status = ($akhir >= 75) ? "LULUS" : "TIDAK LULUS";
    simpanNilai($nama, $tugas, $uts, $uas, $akhir, $status);
}
?>

<!DOCTYPE html>
    <html lang="id">
        <head>
            <link rel="stylesheet" href="css/bootstrap.css">
            <style>
                body {
                    background: linear-gradient(to right, #eef2ff, #f8f9fa);
                    font-family: 'Segoe UI', sans-serif;
                }
                .navbar-custom {
                    background: linear-gradient(135deg, #6f42c1, #8e7cc3);
                    padding: 12px;
                }
                .card {
                    border-radius: 12px;
                    border: none;
                }
                .card h5 {
                    font-weight: 600;
                }
                .btn-purple {
                    background-color: #6f42c1;
                    color: #fff;
                    border-radius: 8px;
                }
                .btn-purple:hover {
                    background-color: #5a32a3;
                }
                .form-control {
                    border-radius: 8px;
                }
                table {
                    border-radius: 10px;
                    overflow: hidden;
                }
                table tbody tr:hover {
                    background-color: #f1f3ff;
                    transition: 0.2s;
                }
                .search-box {
                    max-width: 250px;
                }
            </style>
            <title>Dashboard Nilai</title>
            </head>
        <body>
        <nav class="navbar navbar-dark navbar-custom mb-4">
            <div class="container">
                <span class="navbar-brand fw-bold">Sistem Nilai Sekolah</span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </nav>
        <div class="container">
            <div class="row g-3">
                <!-- FORM INPUT -->
                <div class="col-md-4">
                    <div class="card p-4 shadow-sm">
                        <h5 class="mb-3 text-purple">Input Nilai</h5>
                        <form method="POST">
                            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Siswa" required>
                            <input type="number" name="tugas" class="form-control mb-2" placeholder="Nilai Tugas" required>
                            <input type="number" name="uts" class="form-control mb-2" placeholder="Nilai UTS" required>
                            <input type="number" name="uas" class="form-control mb-3" placeholder="Nilai UAS" required>
                            <button name="hitung" class="btn btn-purple w-100">Simpan & Hitung</button>
                        </form>
                    </div>
                </div>
                <!-- DATA -->
                <div class="col-md-8">
                    <div class="card p-4 shadow-sm">
                        <!-- HEADER -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="mb-0">Histori Nilai Siswa</h5>
                            <div class="d-flex gap-2">
                                <!-- SEARCH -->
                                <input type="text" id="searchInput" class="form-control form-control-sm search-box" placeholder="Cari nama...">
                                <button onclick="unduhPDF()" class="btn btn-danger btn-sm">PDF</button>
                                <a href="kirim_wali.php" class="btn btn-info btn-sm text-white">Email</a>
                            </div>
                        </div>
                        <!-- TABLE -->
                        <table class="table table-sm table-striped align-middle" id="tabelNilai">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Akhir</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $data = ambilSemuaNilai();
                            while($row = mysqli_fetch_assoc($data)):
                            ?>
                            <tr>
                                <td><?= $row['nama_siswa'] ?></td>
                                <td><?= $row['nilai_akhir'] ?></td>
                                <td>
                                    <span class="badge bg-<?= ($row['status'] == 'LULUS' ? 'success' : 'danger') ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
                                    <?php
                                    $pesanWA = "Halo, Nama Siswa: " . $row['nama_siswa'] . ". Nilai Akhir: " . $row['nilai_akhir'] . " Status: " . $row['status'];
                                    $linkWA = "https://api.whatsapp.com/send?phone=6288298605463&text=" . urlencode($pesanWA);
                                    ?>
                                    <a href="<?= $linkWA ?>" target="_blank" class="btn btn-success btn-sm">WA</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <script src="js/jspdf.umd.min.js"></script>
        <script src="js/jspdf.plugin.autotable.min.js"></script>
        <script>
        function unduhPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            doc.text("LAPORAN HASIL UJIAN SEKOLAH", 14, 20);

            doc.autoTable({
                html: '#tabelNilai',
                startY: 30,
                theme: 'grid'
            });

            doc.save("Laporan_Nilai.pdf");
        }

        //search
        document.getElementById("searchInput").addEventListener("keyup", function() {
            let keyword = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelNilai tbody tr");

            rows.forEach(row => {
                let nama = row.children[0].textContent.toLowerCase();
                row.style.display = nama.includes(keyword) ? "" : "none";
            });
        });
        </script>
    </body>
</html>