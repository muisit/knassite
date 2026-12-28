<?php
// Uitgaande mail via mail() van PHP.
declare(strict_types=1);

require_once APP_DIR . '/config.php';

function send_mail(string $to, string $subject, string $body): bool
{
    $from = config('mail_from');
    $headers = [
        'From' => "KNAS-beheer <$from>",
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => '8bit',
        'Auto-Submitted' => 'auto-generated',
    ];
    // -f zet ook de envelopafzender, zodat SPF bij het domein van de afzender hoort.
    $params = filter_var($from, FILTER_VALIDATE_EMAIL) ? "-f$from" : '';
    return mail($to, mb_encode_mimeheader($subject, 'UTF-8'), $body, $headers, $params);
}
