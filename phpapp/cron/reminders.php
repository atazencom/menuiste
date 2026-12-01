<?php
declare(strict_types=1);
/**
 * menüiste — Abonelik ödeme hatırlatması (cron)
 *
 * cPanel Cron (günde bir kez, ör. her gün 10:00):
 *   0 10 * * *  php /path/to/menuiste/phpapp/cron/reminders.php >/dev/null 2>&1
 *
 * expires_at'i yaklaşan aktif restoranlara e-posta + SMS gönderir.
 * Aynı eşik/tarih için ikinci kez göndermez (setting bayrağı ile idempotent).
 */

require_once dirname(__DIR__) . '/bootstrap.php';

$thresholds = [7, 3, 1, 0]; // bitişe kalan gün eşikleri (0 = bugün)
$today = new DateTime('today');

$rows = db()->query(
    "SELECT id, name, email, phone, expires_at
     FROM restaurants
     WHERE active = 1 AND expires_at IS NOT NULL AND expires_at != ''"
)->fetchAll(PDO::FETCH_ASSOC);

$sentCount = 0;
foreach ($rows as $r) {
    $expStr = substr((string)$r['expires_at'], 0, 10);
    $exp = DateTime::createFromFormat('Y-m-d', $expStr);
    if (!$exp) continue;
    $exp->setTime(0, 0, 0);

    $days = (int)$today->diff($exp)->format('%r%a'); // gelecek: +, geçmiş: -
    if (!in_array($days, $thresholds, true)) continue;

    $flag = "remind_{$r['id']}_{$expStr}_{$days}";
    if (setting_get($flag) === '1') continue; // zaten gönderildi

    $sent = false;
    if (!empty($r['email'])) {
        $mr = mail_subscription_reminder((string)$r['email'], (string)$r['name'], $days, $expStr);
        $sent = $sent || $mr['ok'];
    }
    if (!empty($r['phone'])) {
        $when = $days <= 0 ? 'bugun' : "{$days} gun icinde";
        $sr = sms_send((string)$r['phone'], "menuiste: Aboneliginiz {$when} sona eriyor. Kesintisiz hizmet icin yenileme yapin: menuiste.com.tr/iletisim");
        $sent = $sent || $sr['ok'];
    }

    if ($sent) {
        setting_set($flag, '1');
        $sentCount++;
    }
    echo date('Y-m-d H:i') . " | {$r['name']} (#{$r['id']}) — kalan {$days} gün — " . ($sent ? 'gönderildi' : 'atlandı (iletişim yok/başarısız)') . "\n";
}

echo "Toplam gönderim: {$sentCount}\n";
