"""İndirme sayacının ülke verisini (www/indir/ulke/) üretir (gindeks 0.1.22): DB-IP "IP to Country Lite"
(CC BY 4.0, https://db-ip.com) adres aralıkları, windows.php'nin ikili aramasıyla okunacak sıkışık biçimde.
ip4.bin: kayıt başına 4 bayt başlangıç adresi + 2 harf ülke kodu; ip6.bin: adresin ilk 8 baytı (/64) + 2 harf.
Kayıtlar başlangıca göre sıralı, art arda aynı ülkenin aralıkları birleşik; bir aralık sonrakinin başına dek sürer.
Veri ayda bir yenilenir; istenince yeniden çalıştırılır.

Kullanım: py -3 araclar/ulke_verisi_hazirla.py [dbip-country-lite-AAAA-AA.csv.gz]  (verilmezse bu ayınki indirilir)"""
import csv
import datetime
import gzip
import io
import ipaddress
import sys
import urllib.request
from pathlib import Path

HEDEF = Path(__file__).resolve().parent.parent / "www" / "indir" / "ulke"


def kaynak() -> bytes:
    if len(sys.argv) > 1:
        return Path(sys.argv[1]).read_bytes()
    ay = datetime.date.today().strftime("%Y-%m")
    with urllib.request.urlopen(f"https://download.db-ip.com/free/dbip-country-lite-{ay}.csv.gz", timeout=120) as y:
        return y.read()


def main():
    satirlar = csv.reader(io.TextIOWrapper(gzip.GzipFile(fileobj=io.BytesIO(kaynak())), encoding="ascii"))
    kayitlar = {4: [], 6: []}
    for bas, son, ulke in satirlar:
        a = ipaddress.ip_address(bas)
        uzun = 4 if a.version == 4 else 8
        anahtar = a.packed[:uzun]
        liste = kayitlar[a.version]
        if liste and liste[-1][1] == ulke:
            continue  # öncekiyle aynı ülke: önceki aralık buraya dek sürer
        if liste and liste[-1][0] == anahtar:
            liste[-1] = (anahtar, ulke)  # /64'ten küçük aralık: aynı başlangıçta sonuncusu kalır
            continue
        liste.append((anahtar, ulke))
    HEDEF.mkdir(parents=True, exist_ok=True)
    for surum, liste in kayitlar.items():
        assert liste == sorted(liste), "sırasız veri"
        veri = b"".join(k + u.encode("ascii") for k, u in liste)
        (HEDEF / f"ip{surum}.bin").write_bytes(veri)
        print(f"ip{surum}.bin: {len(liste)} aralık, {len(veri) // 1024} KB")


if __name__ == "__main__":
    main()
