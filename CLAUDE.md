# Gindeks sitesi

Gindeks masaüstü (`C:\_CC\Uygulamalar\gindeks`) ve Gindeks Mobil (`C:\_CC\Uygulamalar\gindeks-mobil`) uygulamalarını tanıtan
web sitesi; hedef adres gindeks.app. Klasör `C:\_CC\Uygulamalar\gindeks.app`, GitHub deposu `ihsanGercelman/gindeks.app`.
Düz HTML/CSS/JS, derleme yok: `index.html`, `css/site.css`, `js/site.js`, `img/`.

## Tasarım (2026-12-09)
- Gindeks Mobil ile aynı tema: açık/beyaz zemin, yuvarlak köşeler, aynı renkler (mavi `#2d86f0`, açık mavi `#7fd6ff`,
  lacivert `#0a2a6b`, altın `#f5a020`) ve aynı parlak mavi "Gindeks" yazısı (`.marka`).
- Üst bant ve koyu kutular açılış panosundan (`img/pano.webp`, İhsan'ın verdiği tanıtım görseli): gece mavisi zemin,
  harita ızgarası, ince dalga çizgileri, altın yay. Panonun yalnız sağdaki görsel yığını gösterilir (yazılı yarısı kırpılır).
- Üst banttaki "Gindeks / Görsel indeks" başlığı İhsan'ın verdiği görseldir (`img/baslik.webp`, saydam zeminli,
  altın yay dahil); CSS ile yeniden çizilmez. Koyu zeminli eski sürüm üst bandın rengini tutmadığı için bırakıldı.
- Simge `img/icon.png` (Gindeks Mobil `www/img/icon.png` ile aynı).
- Masaüstü pencere ve telefon çizimleri gerçek ekran görüntüsü değil, CSS ile çizilir; küçük resimler Gindeks Mobil'in
  örnek arşivindeki `sahne()` ile koddan üretilir. Masaüstü çizimi uygulamanın görünüşüne uyar (koyu zemin, açık gri
  slayt çerçeveli pullar, kurdele, kırmızı konum iğnesi).
- Terimler uygulamalarla aynı: arama sözü (söz), seçki, kurdele, indeksle, görsel, kişi.

## İçerik
- Metinler uygulamaların CLAUDE.md'lerindeki gerçek özelliklere ve ürün kararlarına dayanır (masaüstü ücretsiz, Pro tek
  seferlik ve ömür boyu, 60 gün deneme, mobil mağazalarda satış). Olmayan özellik yazılmaz; fiyat tutarı henüz yok.
- İndirme ve mağaza bağlantıları henüz yok: düğmeler "Yakında" olarak pasif.
- Telif satırı uygulamalardakiyle aynı: "© 2026 İhsan Gerçelman. Tüm hakları saklıdır."
