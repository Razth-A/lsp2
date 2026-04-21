<?php
session_start();
// Menghapus semua data session
session_unset();
// Menghancurkan session yang ada
session_destroy();
// Mengarahkan pengguna kembali ke halaman login
header("Location: login.php");
exit;
?>
