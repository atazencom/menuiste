<?php
declare(strict_types=1);
/**
 * menüiste — E-posta (SMTP) modülü
 * Composer/PHPMailer gerektirmez: saf fsockopen SMTP (SSL/TLS).
 * SMTP: SMTP_HOST / SMTP_USER / SMTP_PASS ortam değişkenlerinden okunur
 */

define('SMTP_HOST', getenv('SMTP_HOST') ?: 'localhost');
const SMTP_PORT = 465;
const SMTP_ENC  = 'ssl';            // 'ssl' (465) | 'tls' (587)
define('SMTP_USER', getenv('SMTP_USER') ?: '');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
const MAIL_FROM_NAME = 'menüiste';
const MAIL_FROM_ADDR = 'info@menuiste.com.tr';
const MAIL_LOGO_URL  = 'https://menuiste.com.tr/icon-192.png';

/**
 * Ham SMTP gönderimi. Dönüş: ['ok'=>bool, 'error'=>?string]
 */
function mail_send(string $to, string $subject, string $htmlBody, string $replyTo = ''): array
{
    $to = trim($to);
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return mail_log_return($to, $subject, false, 'Geçersiz alıcı adresi');
    }

    $prefix = SMTP_ENC === 'ssl' ? 'ssl://' : '';
    $ctx = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
    $sock = @stream_socket_client($prefix . SMTP_HOST . ':' . SMTP_PORT, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $ctx);
    if (!$sock) {
        return mail_log_return($to, $subject, false, "Bağlantı hatası: {$errstr} ({$errno})");
    }
    stream_set_timeout($sock, 12);

    // Sunucu yanıtını oku (çok satırlı: "250-..." → "250 ...")
    $read = function () use ($sock): string {
        $data = '';
        while (($line = fgets($sock, 515)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') break;
        }
        return $data;
    };
    $cmd = function (string $c) use ($sock, $read): string {
        if ($c !== '') fwrite($sock, $c . "\r\n");
        return $read();
    };
    $fail = function (string $msg) use ($sock, $to, $subject): array {
        @fwrite($sock, "QUIT\r\n");
        @fclose($sock);
        return mail_log_return($to, $subject, false, $msg);
    };

    if (substr($read(), 0, 3) !== '220') return $fail('SMTP banner alınamadı');

    $host = 'menuiste.com.tr';
    $cmd("EHLO {$host}");

    if (SMTP_ENC === 'tls') {
        if (substr($cmd('STARTTLS'), 0, 3) !== '220') return $fail('STARTTLS reddedildi');
        if (!stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) return $fail('TLS başlatılamadı');
        $cmd("EHLO {$host}");
    }

    // AUTH LOGIN
    if (substr($cmd('AUTH LOGIN'), 0, 3) !== '334') return $fail('AUTH LOGIN desteklenmiyor');
    if (substr($cmd(base64_encode(SMTP_USER)), 0, 3) !== '334') return $fail('Kullanıcı adı reddedildi');
    if (substr($cmd(base64_encode(SMTP_PASS)), 0, 3) !== '235') return $fail('SMTP şifre reddedildi');

    if (substr($cmd('MAIL FROM:<' . MAIL_FROM_ADDR . '>'), 0, 3) !== '250') return $fail('MAIL FROM reddedildi');
    if (substr($cmd('RCPT TO:<' . $to . '>'), 0, 3) !== '250') return $fail('Alıcı reddedildi');
    if (substr($cmd('DATA'), 0, 3) !== '354') return $fail('DATA reddedildi');

    // Başlıklar + gövde
    $headers  = 'From: =?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . "?= <" . MAIL_FROM_ADDR . ">\r\n";
    $headers .= 'To: <' . $to . ">\r\n";
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers .= 'Reply-To: <' . $replyTo . ">\r\n";
    }
    $headers .= 'Subject: =?UTF-8?B?' . base64_encode($subject) . "?=\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: base64\r\n";
    $headers .= 'Date: ' . date('r') . "\r\n";
    $headers .= 'Message-ID: <' . bin2hex(random_bytes(12)) . '@menuiste.com.tr>' . "\r\n";

    // Gövdedeki "\r\n.\r\n" ile karışmaması için nokta-kaçışı base64'te sorun olmaz
    $body = chunk_split(base64_encode($htmlBody));
    fwrite($sock, $headers . "\r\n" . $body . "\r\n.\r\n");
    $sendResp = $read();

    @fwrite($sock, "QUIT\r\n");
    @fclose($sock);

    if (substr($sendResp, 0, 3) === '250') {
        return mail_log_return($to, $subject, true, null);
    }
    return mail_log_return($to, $subject, false, 'Gönderim reddedildi: ' . trim($sendResp));
}

/** Gönderim kaydını mail_log'a yazıp standart dönüş üretir (sessiz: log hatası akışı bozmaz). */
function mail_log_return(string $to, string $subject, bool $ok, ?string $error): array
{
    try {
        db()->prepare('INSERT INTO mail_log (channel, recipient, subject, ok, error) VALUES (?, ?, ?, ?, ?)')
            ->execute(['mail', $to, mb_substr($subject, 0, 200), $ok ? 1 : 0, $error]);
    } catch (\Throwable $e) { /* yut */ }
    if (!$ok && $error) error_log("[menuiste-mail] {$to}: {$error}");
    return ['ok' => $ok, 'error' => $error];
}

/* ============================================================
 *  Marka şablonu — tablo düzeni (tüm istemcilerle uyumlu)
 * ============================================================ */

/**
 * @param string $title       Başlık (header altında büyük yazı)
 * @param string $bodyHtml    Hazır HTML gövde (içerik blokları)
 * @param string $preheader   Gelen kutusu önizleme metni (gizli)
 */
function mail_template(string $title, string $bodyHtml, string $preheader = ''): string
{
    $year = date('Y');
    $pre = $preheader !== '' ? '<div style="display:none;max-height:0;overflow:hidden;opacity:0;">' . htmlspecialchars($preheader) . '</div>' : '';
    return '<!DOCTYPE html>
<html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light only"></head>
<body style="margin:0;padding:0;background:#f4efe8;-webkit-text-size-adjust:100%;">' . $pre . '
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe8;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fffdf8;border-radius:18px;overflow:hidden;border:1px solid #ecdfd0;">

  <!-- Header -->
  <tr><td style="background:#c2410c;background:linear-gradient(135deg,#c2410c 0%,#9a3412 100%);padding:26px 32px;">
    <table role="presentation" cellpadding="0" cellspacing="0"><tr>
      <td style="vertical-align:middle;padding-right:12px;">
        <img src="' . MAIL_LOGO_URL . '" width="40" height="40" alt="menüiste" style="display:block;border-radius:9px;border:0;">
      </td>
      <td style="vertical-align:middle;">
        <span style="font-family:\'Segoe UI\',Helvetica,Arial,sans-serif;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:-.5px;">menüiste</span>
      </td>
    </tr></table>
  </td></tr>

  <!-- Başlık -->
  <tr><td style="padding:30px 32px 0 32px;">
    <h1 style="margin:0;font-family:\'Segoe UI\',Helvetica,Arial,sans-serif;font-size:21px;line-height:1.3;font-weight:800;color:#1c1917;">' . htmlspecialchars($title) . '</h1>
  </td></tr>

  <!-- Gövde -->
  <tr><td style="padding:16px 32px 30px 32px;font-family:\'Segoe UI\',Helvetica,Arial,sans-serif;font-size:15px;line-height:1.7;color:#44403c;">
    ' . $bodyHtml . '
  </td></tr>

  <!-- Footer -->
  <tr><td style="background:#faf5ee;border-top:1px solid #ecdfd0;padding:22px 32px;font-family:\'Segoe UI\',Helvetica,Arial,sans-serif;">
    <p style="margin:0 0 6px 0;font-size:13px;color:#78716c;">
      <strong style="color:#c2410c;">menüiste</strong> — QR menü &amp; masadan sipariş sistemi
    </p>
    <p style="margin:0;font-size:12px;color:#a8a29e;">
      <a href="https://menuiste.com.tr" style="color:#a8a29e;text-decoration:none;">menuiste.com.tr</a> ·
      <a href="mailto:info@menuiste.com.tr" style="color:#a8a29e;text-decoration:none;">info@menuiste.com.tr</a> · © ' . $year . '
    </p>
  </td></tr>

</table>
</td></tr>
</table>
</body></html>';
}

/** İçerik yardımcıları — şablon gövdesinde kullanılır */
function mail_p(string $html): string { return '<p style="margin:0 0 14px 0;">' . $html . '</p>'; }

function mail_button(string $label, string $url): string
{
    return '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:22px 0;"><tr>
      <td style="border-radius:12px;background:#c2410c;">
        <a href="' . htmlspecialchars($url) . '" style="display:inline-block;padding:13px 28px;font-family:\'Segoe UI\',Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">' . htmlspecialchars($label) . '</a>
      </td></tr></table>';
}

/**
 * Ödeme bilgileri kutusu — admin panelinde tanımlı IBAN/banka bilgilerini gösterir.
 * IBAN tanımlı değilse boş döner (mail'e hiçbir şey eklenmez).
 */
function mail_payment_box(): string
{
    $iban = trim(setting_get('payment_iban'));
    if ($iban === '') return '';
    $bank = trim(setting_get('payment_bank'));
    $name = trim(setting_get('payment_name'));
    $note = trim(setting_get('payment_note'));

    // IBAN'ı okunur kıl: tüm boşlukları temizle, 4'erli grupla (TR81 0010 3000 …)
    $ibanFmt = trim(chunk_split(preg_replace('/\s+/', '', $iban) ?? $iban, 4, ' '));

    $rows = [];
    if ($bank !== '') $rows[] = ['Banka', htmlspecialchars($bank)];
    if ($name !== '') $rows[] = ['Hesap sahibi', htmlspecialchars($name)];
    $rows[] = ['IBAN', '<span style="font-family:\'Courier New\',monospace;letter-spacing:.5px;">' . htmlspecialchars($ibanFmt) . '</span>'];

    $html  = '<p style="margin:20px 0 0 0;font-size:14px;font-weight:700;color:#1c1917;">💳 Ödeme bilgileri</p>';
    $html .= mail_infobox($rows);
    if ($note !== '') {
        $html .= '<p style="margin:-6px 0 14px 0;font-size:13px;color:#78716c;">' . htmlspecialchars($note) . '</p>';
    }
    return $html;
}

/** Etiket/değer satırlarından oluşan bilgi kutusu. $rows = [[etiket, değer], ...] */
function mail_infobox(array $rows): string
{
    $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0;background:#faf5ee;border:1px solid #ecdfd0;border-radius:12px;">';
    foreach ($rows as $i => [$label, $value]) {
        $border = $i < count($rows) - 1 ? 'border-bottom:1px solid #f0e6d8;' : '';
        $html .= '<tr>
          <td style="padding:11px 18px;font-size:13px;color:#78716c;width:42%;' . $border . '">' . htmlspecialchars($label) . '</td>
          <td style="padding:11px 18px;font-size:14px;font-weight:700;color:#1c1917;' . $border . '">' . $value . '</td>
        </tr>';
    }
    return $html . '</table>';
}

/* ============================================================
 *  İş e-postaları
 * ============================================================ */

/* Her mail için *_build(): ['konu', 'tam-html'] döndürür (önizleme + gönderim aynı koddan). */

/** Yeni restoran açıldığında — panel giriş bilgileri + hızlı başlangıç */
function mail_welcome_build(string $restName, string $slug, string $plainPassword, string $plan): array
{
    $panelUrl = 'https://menuiste.com.tr/panel/login';
    $menuUrl  = 'https://menuiste.com.tr/r/' . rawurlencode($slug);
    $planAd   = $plan === 'standart' ? 'Standart' : 'Profesyonel';
    $body  = mail_p('Merhaba,');
    $body .= mail_p('<strong>' . htmlspecialchars($restName) . '</strong> için menüiste paneliniz hazır. Aşağıdaki bilgilerle giriş yapıp menünüzü hemen kurmaya başlayabilirsiniz.');
    $body .= mail_infobox([
        ['Panel adresi', '<a href="' . $panelUrl . '" style="color:#c2410c;text-decoration:none;">menuiste.com.tr/panel</a>'],
        ['Restoran kodu', htmlspecialchars($slug)],
        ['Şifre', '<span style="font-family:monospace;">' . htmlspecialchars($plainPassword) . '</span>'],
        ['Paket', htmlspecialchars($planAd)],
    ]);
    $body .= mail_button('Panele giriş yap', $panelUrl);
    $body .= mail_p('<strong>Hızlı başlangıç:</strong> 1) Kategorilerinizi oluşturun 2) Ürünlerinizi ekleyin 3) QR kodunuzu yazdırıp masalara koyun. Menünüz şu adreste yayında: <a href="' . $menuUrl . '" style="color:#c2410c;">' . htmlspecialchars($menuUrl) . '</a>');
    $body .= mail_p('Güvenliğiniz için ilk girişten sonra şifrenizi Ayarlar’dan değiştirmenizi öneririz. Takıldığınız her konuda bu e-postayı yanıtlayabilirsiniz.');
    return ['menüiste paneliniz hazır — giriş bilgileriniz', mail_template('Paneliniz hazır 🎉', $body, 'menüiste giriş bilgileriniz içeride.')];
}
function mail_welcome(string $to, string $restName, string $slug, string $plainPassword, string $plan): array
{
    [$s, $h] = mail_welcome_build($restName, $slug, $plainPassword, $plan);
    return mail_send($to, $s, $h);
}

/** Landing başvuru formu alındığında — teşekkür/onay */
function mail_lead_ack_build(string $name, string $restName): array
{
    $ad = $name !== '' ? htmlspecialchars($name) : 'Merhaba';
    $body  = mail_p($ad . ',');
    $body .= mail_p('Başvurunuzu aldık, teşekkür ederiz. <strong>' . htmlspecialchars($restName ?: 'İşletmeniz') . '</strong> için ekibimiz en kısa sürede sizinle iletişime geçerek ödeme (IBAN) ve kurulum bilgilerini paylaşacak.');
    $body .= mail_p('Bu sırada menüiste’yi canlı denemek isterseniz, gerçek bir panelde ürün ekleyip QR kartı tasarlayabilir, sipariş akışını görebilirsiniz:');
    $body .= mail_button('Canlı demoyu dene', 'https://menuiste.com.tr/demo');
    $body .= mail_p('Sorularınız için bu e-postayı yanıtlamanız yeterli.');
    return ['Başvurunuz alındı — menüiste', mail_template('Başvurunuz bize ulaştı', $body, 'Ekibimiz kısa sürede sizinle iletişime geçecek.')];
}
function mail_lead_ack(string $to, string $name, string $restName): array
{
    [$s, $h] = mail_lead_ack_build($name, $restName);
    return mail_send($to, $s, $h);
}

/** Canlı demo başlatıldığında — takip/teşvik */
function mail_demo_followup_build(): array
{
    $body  = mail_p('Merhaba,');
    $body .= mail_p('menüiste’nin canlı demosunu başlattığınız için teşekkürler. Demoda gördüğünüz her şey — QR menü, masadan sipariş, canlı sipariş panosu, adisyon, çok dilli menü — kendi restoranınızda birkaç saat içinde yayında olabilir.');
    $body .= mail_p('Demo panelindeki değişiklikler 20 dakikada bir sıfırlanır; kendi kalıcı paneliniz için başvurmanız yeterli:');
    $body .= mail_button('Hemen başvur', 'https://menuiste.com.tr/kayit');
    $body .= mail_p('Fiyatları ve paket farklarını <a href="https://menuiste.com.tr/fiyatlandirma" style="color:#c2410c;">fiyatlandırma sayfasında</a> görebilirsiniz. Aklınıza takılanı bu e-postayı yanıtlayarak sorabilirsiniz.');
    return ['menüiste demonuz nasıldı? — sıradaki adım', mail_template('Demoyu denediniz, sırada ne var?', $body, 'Kendi kalıcı paneliniz bir başvuru uzakta.')];
}
function mail_demo_followup(string $to): array
{
    [$s, $h] = mail_demo_followup_build();
    return mail_send($to, $s, $h);
}

/** Abonelik bitişi yaklaşınca — ödeme hatırlatma */
function mail_subscription_reminder_build(string $restName, int $daysLeft, string $expiresAt): array
{
    $when = $daysLeft <= 0 ? 'bugün sona eriyor' : ($daysLeft . ' gün sonra (' . $expiresAt . ') sona eriyor');
    $body  = mail_p('Merhaba,');
    $body .= mail_p('<strong>' . htmlspecialchars($restName) . '</strong> menüiste aboneliğiniz <strong>' . $when . '</strong>. Hizmetin kesintisiz sürmesi için yenileme ödemenizi zamanında yapmanızı rica ederiz.');
    $body .= mail_infobox([
        ['İşletme', htmlspecialchars($restName)],
        ['Bitiş tarihi', htmlspecialchars($expiresAt)],
        ['Kalan süre', $daysLeft <= 0 ? 'Bugün' : ($daysLeft . ' gün')],
    ]);
    // Ödeme bilgileri — admin panelinde tanımlı IBAN varsa maile eklenir
    $body .= mail_payment_box();
    $body .= mail_p('Ödemenizi yaptıktan sonra bu e-postayı yanıtlayarak bize bildirebilirsiniz. Süre dolduğunda menünüz görüntülenmeye devam eder; yalnızca sipariş alımı geçici olarak durur.');
    $body .= mail_button('Bize ulaş', 'https://menuiste.com.tr/iletisim');
    return ['menüiste aboneliğiniz — ödeme hatırlatması', mail_template('Abonelik yenileme hatırlatması', $body, 'Aboneliğiniz ' . $when . '.')];
}
function mail_subscription_reminder(string $to, string $restName, int $daysLeft, string $expiresAt): array
{
    [$s, $h] = mail_subscription_reminder_build($restName, $daysLeft, $expiresAt);
    return mail_send($to, $s, $h);
}

/** Ödeme admin tarafından onaylandığında — teşekkür + yeni bitiş tarihi */
function mail_payment_approved_build(string $restName, string $newExpires): array
{
    $body  = mail_p('Merhaba,');
    $body .= mail_p('<strong>' . htmlspecialchars($restName) . '</strong> için ödemeniz alındı ve onaylandı. Teşekkür ederiz! 🎉');
    $body .= mail_infobox([
        ['İşletme', htmlspecialchars($restName)],
        ['Yeni abonelik bitişi', htmlspecialchars($newExpires)],
        ['Durum', '<span style="color:#16a34a;">Aktif ✓</span>'],
    ]);
    $body .= mail_p('Aboneliğiniz kesintisiz olarak devam ediyor. Panelinize her zaman erişebilirsiniz:');
    $body .= mail_button('Panele git', 'https://menuiste.com.tr/panel/login');
    $body .= mail_p('Herhangi bir sorunuz olursa bu e-postayı yanıtlamanız yeterli.');
    return ['Ödemeniz onaylandı — aboneliğiniz uzatıldı', mail_template('Ödemeniz onaylandı ✓', $body, 'Aboneliğiniz ' . $newExpires . ' tarihine uzatıldı.')];
}
function mail_payment_approved(string $to, string $restName, string $newExpires): array
{
    [$s, $h] = mail_payment_approved_build($restName, $newExpires);
    return mail_send($to, $s, $h);
}
