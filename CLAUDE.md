# Gindeks sitesi

Gindeks masaüstü (`C:\_CC\Uygulamalar\gindeks`) ve Gindeks Mobil (`C:\_CC\Uygulamalar\gindeks-mobil`) uygulamalarını tanıtan
web sitesi; hedef adres gindeks.app. Klasör `C:\_CC\Uygulamalar\gindeks-app`, GitHub deposu `ihsanGercelman/gindeks.app` (İhsan, 2026-12-12: klasörün adı gindeks-app, Mac'te de; depo adı ve alan adı gindeks.app kalır).
Yayımlanan site yalnız `www/` klasörüdür (İhsan içini olduğu gibi sunucuya kopyalar). Sayfalar her dil için
`www/<dil>/index.html` ana sayfasıdır (İhsan, 2026-12-10: geçici "Çok yakında" sayfası kaldırıldı, ana sayfa
`index.html` oldu); kökteki `index.html` ziyaretçiyi diline gönderir. Ayrıca
`gizlilik.html`, `css/site.css`, `js/dil.js`, `js/site.js`, `img/`, `sitemap.xml`, `robots.txt`. Proje dosyaları (bu
dosya, `kaynak/`, `araclar/`) kökte durur, `www/`e konmaz. Düz HTML/CSS/JS.

## Modeller (İhsan, 2026-12-10)
- Masaüstü Gindeks benzerlik, cümleyle arama ve yüz tanıma modellerini `https://gindeks.app/modeller/`den indirir
  (`ayar.MODEL_SITESI`). Dosyalar `www/modeller/` altında, uygulamanın yerel adlarıyla: `clip-vit-b32-gorsel.onnx`,
  `clip-cok-dilli/{metin.onnx, tokenizer.json, katman.safetensors}`, `yuz-yunet-2023mar.onnx`, `yuz-sface-2021dec.onnx`;
  lisansları `www/modeller/LISANSLAR.txt`.
- Model dosyaları git'e konmaz (`metin.onnx` 135 MB, GitHub sınırı 100 MB): `py -3 araclar/modelleri_al.py` asıl
  kaynaklarından indirip SHA-256 ile denetler. Model değişirse betikteki adres ve özet, uygulamadaki ad birlikte değişir.
- Sunucuya `www/` kopyalanırken `modeller/` de gider; gitmezse yeni kurulumlarda modeller inmez.
- İndirme (İhsan, 0.1.18; Mac ve ülke 0.1.22): `www/indir/` altında Windows kurucusu (`Gindeks_Kurulum_<sürüm>.exe`,
  `surum.json`; masaüstünün `paket/derle.ps1`'i koyar) ve Mac disk görüntüsü (`.dmg`, `surum-mac.json`; `derle_mac.sh`),
  hepsi git dışı. Düğmeler `indir/windows.php` ve `indir/mac.php` (sayaç ortak: `sayac.php`): sayar, yayımlanan
  dosyaya yönlendirir. Masaüstü yeni sürümü kendi sürüm dosyasından öğrenir, `?guncelleme=<sürüm>` ile indirir (ayrı
  sayılır). Sayılar `www/indir/sayac/sayac.json`'da: toplam, ay, gün, sürüm, ülke × Windows/Mac × indirme/güncelleme;
  adres ya da kimlik yok. Dosya kilitlenerek (flock) yazılır, aynı anda gelen indirmeler kaybolmaz (120 eşzamanlıyla
  denendi). Ülke adresten o an bulunur: `www/indir/ulke/ip4.bin`, `ip6.bin` (DB-IP IP to Country Lite, CC BY 4.0;
  `araclar/ulke_verisi_hazirla.py` üretir, ayda bir yenilenebilir). `sayac/` ve `ulke/` `.htaccess` ile okunamaz.
  Sunucuya kopyalarken `indir/sayac/sayac.json` silinmez, üzerine yazılmaz: sayılar orada birikir. Sayılar
  `indir/sayim.php?k=<anahtar>` ile görülür: İndirmeler (Windows | Mac | Toplam; toplam, ay ay, ülke, sürüm, son 60
  gün) ve ayrı Güncellemeler bölümü (İhsan, 0.1.24: toplam, sürüm, ülke, her sürüm için ülke başına, ay ay; sürüm
  Gindeks'in güncellendiği yeni sürüm, `sayac.json` → `guncelleme_ulke`); 0 olan satır yazılmaz; noindex, robots.txt'te /indir/ kapalı); anahtarın yalnız SHA-256 özeti kodda, anahtar İhsan'da.

## Tasarım (2026-12-09)
- Koyu tema (İhsan, 2026-12-09): bütün sayfaların zemini `#091f3c`, yazılar beyaz. Vurgu renkleri Gindeks Mobil'den
  (mavi `#2d86f0`, açık mavi `#7fd6ff`, altın `#f5a020`); yuvarlak köşeler. Telefon çizimi Gindeks Mobil'in ana sayfasının birebir
  kopyasıdır (İhsan, 2026-12-10): koyu renkleri (`.telefon-ekran` yerel değişkenleri), düzeni ve alt çubuk simgeleri
  uygulamanınkiyle aynı; uygulamanın görünüşü değişince çizim de güncellenir.
- Üst çubukta ve altta "Gindeks" yazısı İhsan'ın verdiği görseldir (`img/gindeks-yazi.webp`, `.yazi-logo`); gizlilik gibi
  bütün sayfalarda ve telefon çiziminde (uygulamadaki gibi) aynı.
- Üst bant ve koyu kutular açılış panosundan (`img/pano.webp`, İhsan'ın verdiği tanıtım görseli): gece mavisi zemin,
  harita ızgarası, ince dalga çizgileri, altın yay. Panonun yalnız sağdaki görsel yığını gösterilir (yazılı yarısı kırpılır).
- Üst banttaki "Gindeks / Görsel indeks" başlığı İhsan'ın verdiği görseldir, sayfanın dilinde (`img/baslik/<dil>.webp`;
  şablonda `__DIL__`, İhsan 2026-12-12; alt yazısı ve sayfa başlığı görseldeki adla aynı: Image Index, Bildindex…; saydam zeminli,
  altın yay dahil); CSS ile yeniden çizilmez. Altında panodaki alt başlık yazıyla durur (`k.alt`, `.alt-baslik`; İhsan, 2026-12-10). Koyu zeminli eski sürüm üst bandın rengini tutmadığı için bırakıldı.
- Ana sayfada bir ekran aşağı inilince sağ altta yuvarlak "Başa dön" düğmesi çıkar (İhsan, 2026-12-10; telefonda üst
  menü gizli olduğu için özellikle gerekli); basınca adresteki bölüm işareti de silinir.
- Simge `img/icon.png` (Gindeks Mobil `www/img/icon.png` ile aynı).
- Masaüstü pencere ve telefon çizimleri gerçek ekran görüntüsü değil, CSS ile çizilir; küçük resimler Gindeks Mobil'in
  örnek arşivindeki `sahne()` ile koddan üretilir. Masaüstü çizimi uygulamanın görünüşüne uyar (koyu zemin, açık gri
  slayt çerçeveli pullar, kurdele, kırmızı konum iğnesi).
- Terimler uygulamalarla aynı: arama sözü (söz), seçki, indeksle, görsel, kişi. Sitede "kurdele" denmez, "görsel
  notları" denir (İhsan, 2026-12-10; çizimdeki `.kurdele` yalnız iç sınıf adı).

## Dil desteği (İhsan, 2026-12-10; üç projede ortak, ölçüm ayrıntısı masaüstü CLAUDE.md'de)
- Gindeks ailesi yalnız 8 dilde çalışır: Türkçe, İngilizce, Almanca, Fransızca, İspanyolca, İtalyanca, Portekizce,
  Çince (basit). Site de yalnız bu dillerdedir; yeni dil ancak uygulamalara eklenince siteye eklenir.
- Portekizce Brezilya Portekizcesidir (pt-BR; İhsan, 2026-12-10). Dil adları üç projede aynıdır (Çince: 简体中文) ve
  başında bayrak durur (İhsan, 2026-12-10): ortak SVG dosyaları img/bayrak/<kod>.svg (mobil ve sitede aynı dosyalar;
  İngilizce Birleşik Krallık, Portekizce Brezilya, Çince Çin bayrağı). Emoji bayrak kullanılmaz (Windows göstermez).
  Masaüstüne dil seçimi gelince aynı dosyalar kullanılır.
- Açılış dili: ziyaretçinin seçtiği (`localStorage` `gindeks-dil`), yoksa tarayıcı dili (ilk uyan tercih), o da 8'den
  biri değilse İngilizce. Geleneksel Çince (zh-TW/HK/Hant) basit Çince sayılmaz. Üst çubukta dil seçici hep
  görünür. Bu seçimi kök sayfası yapar (`araclar/sayfalari_yay.js` içindeki yönlendirme).
- Metinler tek yerde: `kaynak/metinler.js` (`DILLER`, `METINLER`; her dilde bütün anahtarlar). Şablonlar
  (`kaynak/index.html`) metin taşımaz, `data-m="anahtar"` (boş öğenin içeriği) ve
  `data-m-<öznitelik>="anahtar"` (alt, content, aria-label, title) ile bağlanır. Yeni metin sekiz dile birden eklenir.
- Sayfalar üretilir, elle düzenlenmez (SEO, İhsan 2026-12-10): şablon ya da metin değişince `node araclar/sayfalari_yay.js`
  çalıştırılır ve çıktısı (`www/<dil>/`, kök sayfaları, `sitemap.xml`) birlikte commit edilir. Betik her dil için içi dolu
  sayfa yazar (arama motorları JavaScript'siz görür): `lang`, başlık ve açıklama, `canonical`, sekiz dil ve x-default
  `hreflang`, paylaşım önizlemesi (og/twitter; o dildeki açılış panosu `img/paylasim/<dil>.jpg`, 1200 × 630, büyük kart;
  İhsan 2026-12-12), ana sayfada uygulama bilgisi (schema.org SoftwareApplication, özellik listesi sayfadaki
  başlıklardan). Eksik anahtar ya da doldurulmamış `data-m` betiği durdurur. Kök sayfaları İngilizce içerikli x-default'tur.
- Dil seçici seçilen dili hatırlar ve o dildeki aynı sayfaya (aynı bölüme) geçer (`www/js/dil.js`).
- Ana sayfada "8 dilde çalışır" kutusu: arayüz, yapay zekânın yazdığı başlık/açıklama/arama sözleri ve cümleyle arama
  bu dillerde çalışır; teknik ölçüm yazılmaz.
- `gizlilik.html` şimdilik yalnız Türkçe (kaynağı `gizlilik.json` Türkçe); çevirisi ayrı iş. Başlık ve paylaşım görselleri
  dile göredir (2026-12-12); `img/pano.webp` Türkçe panodur ama yalnız yazısız sağ yarısı göründüğü için tektir.

## Üç projenin bütünlüğü (İhsan, 2026-12-10, kural)
- Gindeks, gindeks-mobil ve gindeks-app (site) bir bütünün parçalarıdır ve tam uyumlu olmalıdır. Bu üç projeden birinde bir şey
  istendiğinde diğer ikisine etkisine bakılır; gereken değişiklik üçünde birlikte yapılır (kod, protokol, metin, site) ve
  üç depo birlikte commit + push edilir. Etkilenmeyen proje için bunu teslimde kısaca söylemek yeter.

## Gindeks Pro (İhsan, 2026-12-10; üç projede ortak, ayrıntı masaüstü CLAUDE.md'de)
- Masaüstü ücretsiz; Pro tek seferlik, ömür boyu, yalnız mobil mağazalarda (App Store, Google Play) satılır, lisans
  masaüstüne geçer. Deneme 0.x'te 90, 1.0'dan sonra 60 gün (İhsan, 2026-12-12; metinler.js fi.ucretsiz.l ve sss.9, 1.0'da 60'a döner) tam özellik, ilk indekslemeyle başlar.
- Temel kural: kısıt yalnız yeni iş yapmaya konur. Yapılmış analizler, kişiler, seçkiler, notlar, sözler hiçbir zaman
  kilitlenmez; dosyaya yazılır, dışa aktarılır. Pro alınınca kaldığı yerden sürer.
- Ücretsiz (deneme sonrası da): hızlı indeksleme, klasör izleme; görsel analiz ve yüz tanıma günde 10 görsel; arama
  (söz, cümle, benzer); seçki, yıldız, görsel notları, not; elle düzenleme; dosyaya yazma; dışa aktarma; ekranda gösteri.
  Telefonda kendi galerisi, seçkileri, benzer görsel, cihazda cümleyle arama ve düzenleyici (kırp, ışık, renk, efekt) her zaman ücretsiz.
- Yalnız Pro: sınırsız görsel analiz ve yüz tanıma; Düzenleyicide kaydetme; otomatik yedekleme (İhsan, 2026-12-10; deneme bitince durur, elle yedekleme ve yedekten dönüş ücretsiz kalır); gösteri videosu; akan zaman
  videosu; yıldız izi görseli ve videosu; HDR; panorama; masaüstü–telefon bağlantısı.
- Lisans tek bilgisayara bağlıdır, bilgisayar değişince telefondan taşınır (fiyat bölümünde belirtilir).
- Telefon bağlantısı (İhsan, 2026-12-10): deneme (0.x'te 90, sonra 60 gün; ilk indekslemeyle başlar) bitince Pro'su olmayan telefon bilgisayara
  bağlanamaz; Pro'lu telefon bağlanır. Fiyat bölümündeki Pro listesinde bu belirtilir.
- Sitede yeri fiyat bölümü (`fi.*`): Ücretsiz ve Pro listeleri bu karara uyar; karar değişince sekiz dilde birlikte güncellenir.

## İçerik
- `gizlilik.html` elle düzenlenmez: masaüstü deposundaki `gindeks/gizlilik.json`'dan `py -3 araclar/gizlilik_yay.py`
  üretir (başlık ve alt kısım da o betikte). Sayfa düzeni değişince betik de güncellenir.
- Metinler uygulamaların CLAUDE.md'lerindeki gerçek özelliklere ve ürün kararlarına dayanır. Olmayan özellik yazılmaz.
  Fiyat belirlendi (ülke tablosu mobil CLAUDE.md'de); sitede rakam gösterilmez, İhsan aksini söylemedikçe.
- Ana sayfanın içeriği masaüstü oturumunun çıkardığı olanak ve fayda listesine dayanır (İhsan, 2026-12-10). En güçlü
  vurgu gizliliktir (kahramanın hemen altında): dışarıya veri gitmez, yapay zekâ bilgisayarda yerel çalışır, çalışmak
  için internet gerekmez (modeller kurulumda bir kez iner, haritada gösterme internet ister; metin yanıltmaz).
  Üretim araçları açık adlarıyla yazılır (HDR, Panorama, Yıldız izi fotoğrafı, Yıldız izi ve normal akan zaman videoları, Görsel gösterisi videoları). Kopyaları bulma ile esnek harici disk ayrı faydalardır.
  Başka ürün adı (Photoshop, Lightroom, Bridge, Camera Raw…) geçmez. Düzenlemede iddia yoktur (İhsan, 2026-12-11):
  iddiamız indeksleme ve arşiv yönetimidir, düzenleme bonustur; "tam uyum", "aynı biçimde açar" gibi sözler yazılmaz,
  düzenleme ve üretim yalnız araç olarak anılır. Ortak veri klasörü ve çok kullanıcılı çalışma tanıtılmaz.
- Ana sayfa yayımlanmış ürün gibi yazılır (İhsan, 2026-12-10): masaüstü Windows ve Mac, mobil Google Play ve
  App Store'da; metinlerde "yakında" yoktur.
- Yayına dek (İhsan, 2026-12-10) indirme düğmeleri ve mağaza rozetleri "Çok yakında" panelini açar (`data-yakinda`
  özniteliği, `#yakinda` paneli). Yayında öznitelik kaldırılır; bağlantılar zaten gerçek adreslerdedir.
- İndirme: kurulum dosyaları sabit adla `www/indir/Gindeks-Windows.exe` ve `www/indir/Gindeks-Mac.dmg` (her sürümde
  aynı ada kopyalanır, sayfa değişmez). Henüz yoklar.
- Mağaza rozetleri İhsan'ın verdiği görsellerdir (`img/app-store.png`, `img/google-play.png`; mobil ve indir bölümünde).
  Google Play adresi uygulama kimliğinden (`tr.gen.gercelman.gindeks`). App Store adresi şimdilik yer tutucu
  (`https://apps.apple.com/app/gindeks`): uygulama App Store'a girince sayısal kimlikli gerçek adres iki rozete de yazılır.
- Telif satırı uygulamalardakiyle aynı: "© 2026 İhsan Gerçelman. Tüm hakları saklıdır."
