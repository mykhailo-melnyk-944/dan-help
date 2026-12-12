import io
import json
import math
import sys
from pathlib import Path

from fontTools.ttLib import TTFont
from PIL import Image, ImageDraw, ImageFilter, ImageFont

KOREN = Path(__file__).resolve().parent.parent
OBSAH = KOREN / "plugin" / "medailon-setup" / "content"
GALERIE = OBSAH / "gallery"
FONTY = KOREN / "theme" / "medailon" / "assets" / "fonts"

BARVY = {
    "zaklinac-3": ((24, 30, 28), (70, 86, 70)),
    "zaklinac-4": ((20, 24, 34), (88, 98, 120)),
    "cyberpunk": ((22, 14, 30), (120, 40, 70)),
}
ZLATA = (201, 162, 79)
PERGAMEN = (236, 226, 204)


def nacti_pismo(soubor, velikost, tloustka=None):
    font = TTFont(FONTY / soubor)
    font.flavor = None
    data = io.BytesIO()
    font.save(data)
    data.seek(0)
    pismo = ImageFont.truetype(data, velikost)
    if tloustka is not None:
        try:
            pismo.set_variation_by_axes([tloustka])
        except OSError:
            pass
    return pismo


def medailon(kresba, stred, polomer):
    x, y = stred
    for i, sirka in enumerate((10, 3)):
        r = polomer - i * 22
        kresba.ellipse((x - r, y - r, x + r, y + r), outline=ZLATA, width=sirka)
    body = []
    for i in range(3):
        uhel = math.radians(-90 + i * 120)
        body.append((x + math.cos(uhel) * polomer * 0.55, y + math.sin(uhel) * polomer * 0.55))
    kresba.polygon(body, outline=ZLATA, width=4)


def vytvor(obrazek, skupiny):
    sirka, vyska = 1600, 900
    tmava, svetla = BARVY[obrazek["skupina"]]
    platno = Image.new("RGB", (sirka, vyska), tmava)
    kresba = ImageDraw.Draw(platno)
    for radek in range(vyska):
        t = (radek / vyska) ** 1.6
        barva = tuple(int(tmava[i] + (svetla[i] - tmava[i]) * (1 - t) * 0.6) for i in range(3))
        kresba.line([(0, radek), (sirka, radek)], fill=barva)
    mlha = Image.new("L", (sirka, vyska), 0)
    ImageDraw.Draw(mlha).ellipse((sirka * 0.15, vyska * 0.1, sirka * 0.85, vyska * 0.9), fill=90)
    mlha = mlha.filter(ImageFilter.GaussianBlur(160))
    platno.paste(Image.new("RGB", (sirka, vyska), svetla), (0, 0), mlha)
    kresba = ImageDraw.Draw(platno)
    medailon(kresba, (sirka // 2, 300), 150)
    nadpis = nacti_pismo("cinzel-variabilni.woff2", 58, 700)
    text = nacti_pismo("alegreya-sans-normalni.woff2", 40)
    maly = nacti_pismo("alegreya-sans-kurziva.woff2", 30)
    kresba.text((sirka // 2, 540), "Sem patří:", font=nadpis, fill=ZLATA, anchor="mm")
    kresba.text((sirka // 2, 620), obrazek["sem_patri"], font=text, fill=PERGAMEN, anchor="mm")
    kresba.text((sirka // 2, 690), skupiny[obrazek["skupina"]], font=maly, fill=PERGAMEN, anchor="mm")
    kresba.text((sirka // 2, 840), "Zástupný obrázek – Medailon", font=maly, fill=ZLATA, anchor="mm")
    cil = GALERIE / obrazek["soubor"]
    platno.save(cil, "WEBP", quality=80, method=6)
    return cil


def main():
    GALERIE.mkdir(parents=True, exist_ok=True)
    zdroje = json.loads((OBSAH / "sources.json").read_text(encoding="utf-8"))
    for obrazek in zdroje["obrazky"]:
        if not obrazek.get("zastupny"):
            continue
        if (GALERIE / obrazek["soubor"]).exists() and "--prepsat" not in sys.argv:
            continue
        cil = vytvor(obrazek, zdroje["skupiny"])
        print(f"{cil.name}: {cil.stat().st_size // 1024} kB")


if __name__ == "__main__":
    main()
