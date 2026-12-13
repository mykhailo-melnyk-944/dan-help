import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

SASA = Path(__file__).resolve().parent.parent
SOUBOR = SASA / "export" / "garaz-perajarvi.xml"


def main():
    adresa = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:9500").rstrip("/")
    with sync_playwright() as p:
        prohlizec = p.chromium.launch(channel="chrome")
        stranka = prohlizec.new_page()
        stranka.set_default_timeout(240000)
        stranka.goto(adresa + "/")
        stranka.goto(adresa + "/wp-admin/admin.php?import=wordpress")
        stranka.set_input_files("#upload", str(SOUBOR))
        stranka.click("#submit")
        stranka.wait_for_selector("#import-attachments")
        stranka.check("#import-attachments")
        with stranka.expect_navigation():
            stranka.click("input[type=submit]")
        vysledek = stranka.inner_text("#wpbody-content")
        print(vysledek[:3000])
        stranka.goto(adresa + "/wp-admin/options-reading.php")
        stranka.check("input[name=show_on_front][value=page]")
        stranka.select_option("#page_on_front", label="Úvod")
        stranka.select_option("#page_for_posts", label="Novinky")
        stranka.click("#submit")
        stranka.goto(adresa + "/wp-admin/options-permalink.php")
        stranka.check("input[name=selection][value='/%postname%/']")
        stranka.click("#submit")
        stranka.goto(adresa + "/wp-admin/options-general.php")
        stranka.fill("#blogname", "Garáž Peräjärvi")
        stranka.fill("#blogdescription", "Neoficiální fanouškovský web o hře My Summer Car")
        stranka.click("#submit")
        stranka.goto(adresa + "/wp-admin/edit.php")
        stranka.evaluate(
            """async () => {
                const nonce = await (await fetch('/wp-admin/admin-ajax.php?action=rest-nonce')).text();
                for (const cesta of ['posts/1', 'pages/2']) {
                    await fetch('/wp-json/wp/v2/' + cesta + '?force=true', {method: 'DELETE', headers: {'X-WP-Nonce': nonce}});
                }
            }"""
        )
        prohlizec.close()
    return 0


if __name__ == "__main__":
    sys.exit(main())
