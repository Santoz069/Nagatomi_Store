<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'libs/PHPMailer/PHPMailer.php';
require 'libs/PHPMailer/SMTP.php';
require 'libs/PHPMailer/Exception.php';

function kirimEmail($tujuan, $nama, $subjek, $isi) {
    $mail = new PHPMailer(true);
    try {
        // Konfigurasi SMTP Gmail
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'emailanda@gmail.com'; // Ganti dengan email kamu
        $mail->Password = 'app-password';        // Ganti dengan app password Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('emailanda@gmail.com', 'Nagatomi Store');
        $mail->addAddress($tujuan, $nama);
        $mail->Subject = $subjek;
        $mail->Body    = $isi;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email gagal dikirim: {$mail->ErrorInfo}");
        return false;
    }
}
