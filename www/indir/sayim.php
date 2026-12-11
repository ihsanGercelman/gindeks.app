<?php
// İndirme ve güncelleme sayıları (İhsan, 0.1.18; Windows/Mac, ay ve ülke 0.1.22; güncellemeler ayrı, sürüm × ülke 0.1.23): yalnız anahtarla açılır (sayim.php?k=…).
// Anahtarın kendisi depoda yok, yalnız SHA-256 özeti; anahtar İhsan'da. Arama motorlarına kapalı (noindex,
// robots.txt /indir/). Sayılar sayac.php'nin yazdığı sayac/sayac.json'dan: [grup][anahtar][platform][tür].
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
$sayi = fn(array $d, string $platform, string $tur) => (int)($d[$platform][$tur] ?? 0);
$toplam = fn(array $d, string $tur = 'indirme') => $sayi($d, 'windows', $tur) + $sayi($d, 'mac', $tur);

// satır: Windows, Mac, toplam; tür indirme (sitedeki düğmeler) ya da guncelleme (Gindeks'in kendi güncellemesi).
// O türde sayısı 0 olan satır yazılmaz (ör. yalnız indirme olan ay güncelleme tablosunda)
function tablo(string $baslik, array $satirlar, string $tur, callable $e, callable $sayi, callable $toplam,
               string $h = 'h2'): string
{
    $satirlar = array_filter($satirlar, fn($d) => $toplam($d, $tur) > 0);
    $html = "<$h>" . $e($baslik) . "</$h>";
    if (!$satirlar) {
        return $html . '<p>Henüz ' . ($tur === 'indirme' ? 'indirme' : 'güncelleme') . ' yok.</p>';
    }
    $html .= '<table><tr><th></th><th>Windows</th><th>Mac</th><th>Toplam</th></tr>';
    foreach ($satirlar as $ad => $d) {
        $html .= '<tr><td>' . $e($ad) . '</td><td>' . $sayi($d, 'windows', $tur) . '</td><td>'
            . $sayi($d, 'mac', $tur) . '</td><td><b>' . $toplam($d, $tur) . '</b></td></tr>';
    }
    return $html . '</table>';
}

const AYLAR = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
$ay = [];
$aylar = $s['ay'] ?? [];
krsort($aylar);
foreach ($aylar as $a => $d) {
    $ay[AYLAR[(int)substr($a, 5, 2) - 1] . ' ' . substr($a, 0, 4)] = $d;
}
$surum = $s['surum'] ?? [];
uksort($surum, fn($a, $b) => version_compare($b, $a));
$gun = $s['gun'] ?? [];
krsort($gun);
// ülkeler: en çok indirenden aza; adlar Türkçe (Unicode CLDR, Python babel ile bir kez alındı), listede olmayan kod
// olduğu gibi
const ULKE_ADI = '{"AC":"Ascension Adası","AD":"Andorra","AE":"Birleşik Arap Emirlikleri","AF":"Afganistan","AG":"Antigua ve Barbuda","AI":"Anguilla","AL":"Arnavutluk","AM":"Ermenistan","AO":"Angola","AQ":"Antarktika","AR":"Arjantin","AS":"Amerikan Samoası","AT":"Avusturya","AU":"Avustralya","AW":"Aruba","AX":"Åland Adaları","AZ":"Azerbaycan","BA":"Bosna-Hersek","BB":"Barbados","BD":"Bangladeş","BE":"Belçika","BF":"Burkina Faso","BG":"Bulgaristan","BH":"Bahreyn","BI":"Burundi","BJ":"Benin","BL":"Saint Barthelemy","BM":"Bermuda","BN":"Brunei","BO":"Bolivya","BQ":"Karayip Hollandası","BR":"Brezilya","BS":"Bahamalar","BT":"Butan","BV":"Bouvet Adası","BW":"Botsvana","BY":"Belarus","BZ":"Belize","CA":"Kanada","CC":"Cocos (Keeling) Adaları","CD":"Kongo - Kinşasa","CF":"Orta Afrika Cumhuriyeti","CG":"Kongo - Brazavil","CH":"İsviçre","CI":"Côte d’Ivoire","CK":"Cook Adaları","CL":"Şili","CM":"Kamerun","CN":"Çin","CO":"Kolombiya","CP":"Clipperton Adası","CQ":"Sark","CR":"Kosta Rika","CU":"Küba","CV":"Cabo Verde","CW":"Curaçao","CX":"Christmas Adası","CY":"Kıbrıs","CZ":"Çekya","DE":"Almanya","DG":"Diego Garcia","DJ":"Cibuti","DK":"Danimarka","DM":"Dominika","DO":"Dominik Cumhuriyeti","DZ":"Cezayir","EA":"Ceuta ve Melilla","EC":"Ekvador","EE":"Estonya","EG":"Mısır","EH":"Batı Sahra","ER":"Eritre","ES":"İspanya","ET":"Etiyopya","EU":"Avrupa Birliği","EZ":"Euro Bölgesi","FI":"Finlandiya","FJ":"Fiji","FK":"Falkland Adaları","FM":"Mikronezya","FO":"Faroe Adaları","FR":"Fransa","GA":"Gabon","GB":"Birleşik Krallık","GD":"Grenada","GE":"Gürcistan","GF":"Fransız Guyanası","GG":"Guernsey","GH":"Gana","GI":"Cebelitarık","GL":"Grönland","GM":"Gambiya","GN":"Gine","GP":"Guadeloupe","GQ":"Ekvator Ginesi","GR":"Yunanistan","GS":"Güney Georgia ve Güney Sandwich Adaları","GT":"Guatemala","GU":"Guam","GW":"Gine-Bissau","GY":"Guyana","HK":"Çin Hong Kong ÖİB","HM":"Heard Adası ve McDonald Adaları","HN":"Honduras","HR":"Hırvatistan","HT":"Haiti","HU":"Macaristan","IC":"Kanarya Adaları","ID":"Endonezya","IE":"İrlanda","IL":"İsrail","IM":"Man Adası","IN":"Hindistan","IO":"Britanya Hint Okyanusu Toprakları","IQ":"Irak","IR":"İran","IS":"İzlanda","IT":"İtalya","JE":"Jersey","JM":"Jamaika","JO":"Ürdün","JP":"Japonya","KE":"Kenya","KG":"Kırgızistan","KH":"Kamboçya","KI":"Kiribati","KM":"Komorlar","KN":"Saint Kitts ve Nevis","KP":"Kuzey Kore","KR":"Güney Kore","KW":"Kuveyt","KY":"Cayman Adaları","KZ":"Kazakistan","LA":"Laos","LB":"Lübnan","LC":"Saint Lucia","LI":"Liechtenstein","LK":"Sri Lanka","LR":"Liberya","LS":"Lesotho","LT":"Litvanya","LU":"Lüksemburg","LV":"Letonya","LY":"Libya","MA":"Fas","MC":"Monako","MD":"Moldova","ME":"Karadağ","MF":"Saint Martin","MG":"Madagaskar","MH":"Marshall Adaları","MK":"Kuzey Makedonya","ML":"Mali","MM":"Myanmar (Burma)","MN":"Moğolistan","MO":"Çin Makao ÖİB","MP":"Kuzey Mariana Adaları","MQ":"Martinik","MR":"Moritanya","MS":"Montserrat","MT":"Malta","MU":"Mauritius","MV":"Maldivler","MW":"Malavi","MX":"Meksika","MY":"Malezya","MZ":"Mozambik","NA":"Namibya","NC":"Yeni Kaledonya","NE":"Nijer","NF":"Norfolk Adası","NG":"Nijerya","NI":"Nikaragua","NL":"Hollanda","NO":"Norveç","NP":"Nepal","NR":"Nauru","NU":"Niue","NZ":"Yeni Zelanda","OM":"Umman","PA":"Panama","PE":"Peru","PF":"Fransız Polinezyası","PG":"Papua Yeni Gine","PH":"Filipinler","PK":"Pakistan","PL":"Polonya","PM":"Saint Pierre ve Miquelon","PN":"Pitcairn Adaları","PR":"Porto Riko","PS":"Filistin Bölgeleri","PT":"Portekiz","PW":"Palau","PY":"Paraguay","QA":"Katar","QO":"Uzak Okyanusya","RE":"Reunion","RO":"Romanya","RS":"Sırbistan","RU":"Rusya","RW":"Ruanda","SA":"Suudi Arabistan","SB":"Solomon Adaları","SC":"Seyşeller","SD":"Sudan","SE":"İsveç","SG":"Singapur","SH":"Saint Helena","SI":"Slovenya","SJ":"Svalbard ve Jan Mayen","SK":"Slovakya","SL":"Sierra Leone","SM":"San Marino","SN":"Senegal","SO":"Somali","SR":"Surinam","SS":"Güney Sudan","ST":"Sao Tome ve Principe","SV":"El Salvador","SX":"Sint Maarten","SY":"Suriye","SZ":"Esvatini","TA":"Tristan da Cunha","TC":"Turks ve Caicos Adaları","TD":"Çad","TF":"Fransız Güney Toprakları","TG":"Togo","TH":"Tayland","TJ":"Tacikistan","TK":"Tokelau","TL":"Timor-Leste","TM":"Türkmenistan","TN":"Tunus","TO":"Tonga","TR":"Türkiye","TT":"Trinidad ve Tobago","TV":"Tuvalu","TW":"Tayvan","TZ":"Tanzanya","UA":"Ukrayna","UG":"Uganda","UM":"ABD Küçük Harici Adaları","UN":"Birleşmiş Milletler","US":"Amerika Birleşik Devletleri","UY":"Uruguay","UZ":"Özbekistan","VA":"Vatikan","VC":"Saint Vincent ve Grenadinler","VE":"Venezuela","VG":"Britanya Virjin Adaları","VI":"ABD Virjin Adaları","VN":"Vietnam","VU":"Vanuatu","WF":"Wallis ve Futuna","WS":"Samoa","XA":"Psödo Aksanlar","XB":"Psödo Bidi","XK":"Kosova","YE":"Yemen","YT":"Mayotte","ZA":"Güney Afrika","ZM":"Zambiya","ZW":"Zimbabve","ZZ":"Bilinmiyor"}';
$adlar = json_decode(ULKE_ADI, true);
// ülke kodlarıyla gelen sayılar adlarıyla, o türde en çoktan aza
$ulkeler = function (array $kodlar, string $tur) use ($adlar, $toplam): array {
    $sonuc = [];
    foreach ($kodlar as $kod => $d) {
        $sonuc[($adlar[$kod] ?? $kod) . ($kod === 'ZZ' ? '' : " ($kod)")] = $d;
    }
    uasort($sonuc, fn($a, $b) => $toplam($b, $tur) <=> $toplam($a, $tur));
    return $sonuc;
};
$hepsi = ['Hepsi' => $s['toplam']['hepsi'] ?? []];
// güncellemeler: her sürüm (Gindeks'in güncellendiği yeni sürüm), yeniden eskiye, ülke başına
$gsurum = $s['guncelleme_ulke'] ?? [];
uksort($gsurum, fn($a, $b) => version_compare($b, $a));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gindeks indirme ve güncelleme sayıları</title>
<style>
  body { background: #091f3c; color: #fff; font: 16px/1.5 system-ui, sans-serif; margin: 2rem auto; max-width: 44rem; padding: 0 1rem; }
  h1 { font-size: 1.4rem; } h1 + h1, table + h1, p + h1 { margin-top: 3rem; } h3 { font-size: 1rem; color: #7fd6ff; margin-top: 1.5rem; } h2 { font-size: 1.1rem; color: #7fd6ff; margin-top: 2rem; }
  table { border-collapse: collapse; width: 100%; font-variant-numeric: tabular-nums; }
  th, td { padding: .35rem .6rem; border-bottom: 1px solid #ffffff22; text-align: right; }
  th:first-child, td:first-child { text-align: left; }
  th { color: #ffffffaa; font-weight: normal; }
  p { color: #ffffffaa; } a { color: #7fd6ff; }
</style>
</head>
<body>
<h1>Gindeks indirme ve güncelleme sayıları</h1>
<p>İndirme: sitedeki Windows ve Mac düğmeleri (yeni kullanıcı). Güncelleme: kullanıcının Gindeks'ten yaptığı
güncelleme, güncellendiği sürümle. Aylar ve günler UTC. Ülke, adresten o an bulunur; adres saklanmaz.</p>
<h1>İndirmeler</h1>
<?= tablo('Toplam', $hepsi, 'indirme', $e, $sayi, $toplam) ?>
<?= tablo('Ay ay', $ay, 'indirme', $e, $sayi, $toplam) ?>
<?= tablo('Ülke başına', $ulkeler($s['ulke'] ?? [], 'indirme'), 'indirme', $e, $sayi, $toplam) ?>
<?= tablo('Sürüm başına', $surum, 'indirme', $e, $sayi, $toplam) ?>
<?= tablo('Son 60 gün', array_slice($gun, 0, 60, true), 'indirme', $e, $sayi, $toplam) ?>
<h1>Güncellemeler</h1>
<?= tablo('Toplam', $hepsi, 'guncelleme', $e, $sayi, $toplam) ?>
<?= tablo('Sürüm başına', $surum, 'guncelleme', $e, $sayi, $toplam) ?>
<?= tablo('Ülke başına (bütün sürümler)', $ulkeler($s['ulke'] ?? [], 'guncelleme'), 'guncelleme', $e, $sayi, $toplam) ?>
<?php foreach ($gsurum as $surum_adi => $kodlar): ?>
<?= tablo("$surum_adi sürümüne güncelleyenler, ülke başına", $ulkeler($kodlar, 'guncelleme'), 'guncelleme', $e, $sayi,
          $toplam, 'h3') ?>
<?php endforeach ?>
<?= tablo('Ay ay', $ay, 'guncelleme', $e, $sayi, $toplam) ?>
<p><a href="https://db-ip.com">IP Geolocation by DB-IP</a></p>
</body>
</html>
