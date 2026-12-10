// Sitenin dili (İhsan, 2026-12-10): her dilin sayfaları kendi klasöründe (/tr/, /en/…), araclar/sayfalari_yay.js üretir.
// Dil seçici seçilen dili hatırlar (kök sayfası ziyaretçiyi ona gönderir) ve o dildeki aynı sayfaya, aynı bölüme geçer.
document.querySelectorAll('.dil-secici a[data-dil]').forEach(a => a.addEventListener('click', () => {
  try { localStorage.setItem('gindeks-dil', a.dataset.dil); } catch (e) { /* gizli pencerede kayıt yoksa yalnız geçiş olur */ }
  a.href = a.href.split('#')[0] + location.hash;
}));
// Açık liste, dışına tıklanınca kapanır
document.addEventListener('click', e => document.querySelectorAll('.dil-secici[open]').forEach(d => { if (!d.contains(e.target)) d.open = false; }));
