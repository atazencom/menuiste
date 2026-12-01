<?php
declare(strict_types=1);
/**
 * menüiste — Otomatik ürün görseli (Profesyonel pakete özel)
 * Akış: ürün adı → İngilizce arama terimi → Unsplash stok foto → yoksa gpt-image-1 AI üretimi.
 * Bulunan görsel public/uploads'a "auto_*" adıyla kaydedilir; dosya adı döndürülür.
 */

/** Türkçe ürün adını 2-4 kelimelik İngilizce yemek arama terimine çevir (stok + AI için). */
function pimg_en_query(string $name): string
{
    $name = trim($name);
    if ($name === '') return '';
    $r = openai_json([
        ['role' => 'system', 'content' => 'You convert a Turkish menu item name into a short English food photography search query (2-4 words, singular, no brand names). Reply as JSON: {"q":"..."}. Example: "Mercimek Çorbası" -> {"q":"lentil soup"}.'],
        ['role' => 'user', 'content' => $name],
    ], 60, 20);
    $q = is_array($r) ? trim((string)($r['q'] ?? '')) : '';
    // AI başarısızsa ham adı kullan (yine de aranabilir)
    return $q !== '' ? $q : $name;
}

/** Uzak URL'den görseli indirip uploads'a kaydet. Dönüş: dosya adı ya da null. */
function pimg_save_from_url(string $url, string $ext = 'jpg'): ?string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_USERAGENT => 'menuiste/1.0',
    ]);
    $data = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    if ($data === false || $http !== 200 || strlen((string)$data) < 1024) return null;
    return pimg_store((string)$data, $ext);
}

/** Ham görsel verisini uploads'a "auto_*" adıyla yaz. */
function pimg_store(string $bytes, string $ext = 'jpg'): ?string
{
    if (!is_dir(UPLOAD_DIR) && !@mkdir(UPLOAD_DIR, 0755, true)) return null;
    $ext = in_array($ext, ['jpg', 'png', 'webp'], true) ? $ext : 'jpg';
    $name = 'auto_' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (@file_put_contents(UPLOAD_DIR . '/' . $name, $bytes) === false) return null;
    return $name;
}

/** Unsplash'te ara, ilk uygun yatay/kare fotoğrafı indir. Anahtar yoksa null. */
function pimg_unsplash(string $query): ?string
{
    $key = setting_get('unsplash_key');
    if ($key === '' || $query === '') return null;
    $url = 'https://api.unsplash.com/search/photos?per_page=1&orientation=squarish&content_filter=high&query=' . rawurlencode($query);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => ['Authorization: Client-ID ' . $key, 'Accept-Version: v1'],
    ]);
    $res = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    if ($http !== 200) return null;
    $j = json_decode((string)$res, true);
    $photo = $j['results'][0] ?? null;
    if (!$photo) return null;
    // Menü için ~1080px yeterli; 'regular' boyutu kullan
    $imgUrl = $photo['urls']['regular'] ?? ($photo['urls']['small'] ?? '');
    if ($imgUrl === '') return null;
    return pimg_save_from_url($imgUrl, 'jpg');
}

/** gpt-image-1 ile ürün görseli üret. Dönüş: dosya adı ya da null. */
function pimg_ai(string $name, string $enQuery = ''): ?string
{
    $key = openai_key();
    if ($key === '') return null;
    $subject = $enQuery !== '' ? $enQuery : $name;
    $prompt = "Professional food photography of \"{$subject}\", a Turkish restaurant dish. Appetizing, freshly served on a clean plate, 45-degree angle, soft natural lighting, shallow depth of field, high detail, no text, no watermark, menu-ready.";
    $payload = json_encode([
        'model' => 'gpt-image-1',
        'prompt' => $prompt,
        'n' => 1,
        'size' => '1024x1024',
        'quality' => 'medium',
    ], JSON_UNESCAPED_UNICODE);
    $ch = curl_init('https://api.openai.com/v1/images/generations');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $key],
        CURLOPT_TIMEOUT => 120,
        CURLOPT_CONNECTTIMEOUT => 12,
    ]);
    $res = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    if ($http !== 200) {
        error_log('[menuiste-pimg] gpt-image-1 HTTP ' . $http);
        return null;
    }
    $j = json_decode((string)$res, true);
    $b64 = $j['data'][0]['b64_json'] ?? '';
    if ($b64 === '') return null;
    $bytes = base64_decode($b64, true);
    if ($bytes === false) return null;
    return pimg_store($bytes, 'png');
}

/**
 * Ana giriş: ürün adına göre görsel bul.
 * Dönüş: ['file'=>dosyaAdı, 'source'=>'unsplash'|'ai'] ya da ['error'=>mesaj].
 */
function product_find_image(string $name): array
{
    $name = trim($name);
    if ($name === '') return ['error' => 'Önce ürün adını yazın.'];

    $en = pimg_en_query($name);

    // 1) Stok fotoğraf (telifsiz)
    if (($f = pimg_unsplash($en)) !== null) {
        return ['file' => $f, 'source' => 'unsplash'];
    }
    // 2) AI üretimi (fallback)
    if (($f = pimg_ai($name, $en)) !== null) {
        return ['file' => $f, 'source' => 'ai'];
    }
    return ['error' => 'Uygun görsel bulunamadı. Elle yükleyebilir ya da tekrar deneyebilirsiniz.'];
}

/**
 * Formdan gelen otomatik görsel dosya adını güvenle doğrula.
 * Yalnız uploads içindeki, bizim ürettiğimiz "auto_*" dosyaları kabul edilir (keyfi yol reddedilir).
 */
function claim_auto_image(string $field): ?string
{
    $v = basename(trim((string)($_POST[$field] ?? '')));
    if ($v === '' || !str_starts_with($v, 'auto_')) return null;
    return is_file(UPLOAD_DIR . '/' . $v) ? $v : null;
}
