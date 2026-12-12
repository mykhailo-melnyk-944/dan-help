import argparse
import json
import subprocess
import sys
import tempfile
from pathlib import Path

import requests

KOREN = Path(__file__).resolve().parent.parent
VNU = KOREN / "node_modules" / "vnu-jar" / "build" / "dist" / "vnu.jar"
STRANKY = {
    "uvod": "/", "zaklinac-4": "/zaklinac-4/", "saga-zaklinac": "/saga-zaklinac/",
    "cyberpunk-a-budoucnost": "/cyberpunk-a-budoucnost/", "studio": "/studio/", "galerie": "/galerie/",
    "novinky": "/novinky/", "kontakt": "/kontakt/", "zdroje": "/zdroje/",
    "prispevek": "/zaklinac-4-miri-na-rok-2028/", "kategorie": "/category/zaklinac/",
    "hledani": "/?s=Ciri", "404": "/neexistujici-stranka/",
}
CIZI = {
    "galerie": ("aria-label", "img", "sizes"),
    "kontakt": ("aria-hidden",),
}
CSS = [KOREN / "theme" / "medailon" / "assets" / "css" / "medailon.css"]


def vnu(soubory, css=False):
    prikaz = ["java", "-jar", str(VNU), "--format", "json", "--exit-zero-always"]
    if css:
        prikaz.append("--css")
    vystup = subprocess.run(prikaz + [str(s) for s in soubory], capture_output=True, text=True, encoding="utf-8")
    return json.loads(vystup.stderr or '{"messages": []}')["messages"]


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--web", default="http://127.0.0.1:9400")
    args = parser.parse_args()
    relace = requests.Session()
    relace.cookies.set("playground_auto_login_already_happened", "1")
    chyb = 0
    with tempfile.TemporaryDirectory() as docasna:
        for nazev, adresa in STRANKY.items():
            odpoved = relace.get(args.web + adresa, timeout=120)
            cesta = Path(docasna) / f"{nazev}.html"
            cesta.write_text(odpoved.text, encoding="utf-8")
        for zprava in vnu([Path(docasna) / f"{n}.html" for n in STRANKY]):
            nazev = Path(zprava.get("url", "")).stem
            cizi = zprava["type"] == "error" and any(f"“{slovo}”" in zprava["message"] for slovo in CIZI.get(nazev, ()))
            if cizi:
                print(f"HTML {nazev}:{zprava.get('lastLine', '?')} cizí kód (WordPress / Forminator): {zprava['message'][:90]}")
                continue
            if zprava["type"] == "error":
                chyb += 1
            if zprava["type"] != "info":
                print(f"HTML {nazev}:{zprava.get('lastLine', '?')} {zprava['type']}: {zprava['message']}")
    for zprava in vnu(CSS, css=True):
        if zprava["type"] == "error":
            chyb += 1
        print(f"CSS {Path(zprava.get('url', '')).name}:{zprava.get('lastLine', '?')} {zprava['type']}: {zprava['message']}")
    print(f"Chyb: {chyb}")
    sys.exit(1 if chyb else 0)


if __name__ == "__main__":
    main()
