<?php
declare(strict_types=1);
/*
 * Web Push (PWA bildirimleri) — VAPID ile, yük şifrelemesiz "tik" push.
 * Panel yeni sipariş aldığında abone cihazlara sessiz bir push gönderir;
 * service worker (public/sw.js) bunu alıp "Yeni sipariş" bildirimini gösterir.
 * Yük (payload) şifrelemesi yapılmaz — bu yüzden RFC8291 karmaşası gerekmez,
 * yalnızca VAPID (ES256 JWT) yetkilendirmesi kullanılır.
 */

// VAPID anahtarları — public tarafta paylaşılır, private yalnız sunucuda kalır.
const VAPID_PUBLIC = 'BHaTMDGZgkPpbRPawiTT5gKuidUhZVD3RO7UPIxMGM-M_8fl5C5H6gBc7oB1g_tYTHx2neMs98Ps4sexl-AwVFY';
const VAPID_PRIVATE_PEM_B64 = 'LS0tLS1CRUdJTiBQUklWQVRFIEtFWS0tLS0tCk1JR0hBZ0VBTUJNR0J5cUdTTTQ5QWdFR0NDcUdTTTQ5QXdFSEJHMHdhd0lCQVFRZ0xXampTVzEyUGcxdWlXeGkKRmZrSnFiSmFLMEpWdHNqR1cva2Irc2xNemlTaFJBTkNBQVIya3pBeG1ZSkQ2VzBUMnNJazArWUNyb25WSVdWUQo5MFR1MUR5TVRCalBqUC9INWVRdVIrb0FYTzZBZFlQN1dFeDhkcDNqTFBmRDdPTEhzWmZnTUZSVwotLS0tLUVORCBQUklWQVRFIEtFWS0tLS0tCg==';
const VAPID_SUBJECT = 'mailto:info@menuiste.com.tr';

function b64url_encode(string $b): string { return rtrim(strtr(base64_encode($b), '+/', '-_'), '='); }

function push_ensure_schema(): void {
    static $done = false;
    if ($done) return;
    db()->exec('CREATE TABLE IF NOT EXISTS push_subscriptions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        restaurant_id INTEGER NOT NULL,
        endpoint TEXT NOT NULL UNIQUE,
        p256dh TEXT NOT NULL DEFAULT \'\',
        auth TEXT NOT NULL DEFAULT \'\',
        created_at TEXT NOT NULL DEFAULT (datetime(\'now\'))
    )');
    $done = true;
}

function push_subscribe(int $rid, string $endpoint, string $p256dh = '', string $auth = ''): void {
    push_ensure_schema();
    if ($endpoint === '') return;
    db()->prepare('INSERT INTO push_subscriptions (restaurant_id, endpoint, p256dh, auth) VALUES (?, ?, ?, ?)
        ON CONFLICT(endpoint) DO UPDATE SET restaurant_id = excluded.restaurant_id, p256dh = excluded.p256dh, auth = excluded.auth')
        ->execute([$rid, $endpoint, $p256dh, $auth]);
}

function push_unsubscribe(string $endpoint): void {
    push_ensure_schema();
    db()->prepare('DELETE FROM push_subscriptions WHERE endpoint = ?')->execute([$endpoint]);
}

// DER imzasını (ECDSA) ham 64 baytlık r||s biçimine çevirir (JWS ES256 için gerekli).
function der_to_raw_sig(string $der): string {
    $off = 0;
    if (($der[$off++] ?? '') !== "\x30") return $der; // SEQUENCE değilse bırak
    $len = ord($der[$off++]);
    if ($len & 0x80) { $n = $len & 0x7f; $off += $n; }
    $read = function () use (&$off, $der) {
        $off++; // INTEGER tag
        $l = ord($der[$off++]);
        $v = substr($der, $off, $l); $off += $l;
        return ltrim($v, "\x00");
    };
    $r = $read(); $s = $read();
    return str_pad($r, 32, "\x00", STR_PAD_LEFT) . str_pad($s, 32, "\x00", STR_PAD_LEFT);
}

// VAPID JWT üretir (aud = push servisi origin'i).
function vapid_jwt(string $audience): ?string {
    $pem = base64_decode(VAPID_PRIVATE_PEM_B64);
    $pk = openssl_pkey_get_private($pem);
    if (!$pk) return null;
    $header = b64url_encode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
    $payload = b64url_encode(json_encode([
        'aud' => $audience,
        'exp' => time() + 12 * 3600,
        'sub' => VAPID_SUBJECT,
    ]));
    $signingInput = $header . '.' . $payload;
    $der = '';
    if (!openssl_sign($signingInput, $der, $pk, OPENSSL_ALGO_SHA256)) return null;
    $sig = b64url_encode(der_to_raw_sig($der));
    return $signingInput . '.' . $sig;
}

// Tek bir aboneye push gönderir. $err ile push servisinin yanıt gövdesi/kodu geri döner (teşhis).
// Dönen HTTP kodu 404/410 ise abonelik ölmüştür → silinir.
function web_push_send(array $sub, ?string &$err = null): int {
    $endpoint = $sub['endpoint'];
    $parts = parse_url($endpoint);
    if (!$parts || empty($parts['host'])) { $err = 'gecersiz endpoint'; return 0; }
    $audience = ($parts['scheme'] ?? 'https') . '://' . $parts['host'];
    $jwt = vapid_jwt($audience);
    if ($jwt === null) { $err = 'jwt uretilemedi'; return 0; }
    $headers = [
        'Authorization: vapid t=' . $jwt . ', k=' . VAPID_PUBLIC,
        'TTL: 1800',
        'Urgency: high',
        'Content-Length: 0',
        'Content-Type:', // curl'ün eklediği urlencoded başlığını temizle
        'Expect:',       // 100-continue devre dışı
    ];
    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => '',
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_CONNECTTIMEOUT => 6,
    ]);
    $body = curl_exec($ch);
    $cerr = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $err = $cerr !== '' ? ('curl: ' . $cerr) : (is_string($body) ? mb_substr(trim($body), 0, 200) : '');
    if ($code === 404 || $code === 410) push_unsubscribe($endpoint);
    return $code;
}

// Restoranın tüm abone cihazlarına push gönderir; her abone için {host, code, err} döner.
function push_send_collect(int $rid): array {
    push_ensure_schema();
    $out = [];
    try {
        $st = db()->prepare('SELECT * FROM push_subscriptions WHERE restaurant_id = ?');
        $st->execute([$rid]);
        foreach ($st->fetchAll() as $sub) {
            $err = null;
            $code = web_push_send($sub, $err);
            $out[] = ['host' => parse_url($sub['endpoint'], PHP_URL_HOST), 'code' => $code, 'err' => $err];
        }
    } catch (Throwable $e) { $out[] = ['host' => '', 'code' => 0, 'err' => $e->getMessage()]; }
    return $out;
}

// Yeni sipariş push'u (sessiz başarısızlık — asıl akışı bozmaz).
function push_send_to_restaurant(int $rid): void {
    try { push_send_collect($rid); } catch (Throwable $e) { /* yut */ }
}
