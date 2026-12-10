// Sitenin dili (İhsan, 2026-12-10): her dilin sayfaları kendi klasöründe (/tr/, /en/…), araclar/sayfalari_yay.js üretir.
// Dil seçici seçilen dili hatırlar (kök sayfası ziyaretçiyi ona gönderir) ve o dildeki aynı sayfaya geçer.
document.querySelectorAll('.dil-secici').forEach(s => s.addEventListener('change', () => {
  try { localStorage.setItem('gindeks-dil', s.value); } catch (e) { /* gizli pencerede kayıt yoksa yalnız geçiş olur */ }
  location.href = '/' + s.value + '/' + location.pathname.split('/').pop().replace(/^index\.html$/, '') + location.hash;
}));
