import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

SASA = Path(__file__).resolve().parent.parent
CIL = SASA / "docs" / "screenshoty"
STRANKY = {
    "uvod": "/",
    "o-hre": "/o-hre/",
    "satsuma": "/satsuma/",
    "vozidla": "/vozidla/",
    "svet-hry": "/svet-hry/",
    "my-winter-car": "/my-winter-car/",
    "galerie": "/galerie/",
    "novinky": "/novinky/",
    "kontakt": "/kontakt/",
    "zdroje": "/zdroje/",
    "hledani": "/?s=Satsuma",
    "404": "/tahle-stranka-neexistuje/",
}
SIRKY = (375, 768, 1280)


def main():
    adresa = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:9500").rstrip("/")
    vyber = sys.argv[2:] or list(STRANKY)
    CIL.mkdir(parents=True, exist_ok=True)
    pretekajici = []
    with sync_playwright() as p:
        prohlizec = p.chromium.launch(channel="chrome")
        for sirka in SIRKY:
            kontext = prohlizec.new_context(viewport={"width": sirka, "height": 900})
            stranka = kontext.new_page()
            stranka.goto(adresa + "/")
            for nazev in vyber:
                stranka.goto(adresa + STRANKY[nazev], wait_until="networkidle")
                sirka_obsahu = stranka.evaluate("document.documentElement.scrollWidth")
                if sirka_obsahu > sirka:
                    pretekajici.append(f"{nazev} @ {sirka}: {sirka_obsahu}px")
                stranka.screenshot(path=str(CIL / f"{nazev}-{sirka}.png"), full_page=True)
            kontext.close()
        prohlizec.close()
    for radek in pretekajici:
        print("PRETEKA:", radek)
    print(f"Hotovo: {len(vyber) * len(SIRKY)} snímků v {CIL}")
    return 1 if pretekajici else 0


if __name__ == "__main__":
    sys.exit(main())
