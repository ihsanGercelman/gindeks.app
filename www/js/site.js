// Çizimlerdeki küçük resimler Gindeks Mobil'in örnek arşiviyle aynı yolla koddan üretilir (gerçek görsel yok, sayfa hafif kalır).
const PAL = [
  ['#9ad1ff', '#ffd27a', '#5b8fb9', '#3c6a94', '#2d6fa3'], ['#ffb88a', '#fff1b0', '#a2546f', '#6b3a5e', '#3b4d86'],
  ['#bfe3d0', '#fff3b0', '#4f8f6a', '#2f6b4a', '#3d8f8a'], ['#c9c4f5', '#ffe8a8', '#7a6fc0', '#54489a', '#3b5fa8'],
  ['#f7d6a0', '#ffffff', '#c78a4a', '#8f5a2f', '#4a7fa8'], ['#a8d8ea', '#ffffff', '#6aa0b8', '#3f748f', '#2b5f86'],
  ['#ffcfd8', '#fff0b0', '#c46f86', '#8f4a68', '#5a5fa0'], ['#bde0a8', '#fff0a0', '#6fa04a', '#437a2f', '#3f8f7a']
];
function sahne(i) {
  const p = PAL[i % 8], x = 20 + (i * 37) % 60;
  return 'data:image/svg+xml,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" preserveAspectRatio="xMidYMid slice">' +
    '<rect width="120" height="120" fill="' + p[0] + '"/><circle cx="' + (x + 30) + '" cy="' + (28 + (i % 3) * 6) + '" r="9" fill="' + p[1] + '"/>' +
    '<path d="M-10 90 L' + x + ' ' + (40 + (i % 4) * 5) + ' L' + (x + 55) + ' 90Z" fill="' + p[2] + '"/>' +
    '<path d="M' + (x + 20) + ' 90 L' + (x + 70) + ' ' + (50 + (i % 3) * 6) + ' L140 90Z" fill="' + p[3] + '"/>' +
    '<rect y="86" width="120" height="34" fill="' + p[4] + '"/></svg>');
}
const resim = i => '<img src="' + sahne(i) + '" alt="">';

// Masaüstü pencere: 15 pul; bazılarında kurdele ve konum iğnesi, biri seçili.
const KURDELE = { 1: '#e23b3b', 4: '#f5a020', 8: '#2d86f0', 11: '#3fae5a' };
const IGNE = [0, 3, 4, 7, 9, 12];
document.getElementById('pullar').innerHTML = Array.from({ length: 15 }, (_, i) =>
  '<div class="pul' + (i === 4 ? ' secili' : '') + '">' + resim(i) +
  (KURDELE[i] ? '<span class="kurdele" style="background:' + KURDELE[i] + '"></span>' : '') +
  (IGNE.includes(i) ? '<span class="igne"></span>' : '') + '</div>').join('');
document.getElementById('bilgiResim').innerHTML = resim(4);
// Telefon: Gindeks Mobil'in ana sayfası (seçki kapakları, konum ve video işaretli küçük resimler).
const isaret = (sinif, simge, yazi) => '<em class="' + sinif + '"><svg class="i"><use href="#' + simge + '"/></svg>' + (yazi || '') + '</em>';
document.querySelectorAll('#telSeckiler > span').forEach((kart, i) => kart.insertAdjacentHTML('afterbegin', resim([5, 1][i])));
document.getElementById('telIzgara').innerHTML = Array.from({ length: 6 }, (_, i) => '<span>' + resim(i + 3) +
  (i === 4 ? isaret('sure', 'i-oynat', '0:16') : '') + ([0, 4].includes(i) ? isaret('pin', 'i-konum') : '') + '</span>').join('');

// Açılış panosundaki ses dalgası gibi ince çizgiler.
const dalga = document.querySelector('.dalga');
let yollar = '';
for (let k = 0; k < 14; k++) {
  let d = 'M0 100';
  for (let x = 0; x <= 1200; x += 20) {
    const y = 100 + Math.sin(x / 140 + k * .35) * (28 + k * 3) * Math.sin(x / 1200 * Math.PI);
    d += ' L' + x + ' ' + y.toFixed(1);
  }
  yollar += '<path d="' + d + '" style="opacity:' + (0.25 + k / 28).toFixed(2) + '"/>';
}
dalga.innerHTML = yollar;

// Yayına dek indirme ve mağaza bağlantıları "Çok yakında" panelini açar; panelin dışına tıklamak da kapatır.
const yakinda = document.getElementById('yakinda');
document.querySelectorAll('[data-yakinda]').forEach(a => a.addEventListener('click', e => { e.preventDefault(); yakinda.showModal(); }));
yakinda.addEventListener('click', e => { if (e.target === yakinda) yakinda.close(); });

// Başa dön düğmesi bir ekran aşağı inilince görünür.
const basaDon = document.querySelector('.basa-don');
const basaDonGoster = () => basaDon.classList.toggle('gorunur', scrollY > innerHeight);
addEventListener('scroll', basaDonGoster, { passive: true });
// Adresteki bölüm işareti (#fiyat gibi) de silinir; yenileyince sayfa yine başta açılır.
basaDon.addEventListener('click', e => { e.preventDefault(); history.replaceState(null, '', location.pathname); scrollTo({ top: 0, behavior: 'smooth' }); });
basaDonGoster();
