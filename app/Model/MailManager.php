<?php
namespace App\Model;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use stdClass;

class MailManager
{
    private array $config;

    public function __construct(array $mailerConfig)
    {
        $this->config = $mailerConfig;
    }

    public function send(stdClass $values): void
    {
        $values = (array) $values;

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $this->config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->config['username'];
            $mail->Password   = $this->config['password'];
            $mail->SMTPSecure = $this->config['secure'];
            $mail->Port       = $this->config['port'];
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom($this->config['fromEmail'], $this->config['fromName']);
            $mail->addAddress($this->config['toEmail'], $this->config['toName']);

            $mail->isHTML(false);
            $mail->Subject = 'Webová agentura UNOLAB';
            $mail->Body    =
                "Jméno: {$values['name']}\n" .
                "E-mail: {$values['email']}\n" .
                "Telefon: {$values['phone']}\n\n" .
                "Zpráva:\n{$values['message']}";

            $mail->send();
        } catch (Exception $e) {
            throw new \Exception("Chyba při odesílání e-mailu: {$mail->ErrorInfo}");
        }
    }
}