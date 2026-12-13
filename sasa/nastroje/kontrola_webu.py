import json
import sys

from playwright.sync_api import sync_playwright


def neplatne_bloky(stranka):
    return stranka.evaluate(
        """() => {
            const vysledek = [];
            const projdi = (bloky) => bloky.forEach((blok) => {
                if (!blok.isValid) vysledek.push(blok.name);
                projdi(blok.innerBlocks || []);
            });
            projdi(wp.data.select('core/block-editor').getBlocks());
            return vysledek;
        }"""
    )


def main():
    adresa = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:9501").rstrip("/")
    chyby = []
    with sync_playwright() as p:
        prohlizec = p.chromium.launch(channel="chrome")
        stranka = prohlizec.new_context(viewport={"width": 1280, "height": 900}).new_page()
        stranka.set_default_timeout(120000)
        stranka.goto(adresa + "/")
        obsah = stranka.evaluate(
            """async () => {
                const nonce = await (await fetch('/wp-admin/admin-ajax.php?action=rest-nonce')).text();
                const nacti = async (typ) => (await (await fetch('/wp-json/wp/v2/' + typ + '?per_page=50&context=edit', {headers: {'X-WP-Nonce': nonce}})).json());
                const stranky = await nacti('pages');
                const prispevky = await nacti('posts');
                return [...stranky, ...prispevky].map((p) => ({id: p.id, typ: p.type, slug: p.slug}));
            }"""
        )
        for polozka in obsah:
            stranka.goto(f"{adresa}/wp-admin/post.php?post={polozka['id']}&action=edit")
            stranka.wait_for_function("window.wp && wp.data && wp.data.select('core/block-editor').getBlocks().length > 0")
            spatne = neplatne_bloky(stranka)
            stav = "OK" if not spatne else "NEPLATNÉ: " + ", ".join(spatne)
            print(f"editor {polozka['typ']} {polozka['slug']}: {stav}")
            if spatne:
                chyby.append(polozka["slug"])

        stranka.goto(adresa + "/galerie/")
        stranka.locator(".wp-block-gallery img").first.click(position={"x": 30, "y": 30})
        stranka.wait_for_selector(".wp-lightbox-overlay.active", state="attached")
        print("lightbox: OK")
        stranka.keyboard.press("Escape")

        stranka.goto(adresa + "/?s=Satsuma")
        nalezy = stranka.locator("main .wp-block-post-title").count()
        print(f"hledání Satsuma: {nalezy} výsledků")
        if nalezy == 0:
            chyby.append("hledani")

        stranka.set_viewport_size({"width": 375, "height": 800})
        stranka.goto(adresa + "/o-hre/")
        stranka.click(".wp-block-navigation__responsive-container-open")
        stranka.wait_for_selector(".wp-block-navigation__responsive-container.is-menu-open")
        print("mobilní menu: OK")

        stranka.set_viewport_size({"width": 1280, "height": 900})
        stranka.goto(adresa + "/o-hre/", wait_until="networkidle")
        for _ in range(80):
            stranka.keyboard.press("Tab")
            if stranka.evaluate("document.activeElement.matches('.wp-block-navigation-submenu__toggle')"):
                stranka.keyboard.press("Enter")
                stranka.wait_for_timeout(300)
                stranka.keyboard.press("Tab")
                if stranka.evaluate("document.activeElement.closest('.wp-block-navigation__submenu-container') !== null && getComputedStyle(document.activeElement).visibility === 'visible'"):
                    print("podmenu klávesnicí: OK (" + stranka.evaluate("document.activeElement.textContent.trim()") + ")")
                    break
        else:
            print("podmenu klávesnicí: NEOTEVŘELO SE")
            chyby.append("podmenu")
        prohlizec.close()
    print(json.dumps({"chyby": chyby}, ensure_ascii=False))
    return 1 if chyby else 0


if __name__ == "__main__":
    sys.exit(main())
