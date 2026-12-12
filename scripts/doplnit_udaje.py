import argparse
from pathlib import Path

KOREN = Path(__file__).resolve().parent.parent
ZASTUPCI = {
    "autor": "[Jméno Příjmení]",
    "trida": "[třída]",
    "adresa": "[doplní se po nasazení]",
}
SOUBORY = [
    "README.md",
    "package.json",
    "theme/medailon/style.css",
    "theme/medailon/functions.php",
    "plugin/medailon-setup/medailon-setup.php",
    *[p.relative_to(KOREN).as_posix() for p in sorted((KOREN / "docs").glob("*.md"))],
]


def main():
    parser = argparse.ArgumentParser(description="Doplní jméno autora, třídu a adresu webu místo zástupných textů.")
    parser.add_argument("--autor", help="např. Jana Nováková")
    parser.add_argument("--trida", help="např. 3.B")
    parser.add_argument("--adresa", help="např. https://medailon.example.cz/")
    args = parser.parse_args()
    nahrady = {ZASTUPCI[k]: v for k, v in vars(args).items() if v}
    if not nahrady:
        parser.error("zadejte aspoň jeden z parametrů --autor, --trida, --adresa")
    for relativni in SOUBORY:
        cesta = KOREN / relativni
        if not cesta.exists():
            continue
        text = cesta.read_text(encoding="utf-8")
        novy = text
        for stary, nova in nahrady.items():
            novy = novy.replace(stary, nova)
        if novy != text:
            cesta.write_text(novy, encoding="utf-8", newline="\n")
            print(f"upraveno: {relativni}")
    print("Hotovo. Spusťte znovu scripts/sestav_zipy.py.")


if __name__ == "__main__":
    main()
