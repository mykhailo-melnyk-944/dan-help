import argparse
import re
from pathlib import Path

import markdown
from pygments import highlight
from pygments.formatters import HtmlFormatter
from pygments.lexers import get_lexer_for_filename
from playwright.sync_api import sync_playwright

KOREN = Path(__file__).resolve().parent.parent
PISMA = (KOREN / "theme" / "medailon" / "assets" / "fonts").as_uri()

STYL = """
@font-face { font-family: "Cinzel"; src: url("PISMA/cinzel-variabilni.woff2") format("woff2"); font-weight: 400 900; }
@font-face { font-family: "Alegreya Sans"; src: url("PISMA/alegreya-sans-normalni.woff2") format("woff2"); }
@font-face { font-family: "Alegreya Sans"; src: url("PISMA/alegreya-sans-tucne.woff2") format("woff2"); font-weight: 700; }
@font-face { font-family: "Alegreya Sans"; src: url("PISMA/alegreya-sans-kurziva.woff2") format("woff2"); font-style: italic; }
@page { size: A4; margin: 18mm 17mm 20mm; }
body { font-family: "Alegreya Sans", sans-serif; font-size: 11pt; line-height: 1.45; color: #1d1f23; }
h1 { font-family: "Cinzel", serif; font-size: 24pt; color: #7d1a20; margin: 0 0 4pt; }
h1 + p { color: #555; margin-top: 0; }
h2 { font-family: "Cinzel", serif; font-size: 15pt; color: #7d1a20; border-bottom: 2px solid #c9a24f; padding-bottom: 2pt; margin-top: 18pt; break-after: avoid; }
h3 { font-size: 12pt; margin-top: 12pt; break-after: avoid; }
table { width: 100%; border-collapse: collapse; margin: 6pt 0 10pt; font-size: 9.5pt; break-inside: auto; }
tr { break-inside: avoid; }
th, td { border: 1px solid #c8c3b8; padding: 3pt 5pt; text-align: left; vertical-align: top; }
th { background: #f1ebde; }
code { font-family: Consolas, "Courier New", monospace; font-size: 9pt; background: #f4f1ea; padding: 0 2pt; border-radius: 2pt; }
pre { background: #f7f4ee; border: 1px solid #ddd6c8; border-left: 3px solid #c9a24f; padding: 6pt 8pt; border-radius: 3pt; break-inside: avoid; white-space: pre-wrap; }
pre code { background: none; padding: 0; font-size: 8.5pt; }
.vypis pre { break-inside: auto; font-size: 8pt; line-height: 1.35; }
.vypis-nazev { margin: 10pt 0 0; padding: 3pt 8pt; background: #7d1a20; color: #fff; font-family: Consolas, monospace; font-size: 9pt; border-radius: 3pt 3pt 0 0; break-after: avoid; }
.vypis-nazev + .vypis pre { margin-top: 0; border-top-left-radius: 0; }
img { display: block; max-width: 100%; max-height: 115mm; margin: 6pt auto; border: 1px solid #ccc; break-inside: avoid; }
p img { margin-top: 0; }
p strong:first-child { color: #7d1a20; }
""".replace("PISMA", PISMA)


def vypis(cesta, od=None, do=None):
    soubor = KOREN / cesta
    radky = soubor.read_text(encoding="utf-8").splitlines()
    od = od or 1
    do = do or len(radky)
    kod = "\n".join(radky[od - 1 : do])
    formatovac = HtmlFormatter(noclasses=True, style="friendly", linenos="inline", linenostart=od, wrapcode=True)
    rozsah = "" if (od, do) == (1, len(radky)) else f", řádky {od}–{do}"
    return (
        f'<p class="vypis-nazev">{cesta}{rozsah}</p>'
        f'<div class="vypis">{highlight(kod, get_lexer_for_filename(soubor.name, stripnl=False), formatovac)}</div>'
    )


def vloz_vypisy(text):
    vlozene = {}

    def nahrad(shoda):
        klic = f"VYPIS{len(vlozene)}KONEC"
        od = int(shoda.group(2)) if shoda.group(2) else None
        do = int(shoda.group(3)) if shoda.group(3) else None
        vlozene[klic] = vypis(shoda.group(1), od, do)
        return klic

    text = re.sub(r"\{\{kod:([^}:]+)(?::(\d+)-(\d+))?\}\}", nahrad, text)
    return text, vlozene


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("vstup", nargs="?", default="docs/OBHAJOBA.md")
    parser.add_argument("vystup", nargs="?", default="OBHAJOBA.pdf")
    args = parser.parse_args()
    zdroj = KOREN / args.vstup
    nazev = zdroj.read_text(encoding="utf-8").splitlines()[0].lstrip("# ").strip()
    text, vlozene = vloz_vypisy(zdroj.read_text(encoding="utf-8"))
    telo = markdown.markdown(
        text,
        extensions=["tables", "fenced_code", "codehilite"],
        extension_configs={"codehilite": {"noclasses": True, "pygments_style": "friendly", "guess_lang": False}},
    )
    for klic, obsah in vlozene.items():
        telo = telo.replace(f"<p>{klic}</p>", obsah)
    html = f'<!DOCTYPE html><html lang="cs"><head><meta charset="utf-8"><base href="{zdroj.parent.as_uri()}/"><style>{STYL}</style></head><body>{telo}</body></html>'
    docasny = KOREN / "docs" / "_obhajoba.html"
    docasny.write_text(html, encoding="utf-8")
    cil = KOREN / args.vystup
    try:
        with sync_playwright() as p:
            prohlizec = p.chromium.launch(channel="chrome")
            stranka = prohlizec.new_page()
            stranka.goto(docasny.as_uri(), wait_until="networkidle")
            stranka.evaluate("document.fonts.ready")
            stranka.pdf(
                path=str(cil),
                format="A4",
                print_background=True,
                display_header_footer=True,
                header_template="<span></span>",
                footer_template='<div style="width:100%;font-size:8pt;color:#777;text-align:center;font-family:sans-serif">' + nazev + ' · <span class="pageNumber"></span> / <span class="totalPages"></span></div>',
                margin={"top": "16mm", "bottom": "18mm", "left": "17mm", "right": "17mm"},
            )
            prohlizec.close()
    finally:
        docasny.unlink(missing_ok=True)
    print(f"{cil.relative_to(KOREN).as_posix()}: {cil.stat().st_size // 1024} kB")


if __name__ == "__main__":
    main()
