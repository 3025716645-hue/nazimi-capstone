<?php
/**
 * Support form: validate, store in support_tickets, then send two emails
 * (the customer and the manager) through SMTP.
 *
 * mail() and curl_exec are disabled on the teaching host, so the SMTP client
 * below talks to the server directly with fsockopen().
 */

declare(strict_types=1);

final class SupportModel
{
    public const SUBJECT_MAX = 80;
    public const MESSAGE_MIN = 10;

    /** @return array<int, string> list of validation errors, empty when valid */
    public static function validate(array $in): array
    {
        $errors = [];
        if (trim((string) ($in['name'] ?? '')) === '') {
            $errors[] = 'Please enter your name.';
        }
        $email = trim((string) ($in['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        $subject = trim((string) ($in['subject'] ?? ''));
        if ($subject === '') {
            $errors[] = 'Please enter a subject.';
        } elseif (mb_strlen($subject) > self::SUBJECT_MAX) {
            $errors[] = 'The subject must be ' . self::SUBJECT_MAX . ' characters or fewer.';
        }
        $message = trim((string) ($in['message'] ?? ''));
        if (mb_strlen($message) < self::MESSAGE_MIN) {
            $errors[] = 'The message must be at least ' . self::MESSAGE_MIN . ' characters.';
        }
        return $errors;
    }

    public static function store(array $in): int
    {
        $stmt = db()->prepare(
            'INSERT INTO support_tickets (name, email, subject, message, ip_address)
             VALUES (:name, :email, :subject, :message, :ip)'
        );
        $stmt->execute([
            ':name' => trim((string) $in['name']),
            ':email' => trim((string) $in['email']),
            ':subject' => trim((string) $in['subject']),
            ':message' => trim((string) $in['message']),
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]);
        return (int) db()->lastInsertId();
    }

    /**
     * One message, two recipients. Returns [customer_ok, manager_ok, error].
     * @return array{0: bool, 1: bool, 2: ?string}
     */
    public static function notify(array $in): array
    {
        $customer = trim((string) $in['email']);
        $manager = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : '';

        $body = implode("\r\n", [
            'New support request from the Nazimi website',
            '',
            'Name: ' . $in['name'],
            'Email: ' . $customer,
            'Subject: ' . $in['subject'],
            '',
            $in['message'],
        ]);

        [$ok, $ok2, $err] = Mailer::sendBoth(
            $customer,
            $manager,
            'Support request: ' . $in['subject'] . ' - Nazimi',
            $body
        );
        return [$ok, $ok2, $err];
    }
}

final class Mailer
{
    private static ?string $error = null;

    public static function lastError(): ?string
    {
        return self::$error;
    }

    public static function configured(): bool
    {
        return defined('SMTP_HOST') && defined('SMTP_USER') && defined('SMTP_PASS') && SMTP_PASS !== '';
    }

    /**
     * Send one message to two inboxes with PHPMailer: addAddress() for the
     * customer, a second addAddress() for the manager, then one send().
     * mail() and curl_exec are disabled on the host; PHPMailer talks SMTP over
     * the socket itself, which is allowed.
     *
     * @return array{0: bool, 1: bool, 2: ?string}
     */
    public static function sendBoth(string $customer, string $manager, string $subject, string $body): array
    {
        self::$error = null;
        if (!self::configured()) {
            self::$error = 'SMTP is not configured yet (app/config.local.php missing).';
            return [false, false, self::$error];
        }

        $lib = __DIR__ . '/../lib/PHPMailer/';
        foreach (['Exception.php', 'PHPMailer.php', 'SMTP.php'] as $f) {
            if (!is_file($lib . $f)) {
                self::$error = 'PHPMailer bundle missing from app/lib/PHPMailer/.';
                return [false, false, self::$error];
            }
            require_once $lib . $f;
        }

        $port = defined('SMTP_PORT') ? (int) SMTP_PORT : 465;
        $secure = defined('SMTP_SECURE') ? SMTP_SECURE : 'ssl';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->Port = $port;
            $mail->SMTPSecure = $secure === 'ssl'
                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->Timeout = 20;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom(defined('SMTP_FROM') ? SMTP_FROM : SMTP_USER, 'Nazimi');

            $mail->addAddress($customer);        // 1. the person who wrote in
            if ($manager !== '') {
                $mail->addAddress($manager);     // 2. the restaurant inbox
            }

            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            return [true, $manager !== '', null];
        } catch (\Throwable $e) {
            self::$error = $mail->ErrorInfo !== '' ? $mail->ErrorInfo : $e->getMessage();
            return [false, false, self::$error];
        }
    }
}
