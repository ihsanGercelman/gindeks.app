<?php
// Windows kurucusunun indirilmesi (İhsan, 0.1.18): önce sayılır, sonra yayımlanan kurucuya yönlendirilir.
// Hangi kurucunun yayımlandığını surum.json söyler (masaüstü paket/derle.ps1 üretir, kurucuyla buraya konur).
// Yalnız sayı tutulur (gün, sürüm, tür); indirenin adresi ya da kimliği saklanmaz (gizlilik politikası).
// ?guncelleme=<sürüm>: Gindeks'in kendi güncellemesi; yeni indirmeden ayrı sayılır.
$bilgi = json_decode((string)@file_get_contents(__DIR__ . '/surum.json'), true);
$dosya = is_array($bilgi) ? (string)($bilgi['dosya'] ?? '') : '';
if (!preg_match('/^Gindeks_Kurulum_[0-9.]+\.exe$/', $dosya) || !is_file(__DIR__ . '/' . $dosya)) {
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
    foreach (['toplam' => 'hepsi', 'surum' => (string)$bilgi['surum'], 'gun' => gmdate('Y-m-d')] as $grup => $anahtar) {
        $s[$grup][$anahtar][$tur] = ($s[$grup][$anahtar][$tur] ?? 0) + 1;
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
