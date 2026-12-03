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
     * Send one email per recipient. Returns [sent_to_customer, sent_to_manager, error].
     * @return array{0: bool, 1: bool, 2: ?string}
     */
    public static function notify(array $in): array
    {
        $customer = trim((string) $in['email']);
        $manager = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : '';

        $bodyLines = [
            'New support request from the Nazimi website',
            '',
            'Name: ' . $in['name'],
            'Email: ' . $customer,
            'Subject: ' . $in['subject'],
            '',
            $in['message'],
        ];
        $body = implode("\r\n", $bodyLines);

        $toCustomer = Mailer::send($customer, 'We received your message · Nazimi', $body);
        $toManager = $manager !== '' && Mailer::send($manager, 'Support request: ' . $in['subject'], $body);
        return [$toCustomer, $toManager, Mailer::lastError()];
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
     * Minimal SMTP client. Uses implicit TLS (smtp.qq.com:465) or STARTTLS
     * (port 587) depending on SMTP_SECURE.
     */
    public static function send(string $to, string $subject, string $body): bool
    {
        self::$error = null;
        if (!self::configured()) {
            self::$error = 'SMTP is not configured yet (app/config.local.php missing).';
            return false;
        }

        $host = SMTP_HOST;
        $port = defined('SMTP_PORT') ? (int) SMTP_PORT : 465;
        $secure = defined('SMTP_SECURE') ? SMTP_SECURE : 'ssl';

        $prefix = $secure === 'ssl' ? 'ssl://' : '';
        $fp = @fsockopen($prefix . $host, $port, $errno, $errstr, 15);
        if (!$fp) {
            self::$error = "connect failed: $errstr ($errno)";
            return false;
        }
        stream_set_timeout($fp, 15);

        $read = static function () use ($fp): string {
            $data = '';
            while (($line = fgets($fp, 515)) !== false) {
                $data .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };
        $cmd = static function (string $line, array $expect = [250, 235, 220, 221, 354, 334]) use ($fp, $read): string {
            fwrite($fp, $line . "\r\n");
            $res = $read();
            return $res;
        };
        $ok = static function (string $res, array $codes): bool {
            $code = (int) substr(trim($res), 0, 3);
            return in_array($code, $codes, true);
        };

        $read(); // banner
        $cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));

        if ($secure === 'tls') {
            $res = $cmd('STARTTLS', [220]);
            if (!$ok($res, [220])) {
                self::$error = 'STARTTLS refused: ' . trim($res);
                fclose($fp);
                return false;
            }
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                self::$error = 'TLS handshake failed';
                fclose($fp);
                return false;
            }
            $cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        }

        $res = $cmd('AUTH LOGIN', [334]);
        if (!$ok($res, [334])) {
            self::$error = 'AUTH not offered: ' . trim($res);
            fclose($fp);
            return false;
        }
        $res = $cmd(base64_encode(SMTP_USER), [334]);
        if (!$ok($res, [334])) {
            self::$error = 'username rejected';
            fclose($fp);
            return false;
        }
        $res = $cmd(base64_encode(SMTP_PASS), [235]);
        if (!$ok($res, [235])) {
            self::$error = 'password rejected: ' . trim($res);
            fclose($fp);
            return false;
        }

        $from = defined('SMTP_FROM') ? SMTP_FROM : SMTP_USER;
        if (!$ok($cmd('MAIL FROM:<' . $from . '>'), [250])) {
            self::$error = 'MAIL FROM rejected';
            fclose($fp);
            return false;
        }
        if (!$ok($cmd('RCPT TO:<' . $to . '>'), [250, 251])) {
            self::$error = 'RCPT TO rejected: ' . $to;
            fclose($fp);
            return false;
        }
        if (!$ok($cmd('DATA', [354]), [354])) {
            self::$error = 'DATA rejected';
            fclose($fp);
            return false;
        }

        $headers = [
            'From: Nazimi <' . $from . '>',
            'To: <' . $to . '>',
            'Subject: ' . self::encodeHeader($subject),
            'Date: ' . date('r'),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];
        $message = implode("\r\n", $headers) . "\r\n\r\n" . str_replace("\n.", "\n..", $body) . "\r\n.";
        $res = $cmd($message, [250]);
        $cmd('QUIT', [221]);
        fclose($fp);

        if (!$ok($res, [250])) {
            self::$error = 'message rejected: ' . trim($res);
            return false;
        }
        return true;
    }

    private static function encodeHeader(string $value): string
    {
        return preg_match('/[^\x20-\x7E]/', $value)
            ? '=?UTF-8?B?' . base64_encode($value) . '?='
            : $value;
    }
}
