import argparse
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

KOREN = Path(__file__).resolve().parent.parent
CIL = KOREN / "docs" / "screenshots"
STRANKY = {
    "uvod": "/",
    "zaklinac-4": "/zaklinac-4/",
    "saga-zaklinac": "/saga-zaklinac/",
    "cyberpunk-a-budoucnost": "/cyberpunk-a-budoucnost/",
    "studio": "/studio/",
    "galerie": "/galerie/",
    "novinky": "/novinky/",
    "kontakt": "/kontakt/",
    "zdroje": "/zdroje/",
    "prispevek": "/zaklinac-4-miri-na-rok-2028/",
    "hledani": "/?s=Ciri",
    "404": "/tahle-stranka-neexistuje/",
}
SIRKY = (375, 768, 1280)
PRETECENI = """
() => {
  const sirka = document.documentElement.clientWidth;
  const vadne = [];
  for (const el of document.querySelectorAll('body *')) {
    if (el.closest('.tabulka-obal, .screen-reader-text, .wp-lightbox-overlay, #wpadminbar')) continue;
    const r = el.getBoundingClientRect();
    if (r.width && (r.right > sirka + 1 || r.left < -1)) {
      const s = getComputedStyle(el);
      if (s.position === 'fixed' || s.visibility === 'hidden') continue;
      vadne.push(el.tagName.toLowerCase() + (el.className && typeof el.className === 'string' ? '.' + el.className.split(' ')[0] : ''));
    }
  }
  return {posun: document.documentElement.scrollWidth - sirka, vadne: [...new Set(vadne)].slice(0, 5)};
}
"""


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--web", default="http://127.0.0.1:9400")
    parser.add_argument("--bez-obrazku", action="store_true")
    args = parser.parse_args()
    CIL.mkdir(parents=True, exist_ok=True)
    chyby = 0
    with sync_playwright() as p:
        prohlizec = p.chromium.launch(channel="chrome")
        for sirka in SIRKY:
            kontext = prohlizec.new_context(viewport={"width": sirka, "height": 900}, reduced_motion="reduce")
            kontext.add_cookies([{"name": "playground_auto_login_already_happened", "value": "1", "url": args.web}])
            stranka = kontext.new_page()
            for nazev, adresa in STRANKY.items():
                stranka.goto(args.web + adresa, wait_until="networkidle", timeout=180000)
                stranka.evaluate("document.fonts.ready")
                vysledek = stranka.evaluate(PRETECENI)
                stav = "ok" if vysledek["posun"] <= 0 and not vysledek["vadne"] else f"PŘETÉKÁ {vysledek}"
                if stav != "ok":
                    chyby += 1
                print(f"{sirka:>4} {nazev:<24} {stav}")
                if not args.bez_obrazku:
                    stranka.screenshot(path=str(CIL / f"{nazev}-{sirka}.png"), full_page=True)
            kontext.close()
        prohlizec.close()
    print(f"Stránek s přetečením: {chyby}")
    sys.exit(1 if chyby else 0)


if __name__ == "__main__":
    main()
