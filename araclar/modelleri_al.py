"""Gindeks'in indirdiği modelleri asıl kaynaklarından www/modeller/'e alır (uygulama onları gindeks.app/modeller/'den indirir).
Model dosyaları git'e konmaz (metin modeli GitHub'ın 100 MB sınırını aşar); başka makinede ya da model değişince bu betik
çalıştırılır, sonra www/ sunucuya kopyalanır. Var olan ve özeti doğru dosya yeniden indirilmez.

Kullanım: py -3 araclar/modelleri_al.py"""
import hashlib
import sys
import urllib.request
from pathlib import Path

HEDEF = Path(__file__).resolve().parent.parent / "www" / "modeller"
_HF = "https://huggingface.co/"
_ZOO = "https://github.com/opencv/opencv_zoo/raw/main/models/"

# yol (modeller/ altında, uygulamanın yerel adlarıyla aynı) → (kaynak, SHA-256). Uygulama (gindeks/indirme.py) aynı
# listeyle önce siteden, olmazsa buradaki asıl kaynaktan indirir: model değişince ikisi birlikte değişir.
# OllamaSetup.exe elle konur (git dışı); kurucu onu Ollama'nın kendi adresine ulaşamazsa kullanır
MODELLER = {
    "clip-vit-b32-gorsel.onnx": (
        _HF + "Xenova/clip-vit-base-patch32/resolve/main/onnx/vision_model_quantized.onnx",
        "583fd1110a514667812fee7d684952aaf82a99b959760c8d7dca7e0ab9839299"),
    "clip-cok-dilli/metin.onnx": (
        _HF + "sentence-transformers/clip-ViT-B-32-multilingual-v1/resolve/main/onnx/model_quint8_avx2.onnx",
        "fbc8fbeaa5237d96bd1bf430057c70d34de8334a463e933a5faa305f6caeed9c"),
    "clip-cok-dilli/tokenizer.json": (
        _HF + "sentence-transformers/clip-ViT-B-32-multilingual-v1/resolve/main/tokenizer.json",
        "5b4e1a8171c81dfd666ae40265b9530c6e0b3d53923fe8ac493dcc84229adf81"),
    "clip-cok-dilli/katman.safetensors": (
        _HF + "sentence-transformers/clip-ViT-B-32-multilingual-v1/resolve/main/2_Dense/model.safetensors",
        "d12568dc7300970a4d3dbb49068ad16cd89b99840b74b026f8e48071e9414f74"),
    "yuz-yunet-2023mar.onnx": (
        _ZOO + "face_detection_yunet/face_detection_yunet_2023mar.onnx",
        "8f2383e4dd3cfbb4553ea8718107fc0423210dc964f9f4280604804ed2552fa4"),
    "yuz-sface-2021dec.onnx": (
        _ZOO + "face_recognition_sface/face_recognition_sface_2021dec.onnx",
        "0ba9fbfa01b5270c96627c4ef784da859931e02f04419c829e83484087c34e79"),
}


def ozet(yol: Path) -> str:
    h = hashlib.sha256()
    with open(yol, "rb") as f:
        while parca := f.read(1 << 20):
            h.update(parca)
    return h.hexdigest()


def main() -> None:
    hata = False
    for ad, (kaynak, beklenen) in MODELLER.items():
        yol = HEDEF / ad
        if yol.exists() and ozet(yol) == beklenen:
            print("hazır:", ad)
            continue
        yol.parent.mkdir(parents=True, exist_ok=True)
        gecici = yol.with_name(yol.name + ".part")
        print("indiriliyor:", ad)
        with urllib.request.urlopen(kaynak, timeout=60) as y, open(gecici, "wb") as f:
            while parca := y.read(1 << 20):
                f.write(parca)
        if ozet(gecici) != beklenen:
            gecici.unlink()
            print("  ÖZET TUTMADI (kaynak değişmiş olabilir), alınmadı:", ad)
            hata = True
            continue
        gecici.replace(yol)
    sys.exit(1 if hata else 0)


if __name__ == "__main__":
    main()
