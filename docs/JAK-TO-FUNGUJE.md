# Jak to funguje

Kód šablony ani pluginu neobsahuje komentáře. Všechna vysvětlení jsou v této kapitole: soubor po souboru, funkce po funkci.

## Jak WordPress vybírá šablonu stránky

WordPress pro každou adresu zjistí, co se má zobrazit (stránka, příspěvek, výpis, hledání, chyba 404), a podle **hierarchie šablon** vybere soubor v aktivní šabloně:

| Adresa | Co to je | Soubor šablony |
|---|---|---|
| `/` | statická úvodní stránka | `front-page.php` |
| `/zaklinac-4/`, `/studio/` … | stránka | `page.php` |
| `/novinky/` | stránka příspěvků (blog) | `home.php` |
| `/zaklinac-4-miri-na-rok-2028/` | jeden příspěvek | `single.php` |
| `/category/zaklinac/`, `/tag/ciri/` | výpis kategorie nebo štítku | `archive.php` |
| `/?s=Ciri` | výsledky hledání | `search.php` |
| neexistující adresa | chyba 404 | `404.php` |
| cokoli jiného | záložní výpis | `index.php` |

Každý z těchto souborů začíná `get_header()` (vloží `header.php`) a končí `get_footer()` (vloží `footer.php`). Mezi tím je obsah dané stránky.

## Šablona `theme/medailon/`

### `style.css`

Obsahuje jen hlavičku šablony: název, autora, popis, verzi, minimální verzi WordPressu a PHP a licenci. WordPress z ní čte údaje, které vidíte ve Vzhled → Šablony. Vlastní styly jsou v `assets/css/medailon.css`, aby byla hlavička oddělená od kódu.

### `functions.php`

Soubor, který WordPress načte při každém požadavku, když je šablona aktivní. Funkce v něm se „zavěšují“ na **háčky** (hooks): `add_action( 'název_háčku', 'funkce' )` znamená „až WordPress dojde do tohoto místa, zavolej moji funkci“, `add_filter` znamená „až WordPress bude mít tuto hodnotu, dej mi ji upravit“.

| Funkce | Háček | Co dělá |
|---|---|---|
| konstanta `MEDAILON_AUTOR` | – | výchozí jméno autora `[Jméno Příjmení]` |
| `medailon_nastaveni()` | `after_setup_theme` | zapne podporu titulku stránky (`title-tag`), náhledových obrázků, responzivních vložených médií a HTML5 značek; přidá velikost obrázku `medailon-karta` (800 × 450, oříznutí); zaregistruje umístění menu `hlavni` s názvem „Hlavní menu“ |
| `medailon_verze()` | – | vrátí verzi šablony ze `style.css`; přidává se k adresám CSS a JS, aby prohlížeč po změně verze stáhl nové soubory |
| `medailon_styly_a_skripty()` | `wp_enqueue_scripts` | připojí `medailon.css` a `medailon.js`; skript se načítá s atributem `defer`, takže nezdržuje vykreslení stránky |
| `medailon_predneseni_pisem()` | `wp_head` (priorita 2) | vloží `<link rel="preload">` pro dvě nejdůležitější písma, aby se stáhla co nejdřív |
| `medailon_autor()` | – | vrátí jméno autora z Přizpůsobení, a když je prázdné, výchozí zástupný text |
| `medailon_meta_autor()` | `wp_head` (priorita 1) | vypíše `<meta name="author" content="…">` |
| `medailon_prizpusobeni()` | `customize_register` | přidá do Vzhled → Přizpůsobit sekci „Školní projekt“ s textovým polem pro jméno autora |
| `medailon_je_hlavni_menu()` | – | pozná, jestli se právě vykresluje menu v hlavičce (`menu_id` = `menu-hlavni`) |
| `medailon_je_externi()` | – | pozná položku menu, která se otevírá v novém okně (`target="_blank"`) |
| `medailon_atributy_odkazu()` | filtr `nav_menu_link_attributes` | externím odkazům doplní `rel="noopener"` (nový panel pak nemůže ovládat původní stránku) |
| `medailon_titulek_polozky()` | filtr `nav_menu_item_title` | za název externí položky přidá viditelnou šipku ↗ a pro čtečky obrazovky text „(otevře se v novém okně)“ |
| `medailon_prepinac_podmenu()` | filtr `walker_nav_menu_start_el` | v hlavním menu přidá za každou položku s podmenu tlačítko `<button class="podmenu-prepinac" aria-expanded="false">` |
| `medailon_id_polozky()` | filtr `nav_menu_item_id` | v patičce vrací prázdné ID, takže stejné menu může být na stránce dvakrát bez duplicitních `id` |
| `medailon_konec_vytahu()`, `medailon_delka_vytahu()` | filtry `excerpt_more`, `excerpt_length` | úryvek článku končí „…“ a má 28 slov |
| `medailon_predpona_archivu()` | filtr `get_the_archive_title_prefix` | nadpis archivu je jen „Zaklínač“ místo „Rubrika: Zaklínač“ |
| `medailon_bloky_stranky()` | – | rozdělí obsah úvodní stránky na dvě části: bloky před prvním nadpisem (perex a tlačítka, patří do hero sekce) a zbytek; každý blok vykreslí funkcí `render_block()` |
| `medailon_logo()` | – | vrátí kód SVG loga (medailon: dva kruhy, trojúhelník, očko na řetízek) |
| `medailon_karty_dotazu()` | – | projde výsledky aktuálního dotazu (`have_posts()` / `the_post()`), pro každý vloží `template-parts/karta-prispevku.php` a pod ně stránkování; vrátí `false`, když nic nenašla |

### `header.php`

- `<!DOCTYPE html>` a `<html lang="cs-CZ" class="no-js">` (jazyk doplní `language_attributes()`).
- Krátký inline skript přepíše třídu `no-js` na `js`. CSS díky tomu ví, jestli běží JavaScript: bez něj je menu rozbalené a podmenu vidět, s ním se schová za tlačítko.
- `wp_head()` je místo, kam WordPress a pluginy vkládají styly, skripty, titulek a meta značky. Bez něj by nefungovaly pluginy.
- `body_class()` přidá k `<body>` třídy podle typu stránky (`home`, `page-id-5`, `search` …).
- Odkaz **Přeskočit na obsah** vede na `#obsah`. Je schovaný nad horním okrajem a objeví se po stisku Tab.
- Hlavička: logo s odkazem na úvod, tlačítko **Menu** (`aria-expanded`, `aria-controls="hlavni-panel"`), panel s navigací `<nav aria-label="Hlavní menu">` a vyhledávacím formulářem.
- `wp_nav_menu()` vypíše menu přiřazené k umístění `hlavni`, nejvýše do hloubky 2.
- Na konci se otevírá `<main id="obsah" tabindex="-1">`, který uzavírá `footer.php`.

### `footer.php`

Uzavře `<main>`, vypíše patičku s logem, prohlášením o neoficiálním díle, celým menu (včetně externích odkazů) a řádkem „Školní projekt MSI3 – jméno, 2026“ s odkazy na Zdroje a Ochranu osobních údajů. Tlačítko **Nahoru** je odkaz `href="#"`, takže funguje i bez JavaScriptu. `wp_footer()` je místo pro skripty WordPressu a pluginů (například lightbox nebo Forminator).

### `front-page.php`

Úvodní stránka. Nadpis `h1` je název webu, nad ním medailon a štítek „Neoficiální fanouškovský web“. Obsah stránky Úvod se pomocí `medailon_bloky_stranky()` rozdělí: perex a tlačítka jdou do hero sekce, zbytek (karty sekcí, nejnovější novinky, časová osa, text a blok Pokračujte dál) pod ni.

Nejnovější novinky vykresluje blok **Nejnovější příspěvky** (`core/latest-posts`), takže se nový článek na úvodu objeví sám.

### `page.php`, `single.php`

Smyčka `while ( have_posts() ) : the_post();` načte aktuální stránku nebo příspěvek. `the_title()` vypíše nadpis `h1`, `the_content()` obsah z editoru. `single.php` navíc ukazuje datum (`<time datetime="…">`), kategorie, náhledový obrázek, štítky a navigaci na předchozí a další článek (`the_post_navigation()`).

### `home.php`, `archive.php`, `search.php`, `index.php`

Výpisy příspěvků. `home.php` vezme nadpis a úvodní text ze stránky Novinky (nastavené jako stránka příspěvků) a pod ně vypíše karty článků. `archive.php` ukazuje název a popis kategorie nebo štítku. `search.php` ukazuje hledaný výraz, počet výsledků a při nulovém výsledku hlášku „nic jsme nenašli“ s novým vyhledávacím polem.

### `searchform.php`

Vlastní vyhledávací formulář. `wp_unique_id()` vytvoří unikátní `id`, takže když je formulář na stránce dvakrát (v hlavičce a na stránce 404), `label for` stále sedí. Pole má viditelný popisek „Hledat na webu“ (na širokých obrazovkách je skrytý jen vizuálně, čtečky ho dál čtou).

### `404.php`

Vtipná chybová stránka ve stylu Zaklínače („Tahle stezka nikam nevede“), velké obrysové číslo 404, odkazy na úvod a novinky a vyhledávání. WordPress posílá správný HTTP stav 404.

### `template-parts/karta-prispevku.php`

Jedna karta ve výpisu: náhledový obrázek (oříznutý na 16 : 9 přes `aspect-ratio` a `object-fit: cover`), datum, nadpis `h2` s odkazem, úryvek a odkaz „Číst dál“ s doplněním názvu pro čtečky obrazovky.

### `assets/css/medailon.css`

Ručně psaný CSS3, mobile-first: základní styly platí pro telefon a media queries `min-width: 600px`, `900px` a `1200px` je postupně rozšiřují.

- **Písma:** `@font-face` pro Cinzel (variabilní, tloušťky 400–900) a čtyři řezy Alegreya Sans, všechna s `font-display: swap` (text se ukáže hned systémovým písmem a po stažení se přepne).
- **Proměnné:** `:root` definuje barvy `--bg`, `--surface`, `--text`, `--accent` (krvavě červená), `--gold` (zlatá medailonu), velikosti a přechody. Kontrast textu a pozadí splňuje WCAG AA (pergamenový text na tmavé oceli má poměr přes 13 : 1, zlaté odkazy přes 8 : 1, bílý text na červeném tlačítku přes 6 : 1).
- **`clamp()`:** plynulá velikost písma a mezer podle šířky okna bez skoků.
- **Flexbox:** hlavička, menu, tlačítka, řádek vyhledávání.
- **Grid:** karty sekcí, výpis novinek, patička, navigace mezi články.
- **`aspect-ratio` a `object-fit`:** iframy 16 : 9, náhledy článků a obrázky v galerii.
- **Animace a přechody:** medailon v hero sekci se vznáší (`@keyframes vznaseni`), logo se při najetí rozechvěje jako zaklínačský medailon (`chveni`), nadpis a položky časové osy se vynoří (`vynoreni`), karty se při najetí zvednou. Blok `@media (prefers-reduced-motion: reduce)` všechny animace a přechody vypne pro lidi, kterým pohyb vadí.
- **`:focus-visible`:** zlatý obrys u prvku, na kterém je fokus z klávesnice.
- **`:focus-within`:** podmenu se na počítači otevře nejen najetím myši, ale i tehdy, když je fokus kdekoli uvnitř položky; karta sekce se zvýrazní, když je fokus na jejím odkazu.
- **Časová osa:** číslovaný seznam `ol.casova-osa` se svislou čarou z `::before` a zlatými body u každé položky.
- **Tabulka:** obal `.tabulka-obal` má `overflow-x: auto`, na mobilu se tabulka posouvá do strany a stránka sama nepřetéká.
- **Forminator a lightbox:** třídy pluginu (`.forminator-ui`, `.wp-lightbox-overlay`) dostávají barvy webu.

### `assets/js/medailon.js`

Malý skript bez knihoven, zabalený do funkce, aby nevytvářel globální proměnné.

- Tlačítko **Menu** přepíná `aria-expanded` a třídu `je-otevreny` na panelu s navigací.
- Tlačítka podmenu přepínají `aria-expanded` a třídu `je-otevrene` na položce; při otevření jednoho podmenu se ostatní zavřou.
- Klávesa **Esc** zavře otevřené podmenu a vrátí fokus na jeho tlačítko, případně zavře mobilní menu.
- Klik mimo navigaci zavře podmenu.
- Tlačítko **Nahoru** se ukáže po odrolování o 600 px, plynule vyroluje nahoru (pokud uživatel nechce omezit pohyb) a přesune fokus na začátek obsahu.

### `assets/fonts/`, `assets/img/`, `screenshot.png`

Písma ve formátu WOFF2 s licencemi `OFL-*.txt`. `screenshot.png` je náhled šablony v administraci (1200 × 900).

## Instalační plugin `plugin/medailon-setup/`

### `medailon-setup.php`

Hlavička pluginu (název, popis, verze, autor). Soubor načte třídu `Medailon_Instalator` a zaregistruje:

- `register_activation_hook` → `pri_aktivaci()`: při aktivaci vynuluje stav a spustí instalaci;
- `admin_init` → `pokracuj_v_administraci()`: pokud instalace není hotová, pokračuje při každém načtení administrace;
- `admin_notices` → `oznameni()`: zobrazí v administraci přehled kroků a tlačítko;
- `admin_post_medailon_setup` → `akce_z_administrace()`: tlačítko „Pokračovat v instalaci“ / „Spustit instalaci znovu“ (chráněné oprávněním `manage_options` a jednorázovým tokenem nonce).

### `includes/class-instalator.php`

Instalace je rozdělená do kroků. Stav se ukládá do volby `medailon_setup_stav` (seznam hotových a čekajících kroků).

`spust()` si nejdřív spočítá časový limit: z `max_execution_time` hostingu odečte 3 sekundy (na Endoře tedy 7 s), nejvýše 20 s. Pak postupně volá kroky. Když čas dochází, skončí a uloží stav; při dalším načtení administrace pokračuje tam, kde přestala. Během importu vypne filtry kses (`kses_remove_filters()`), jinak by WordPress z obsahu vymazal iframy, pokud instalaci nespouští administrátor.

| Krok | Co dělá | Proč se nic nezdvojí |
|---|---|---|
| `nastaveni` | trvalé odkazy `/%postname%/`, český formát data, týden od pondělí, vypnuté komentáře, 9 příspěvků na stránku | jen přepisuje volby |
| `kategorie` | Zaklínač, Cyberpunk, Studio s popisem | `get_term_by()` nejdřív hledá podle slugu |
| `obrazky` | nahraje 12 obrázků z `content/gallery/` do knihovny médií, doplní alt text, popisek a zdroj | každý obrázek má meta `_medailon_setup_zdroj` s názvem souboru a hledá se podle něj |
| `formulare` | přes `Forminator_API::add_form()` a `add_poll()` vytvoří formulář a anketu, jejich ID uloží do voleb | před vytvořením zkontroluje, jestli uložené ID stále existuje |
| `stranky` | 9 stránek z `content/stranky/*.html`, nahradí značky galerie, formuláře a ankety | `najdi()` hledá stránku podle slugu; existující stránku nepřepisuje |
| `prispevky` | 4 novinky z `content/prispevky/*.html` s datem, kategoriemi, štítky a náhledovým obrázkem | hledá podle slugu |
| `uvodni` | nastaví statickou úvodní stránku (Úvod), stránku příspěvků (Novinky) a stránku zásad ochrany osobních údajů (Zdroje a info) | jen přepisuje volby |
| `menu` | vytvoří „Hlavní menu“ s podpoložkami a externími odkazy (cíl `_blank`, XFN `noopener`) a přiřadí ho k umístění `hlavni` | menu hledá podle názvu a položky přidá, jen když je prázdné |
| `doplneni` | pokud se stránka Kontakt vytvořila dřív než formulář (Forminator nebyl aktivní), nahradí zástupné odstavce shortcody | nahrazuje jen zástupce |
| `uklid` | přesune do koše ukázkový příspěvek „Ahoj všichni!“ a ukázkovou stránku | maže jen obsah, který nevytvořil plugin |
| `dokonceni` | `flush_rewrite_rules()` obnoví pravidla trvalých odkazů | – |

Kroky vrací `ok`, `pozdeji` (došel čas, pokračovat příště) nebo `ceka` (chybí Forminator, zkusit znovu).

### `content/`

- `stranky/*.html`, `prispevky/*.html`: obsah ve formátu blokového editoru (komentáře `<!-- wp:… -->` jsou oddělovače bloků, ne komentáře kódu). Lze je zkopírovat do editoru kódu ve WordPressu.
- `obsah.json`: seznam stránek (název, slug, pořadí, která je úvodní, která je pro novinky), kategorií, novinek (datum, kategorie, štítky, obrázek), struktura menu, nastavení formuláře a ankety.
- `sources.json`: obrázky galerie: soubor, skupina, alt text, popisek, zdroj a co na místo zástupného obrázku patří.
- `gallery/*.webp`: obrázky 1600 × 900 ve formátu WebP.

## Proč kód nemá komentáře

Zadání vyžaduje kód bez komentářů a všechna vysvětlení v dokumentaci. Výjimky jsou jen hlavička `style.css` a hlavního souboru pluginu (WordPress z nich čte údaje), oddělovače bloků `<!-- wp:… -->` a licence písem. Dodržení hlídá skript `scripts/kontrola_komentaru.py`.

## Forminator: kde jsou zprávy a hlasy

Formulář i anketa jsou v databázi WordPressu jako vlastní typy obsahu Forminatoru. Každá odeslaná zpráva a každý hlas je záznam (entry) v tabulkách `wp_frmt_form_entry` a `wp_frmt_form_entry_meta`. V administraci je najdete ve **Forminator → Odeslání** (vyberte formulář nebo anketu). Formulář má zapnutý honeypot: skryté pole, které člověk nevidí, ale robot ho vyplní, a takovou zprávu Forminator zahodí.
