<?php
// İndirme sayıları (İhsan, 0.1.18): yalnız anahtarla açılır (sayim.php?k=…). Anahtarın kendisi depoda yok,
// yalnız SHA-256 özeti; anahtar İhsan'da.
const OZET = 'adcc8e6762e2ed83633b66d0b5784475f28a6fe52eb7cc97bac7fd42b5ca3a29';
if (!hash_equals(OZET, hash('sha256', (string)($_GET['k'] ?? '')))) {
    http_response_code(404);
    exit;
}
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
$s = json_decode((string)@file_get_contents(__DIR__ . '/sayac/sayac.json'), true);
if (!is_array($s)) {
    $s = [];
}
$e = fn($x) => htmlspecialchars((string)$x, ENT_QUOTES, 'UTF-8');

function tablo(string $baslik, array $satirlar, callable $e): string
{
    $h = '<h2>' . $e($baslik) . '</h2><table><tr><th></th><th>İndirme</th><th>Güncelleme</th></tr>';
    foreach ($satirlar as $ad => $d) {
        $h .= '<tr><td>' . $e($ad) . '</td><td>' . (int)($d['indirme'] ?? 0) . '</td><td>' . (int)($d['guncelleme'] ?? 0) . '</td></tr>';
    }
    return $h . '</table>';
}

$surum = $s['surum'] ?? [];
uksort($surum, fn($a, $b) => version_compare($b, $a));
$gun = $s['gun'] ?? [];
krsort($gun);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gindeks indirme sayıları</title>
<style>
  body { background: #091f3c; color: #fff; font: 16px/1.5 system-ui, sans-serif; margin: 2rem auto; max-width: 40rem; padding: 0 1rem; }
  h1 { font-size: 1.4rem; } h2 { font-size: 1.1rem; color: #7fd6ff; margin-top: 2rem; }
  table { border-collapse: collapse; width: 100%; }
  th, td { padding: .35rem .6rem; border-bottom: 1px solid #ffffff22; text-align: right; }
  th:first-child, td:first-child { text-align: left; }
  p { color: #ffffffaa; }
</style>
</head>
<body>
<h1>Gindeks indirme sayıları</h1>
<p>İndirme: sitedeki indirme düğmesi. Güncelleme: Gindeks'in kendi indirdiği yeni sürüm. Günler UTC.</p>
<?= tablo('Toplam', ['Hepsi' => $s['toplam']['hepsi'] ?? []], $e) ?>
<?= tablo('Sürüm başına', $surum, $e) ?>
<?= tablo('Son 60 gün', array_slice($gun, 0, 60, true), $e) ?>
</body>
</html>
