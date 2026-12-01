<?php
declare(strict_types=1);
/**
 * menüiste — SMS (NetGSM) modülü
 * Onaylı başlık: ATAZEN
 */

define('NETGSM_USER', getenv('NETGSM_USER') ?: '');
define('NETGSM_PASS', getenv('NETGSM_PASS') ?: '');
define('NETGSM_HEADER', getenv('NETGSM_HEADER') ?: '');

/** Telefonu NetGSM formatına çevir (90XXXXXXXXXX) — geçersizse null. */
function sms_format_phone(string $phone): ?string
{
    $p = preg_replace('/[^0-9]/', '', $phone);
    if ($p === null) return null;
    if (strlen($p) === 10 && $p[0] === '5') $p = '90' . $p;          // 5XXXXXXXXX
    elseif (strlen($p) === 11 && $p[0] === '0') $p = '9' . $p;        // 05XXXXXXXXX
    elseif (strlen($p) === 12 && substr($p, 0, 2) === '90') { /* zaten tam */ }
    else return null;
    return (strlen($p) === 12 && str_starts_with($p, '905')) ? $p : null;
}

/**
 * Tek SMS gönder. Dönüş: ['ok'=>bool, 'error'=>?string]
 */
function sms_send(string $phone, string $message): array
{
    $to = sms_format_phone($phone);
    if (!$to) return sms_log_return($phone, false, 'Geçersiz telefon numarası');

    $params = [
        'usercode'  => NETGSM_USER,
        'password'  => NETGSM_PASS,
        'gsmno'     => $to,
        'message'   => $message,
        'msgheader' => NETGSM_HEADER,
        'dil'       => 'TR',
    ];

    $ch = curl_init('https://api.netgsm.com.tr/sms/send/get');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($params),
        CURLOPT_TIMEOUT        => 12,
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err !== '') return sms_log_return($to, false, 'Bağlantı hatası: ' . $err);

    // NetGSM: "00 <id>" / "01" / "02" başarı; diğerleri hata kodu
    $code = explode(' ', trim((string)$resp))[0] ?? '';
    if (in_array($code, ['00', '01', '02'], true)) {
        return sms_log_return($to, true, null);
    }
    return sms_log_return($to, false, 'NetGSM hata kodu: ' . $code);
}

function sms_log_return(string $to, bool $ok, ?string $error): array
{
    try {
        db()->prepare('INSERT INTO mail_log (channel, recipient, subject, ok, error) VALUES (?, ?, ?, ?, ?)')
            ->execute(['sms', $to, 'SMS', $ok ? 1 : 0, $error]);
    } catch (\Throwable $e) { /* yut */ }
    if (!$ok && $error) error_log("[menuiste-sms] {$to}: {$error}");
    return ['ok' => $ok, 'error' => $error];
}
