import argparse
import sys
from concurrent.futures import ThreadPoolExecutor
from urllib.parse import urljoin, urldefrag, urlparse

import requests
from bs4 import BeautifulSoup

STRANKY = [
    "/", "/zaklinac-4/", "/saga-zaklinac/", "/cyberpunk-a-budoucnost/", "/studio/",
    "/galerie/", "/novinky/", "/kontakt/", "/zdroje/",
]
HLAVICKY = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36"}
PRESKOCIT = ("/wp-admin", "/wp-login", "/feed", "/xmlrpc", "/wp-json", "/comments/feed")


def nacti(relace, adresa):
    odpoved = relace.get(adresa, headers=HLAVICKY, timeout=60, allow_redirects=True)
    return odpoved.status_code, odpoved.text


def over_externi(adresa):
    try:
        odpoved = requests.head(adresa, headers=HLAVICKY, timeout=25, allow_redirects=True)
        if odpoved.status_code >= 400:
            odpoved = requests.get(adresa, headers=HLAVICKY, timeout=25, allow_redirects=True, stream=True)
        return adresa, odpoved.status_code
    except requests.RequestException as chyba:
        return adresa, type(chyba).__name__


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--web", default="http://127.0.0.1:9400")
    parser.add_argument("--bez-externich", action="store_true")
    args = parser.parse_args()
    domena = urlparse(args.web).netloc
    relace = requests.Session()
    relace.cookies.set("playground_auto_login_already_happened", "1")
    fronta = [urljoin(args.web, s) for s in STRANKY]
    navstivene, interni, externi, chyby = set(), {}, {}, []
    while fronta:
        adresa = fronta.pop()
        if adresa in navstivene:
            continue
        navstivene.add(adresa)
        stav, html = nacti(relace, adresa)
        interni[adresa] = stav
        if stav != 200 or "html" not in html[:200].lower():
            continue
        dokument = BeautifulSoup(html, "html.parser")
        kotvy = {prvek.get("id") for prvek in dokument.find_all(id=True)}
        for odkaz in dokument.select("a[href], iframe[src]"):
            cil = urljoin(adresa, odkaz.get("href") or odkaz.get("src"))
            bez_kotvy, kotva = urldefrag(cil)
            cast = urlparse(cil)
            if cast.scheme not in ("http", "https"):
                continue
            if cast.netloc == domena:
                if any(cast.path.startswith(p) for p in PRESKOCIT) or cast.query:
                    continue
                if kotva and bez_kotvy == adresa and kotva not in kotvy:
                    chyby.append(f"{adresa}: chybí kotva #{kotva}")
                fronta.append(bez_kotvy)
                if kotva and bez_kotvy != adresa:
                    externi.setdefault(("kotva", bez_kotvy, kotva), adresa)
            else:
                externi.setdefault(bez_kotvy, adresa)
            if odkaz.get("target") == "_blank" and "noopener" not in (odkaz.get("rel") or []):
                chyby.append(f"{adresa}: odkaz {cil} s target=_blank nemá rel=noopener")
    for adresa, stav in sorted(interni.items()):
        if stav != 200:
            chyby.append(f"interní {adresa}: {stav}")
    for klic, zdroj in list(externi.items()):
        if isinstance(klic, tuple):
            _, stranka, kotva = klic
            stav, html = nacti(relace, stranka)
            if stav == 200 and not BeautifulSoup(html, "html.parser").find(id=kotva):
                chyby.append(f"{zdroj}: na {stranka} chybí kotva #{kotva}")
            del externi[klic]
    print(f"Interních stránek: {len(interni)}, externích odkazů: {len(externi)}")
    if not args.bez_externich:
        with ThreadPoolExecutor(8) as vlakna:
            for adresa, stav in vlakna.map(over_externi, sorted(externi)):
                ok = isinstance(stav, int) and (stav < 400 or stav in (401, 403, 429))
                print(f"{'ok ' if ok else 'CHYBA'} {stav} {adresa}")
                if not ok:
                    chyby.append(f"externí {adresa}: {stav} (na stránce {externi[adresa]})")
    for chyba in chyby:
        print("CHYBA", chyba)
    print(f"Chyb: {len(chyby)}")
    sys.exit(1 if chyby else 0)


if __name__ == "__main__":
    main()
