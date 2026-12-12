import sys
import zipfile
from pathlib import Path

KOREN = Path(__file__).resolve().parent.parent
DIST = KOREN / "dist"
BALIKY = {
    "medailon": KOREN / "theme" / "medailon",
    "medailon-setup": KOREN / "plugin" / "medailon-setup",
}
VYNECHAT = {"__pycache__", ".DS_Store", "Thumbs.db"}


def sestav(nazev, slozka):
    cil = DIST / f"{nazev}.zip"
    soubory = sorted(p for p in slozka.rglob("*") if p.is_file() and not VYNECHAT.intersection(p.parts))
    with zipfile.ZipFile(cil, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as archiv:
        for soubor in soubory:
            info = zipfile.ZipInfo(f"{nazev}/{soubor.relative_to(slozka).as_posix()}", date_time=(2026, 12, 12, 0, 0, 0))
            info.compress_type = zipfile.ZIP_DEFLATED
            info.external_attr = 0o644 << 16
            archiv.writestr(info, soubor.read_bytes())
    print(f"{cil.relative_to(KOREN).as_posix()}: {len(soubory)} souborů, {cil.stat().st_size // 1024} kB")


def main():
    DIST.mkdir(exist_ok=True)
    for nazev, slozka in BALIKY.items():
        if not (slozka / ("style.css" if nazev == "medailon" else "medailon-setup.php")).exists():
            sys.exit(f"Chybí složka {slozka}")
        sestav(nazev, slozka)


if __name__ == "__main__":
    main()
