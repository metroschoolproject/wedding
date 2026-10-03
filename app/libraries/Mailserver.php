<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader from the current project.
require dirname(__DIR__, 2) . '/vendor/autoload.php';

class Mailserver extends Controller{
    /**
     * Create the shared Golden Promise mail transport.
     * OTP, account emails, and booking emails all use this configuration.
     */
    public function createMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;

        if (in_array(MAIL_ENCRYPTION, ['tls', 'starttls'], true)) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif (in_array(MAIL_ENCRYPTION, ['ssl', 'smtps'], true)) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        }

        $mail->Port = MAIL_PORT;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];
        $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);

        return $mail;
    }

    // Mail Server
    public function sendEmailOtp($data){
        try {
            if (MAIL_USERNAME === '' || MAIL_PASSWORD === '' || MAIL_FROM_EMAIL === '') {
                throw new \RuntimeException('SMTP email credentials are not configured.');
            }

            $mail = $this->createMailer();
            //Recipients
            $mail->addAddress($data['email']);     //Add a recipient

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $data['subject'];
            $mail->Body    = $data['body'];

            $mail->send();
            return true;
        } catch (\Throwable $e) {
            $mailerError = isset($mail) ? $mail->ErrorInfo : '';
            error_log("Message could not be sent. Mailer Error: {$mailerError}; {$e->getMessage()}");
            return false;
        }

    }
}

?>
