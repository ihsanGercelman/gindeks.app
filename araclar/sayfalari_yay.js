// Sitenin sayfalarını her dil için içi dolu olarak üretir (arama motorları her dili ayrı adreste, JavaScript'siz görsün).
// Kaynak: kaynak/*.html şablonları (data-m anahtarları) ve kaynak/metinler.js. Çıktı: www/<dil>/<sayfa>, kökte
// x-default sayfası (İngilizce içerik; ziyaretçiyi seçtiği ya da tarayıcısının diline yönlendirir), sitemap.xml.
// Kullanım: node araclar/sayfalari_yay.js
'use strict';
const fs = require('fs');
const path = require('path');
const vm = require('vm');

const KOK = path.resolve(__dirname, '..');
const WWW = path.join(KOK, 'www');
const SITE = 'https://gindeks.app/';
// Şablon → yayımlanan ad ('' dizinin kendisi) ve özel ek bilgi
const SAYFALAR = [
  { sablon: 'index.html', ad: '', baslik: 'a.sayfa', tanim: 'a.tanim', uygulama: true }
];
const YEDEK = 'en'; // x-default ve tanınmayan tarayıcı dili
const OG_YERI = { tr: 'tr_TR', en: 'en_US', de: 'de_DE', fr: 'fr_FR', es: 'es_ES', it: 'it_IT', pt: 'pt_BR', zh: 'zh_CN' };

const { DILLER, METINLER } = vm.runInNewContext(
  fs.readFileSync(path.join(KOK, 'kaynak', 'metinler.js'), 'utf8') + ';({ DILLER, METINLER })');
const KODLAR = DILLER.map(d => d[0]);

const kacir = s => s.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const yaziya = s => s.replace(/<[^>]+>/g, '').replace(/\s+/g, ' ').trim(); // HTML'li değerin düz metni
const adres = (dil, s) => SITE + (dil ? dil + '/' : '') + s.ad;

function metin(dil, anahtar) {
  const m = METINLER[dil][anahtar];
  if (m === undefined) throw new Error(`${dil}: '${anahtar}' anahtarı yok`);
  return m;
}

// Görece varlık yollarını (img/, css/, js/, gizlilik.html) dil klasöründen köke bağlar.
const yollariBagla = (html, onek) => onek ? html.replace(/\b(src|href)="(?!#|[a-z]+:|\/|\.\.\/)/g, `$1="${onek}`) : html;

function seo(dil, s, kok) {
  const m = k => yaziya(metin(dil, k));
  const satirlar = [];
  if (!kok) satirlar.push(`<link rel="canonical" href="${adres(dil, s)}">`);
  for (const d of KODLAR) satirlar.push(`<link rel="alternate" hreflang="${DILLER.find(x => x[0] === d)[2]}" href="${adres(d, s)}">`);
  satirlar.push(`<link rel="alternate" hreflang="x-default" href="${adres('', s)}">`);
  const gorsel = `img/paylasim/${dil}.jpg`; // açılış panosu, o dilde (İhsan, 2026-12-12)
  satirlar.push(
    `<meta property="og:type" content="website">`,
    `<meta property="og:site_name" content="Gindeks">`,
    `<meta property="og:title" content="${kacir(m(s.baslik))}">`,
    `<meta property="og:description" content="${kacir(m(s.tanim))}">`,
    `<meta property="og:url" content="${adres(kok ? '' : dil, s)}">`,
    `<meta property="og:image" content="${SITE + gorsel}">`,
    `<meta property="og:locale" content="${OG_YERI[dil]}">`,
    ...KODLAR.filter(d => d !== dil).map(d => `<meta property="og:locale:alternate" content="${OG_YERI[d]}">`),
    `<meta name="twitter:card" content="summary_large_image">`);
  if (s.uygulama) {
    // Arama motorları için uygulama bilgisi; özellik listesi sayfadaki özellik, gizlilik, üretim ve mobil başlıklarından
    const kalin = k => [...metin(dil, k).matchAll(/<b>(.*?)\.?<\/b>/g)].map(x => x[1]);
    const ozellikler = [
      ...Object.keys(METINLER[dil]).filter(k => /^oz\.[a-z]+$/.test(k) && !['oz.etiket', 'oz.baslik', 'oz.metin'].includes(k)).map(m),
      ...['gz.veri', 'gz.yz', 'gz.internet', 'gr.yedek'].map(m), ...kalin('ur.araclar.m'), ...kalin('mo.m')];
    const bilgi = {
      '@context': 'https://schema.org', '@type': 'SoftwareApplication', name: 'Gindeks',
      applicationCategory: 'MultimediaApplication', operatingSystem: 'Windows, macOS, Android, iOS',
      description: m(s.tanim), url: adres(dil, s), image: SITE + 'img/icon.png', inLanguage: DILLER.find(x => x[0] === dil)[2],
      featureList: ozellikler,
      offers: { '@type': 'Offer', price: '0', priceCurrency: 'USD' }
    };
    satirlar.push(`<script type="application/ld+json">${JSON.stringify(bilgi).replace(/</g, '\\u003c')}</script>`);
  }
  return satirlar.join('\n');
}

// Kök sayfası, içerik yüklenmeden ziyaretçinin diline gider (seçtiği dil hatırlanır, yoksa tarayıcı dili).
function yonlendirme(s) {
  return `<script>(function () {
  var K = ${JSON.stringify(KODLAR)}, d = null, i, e;
  try { d = localStorage.getItem('gindeks-dil'); } catch (x) {}
  if (K.indexOf(d) < 0) {
    d = '${YEDEK}';
    var L = navigator.languages || [navigator.language || ''];
    for (i = 0; i < L.length; i++) {
      e = L[i].toLowerCase();
      if (e.split('-')[0] === 'zh' && /hant|-tw|-hk|-mo/.test(e)) continue; // geleneksel Çince desteklenmiyor
      if (K.indexOf(e.split('-')[0]) >= 0) { d = e.split('-')[0]; break; }
    }
  }
  location.replace(d + '/${s.ad}' + location.hash);
})();</script>`;
}

function uret(s, dil, kok) {
  let h = fs.readFileSync(path.join(KOK, 'kaynak', s.sablon), 'utf8');
  h = h.replace(/<!-- Şablon:[^\n]*-->\r?\n/, '<!-- Üretilen dosya: kaynak/' + s.sablon + ' ve kaynak/metinler.js\'den node araclar/sayfalari_yay.js; elle düzenlenmez. -->\n');
  h = h.replace(/<html lang="[^"]*">/, `<html lang="${DILLER.find(x => x[0] === dil)[2]}">`);
  // İçerik: şablonda data-m taşıyan öğeler boştur
  h = h.replace(/(<(\w+)\b[^>]*?)\s+data-m="([^"]+)"([^>]*>)<\/\2>/g, (_, bas, etiket, k, son) => bas + son + metin(dil, k) + '</' + etiket + '>');
  // Öznitelikler: data-m-alt="k" → alt="…"
  h = h.replace(/\sdata-m-([a-z-]+)="([^"]+)"/g, (_, oz, k) => ` ${oz}="${kacir(yaziya(metin(dil, k)))}"`);
  // dile göre görseller (başlık görseli; İhsan, 2026-12-12): şablonda __DIL__
  h = h.replace(/__DIL__/g, dil);
  if (/data-m/.test(h)) throw new Error(`${s.sablon}: doldurulmamış data-m kaldı`);
  // Dil seçici: bayraklı liste (İhsan, 2026-12-10: dil adının başında bayrak; <select> görsel taşımaz); her bağlantı o dildeki aynı sayfaya gider
  const bayrak = k => `<img class="bayrak" src="img/bayrak/${k}.svg" alt="">`;
  h = h.replace(/(<summary[^>]*>)<\/summary><div class="dil-menu"><\/div>/g, (_, ac) => ac + bayrak(dil) + '<span>' + DILLER.find(x => x[0] === dil)[1] +
    '</span></summary><div class="dil-menu">' + DILLER.map(d => `<a href="${d[0]}/${s.ad}" hreflang="${d[2]}" data-dil="${d[0]}"${d[0] === dil ? ' aria-current="true"' : ''}>${bayrak(d[0])}${d[1]}</a>`).join('') + '</div>');
  h = h.replace(/(<div class="[^"]*\bdil-adlari\b[^"]*">)<\/div>/g, (_, ac) => ac + DILLER.map(d => '<span>' + bayrak(d[0]) + d[1] + '</span>').join('') + '</div>');
  h = h.replace('<!-- SEO -->', seo(dil, s, kok) + (kok ? '\n' + yonlendirme(s) : ''));
  h = yollariBagla(h, kok ? '' : '../');
  const hedef = path.join(WWW, kok ? '' : dil, s.ad || 'index.html');
  fs.mkdirSync(path.dirname(hedef), { recursive: true });
  fs.writeFileSync(hedef, h);
}

for (const s of SAYFALAR) {
  for (const dil of KODLAR) uret(s, dil, false);
  uret(s, YEDEK, true);
}

const site = ['<?xml version="1.0" encoding="UTF-8"?>',
  '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'];
for (const s of SAYFALAR) for (const dil of KODLAR) {
  site.push(`  <url><loc>${adres(dil, s)}</loc>`);
  for (const d of KODLAR) site.push(`    <xhtml:link rel="alternate" hreflang="${DILLER.find(x => x[0] === d)[2]}" href="${adres(d, s)}"/>`);
  site.push(`    <xhtml:link rel="alternate" hreflang="x-default" href="${adres('', s)}"/>`, '  </url>');
}
site.push('</urlset>', '');
fs.writeFileSync(path.join(WWW, 'sitemap.xml'), site.join('\n'));
console.log(`${SAYFALAR.length} sayfa × ${KODLAR.length} dil + kök sayfaları ve sitemap.xml üretildi.`);
