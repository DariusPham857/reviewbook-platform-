<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../website/include/function.php';
try {
    $mailer = configuredSmtpMailer();
    if (in_array('--send', $argv, true)) {
        $mailer->addAddress(getenv('MAIL_ADMIN'));
        $mailer->Subject = 'Bookblog SMTP setup test';
        $mailer->Body = 'Bookblog Gmail SMTP configuration test. No application credentials are included.';
        $mailer->send();
        echo "SMTP server accepted the test message. Check the recipient inbox separately.\n";
    } else {
        if (!$mailer->smtpConnect()) {
            throw new RuntimeException('SMTP connection failed.');
        }
        $mailer->smtpClose();
        echo "SMTP TLS connection and authentication succeeded; no message sent.\n";
    }
} catch (Throwable $error) {
    // Deliberately exclude ErrorInfo and exception text to avoid credential leakage.
    fwrite(STDERR, "SMTP connection/authentication failed. Check network access, account and app password.\n");
    exit(1);
}
