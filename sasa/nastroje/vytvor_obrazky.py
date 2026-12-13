import json
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont

SASA = Path(__file__).resolve().parent.parent
OBSAH = SASA / "obsah"
OBRAZKY = OBSAH / "obrazky"
PISMA = [Path("C:/Windows/Fonts"), Path("/usr/share/fonts/truetype/dejavu")]

BARVY_SKUPIN = {
    "satsuma": ((29, 42, 34), (168, 67, 31)),
    "vozidla": ((29, 42, 34), (36, 85, 102)),
    "kraj": ((29, 42, 34), (86, 98, 79)),
}
HORCICE = (232, 178, 28)
PERGAMEN = (247, 243, 230)


def najdi_pismo(nazvy, velikost):
    for slozka in PISMA:
        for nazev in nazvy:
            cesta = slozka / nazev
            if cesta.exists():
                return ImageFont.truetype(str(cesta), velikost)
    return ImageFont.load_default(velikost)


def nakresli_auto(kresba, stred_x, zaklad_y, barva):
    kresba.rounded_rectangle((stred_x - 260, zaklad_y - 110, stred_x + 260, zaklad_y - 20), 30, outline=barva, width=8)
    kresba.polygon(
        [(stred_x - 150, zaklad_y - 110), (stred_x - 90, zaklad_y - 190), (stred_x + 110, zaklad_y - 190), (stred_x + 170, zaklad_y - 110)],
        outline=barva,
        width=8,
    )
    for posun in (-160, 160):
        kresba.ellipse((stred_x + posun - 55, zaklad_y - 75, stred_x + posun + 55, zaklad_y + 35), outline=barva, width=10)


def vytvor(obrazek, skupina, nazev_skupiny, nazev_webu):
    sirka, vyska = 1600, 900
    tmava, svetla = BARVY_SKUPIN[skupina]
    platno = Image.new("RGB", (sirka, vyska), tmava)
    kresba = ImageDraw.Draw(platno)
    for radek in range(vyska):
        podil = (radek / vyska) ** 1.4
        barva = tuple(int(svetla[i] + (tmava[i] - svetla[i]) * podil) for i in range(3))
        kresba.line([(0, radek), (sirka, radek)], fill=barva)
    zare = Image.new("L", (sirka, vyska), 0)
    ImageDraw.Draw(zare).ellipse((sirka * 0.6, -vyska * 0.3, sirka * 1.1, vyska * 0.4), fill=120)
    zare = zare.filter(ImageFilter.GaussianBlur(120))
    platno.paste(Image.new("RGB", (sirka, vyska), HORCICE), (0, 0), zare)
    kresba = ImageDraw.Draw(platno)
    nakresli_auto(kresba, sirka // 2, 400, HORCICE)
    nadpis = najdi_pismo(["arialbd.ttf", "DejaVuSans-Bold.ttf"], 60)
    text = najdi_pismo(["arial.ttf", "DejaVuSans.ttf"], 44)
    maly = najdi_pismo(["ariali.ttf", "DejaVuSans-Oblique.ttf"], 30)
    kresba.text((sirka // 2, 540), "Sem patří:", font=nadpis, fill=HORCICE, anchor="mm")
    kresba.text((sirka // 2, 620), obrazek["sem_patri"], font=text, fill=PERGAMEN, anchor="mm")
    kresba.text((sirka // 2, 690), nazev_skupiny, font=maly, fill=PERGAMEN, anchor="mm")
    kresba.text((sirka // 2, 840), f"Zástupný obrázek – {nazev_webu}", font=maly, fill=HORCICE, anchor="mm")
    cil = OBRAZKY / obrazek["soubor"]
    platno.save(cil, "WEBP", quality=80, method=6)
    return cil


def main():
    OBRAZKY.mkdir(parents=True, exist_ok=True)
    web = json.loads((OBSAH / "web.json").read_text(encoding="utf-8"))
    for skupina, obrazky in web["galerie"].items():
        for obrazek in obrazky:
            cil = vytvor(obrazek, skupina, web["skupiny"][skupina], web["nazev"])
            print(f"{cil.name}: {cil.stat().st_size // 1024} kB")
    return 0


if __name__ == "__main__":
    sys.exit(main())
