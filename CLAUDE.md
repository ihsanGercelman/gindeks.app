# Gindeks sitesi

Gindeks masaüstü (`C:\_CC\Uygulamalar\gindeks`) ve Gindeks Mobil (`C:\_CC\Uygulamalar\gindeks-mobil`) uygulamalarını tanıtan
web sitesi; hedef adres gindeks.app. Klasör `C:\_CC\Uygulamalar\gindeks.app`, GitHub deposu `ihsanGercelman/gindeks.app`.
Yayımlanan site yalnız `www/` klasörüdür (İhsan içini olduğu gibi sunucuya kopyalar): `index.html` (şimdilik yalnız
"Çok yakında" sayfası; İhsan, 2026-12-10), `anasayfa.html` (asıl ana sayfa, İhsan bununla dener), `gizlilik.html`,
`css/site.css`, `js/metinler.js` (bütün metinler), `js/dil.js`, `js/site.js`, `img/`. Proje dosyaları (bu dosya vb.) kökte durur, `www/`e konmaz. Düz HTML/CSS/JS, derleme yok.

## Modeller (İhsan, 2026-12-10)
- Masaüstü Gindeks benzerlik, cümleyle arama ve yüz tanıma modellerini `https://gindeks.app/modeller/`den indirir
  (`ayar.MODEL_SITESI`). Dosyalar `www/modeller/` altında, uygulamanın yerel adlarıyla: `clip-vit-b32-gorsel.onnx`,
  `clip-cok-dilli/{metin.onnx, tokenizer.json, katman.safetensors}`, `yuz-yunet-2023mar.onnx`, `yuz-sface-2021dec.onnx`;
  lisansları `www/modeller/LISANSLAR.txt`.
- Model dosyaları git'e konmaz (`metin.onnx` 135 MB, GitHub sınırı 100 MB): `py -3 araclar/modelleri_al.py` asıl
  kaynaklarından indirip SHA-256 ile denetler. Model değişirse betikteki adres ve özet, uygulamadaki ad birlikte değişir.
- Sunucuya `www/` kopyalanırken `modeller/` de gider; gitmezse yeni kurulumlarda modeller inmez.

## Tasarım (2026-12-09)
- Koyu tema (İhsan, 2026-12-09): bütün sayfaların zemini `#091f3c`, yazılar beyaz. Vurgu renkleri Gindeks Mobil'den
  (mavi `#2d86f0`, açık mavi `#7fd6ff`, altın `#f5a020`); yuvarlak köşeler. Telefon çizimi Gindeks Mobil'in ana sayfasının birebir
  kopyasıdır (İhsan, 2026-12-10): koyu renkleri (`.telefon-ekran` yerel değişkenleri), düzeni ve alt çubuk simgeleri
  uygulamanınkiyle aynı; uygulamanın görünüşü değişince çizim de güncellenir.
- Üst çubukta ve altta "Gindeks" yazısı İhsan'ın verdiği görseldir (`img/gindeks-yazi.webp`, `.yazi-logo`); gizlilik gibi
  bütün sayfalarda ve telefon çiziminde (uygulamadaki gibi) aynı.
- Üst bant ve koyu kutular açılış panosundan (`img/pano.webp`, İhsan'ın verdiği tanıtım görseli): gece mavisi zemin,
  harita ızgarası, ince dalga çizgileri, altın yay. Panonun yalnız sağdaki görsel yığını gösterilir (yazılı yarısı kırpılır).
- Üst banttaki "Gindeks / Görsel indeks" başlığı İhsan'ın verdiği görseldir (`img/baslik.webp`, saydam zeminli,
  altın yay dahil); CSS ile yeniden çizilmez. Koyu zeminli eski sürüm üst bandın rengini tutmadığı için bırakıldı.
- Simge `img/icon.png` (Gindeks Mobil `www/img/icon.png` ile aynı).
- Masaüstü pencere ve telefon çizimleri gerçek ekran görüntüsü değil, CSS ile çizilir; küçük resimler Gindeks Mobil'in
  örnek arşivindeki `sahne()` ile koddan üretilir. Masaüstü çizimi uygulamanın görünüşüne uyar (koyu zemin, açık gri
  slayt çerçeveli pullar, kurdele, kırmızı konum iğnesi).
- Terimler uygulamalarla aynı: arama sözü (söz), seçki, indeksle, görsel, kişi. Sitede "kurdele" denmez, "görsel
  notları" denir (İhsan, 2026-12-10; çizimdeki `.kurdele` yalnız iç sınıf adı).

## Dil desteği (İhsan, 2026-12-10; üç projede ortak, ölçüm ayrıntısı masaüstü CLAUDE.md'de)
- Gindeks ailesi yalnız 8 dilde çalışır: Türkçe, İngilizce, Almanca, Fransızca, İspanyolca, İtalyanca, Portekizce,
  Çince (basit). Site de yalnız bu dillerdedir; yeni dil ancak uygulamalara eklenince siteye eklenir.
- Açılış dili: ziyaretçinin seçtiği (`localStorage` `gindeks-dil`), yoksa tarayıcı dili (ilk uyan tercih), o da 8'den
  biri değilse İngilizce. Geleneksel Çince (zh-TW/HK/Hant) basit Çince sayılmaz. Üst çubukta (çok yakında sayfasında
  sağ üstte) dil seçici hep görünür.
- Metinler tek yerde: `www/js/metinler.js` (`DILLER`, `METINLER`; her dilde bütün anahtarlar). Sayfalar metin
  taşımaz, `data-m="anahtar"` (içerik) ve `data-m-<öznitelik>="anahtar"` (alt, content, aria-label) ile bağlanır;
  `www/js/dil.js` doldurur. Yeni metin sekiz dile birden eklenir.
- Ana sayfada "8 dilde çalışır" kutusu: arayüz, yapay zekânın yazdığı başlık/açıklama/arama sözleri ve cümleyle arama
  bu dillerde çalışır; teknik ölçüm yazılmaz.
- `gizlilik.html` şimdilik yalnız Türkçe (kaynağı `gizlilik.json` Türkçe); çevirisi ayrı iş. Başlık görseli
  (`img/baslik.webp`, "Görsel indeks") Türkçe bir görseldir, dillere göre sürümü yok (mağaza rozetleri dilden bağımsız).

## Gindeks Pro (İhsan, 2026-12-10; üç projede ortak, ayrıntı masaüstü CLAUDE.md'de)
- Masaüstü ücretsiz; Pro tek seferlik, ömür boyu, yalnız mobil mağazalarda (App Store, Google Play) satılır, lisans
  masaüstüne geçer. Deneme 60 gün tam özellik, ilk indekslemeyle başlar.
- Temel kural: kısıt yalnız yeni iş yapmaya konur. Yapılmış analizler, kişiler, seçkiler, notlar, sözler hiçbir zaman
  kilitlenmez; dosyaya yazılır, dışa aktarılır. Pro alınınca kaldığı yerden sürer.
- Ücretsiz (deneme sonrası da): hızlı indeksleme, klasör izleme; görsel analiz ve yüz tanıma günde 10 görsel; arama
  (söz, cümle, benzer); seçki, yıldız, görsel notları, not; elle düzenleme; dosyaya yazma; dışa aktarma; ekranda gösteri.
  Telefonda kendi galerisi, seçkileri, benzer görsel ve cihazda cümleyle arama her zaman ücretsiz.
- Yalnız Pro: sınırsız görsel analiz ve yüz tanıma; Düzenleyicide kaydetme; gösteri videosu; an geçişi (timelapse)
  videosu; yıldız izi görseli ve videosu; HDR; panorama; masaüstü–telefon bağlantısı.
- Sitede yeri fiyat bölümü (`fi.*`): Ücretsiz ve Pro listeleri bu karara uyar; karar değişince sekiz dilde birlikte güncellenir.

## İçerik
- `gizlilik.html` elle düzenlenmez: masaüstü deposundaki `gindeks/gizlilik.json`'dan `py -3 araclar/gizlilik_yay.py`
  üretir (başlık ve alt kısım da o betikte). Sayfa düzeni değişince betik de güncellenir.
- Metinler uygulamaların CLAUDE.md'lerindeki gerçek özelliklere ve ürün kararlarına dayanır. Olmayan özellik yazılmaz.
  Fiyat belirlendi (ülke tablosu mobil CLAUDE.md'de); sitede rakam gösterilmez, İhsan aksini söylemedikçe.
- Ana sayfanın içeriği masaüstü oturumunun çıkardığı olanak ve fayda listesine dayanır (İhsan, 2026-12-10). En güçlü
  vurgu gizliliktir (kahramanın hemen altında): dışarıya veri gitmez, yapay zekâ bilgisayarda yerel çalışır, çalışmak
  için internet gerekmez (modeller kurulumda bir kez iner, haritada gösterme internet ister; metin yanıltmaz).
  Üretim araçları açık adlarıyla yazılır (HDR, Panorama, Yıldız izi fotoğrafı, Yıldız izi ve normal an geçişi
  (timelapse) videoları, Görsel gösterisi videoları). Kopyaları bulma ile esnek harici disk ayrı faydalardır.
  Başka ürün adı (Photoshop, Lightroom, Bridge, Camera Raw…) geçmez; "popüler görsel düzenleyici yazılımlarla tam
  uyum" denir. Ortak veri klasörü ve çok kullanıcılı çalışma tanıtılmaz.
- `anasayfa.html` yayımlanmış ürün gibi yazılır (İhsan, 2026-12-10): masaüstü Windows ve Mac, mobil Google Play ve
  App Store'da; metinlerde "yakında" yoktur. Yayına çıkana dek `index.html` "Çok yakında" sayfasıdır.
- Yayına dek (İhsan, 2026-12-10) indirme düğmeleri ve mağaza rozetleri "Çok yakında" panelini açar (`data-yakinda`
  özniteliği, `#yakinda` paneli). Yayında öznitelik kaldırılır; bağlantılar zaten gerçek adreslerdedir.
- İndirme: kurulum dosyaları sabit adla `www/indir/Gindeks-Windows.exe` ve `www/indir/Gindeks-Mac.dmg` (her sürümde
  aynı ada kopyalanır, sayfa değişmez). Henüz yoklar.
- Mağaza rozetleri İhsan'ın verdiği görsellerdir (`img/app-store.png`, `img/google-play.png`; mobil ve indir bölümünde).
  Google Play adresi uygulama kimliğinden (`tr.gen.gercelman.gindeks`). App Store adresi şimdilik yer tutucu
  (`https://apps.apple.com/app/gindeks`): uygulama App Store'a girince sayısal kimlikli gerçek adres iki rozete de yazılır.
- Telif satırı uygulamalardakiyle aynı: "© 2026 İhsan Gerçelman. Tüm hakları saklıdır."
