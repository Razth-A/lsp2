<?php
include 'koneksi.php';
function hitungNilaiAkhir($tugas, $uts, $uas) {
    return ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
}
function simpanNilai($nama, $tugas, $uts, $uas, $akhir, $status) {
    global $conn;
    $query = "INSERT INTO nilai (nama_siswa, tugas, uts, uas, nilai_akhir, status)
              VALUES ('$nama', '$tugas', '$uts', '$uas', '$akhir', '$status')";
    return mysqli_query($conn, $query);
}
function ambilSemuaNilai() {
    global $conn;   
    return mysqli_query($conn, "SELECT * FROM nilai ORDER BY tanggal_input DESC");
}
?>
