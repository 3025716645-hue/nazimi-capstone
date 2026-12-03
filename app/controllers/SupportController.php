<?php
declare(strict_types=1);

final class SupportController
{
    public static function show(array $old = [], array $errors = []): void
    {
        render('support', [
            'old' => $old + ['name' => '', 'email' => '', 'subject' => '', 'message' => ''],
            'errors' => $errors,
        ], 'Contact support · Nazimi');
    }

    /** POST target for send_email/index.php and for ?route=support-submit */
    public static function submit(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            self::show();
            return;
        }

        $in = [
            'name' => (string) ($_POST['name'] ?? ''),
            'email' => (string) ($_POST['email'] ?? ''),
            'subject' => (string) ($_POST['subject'] ?? ''),
            'message' => (string) ($_POST['message'] ?? ''),
        ];

        $errors = SupportModel::validate($in);
        if ($errors !== []) {
            http_response_code(422);
            self::show($in, $errors);
            return;
        }

        $ticketId = SupportModel::store($in);
        [$toCustomer, $toManager, $mailError] = SupportModel::notify($in);

        render('support-sent', [
            'ticketId' => $ticketId,
            'name' => $in['name'],
            'email' => $in['email'],
            'toCustomer' => $toCustomer,
            'toManager' => $toManager,
            'mailError' => $mailError,
            'configured' => Mailer::configured(),
        ], 'Message sent · Nazimi');
    }
}
