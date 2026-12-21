<?php
declare(strict_types=1);
namespace App\Core;

final class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $base = dirname(__DIR__, 2);
        $message = date('c') . "\nTo: {$to}\nSubject: {$subject}\n{$body}\n\n---\n";
        if (App::config('environment') === 'local') {
            file_put_contents($base . '/storage/logs/mail.log', $message, FILE_APPEND | LOCK_EX);
            return true;
        }
        return @mail($to, $subject, $body, "From: no-reply@si-pinjam.local\r\nContent-Type: text/plain; charset=UTF-8");
    }
}
