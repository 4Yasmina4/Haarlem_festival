<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;

class MailService implements IMailService
{
    public function sendMail(string $recipient, string $subject, string $body, bool $isBodyHtml = false): bool
    {
        try {
            $mail = new PHPMailer(true);

            //Settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = getenv('GMAIL_USER');
            $mail->Password = getenv('GMAIL_PASS');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];

            //Sender & recipient
            $mail->setFrom('haarlemfestival.g3@gmail.com', 'Haarlem Festival');
            $mail->addAddress($recipient);

            //Content
            $mail->isHTML($isBodyHtml);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();

            return true;
        } catch (\Exception $e){
            error_log("Mailer Error: " . $mail->ErrorInfo);
            return false;
        }
    }
}