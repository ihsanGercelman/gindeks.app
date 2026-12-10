// Sitenin dili (İhsan, 2026-12-10): yalnız Gindeks'in desteklediği 8 dil. Önce ziyaretçinin seçtiği (hatırlanır),
// yoksa tarayıcı dili, o da 8'den biri değilse İngilizce. Metinler js/metinler.js'de tek yerde.
(function () {
  const ANAHTAR = 'gindeks-dil';
  const KODLAR = DILLER.map(d => d[0]);

  // Geleneksel Çince (zh-TW, zh-HK, zh-Hant) desteklenen basit Çince sayılmaz.
  function tarayiciDili() {
    for (const etiket of navigator.languages || [navigator.language || '']) {
      const e = etiket.toLowerCase();
      const kod = e.split('-')[0];
      if (kod === 'zh' && /hant|-tw|-hk|-mo/.test(e)) continue;
      if (KODLAR.includes(kod)) return kod;
    }
    return 'en';
  }

  function kayitliDil() {
    try { const d = localStorage.getItem(ANAHTAR); return KODLAR.includes(d) ? d : null; } catch (e) { return null; }
  }

  function uygula(dil) {
    const m = METINLER[dil];
    document.documentElement.lang = DILLER.find(d => d[0] === dil)[2];
    // data-m="anahtar" içeriği, data-m-<öznitelik>="anahtar" o özniteliği doldurur.
    document.querySelectorAll('*').forEach(el => {
      for (const oz of [...el.attributes]) {
        if (!oz.name.startsWith('data-m')) continue;
        const metin = m[oz.value];
        if (oz.name === 'data-m') el.innerHTML = metin;
        else el.setAttribute(oz.name.slice(7), metin);
      }
    });
    document.querySelectorAll('.dil-secici').forEach(s => { s.value = dil; });
  }

  const ilk = kayitliDil() || tarayiciDili();
  document.querySelectorAll('.dil-adlari').forEach(k => {
    k.innerHTML = DILLER.map(d => '<span>' + d[1] + '</span>').join('');
  });
  document.querySelectorAll('.dil-secici').forEach(s => {
    s.innerHTML = DILLER.map(d => '<option value="' + d[0] + '">' + d[1] + '</option>').join('');
    s.addEventListener('change', () => {
      try { localStorage.setItem(ANAHTAR, s.value); } catch (e) { /* gizli pencerede kayıt yoksa yalnız bu sayfada geçerli */ }
      uygula(s.value);
    });
  });
  uygula(ilk);
})();
