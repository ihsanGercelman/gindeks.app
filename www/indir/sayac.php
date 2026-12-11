<?php
// İndirme sayacı (İhsan, 0.1.18; Windows/Mac ve ülke 0.1.22): windows.php ve mac.php bunu çağırır. Önce sayılır,
// sonra yayımlanan kurucuya yönlendirilir. Hangi kurucunun yayımlandığını <platform> sürüm dosyası söyler
// (masaüstünün paket betikleri üretir, kurucuyla buraya koyar). Yalnız sayı tutulur (toplam, ay, gün, sürüm, ülke;
// platform ve tür başına); indirenin adresi ya da kimliği saklanmaz (gizlilik politikası). Ülke adresten o an
// bulunur (ulke/, DB-IP verisi). ?guncelleme=<sürüm>: Gindeks'in kendi güncellemesi, yeni indirmeden ayrı sayılır;
// güncellemede ayrıca sürüm × ülke (guncelleme_ulke).
// Aynı anda gelen indirmeler sayıyı bozmaz: dosya kilitli (flock) okunup yazılır, öbürü kilidi bekler.

// adresin ülkesi: ulke/ip4.bin ya da ip6.bin'de ikili arama (kayıt: başlangıç + 2 harf; ulke_verisi_hazirla.py)
function ulke(string $adres): string
{
    $ikili = @inet_pton($adres);
    if ($ikili === false) {
        return 'ZZ';
    }
    if (strlen($ikili) === 16 && strncmp($ikili, hex2bin('00000000000000000000ffff'), 12) === 0) {
        $ikili = substr($ikili, 12);  // IPv6 içinde IPv4 (::ffff:a.b.c.d)
    }
    $uzun = strlen($ikili) === 4 ? 4 : 8;
    $anahtar = substr($ikili, 0, $uzun);
    $dosya = __DIR__ . '/ulke/ip' . ($uzun === 4 ? 4 : 6) . '.bin';
    $f = @fopen($dosya, 'rb');
    if (!$f) {
        return 'ZZ';
    }
    $boy = $uzun + 2;
    $alt = 0;
    $ust = intdiv((int)filesize($dosya), $boy) - 1;
    $bulunan = 'ZZ';
    while ($alt <= $ust) {  // başlangıcı adrese eşit ya da küçük olan son kayıt
        $orta = intdiv($alt + $ust, 2);
        fseek($f, $orta * $boy);
        $kayit = fread($f, $boy);
        if (strcmp(substr($kayit, 0, $uzun), $anahtar) <= 0) {
            $bulunan = substr($kayit, $uzun, 2);
            $alt = $orta + 1;
        } else {
            $ust = $orta - 1;
        }
    }
    fclose($f);
    return preg_match('/^[A-Z]{2}$/', $bulunan) ? $bulunan : 'ZZ';
}

function indir(string $platform, string $surum_dosyasi, string $uzanti): void
{
    $bilgi = json_decode((string)@file_get_contents(__DIR__ . '/' . $surum_dosyasi), true);
    $dosya = is_array($bilgi) ? (string)($bilgi['dosya'] ?? '') : '';
    if (!preg_match('/^Gindeks_Kurulum_[0-9.]+\.' . $uzanti . '$/', $dosya) || !is_file(__DIR__ . '/' . $dosya)) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Kurulum dosyası şu an hazır değil.';
        exit;
    }
    $tur = isset($_GET['guncelleme']) ? 'guncelleme' : 'indirme';
    $klasor = __DIR__ . '/sayac';
    if (!is_dir($klasor)) {
        @mkdir($klasor, 0755);
    }
    $f = @fopen($klasor . '/sayac.json', 'c+');
    if ($f && flock($f, LOCK_EX)) {
        $s = json_decode((string)stream_get_contents($f), true);
        if (!is_array($s)) {
            $s = [];
        }
        $gruplar = ['toplam' => 'hepsi', 'ay' => gmdate('Y-m'), 'gun' => gmdate('Y-m-d'),
                    'surum' => (string)$bilgi['surum'], 'ulke' => ulke((string)($_SERVER['REMOTE_ADDR'] ?? ''))];
        foreach ($gruplar as $grup => $anahtar) {
            $s[$grup][$anahtar][$platform][$tur] = ($s[$grup][$anahtar][$platform][$tur] ?? 0) + 1;
        }
        if ($tur === 'guncelleme') {  // hangi sürüme hangi ülkeden kaç güncelleme (İhsan, 0.1.23)
            $d = &$s['guncelleme_ulke'][$gruplar['surum']][$gruplar['ulke']][$platform][$tur];
            $d = ($d ?? 0) + 1;
            unset($d);
        }
        ftruncate($f, 0);
        rewind($f);
        fwrite($f, json_encode($s));
        fflush($f);
        flock($f, LOCK_UN);
    }
    if ($f) {
        fclose($f);
    }
    header('Cache-Control: no-store');
    header('Location: ' . rawurlencode($dosya), true, 302);
}
