<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Mail;

class Email implements Mail
{
    public function sendEmail(
        string $serverName,
        string $emailFrom,
        string $emailTo,
        string $subject,
        string $message,
        int $smtpPort = 465,
        string $charset = DEFAULT_CHARSET
    ): bool {
        ini_set('SMTP', $serverName);
        ini_set('smtp_port', $smtpPort);
        ini_set('sendmail_from', $emailFrom);

        return mail(
            $emailTo,
            '=?' . $charset . '?B?' . base64_encode($subject) . '?=',
            $message,
            'From: ' . $emailFrom . "\r\n" . 'Content-Transfer-Encoding: 8bit'
                . "\r\n" . 'Content-Type: text/plain; charset=' . $charset
        );
    }
}
