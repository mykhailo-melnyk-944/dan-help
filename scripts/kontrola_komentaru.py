import io
import re
import tokenize
import sys
from pathlib import Path

KOREN = Path(__file__).resolve().parent.parent
SLOZKY = ["theme", "plugin", "scripts", "local"]
PRIPONY = {".php", ".css", ".js", ".html", ".py", ".json"}
HLAVICKY = {
    Path("theme/medailon/style.css"),
    Path("plugin/medailon-setup/medailon-setup.php"),
}


def nalezy_c_styl(text, lomitka, hash_komentare):
    nalezy = []
    i = 0
    delka = len(text)
    while i < delka:
        znak = text[i]
        if znak in "\"'`":
            konec = i + 1
            while konec < delka and text[konec] != znak:
                konec += 2 if text[konec] == "\\" else 1
            i = konec + 1
            continue
        if text.startswith("/*", i):
            nalezy.append(i)
            konec = text.find("*/", i + 2)
            i = delka if konec < 0 else konec + 2
            continue
        if lomitka and text.startswith("//", i) and (i == 0 or text[i - 1] not in ":\\"):
            nalezy.append(i)
        elif hash_komentare and znak == "#" and not text.startswith("#[", i):
            nalezy.append(i)
        konec_radku = text.find("\n", i)
        if (lomitka and text.startswith("//", i)) or (hash_komentare and znak == "#"):
            i = delka if konec_radku < 0 else konec_radku
            continue
        i += 1
    return nalezy


def php_kod(text):
    casti = []
    for shoda in re.finditer(r"<\?php(.*?)(\?>|\Z)", text, re.S):
        casti.append((shoda.start(1), shoda.group(1)))
    return casti


def radek(text, pozice):
    return text.count("\n", 0, pozice) + 1


def kontroluj(cesta):
    text = cesta.read_text(encoding="utf-8")
    relativni = cesta.relative_to(KOREN)
    nalezy = []
    if relativni in HLAVICKY:
        text = re.sub(r"\A(<\?php\s*)?(/\*.*?\*/)", lambda m: (m.group(1) or "") + " " * len(m.group(2)), text, count=1, flags=re.S)
    if text.startswith("#!"):
        text = " " * text.index("\n") + text[text.index("\n"):]
    pripona = cesta.suffix
    if pripona in {".php", ".html"}:
        for shoda in re.finditer(r"<!--(?!\s*\\?/?wp:)", text):
            nalezy.append(shoda.start())
    if pripona == ".php":
        for start, kod in php_kod(text):
            nalezy += [start + p for p in nalezy_c_styl(kod, True, True)]
    elif pripona == ".css":
        nalezy += nalezy_c_styl(text, False, False)
    elif pripona == ".js":
        nalezy += nalezy_c_styl(text, True, False)
    elif pripona == ".py":
        radky = text.splitlines(keepends=True)
        for token in tokenize.generate_tokens(io.StringIO(text).readline):
            if token.type == tokenize.COMMENT:
                nalezy.append(sum(len(r) for r in radky[: token.start[0] - 1]) + token.start[1])
    elif pripona == ".html":
        for shoda in re.finditer(r"<script\b[^>]*>(.*?)</script>", text, re.S):
            nalezy += [shoda.start(1) + p for p in nalezy_c_styl(shoda.group(1), True, False)]
    return [(relativni.as_posix(), radek(text, p)) for p in sorted(set(nalezy))]


def main():
    vsechny = []
    for slozka in SLOZKY:
        for cesta in sorted((KOREN / slozka).rglob("*")):
            if cesta.is_file() and cesta.suffix in PRIPONY and "node_modules" not in cesta.parts:
                vsechny += kontroluj(cesta)
    for soubor, cislo in vsechny:
        print(f"{soubor}:{cislo}: komentář")
    print(f"Nalezeno komentářů: {len(vsechny)}")
    sys.exit(1 if vsechny else 0)


if __name__ == "__main__":
    main()
