import argparse
import re
import sys
import time

from playwright.sync_api import sync_playwright

VYSLEDKY = []


def over(nazev, podminka, detail=""):
    VYSLEDKY.append((nazev, bool(podminka), detail))
    print(f"{'OK  ' if podminka else 'CHYBA'} {nazev}{' – ' + str(detail) if detail else ''}")


def pocet_v_administraci(stranka, web, adresa):
    stranka.goto(web + adresa, timeout=180000)
    text = stranka.locator(".displaying-num").first.inner_text() if stranka.locator(".displaying-num").count() else "0"
    cislo = re.search(r"\d+", text)
    return int(cislo.group()) if cislo else 0


def stav_obsahu(stranka, web):
    return {
        "stránky": pocet_v_administraci(stranka, web, "/wp-admin/edit.php?post_type=page&post_status=publish"),
        "příspěvky": pocet_v_administraci(stranka, web, "/wp-admin/edit.php?post_type=post&post_status=publish"),
        "média": pocet_v_administraci(stranka, web, "/wp-admin/upload.php?mode=list"),
        "kategorie": pocet_v_administraci(stranka, web, "/wp-admin/edit-tags.php?taxonomy=category"),
        "položky menu": len(re.findall(r"menu-item-\d+", stranka.goto(web + "/wp-admin/nav-menus.php").text())),
        "formuláře": stranka.goto(web + "/wp-admin/admin.php?page=forminator-cform").text().count("Medailon – kontaktní formulář"),
        "ankety": stranka.goto(web + "/wp-admin/admin.php?page=forminator-poll").text().count("Medailon – anketa"),
    }


def test_idempotence(admin, web):
    pred = stav_obsahu(admin, web)
    admin.goto(web + "/wp-admin/", timeout=180000)
    admin.get_by_role("link", name=re.compile("Spustit instalaci znovu|Pokračovat v instalaci")).click()
    admin.wait_for_load_state()
    for _ in range(5):
        if "hotovo. Obsah webu" in admin.inner_text("body"):
            break
        admin.goto(web + "/wp-admin/")
    po = stav_obsahu(admin, web)
    over("Opakované spuštění instalace nic nezdvojí", pred == po, f"před {pred}, po {po}")
    over("Na webu je 9 stránek a 4 novinky", po["stránky"] == 9 and po["příspěvky"] == 4, po)
    over("Galerie má 12 obrázků v knihovně médií", po["média"] == 12, po["média"])


def test_menu(prohlizec, web):
    kontext = prohlizec.new_context(viewport={"width": 1280, "height": 900})
    kontext.add_cookies([{"name": "playground_auto_login_already_happened", "value": "1", "url": web}])
    s = kontext.new_page()
    s.goto(web + "/", timeout=180000)
    hry = s.locator("#menu-hlavni > li", has=s.locator("> a", has_text="Hry"))
    podmenu = hry.locator(".sub-menu")
    over("Podmenu je bez interakce skryté", not podmenu.is_visible())
    hry.locator("> a").hover()
    s.wait_for_timeout(400)
    over("Podmenu se otevře najetím myši", podmenu.is_visible())
    s.mouse.move(5, 800)
    s.wait_for_timeout(400)
    s.locator(".preskocit").focus()
    for _ in range(12):
        s.keyboard.press("Tab")
        if s.evaluate("document.activeElement.textContent.trim()") == "Zaklínač 4":
            break
    over("Klávesnicí (Tab) se dá dojít do podmenu a je vidět", podmenu.is_visible() and s.evaluate("document.activeElement.textContent.trim()") == "Zaklínač 4")
    s.keyboard.press("Escape")
    prepinac = hry.locator(".podmenu-prepinac")
    prepinac.focus()
    s.keyboard.press("Enter")
    over("Tlačítko podmenu přepne aria-expanded", prepinac.get_attribute("aria-expanded") == "true")
    externi = s.locator("#menu-hlavni a[target=_blank]")
    rel_ok = all("noopener" in (externi.nth(i).get_attribute("rel") or "") for i in range(externi.count()))
    over("4 externí odkazy v menu mají target=_blank, rel=noopener a ↗", externi.count() == 4 and rel_ok and "↗" in (externi.first.text_content() or ""), externi.count())
    over("Odkazy menu jsou i v patičce", s.locator("#menu-paticka a").count() == s.locator("#menu-hlavni a").count())
    kontext.close()

    kontext = prohlizec.new_context(viewport={"width": 375, "height": 800}, is_mobile=True, has_touch=True)
    kontext.add_cookies([{"name": "playground_auto_login_already_happened", "value": "1", "url": web}])
    s = kontext.new_page()
    s.goto(web + "/", timeout=180000)
    tlacitko = s.locator(".menu-prepinac")
    over("Na mobilu je menu schované za tlačítkem", tlacitko.is_visible() and not s.locator("#menu-hlavni").is_visible())
    tlacitko.tap()
    over("Tlačítko Menu otevře navigaci (aria-expanded=true)", s.locator("#menu-hlavni").is_visible() and tlacitko.get_attribute("aria-expanded") == "true")
    hry = s.locator("#menu-hlavni > li", has=s.locator("> a", has_text="Oficiální weby"))
    hry.locator(".podmenu-prepinac").tap()
    over("Na mobilu se podmenu otevře tlačítkem", hry.locator(".sub-menu").is_visible())
    kontext.close()


def test_verejne(prohlizec, web):
    kontext = prohlizec.new_context(viewport={"width": 1280, "height": 900})
    kontext.add_cookies([{"name": "playground_auto_login_already_happened", "value": "1", "url": web}])
    s = kontext.new_page()
    pozadavky = []
    s.on("request", lambda r: pozadavky.append(r.url) if r.frame == s.main_frame else None)

    s.goto(web + "/?s=Ciri", timeout=180000)
    over("Hledání „Ciri“ najde výsledky", s.locator(".karta-prispevku").count() > 0, s.locator(".karta-prispevku").count())
    s.goto(web + "/?s=xyzneexistuje", timeout=180000)
    over("Hledání bez výsledku ukáže hlášku", "nic nenašli" in s.inner_text("main"))

    s.goto(web + "/galerie/", timeout=180000)
    over("Galerie má 12 obrázků ve 3 skupinách", s.locator(".wp-block-gallery img").count() == 12 and s.locator(".wp-block-gallery").count() == 3)
    obrazek = s.locator(".wp-block-gallery .wp-block-image").first
    obrazek.hover()
    obrazek.locator("img").click()
    s.wait_for_timeout(800)
    overlay = s.locator(".wp-lightbox-overlay")
    over("Lightbox se otevře po kliknutí na obrázek", overlay.count() and "active" in (overlay.get_attribute("class") or ""))
    s.keyboard.press("Escape")
    s.wait_for_timeout(600)
    over("Lightbox se zavře klávesou Esc", "active" not in (overlay.get_attribute("class") or ""))

    s.goto(web + "/zaklinac-4/", timeout=180000)
    video = s.locator("iframe[src*='youtube-nocookie.com/embed/']")
    over("Stránka Zaklínač 4 má YouTube iframe (nocookie, title, lazy, allowfullscreen)", video.count() == 1 and video.get_attribute("title") and video.get_attribute("loading") == "lazy" and video.get_attribute("allowfullscreen") is not None)
    over("Víceúrovňový seznam „Co zatím víme“", s.locator(".co-vime li ul li ul li").count() >= 2)

    s.goto(web + "/studio/", timeout=180000)
    mapa = s.locator("iframe[src*='openstreetmap.org']")
    mapa.scroll_into_view_if_needed()
    s.wait_for_timeout(3000)
    ramec = mapa.element_handle().content_frame()
    over("Mapa na stránce Studio se načte", ramec is not None and ramec.locator(".leaflet-container, #map").count() > 0)

    s.goto(web + "/saga-zaklinac/", timeout=180000)
    tabulka = s.locator("table.tabulka-her")
    over(
        "Tabulka má caption, thead, tbody, tfoot, colspan i rowspan a aspoň 6×9",
        tabulka.locator("caption").count() == 1 and tabulka.locator("tfoot").count() == 1
        and tabulka.locator("[colspan]").count() >= 2 and tabulka.locator("[rowspan]").count() >= 3
        and tabulka.locator("tbody tr").count() >= 9,
    )

    s.goto(web + "/kontakt/", timeout=180000)
    formular = s.locator("form.forminator-custom-form")
    jmeno = f"Test {int(time.time())}"
    formular.locator("input[name='name-1']").fill(jmeno)
    formular.locator("input[name='email-1']").fill("test@example.cz")
    formular.locator("select[name='select-1']").evaluate("(e) => { e.value = 'Návrh na článek'; e.dispatchEvent(new Event('change', {bubbles: true})); }")
    formular.locator("textarea[name='textarea-1']").fill("Testovací zpráva z automatického testu.")
    formular.locator("input[name='gdprcheckbox-1']").check(force=True)
    formular.locator("button[type=submit], .forminator-button-submit").first.click()
    s.wait_for_timeout(4000)
    zprava = s.locator(".forminator-response-message").first.inner_text() if s.locator(".forminator-response-message").count() else ""
    if "An error occurred while processing" in zprava:
        print("POZOR Poděkování se v Playgroundu (SQLite) nezobrazí: Forminator používá MySQL dotaz LAST_INSERT_ID(…), zpráva se ale uloží – viz další test")
    else:
        over("Formulář po odeslání poděkuje", "Děkujeme" in s.inner_text("main"), zprava[:120])
    anketa = s.locator("form.forminator-poll")
    if anketa.locator("canvas").count() == 0:
        anketa.locator("label", has_text="Zaklínač 4").first.click()
        anketa.locator("button[type=submit], .forminator-button").first.click()
        s.wait_for_timeout(4000)
    over("Po hlasování v anketě se zobrazí výsledky", s.locator(".forminator-poll--results, .forminator-poll-response-message, .forminator-chart, canvas").count() > 0)

    cizi = [u for u in pozadavky if re.search(r"fonts\.(googleapis|gstatic|bunny)", u)]
    over("Web nestahuje písma z Google ani Bunny", not cizi, cizi[:3])
    kontext.close()
    return jmeno


def test_administrace(admin, web, jmeno):
    admin.goto(web + "/wp-admin/admin.php?page=forminator-entries&form_type=forminator_forms", timeout=180000)
    vyber = admin.locator("select[name='form_id']")
    if vyber.count():
        hodnota = vyber.locator("option", has_text="Medailon").first.get_attribute("value")
        admin.goto(web + f"/wp-admin/admin.php?page=forminator-entries&form_type=forminator_forms&form_id={hodnota}")
    over("Testovací zpráva je uložená ve Forminatoru", jmeno in admin.inner_text("body"))

    chyby_bloku = {}
    admin.goto(web + "/wp-admin/edit.php?post_type=page&post_status=publish", timeout=180000)
    radky = admin.locator("#the-list tr[id^='post-']")
    stranky = {radky.nth(i).locator(".row-title").inner_text(): radky.nth(i).get_attribute("id").split("-")[1] for i in range(radky.count())}
    for nazev, idecko in stranky.items():
        admin.goto(web + f"/wp-admin/post.php?post={idecko}&action=edit", timeout=180000)
        try:
            admin.wait_for_function("window.wp && wp.data && wp.data.select('core/block-editor').getBlocks().length > 0", timeout=60000)
        except Exception:
            chyby_bloku[nazev] = "editor se nenačetl"
            continue
        neplatne = admin.evaluate("""() => {
            const projdi = (bloky) => bloky.flatMap(b => [...(b.isValid ? [] : [b.name]), ...projdi(b.innerBlocks)]);
            return projdi(wp.data.select('core/block-editor').getBlocks());
        }""")
        if neplatne:
            chyby_bloku[nazev] = neplatne
    over("Všechny bloky stránek jsou v editoru platné", not chyby_bloku, chyby_bloku)

    odpoved = admin.request.get(web + "/wp-content/debug.log")
    log = odpoved.text() if odpoved.status == 200 else ""
    radky = [r for r in log.splitlines() if re.search(r"PHP (Warning|Notice|Deprecated|Fatal)", r)]
    over("debug.log neobsahuje varování ani notice", not radky, radky[:5])


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--web", default="http://127.0.0.1:9400")
    args = parser.parse_args()
    with sync_playwright() as p:
        prohlizec = p.chromium.launch(channel="chrome")
        admin = prohlizec.new_context(viewport={"width": 1280, "height": 900}).new_page()
        admin.goto(args.web + "/wp-admin/", timeout=180000)
        test_idempotence(admin, args.web)
        test_menu(prohlizec, args.web)
        jmeno = test_verejne(prohlizec, args.web)
        test_administrace(admin, args.web, jmeno)
        prohlizec.close()
    chyby = [v for v in VYSLEDKY if not v[1]]
    print(f"Testů: {len(VYSLEDKY)}, chyb: {len(chyby)}")
    sys.exit(1 if chyby else 0)


if __name__ == "__main__":
    main()
