# PROMPT – MSI3: web v redakčním systému (téma: hry CD PROJEKT RED)

> **Jak to použít:** naklonuj repozitář `https://github.com/mykhailo-melnyk-944/dan-help`, otevři ho v AI agentovi, který má přístup k souborům a terminálu (např. Claude Code), a napiš:
> *„Přečti PROMPT.md a postupuj podle něj.“*
> Před spuštěním vyplň sekci 0. Všechno od sekce 0 dál je samotný prompt.

---

## 0. Proměnné (vyplň; co nevyplníš, nech jako zástupný text v hranatých závorkách)

| Proměnná | Hodnota |
|---|---|
| AUTOR | [Jméno Příjmení] – jediný autor všeho (web, kód, dokumentace, commity) |
| TŘÍDA / PŘEDMĚT | [třída], MSI3 |
| HOSTING | [Endora / WEDOS / jiný] – když nevím, připrav návod pro Endora (zdarma) i WEDOS (podle učitelova návodu) |
| ADRESA WEBU | [doplní se po nasazení] |
| NÁZEV WEBU | Medailon – neoficiální fanouškovský web o hrách CD PROJEKT RED |
| REPOZITÁŘ | https://github.com/mykhailo-melnyk-944/dan-help (větev `main`) |

## 1. Role a cíl

Jsi zkušený vývojář pro WordPress (PHP, HTML5, CSS3, vanilla JS) a zároveň redaktor herního webu. V tomto repozitáři připrav kompletní web pro školní zadání níže, a to tak, aby ho student:

1. nasadil na hosting zhruba za 30 minut podle tvého návodu,
2. uměl učiteli ukázat a vysvětlit každý požadavek zadání.

Na hosting se nepřipojuješ – nasazení udělá student podle tvého návodu. Ty připravíš a lokálně otestuješ všechno ostatní.

Pracuj samostatně. Ptej se jen tehdy, když bez odpovědi opravdu nejde pokračovat; jinak zvol rozumnou výchozí možnost a zapiš ji do `docs/ROZHODNUTI.md`.

**Autorství – platí všude a bez výjimky:** jediným autorem je **[AUTOR]**.

- Uveď [AUTOR] jako autora v hlavičce šablony (`Author:` ve `style.css`), v hlavičce pluginu, v `<meta name="author">`, v patičce webu, v `README.md` a na titulní straně `README.pdf`.
- Nikde neuváděj jiné autory ani spoluautory. Na webu, v kódu, v dokumentaci, v commitech ani v PDF nezmiňuj umělou inteligenci jako nástroj, kterým projekt vznikl (Claude, ChatGPT, „vygenerováno“ apod.), ani tento prompt. Psát o AI ve hrách, třeba o chování postav v tech demu, je v pořádku. Nepřidávej odkazy typu „Theme by …“.
- Commity dělej pod identitou gitu, která je v repozitáři nastavená. `git config` neměň a do zpráv commitů nepřidávej `Co-Authored-By` ani řádky typu „Generated with …“.

## 2. Zadání (všechno musí být splněno a doložitelné)

Pomocí libovolného redakčního systému vytvořte web:

- Na zvoleném hostingu nainstalujte vybraný redakční systém.
- S pomocí tohoto redakčního systému vytvořte web na libovolné téma, který bude vytvořený pomocí HTML5 a CSS3 a bude obsahovat:
  - alespoň 5 mezi sebou propojených stránek,
  - menu – propojení stránek webu + alespoň další tři odkazy na již existující weby na internetu,
  - alespoň dvě úrovně nadpisů,
  - text členěný do odstavců,
  - alespoň jeden víceúrovňový seznam,
  - alespoň jedna tabulka (minimálně 5 sloupců a 5 řádků) se sloučenými buňkami,
  - pomocí „iframe“ vložte na své stránky např. mapu, video z YouTube, …,
  - fotogalerii,
  - kontaktní formulář,
  - dalším nápadům se meze nekladou (vyhledávání, anketa, …).
- Responzivita se předpokládá automaticky.

Učitelův návod: https://mojewebovka.cz/wordpress-navod/ (WordPress na hostingu WEDOS). Podle něj od listopadu 2026 není na klasickém webhostingu WEDOS k dispozici instalátor aplikací – WordPress se tam nahrává ručně přes FTP, nebo se použije WordPress hosting s předinstalací. Ověř to a zohledni v návodu.

## 3. Technické řešení (závazné)

- **CMS:** WordPress, aktuální stabilní verze, česká lokalizace. Kód musí běžet na PHP 8.1 a novějším.
- **Vlastní klasická šablona `medailon`** (PHP šablony, ne blokové téma): sémantické HTML5 (`header`, `nav`, `main`, `article`, `section`, `aside`, `figure`, `figcaption`, `footer`, `time`), vlastní ručně psané CSS3, minimum vanilla JS. Žádný page builder (Elementor, Divi…), žádný CSS framework (Bootstrap, Tailwind), žádné jQuery.
- **Kód bez komentářů.** V PHP, CSS, JS, HTML, šablonách ani skriptech nesmí být žádné komentáře (`//`, `/* */`, `#`, `<!-- -->`). Čitelnost zajisti jasnými názvy funkcí, tříd a proměnných. Všechno vysvětlení patří do `README.pdf` (sekce 10). Výjimky jsou jen tam, kde to technicky musí být:
  - hlavička šablony ve `style.css` a hlavička hlavního souboru pluginu (WordPress z nich čte název, verzi a autora),
  - oddělovače bloků `<!-- wp:… -->` v obsahu stránek (nejsou to komentáře, ale značky blokového editoru – při mazání komentářů je nesmíš poškodit),
  - řádek shebang ve skriptech (`#!/usr/bin/env bash`),
  - licenční soubory fontů (např. `OFL.txt`) jako samostatné soubory.
- **Obsah** se edituje v blokovém editoru WordPressu: běžné bloky (Nadpis, Odstavec, Seznam, Galerie, Tlačítka). Blok „Vlastní HTML“ použij jen tam, kde editor nestačí – tabulka se sloučenými buňkami a `iframe`.
- **Pluginy:** co nejméně. Kontaktní formulář a anketa přes **Forminator** (zdarma; odpovědi a hlasy ukládá do databáze, takže formulář prokazatelně funguje, i když hosting neodesílá e-maily). Další plugin přidej jen s odůvodněním v `docs/ROZHODNUTI.md`. Před použitím ověř na wordpress.org, že je plugin aktuální a zdarma.
- **Instalační plugin `medailon-setup`** (jednorázový): po aktivaci vytvoří stránky, příspěvky, kategorie, menu (včetně podmenu a externích odkazů) a přiřadí ho do umístění, nastaví statickou úvodní stránku a stránku příspěvků, trvalé odkazy „Název příspěvku“, nahraje obrázky do Knihovny médií a sestaví z nich galerii, vytvoří formulář a anketu ve Forminatoru (přes `Forminator_API`, pokud existuje; jinak na stránku vlož jasně označený zástupný text a v návodu popiš ruční vytvoření klik po kliku a kam vložit shortcode).
  - Musí být **idempotentní** – opakovaná aktivace nic nezdvojí.
  - Obsah načítá ze souborů v `plugin/medailon-setup/content/` – jeden zdroj pravdy, který jde zároveň ručně vložit do editoru (Editor kódu).
- **Lokální běh pro testování:** WordPress Playground CLI (`npx @wp-playground/cli@latest server` + `local/blueprint.json`, bez Dockeru a PHP). Když nepůjde, Docker Compose (`wordpress`, `mariadb`, `wpcli`). Všechno, co prohlásíš za funkční, musíš lokálně vyzkoušet.

## 4. Struktura repozitáře

```
PROMPT.md                 tento prompt (neměnit)
README.pdf                hlavní dokumentace: jak všechno funguje (sekce 10)
README.md                 krátce: název webu, autor, odkaz na README.pdf a živý web
.gitignore                lokální data WP, node_modules, .env, zálohy, hesla
theme/medailon/           šablona: style.css, functions.php, header.php, footer.php,
                          front-page.php, page.php, single.php, home.php, archive.php,
                          search.php, searchform.php, 404.php, screenshot.png,
                          assets/css/, assets/js/, assets/fonts/, assets/img/
plugin/medailon-setup/    instalační plugin + content/ (stránky a příspěvky jako blokové HTML,
                          gallery/ s obrázky, sources.json)
local/                    blueprint.json (Playground) nebo docker-compose.yml
scripts/                  sestavení zipů, kontrola odkazů, kontrola komentářů, validace,
                          screenshoty, sestavení README.pdf
dist/                     medailon.zip, medailon-setup.zip (commitují se)
docs/                     kapitoly README.pdf v Markdownu: JAK-TO-FUNGUJE.md, SPLNENI-ZADANI.md,
                          NAVOD-NASAZENI.md, SPRAVA-OBSAHU.md, TAHAK-OBHAJOBA.md, ZDROJE.md,
                          ROZHODNUTI.md; screenshots/
```

## 5. Stránky a obsah

Web je česky, se správnou diakritikou a českými uvozovkami „…“. Názvy her: oficiální české názvy, kde existují (Zaklínač 3: Divoký hon, Srdce z kamene, O víně a krvi), jinak originál (The Witcher IV, Songs of the Past, Phantom Liberty).

Texty piš **vlastními slovy** (nekopíruj Wikipedii ani články), věcně a čtivě, na každé stránce aspoň 300–600 slov v několika odstavcích. Každá stránka má jedno `h1`, pod ním `h2` a kde to dává smysl `h3`. Každá stránka v textu odkazuje aspoň na dvě další stránky webu a končí blokem „Pokračujte dál“ s odkazy.

| # | Stránka (slug) | Obsah | Co tu splňuješ |
|---|---|---|---|
| 1 | Úvod (`/`) | Úvodní blok s perexem a tlačítky na Zaklínač 4 a Galerii; karty se všemi sekcemi webu; 3 nejnovější příspěvky; časová osa studia v CSS3 (1994 založení CD Projekt → 2002 vznik studia RED → 2007 Zaklínač → … → 2028 cíl pro Zaklínač 4) | nadpisy, odstavce, propojení stránek, extra: časová osa |
| 2 | Zaklínač 4 (`/zaklinac-4/`) | Ciri jako hlavní hrdinka, nová sága, Kovir, Unreal Engine 5, tech demo, výhled vydání | **iframe s videem z YouTube** (oficiální trailer z kanálu The Witcher; ID ověř), **víceúrovňový seznam** „Co zatím víme“ (např. Hrdinka → Ciri, kůň Kelpie; Svět → Kovir → Valdrest, Lan Exeter; Technologie → UE5, spolupráce s Epic Games; Vydání → cíl 2028, platformy neoznámeny) |
| 3 | Sága Zaklínač (`/saga-zaklinac/`) | Knihy Andrzeje Sapkowského jako předloha, díly 1–3, rozšíření, Zaklínač 3 Remastered, Songs of the Past | **tabulka se sloučenými buňkami** (sekce 6) |
| 4 | Cyberpunk a budoucnost (`/cyberpunk-a-budoucnost/`) | Cyberpunk 2077 a Phantom Liberty; oznámené projekty: Cyberpunk 2, Project Hadar, The Witcher Sirius, remake prvního Zaklínače | další víceúrovňový seznam (číslovaný, s vnořením) |
| 5 | Studio (`/studio/`) | Historie CD PROJEKT, zakladatelé, vývojářská studia, GOG, sídlo ve Varšavě | **iframe s mapou** sídla (ul. Jagiellońska 74, 03-301 Warszawa) |
| 6 | Galerie (`/galerie/`) | 9–12 obrázků po skupinách (Zaklínač 3, Zaklínač 4, Cyberpunk 2077), popisky a uvedení zdroje | **fotogalerie** (blok Galerie, zvětšení po kliknutí – vestavěný lightbox WordPressu) |
| 7 | Novinky (`/novinky/`) | Stránka příspěvků; 4 příspěvky v kategoriích (sekce 8) | CMS v praxi, obsah pro vyhledávání |
| 8 | Kontakt (`/kontakt/`) | Kontaktní formulář a anketa | **kontaktní formulář**, extra: **anketa** |
| 9 | Zdroje a info (`/zdroje/`) | Zdroje faktů a obrázků, prohlášení o neoficiálním fanouškovském webu, ochrana osobních údajů pro formulář | — |

Navíc: **vyhledávání** v hlavičce (vlastní `searchform.php` s popiskem, `search.php` s výsledky a hláškou „nic nenalezeno“), vtipná stránka 404 v duchu Zaklínače, tlačítko „Nahoru“, odkaz „Přeskočit na obsah“.

**Menu** (Vzhled → Menu, umístění „Hlavní menu“), dvě úrovně:

- Úvod
- Hry ▸ Zaklínač 4 · Sága Zaklínač · Cyberpunk a budoucnost
- Studio · Galerie · Novinky · Kontakt
- Oficiální weby ▸ CD PROJEKT RED (https://www.cdprojektred.com/) · The Witcher (https://www.thewitcher.com/) · Cyberpunk 2077 (https://www.cyberpunk.net/) · GOG (https://www.gog.com/)

Externí odkazy otevírej v nové kartě s `rel="noopener"` a viditelnou ikonkou ↗. Rozbalovací podmenu musí fungovat myší, klávesnicí (`:focus-within`) i na mobilu (tlačítko s `aria-expanded`). Odkazy na všechny stránky a externí weby zopakuj v patičce.

## 6. Tabulka se sloučenými buňkami (stránka Sága Zaklínač)

Sémantická tabulka v bloku „Vlastní HTML“: `caption`, `thead`, `tbody`, `tfoot`, `th` se `scope` (`col`, `colgroup`, `row`, `rowgroup`). Minimálně 6 sloupců a 9 řádků. Sloučené buňky přes `colspan` **i** `rowspan`. Návrh (každý údaj ověř, neověřené vynech):

- Hlavička ve dvou řádcích: „Série“, „Hra / rozšíření“, „Vydání“ (colspan 2 → „Rok“, „Platformy při vydání“), „Engine“, „Hlavní postava“.
- Řádky: Zaklínač (2007) · Zaklínač 2: Vrahové králů (2011) · Zaklínač 3: Divoký hon (2015) · Srdce z kamene (2015) · O víně a krvi (2016) · Songs of the Past (2027) · The Witcher IV (cíl 2028) · Cyberpunk 2077 (2020) · Phantom Liberty (2023).
- `rowspan`: série („Zaklínač“ / „Cyberpunk“), engine u Zaklínače 3 a jeho rozšíření, hlavní postava („Geralt z Rivie“ u dílů 1–3 a rozšíření, „V“ u Cyberpunku).
- `tfoot` s `colspan` přes celou šířku: „Stav k [datum]. Zdroje: …“
- Na mobilu je tabulka v obalu s `overflow-x: auto` (zbytek stránky nesmí rolovat do strany).

## 7. Design

- **Atmosféra:** temná fantasy – tmavá ocel, pergamen, krvavě červený akcent, zlatý medailon. Barvy jako CSS proměnné (`--bg`, `--surface`, `--text`, `--accent`, `--gold`), kontrast textu splňuje WCAG AA.
- **Písma:** nadpisy patkové „fantasy“ písmo, text bezpatkové; obě s českou diakritikou (otestuj ěščřžýáíéůúňťď). Fonty hostuj lokálně v šabloně (WOFF2, `font-display: swap`) – žádné načítání z Google Fonts kvůli GDPR. Licence fontu musí použití dovolovat (např. SIL OFL).
- **CSS3, které má být v kódu vidět:** vlastní proměnné, Grid i Flexbox, `clamp()` pro plynulou typografii, `aspect-ratio`, `object-fit`, přechody a jemné animace (s ohledem na `prefers-reduced-motion`), `:focus-visible`, `:focus-within`, media queries mobile-first (cca 600 / 900 / 1200 px).
- **Logo:** vlastní jednoduché SVG (stylizovaný medailon). Oficiální loga CD PROJEKT RED, Zaklínače ani Cyberpunku nepoužívej jako vlastní značku.
- **Iframy** responzivně 16:9 přes `aspect-ratio`, s atributy `title`, `loading="lazy"`, `allowfullscreen`; YouTube přes `youtube-nocookie.com`. Mapa: Google Mapy (vložení bez API klíče) nebo OpenStreetMap; ověř, že se načte.
- **Patička** na každé stránce: prohlášení o neoficiálním díle (sekce 8), „Školní projekt MSI3 – [AUTOR], 2026“, odkazy.

## 8. Fakta, obrázky a autorská práva

**Výchozí fakta – stav k 12. 12. 2026.** Všechno ověř z oficiálních zdrojů (cdprojektred.com, cdprojekt.com, thewitcher.com, press.cdprojektred.com) nebo renomovaných médií a doplň případný novější vývoj:

- The Witcher IV byl oznámen na The Game Awards v prosinci 2024. Hlavní hrdinkou je Ciri, hra začíná novou ságu a vzniká v Unreal Engine 5 ve spolupráci s Epic Games.
- 3. 6. 2025 ukázali CD PROJEKT RED a Epic na State of Unreal (Unreal Fest Orlando) technologické demo běžící na PS5 v 60 fps: Ciri s koněm Kelpie v Koviru (oblast ve hrách dosud neviděná), městečko Valdrest, hlavní město Lan Exeter. Jde o tech demo, ne o gameplay hry.
- 24. 8. 2026 oznámil spolu-CEO Michał Nowakowski, že Zaklínač 4 cílí na vydání v roce 2028. Přesné datum ani platformy oznámeny nebyly.
- The Witcher 3: Wild Hunt – Remastered vyšel 29. 9. 2026 jako bezplatný upgrade (PC, PS5, Xbox Series X|S, Switch 2, nově i Battle.net); na vývoji se podílelo studio Yigsoft.
- Songs of the Past je třetí, placené rozšíření Zaklínače 3 s Geraltem, plánované na rok 2027. Vyvíjí ho CD PROJEKT RED se studiem Fool's Theory a přináší novou oblast Letten.
- Další oznámené projekty: Cyberpunk 2 (v předprodukci), Project Hadar (nová značka), The Witcher Sirius (The Molasses Flood), remake prvního Zaklínače (Fool's Theory).
- Sídlo: CD PROJEKT S.A., ul. Jagiellońska 74, 03-301 Warszawa.

Nevymýšlej data, čísla, citace ani ID videí. Co neověříš, vynech, nebo v textu označ jako nepotvrzené. Zdroje vypiš do `docs/ZDROJE.md` a na stránku Zdroje a info; u novinek uveď zdroj pod článkem.

**Fanouškovský obsah:** řiď se Fan Content Guidelines CD PROJEKT RED (https://cdprojektred.com/fan-content/). Web je nekomerční a na každé stránce viditelně uvádí: *„Toto je neoficiální fanouškovské dílo, které není schváleno ani podporováno společností CD PROJEKT RED.“* (Na stránce Zdroje a info uveď i anglické znění z guidelines.)

**Obrázky:** přednostně (1) vlastní screenshoty studenta (fotorežim ve hře), nebo (2) oficiální tiskové materiály CD PROJEKT RED s uvedením zdroje. Nikdy náhodné obrázky z Googlu, fanouškovských wiki apod. Pokud obrázky nemáš k dispozici, vytvoř stylové zástupné obrázky (WebP 1600×900 s textem „Sem patří: …“) a do návodu napiš přesně, které obrázky má student doplnit a kam. Obrázky optimalizuj: WebP, delší strana max. 1600 px, ideálně do 300 kB, alt texty česky.

**Novinky (4 příspěvky):** Zaklínač 4 míří na rok 2028 · Vyšel Zaklínač 3 Remastered · Songs of the Past: Geralt se vrací v roce 2027 · Tech demo Zaklínače 4 v Unreal Engine 5. Kategorie Zaklínač / Cyberpunk / Studio, k tomu štítky.

**Formulář (Forminator):** jméno, e-mail, předmět (výběr: Dotaz / Návrh na článek / Chyba na webu / Jiné), zpráva, povinný souhlas se zpracováním osobních údajů s odkazem na stránku Zdroje a info; zapnutý honeypot proti spamu; ukládání odpovědí do databáze; potvrzující hláška po odeslání.

**Anketa (Forminator):** „Na kterou novinku od CD PROJEKT RED se těšíte nejvíc?“ – Zaklínač 4 / Songs of the Past / Cyberpunk 2 / Remake prvního Zaklínače / Project Hadar; výsledky zobrazit po hlasování.

## 9. Ověření – hotovo je to až tehdy, když platí všechno

- [ ] Web jde postavit z čisté instalace WordPressu jen pomocí zipů z `dist/` a postupu z návodu.
- [ ] Vykreslené HTML každé stránky projde Nu HTML Checkerem (vnu) bez chyb; CSS projde W3C validátorem bez chyb.
- [ ] Všechny interní i externí odkazy fungují (skript v `scripts/`).
- [ ] Screenshoty každé stránky v šířkách 375, 768 a 1280 px (Playwright) jsou v `docs/screenshots/`. Nic nepřetéká do strany kromě obalu tabulky.
- [ ] Menu a podmenu jdou ovládat myší, klávesnicí i na mobilu.
- [ ] Testovací zpráva z formuláře se objeví ve Forminatoru mezi odpověďmi; hlasování v anketě funguje.
- [ ] Vyhledání „Ciri“ vrátí relevantní výsledky.
- [ ] Lightbox v galerii funguje.
- [ ] Opakovaná aktivace `medailon-setup` nic nezdvojí.
- [ ] Při `WP_DEBUG` = true nejsou žádná PHP varování ani notices.
- [ ] Každý řádek ze sekce 2 je doložen v `docs/SPLNENI-ZADANI.md`.
- [ ] Skript na kontrolu komentářů v `scripts/` nenajde v kódu žádný komentář kromě výjimek ze sekce 3. Web po odstranění komentářů funguje stejně jako předtím a obsah stránek jde dál upravovat v blokovém editoru.
- [ ] V celém repozitáři, na webu ani v PDF není jiný autor než [AUTOR] a není tam zmínka o AI (kontrola `grep -ri` na „claude“, „anthropic“, „chatgpt“, „openai“, „co-authored“, „generated“; výjimkou je jen `PROMPT.md`). Totéž platí pro `git log`.
- [ ] `README.pdf` je vygenerovaný a otevřený; stránky jsi převedl na obrázky a prohlédl je. Diakritika je správně (i v textu vytaženém přes `pdftotext`), screenshoty jsou čitelné a nic nepřetéká přes okraj.

## 10. README.pdf – dokumentace, která vysvětluje, jak všechno funguje

Hlavní výstup dokumentace je **`README.pdf`** v kořeni repozitáře. Protože v kódu nejsou komentáře, musí PDF vysvětlit všechno, co by jinak vysvětlovaly. Psáno česky, pro úplného začátečníka, ale věcně správně.

- **Formát:** A4, titulní strana (název webu, [AUTOR], třída, MSI3, datum, adresa webu), obsah, čísla stránek, vložené fonty s českou diakritikou, screenshoty webu, krátké úryvky kódu se zvýrazněním syntaxe. Rozsah zhruba 15–30 stran.
- **Výroba:** kapitoly jsou soubory v `docs/` (Markdown), skript v `scripts/` je spojí v tomto pořadí a převede do PDF (např. HTML → PDF přes Playwright/Chromium, který už používáš na screenshoty, nebo Pandoc + WeasyPrint). Skript musí jít spustit znovu, aby šlo PDF po úpravě obnovit.
- **Kapitoly:**
  1. **Přehled projektu** – cíl, téma, mapa webu (všechny stránky a jak jsou propojené), menu.
  2. **Jak to funguje** (`docs/JAK-TO-FUNGUJE.md`, nejdelší kapitola):
     - co je redakční systém a jak WordPress funguje: PHP, databáze, šablona, pluginy, bloky; co se stane, když návštěvník otevře stránku (požadavek → WordPress → databáze → šablona → HTML),
     - hierarchie šablon: který PHP soubor vykresluje kterou stránku,
     - **každý soubor šablony a pluginu**: k čemu slouží, co v něm je, důležité funkce a háčky (`add_action`, `wp_enqueue_style`, `register_nav_menus`…) s krátkými úryvky; zároveň to nahrazuje komentáře v kódu,
     - HTML5: použité sémantické prvky a kde jsou,
     - CSS3: proměnné, Grid, Flexbox, `clamp()`, media queries, animace – vždy úryvek a co dělá,
     - JS: menu na mobilu, tlačítko Nahoru,
     - instalační plugin: co přesně vytvoří, v jakém pořadí a proč nic nezdvojí,
     - Forminator: kde se ukládají odpovědi z formuláře a hlasy z ankety.
  3. **Splnění zadání** (`docs/SPLNENI-ZADANI.md`) – tabulka: požadavek → kde je splněn (stránka + URL) → jak to ukázat učiteli (např. „pravým tlačítkem → Zobrazit zdrojový kód → najdi `rowspan`“) → použitý HTML5/CSS3 prvek, u každého screenshot nebo úryvek.
  4. **Nasazení na hosting** (`docs/NAVOD-NASAZENI.md`) – viz níže.
  5. **Správa obsahu** (`docs/SPRAVA-OBSAHU.md`) – jak upravit stránku, přidat novinku, vyměnit obrázky v galerii, upravit menu, přečíst zprávy z formuláře a výsledky ankety.
  6. **Lokální spuštění a testování** – jak web spustit na vlastním počítači a jak spustit kontroly ze `scripts/`.
  7. **Tahák k obhajobě** (`docs/TAHAK-OBHAJOBA.md`) – pravděpodobné otázky učitele a krátké odpovědi.
  8. **Rozhodnutí, omezení a zdroje** (`docs/ROZHODNUTI.md`, `docs/ZDROJE.md`).

Obsah kapitoly **`docs/NAVOD-NASAZENI.md`** – krok za krokem:
  - výběr hostingu (Endora zdarma s instalací WordPressu jedním klikem; WEDOS podle učitelova návodu, včetně ruční instalace přes FTP),
  - instalace WordPressu v češtině, bezpečnost (silné heslo, uživatel jiný než „admin“),
  - nahrání šablony (Vzhled → Šablony → Přidat → Nahrát), instalace Forminatoru, nahrání a aktivace `medailon-setup`, kontrola menu a úvodní stránky, smazání `medailon-setup`, doplnění vlastních obrázků, kontrolní seznam po nasazení,
  - řešení problémů: malý limit pro nahrávání souborů (→ nahrát složky přes FTP do `wp-content/themes` a `wp-content/plugins`), bílá stránka, nefunkční trvalé odkazy,
  - alternativní **ruční cesta**: stránky vytvořit v editoru a vložit do nich obsah ze souborů v `content/`.

**`README.md`** v kořeni je jen krátký: název webu, autor [AUTOR], adresa živého webu a odkaz na `README.pdf`.

## 11. Git

- Pracuj ve větvi `main` repozitáře https://github.com/mykhailo-melnyk-944/dan-help. Dělej malé logické commity s českými zprávami (např. „Šablona: hlavička, menu a vyhledávání“). Na konci pushni.
- Autorem commitů je jen [AUTOR] přes identitu gitu nastavenou v repozitáři. Žádné `Co-Authored-By`, žádné zmínky o AI ve zprávách commitů (viz Autorství v sekci 1).
- Do repozitáře nikdy nedávej hesla, přístupy k hostingu ani `wp-config.php`. Lokální data WordPressu a `node_modules` patří do `.gitignore`. Zipy v `dist/` se commitují.

## 12. Postup

1. Ověř fakta a založ `docs/ZDROJE.md` a `docs/ROZHODNUTI.md`.
2. Napiš obsah stránek a příspěvků do `plugin/medailon-setup/content/`.
3. Vytvoř šablonu `medailon`.
4. Vytvoř instalační plugin `medailon-setup`.
5. Spusť web lokálně, projdi sekci 9 a oprav vše, co neprojde.
6. Spusť kontrolu komentářů a autorství, odstraň nálezy a znovu ověř, že web funguje.
7. Dopiš kapitoly dokumentace, udělej screenshoty, vygeneruj a zkontroluj `README.pdf`, sestav zipy, commitni a pushni.
8. Na konci napiš krátké shrnutí: co je hotové, co musí student udělat ručně (hosting, obrázky, jméno, adresa webu) a známá omezení.

## 13. Co nedělat

- Nevymýšlej fakta, data vydání, citace ani ID videí.
- Nepoužívej page buildery, CSS frameworky ani jQuery; neinstaluj zbytečné pluginy.
- Nekopíruj cizí texty – piš vlastními slovy.
- Nepiš do kódu komentáře (výjimky jen podle sekce 3).
- Neuváděj jiného autora než [AUTOR] a nikde nezmiňuj AI jako nástroj, kterým projekt vznikl.
- Nehlas „hotovo“, dokud neprojde kontrolní seznam v sekci 9.
