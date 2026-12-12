# Správa obsahu

Celý obsah webu se po instalaci upravuje běžně v administraci WordPressu (`/wp-admin/`). Plugin `medailon-setup` existující stránky nepřepisuje, takže úpravy v editoru zůstanou, i kdyby se instalace spustila znovu.

## Úprava stránky

1. **Stránky → Všechny stránky**, najeďte na stránku a klikněte na **Upravit**.
2. Text se píše přímo do bloků. Nový blok přidáte tlačítkem **+** (odstavec, nadpis, seznam, obrázek, tlačítka …).
3. Nadpisy: první úroveň (`h1`) je název stránky, v obsahu používejte **Nadpis H2** a pod ním **H3**.
4. Tabulka na stránce Sága Zaklínač a iframy (video, mapa) jsou v blocích **Vlastní HTML**. Upravujte je opatrně, kód musí zůstat platný.
5. **Aktualizovat** uloží změny.

Každá stránka by měla mít 2 a více odkazů na jiné stránky webu a na konci skupinu **Pokračujte dál**.

## Nová novinka (příspěvek)

1. **Příspěvky → Přidat nový**.
2. Vyplňte nadpis a text, první odstavec nastavte v pravém panelu (Pokročilé → Další třídy CSS) na `perex`.
3. Na konec přidejte odstavec s třídou `zdroj` a odkazem na oficiální zdroj.
4. V pravém panelu zvolte **kategorii** (Zaklínač, Cyberpunk, Studio), přidejte **štítky** a **náhledový obrázek**.
5. **Publikovat**. Článek se sám objeví na úvodní stránce v bloku Nejnovější novinky a na stránce Novinky.

## Výměna zástupných obrázků

V galerii a u novinek jsou zatím zástupné obrázky s nápisem „Sem patří: …“. Nahraďte je **vlastními snímky z fotorežimu her** nebo **oficiálními tiskovými materiály** z <https://press.cdprojektred.com/> (u nich uveďte zdroj). Nepoužívejte obrázky z Googlu ani z fanouškovských wiki.

Doporučení: formát WebP, delší strana nejvýše 1600 px, velikost do 300 kB (například <https://squoosh.app/>).

| Soubor | Kde je | Co sem patří |
|---|---|---|
| `zaklinac-3-velen-krajina.webp` | Galerie, novinka Songs of the Past | krajina Velenu při západu slunce |
| `zaklinac-3-novigrad.webp` | Galerie, novinka Remastered | pohled na Novigrad z přístavu |
| `zaklinac-3-toussaint.webp` | Galerie | vinice v Toussaintu |
| `zaklinac-3-souboj.webp` | Galerie | Geralt v souboji s netvorem |
| `zaklinac-4-ciri-kelpie.webp` | Galerie, novinka Zaklínač 4 míří na rok 2028 | Ciri s koněm Kelpie (press kit) |
| `zaklinac-4-kovir-hory.webp` | Galerie, novinka Tech demo | hory a lesy Koviru (press kit) |
| `zaklinac-4-valdrest.webp` | Galerie | přístavní město Valdrest (press kit) |
| `zaklinac-4-trailer.webp` | Galerie | záběr z traileru World on the Brink (press kit) |
| `cyberpunk-night-city.webp` | Galerie | noční panorama Night City |
| `cyberpunk-dogtown.webp` | Galerie | ulice čtvrti Dogtown |
| `cyberpunk-v-auto.webp` | Galerie | V u auta v Badlands |
| `cyberpunk-trh.webp` | Galerie | pouliční trh v dešti |

**Nejjednodušší výměna na hotovém webu:** Média → Knihovna, otevřete obrázek, klikněte na **Upravit obrázek** nebo obrázek smažte, nahrajte nový a v galerii ho vyměňte (klikněte na obrázek v galerii → **Nahradit**). U nového obrázku vyplňte **alternativní text** česky (co je na obrázku) a **popisek** s uvedením zdroje.

**Výměna ještě před instalací:** přepište soubor stejného jména ve složce `plugin/medailon-setup/content/gallery/`, upravte `alt`, `popisek` a `zdroj` v `content/sources.json` (u vlastního obrázku nastavte `"zastupny": false`), spusťte `python scripts/sestav_zipy.py` a nainstalujte nový zip pluginu.

## Menu

**Vzhled → Menu** (nebo Vzhled → Přizpůsobit → Menu). Položky přetažením přesunete, podpoložku vytvoříte posunutím doprava. U externího odkazu v **Nastavení zobrazení** zaškrtněte **Cíl odkazu** a **Vztah odkazu (XFN)**; šablona pak odkazu sama přidá `rel="noopener"` a šipku ↗.

## Formulář a anketa

- **Forminator → Formuláře → Medailon – kontaktní formulář**: pole, texty, děkovná zpráva.
- **Forminator → Odeslání (Submissions)**: přijaté zprávy. Po vyřízení je smažte (slíbili jsme to na stránce Zdroje a info).
- **Forminator → Ankety**: otázka, odpovědi, výsledky.

Formulář je na stránce Kontakt vložený blokem **Shortcode** `[forminator_form id="…"]`, anketa `[forminator_poll id="…"]`.

## Jméno autora

**Vzhled → Přizpůsobit → Školní projekt → Jméno a příjmení autora**. Změní se patička a značka `<meta name="author">`. Do souborů šablony, pluginu a dokumentace jméno doplní příkaz:

```bash
python scripts/doplnit_udaje.py --autor "Jana Nováková" --trida "3.B" --adresa "https://medailon.example.cz/"
```

Poté znovu sestavte zipy (`python scripts/sestav_zipy.py`).
