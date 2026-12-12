import re
import subprocess
import sys
from pathlib import Path

KOREN = Path(__file__).resolve().parent.parent
VZOR = re.compile(r"claude|anthropic|chatgpt|openai|co-authored|generated|vygenerov", re.I)
VYNECHAT_SLOZKY = {".git", "node_modules", "backups", ".cache", "local/data"}
VYNECHAT_SOUBORY = {"PROMPT.md", "package-lock.json", "scripts/kontrola_autorstvi.py"}
TEXTOVE = {".php", ".css", ".js", ".html", ".json", ".md", ".py", ".txt", ".svg", ".gitignore"}


def soubory():
    for cesta in sorted(KOREN.rglob("*")):
        relativni = cesta.relative_to(KOREN).as_posix()
        if not cesta.is_file() or relativni in VYNECHAT_SOUBORY:
            continue
        if any(relativni == s or relativni.startswith(s + "/") for s in VYNECHAT_SLOZKY):
            continue
        if cesta.suffix in TEXTOVE or cesta.name in TEXTOVE:
            yield cesta, relativni


def pdf_text(cesta):
    try:
        import pymupdf
    except ImportError:
        return ""
    with pymupdf.open(cesta) as dokument:
        return "\n".join(stranka.get_text() for stranka in dokument)


def main():
    nalezy = []
    for cesta, relativni in soubory():
        for cislo, radek in enumerate(cesta.read_text(encoding="utf-8", errors="replace").splitlines(), 1):
            if VZOR.search(radek):
                nalezy.append(f"{relativni}:{cislo}: {radek.strip()[:120]}")
    pdf = KOREN / "README.pdf"
    if pdf.exists():
        for radek in pdf_text(pdf).splitlines():
            if VZOR.search(radek):
                nalezy.append(f"README.pdf: {radek.strip()[:120]}")
    if (KOREN / ".git").exists():
        historie = subprocess.run(
            ["git", "log", "--all", "--format=%an <%ae>%n%cn <%ce>%n%B"],
            cwd=KOREN, capture_output=True, text=True, encoding="utf-8",
        ).stdout
        for radek in historie.splitlines():
            if VZOR.search(radek):
                nalezy.append(f"git log: {radek.strip()[:120]}")
    for nalez in nalezy:
        print(nalez)
    print(f"Nalezeno: {len(nalezy)}")
    sys.exit(1 if nalezy else 0)


if __name__ == "__main__":
    main()
