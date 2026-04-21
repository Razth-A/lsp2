<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'library/PHPMailer/Exception.php';
require 'library/PHPMailer/PHPMailer.php';
require 'library/PHPMailer/SMTP.php';
if (isset($_POST['kirim'])) {
    $emailWali = $_POST['email_wali'];
    $pesanUser = $_POST['pesan'];
    $file      = $_FILES['file_nilai'];
    $mail = new PHPMailer(true);
    try {
        // Solusi SSL untuk XAMPP
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'athapaskae@gmail.com';
        $mail->Password   = 'rgxhgvmefoxezltg';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('nadilaauliaa05@gmail.com', 'Sistem Nilai');
        $mail->addAddress($emailWali);
        if ($file['error'] == UPLOAD_ERR_OK) {
            $mail->addAttachment($file['tmp_name'], $file['name']);
        }
        $mail->isHTML(true);
        $mail->Subject = 'Laporan Nilai Siswa Terbaru';
        $mail->Body    = "Halo Bapak/Ibu Wali Kelas, <br><br> Berikut terlampir file laporan nilai siswa. <br> Pesan: <i>$pesanUser</i>";
        $mail->send();
        echo "<script>alert('Laporan berhasil dikirim ke Wali Kelas!'); window.location='index.php';</script>";
    } catch (Exception $e) {
        // Tampilkan pesan error detail jika gagal
        echo "Detail Error: {$mail->ErrorInfo}";
        // echo "<script>alert('Gagal mengirim: {$mail->ErrorInfo}'); window.location='kirim_wali.php';</script>";
    }
}
