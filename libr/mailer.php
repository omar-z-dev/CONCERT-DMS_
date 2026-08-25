<?php

require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/*============================================================
          Fonction générique pour envoyer un email
 ==============================================================*/
function envoyerEmail($destinataire, $sujet, $message){
    $mail = new PHPMailer(true);

    // Configuration du serveur SMTP , is SMTP ,donc on va utiliser le serveur SMTP de Gmail pour envoyer l'email
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'zaoudioo@gmail.com';
    $mail->Password = 'znovdipmwqdzsnud';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('zaoudioo@gmail.com', 'Concert-DMS');
    $mail->addAddress($destinataire);

    $mail->isHTML(true);
    $mail->Subject = $sujet;
    $mail->Body = $message;

    return $mail->send();
}
