# Medailon – podklady k obhajobě

Školní projekt MSI3 · [Jméno Příjmení] · [třída] · 2026

Web Medailon je neoficiální fanouškovský web o hrách CD PROJEKT RED vytvořený v redakčním systému WordPress. Tento dokument popisuje soubory projektu, které je dobré znát při obhajobě, ukazuje, kde je splněný každý bod zadání, a obsahuje odpovědi na pravděpodobné otázky.

## 1. Jak projekt funguje v jedné větě

WordPress (PHP + databáze) ukládá obsah, moje **šablona `medailon`** určuje, jak web vypadá (HTML5 a CSS3), a můj **plugin `medailon-setup`** jedním kliknutím vytvoří všechny stránky, menu, galerii, formulář a anketu.

Co se stane, když návštěvník otevře stránku:

1. prohlížeč pošle požadavek na server,
2. WordPress podle adresy zjistí, co se má zobrazit,
3. načte obsah z databáze,
4. vybere soubor šablony (např. `page.php`),
5. šablona vytvoří HTML, prohlížeč ho zobrazí a načte CSS a JavaScript.

## 2. Mapa souborů

```text
theme/medailon/            šablona (vzhled webu)
plugin/medailon-setup/     instalační plugin (obsah webu)
  content/stranky/         texty 9 stránek
  content/prispevky/       texty 4 novinek
  content/gallery/         obrázky galerie
dist/                      zipy k nahrání na hosting
docs/                      dokumentace a screenshoty
scripts/                   kontroly a sestavení zipů
```

## 3. Šablona `theme/medailon/`

| Soubor | K čemu slouží | Co v něm ukázat |
|---|---|---|
| `style.css` | hlavička šablony: název, autor, verze | WordPress z ní čte údaje ve Vzhled → Šablony |
| `functions.php` | „mozek“ šablony: registrace menu, připojení CSS a JS, úpravy menu | `register_nav_menus`, `wp_enqueue_style`, `add_filter` |
| `header.php` | začátek každé stránky: `<head>`, logo, menu, vyhledávání | `<header>`, `<nav>`, tlačítko Menu, odkaz Přeskočit na obsah |
| `footer.php` | konec každé stránky: patička, prohlášení, jméno autora | `<footer>`, menu v patičce, tlačítko Nahoru |
| `front-page.php` | úvodní stránka | hero sekce s nadpisem `h1` |
| `page.php` | běžná stránka (Zaklínač 4, Studio …) | `the_title()`, `the_content()` |
| `single.php` | jeden článek z novinek | datum `<time>`, kategorie, štítky |
| `home.php` | stránka Novinky (výpis článků) | karty článků |
| `archive.php` | výpis kategorie nebo štítku | `the_archive_title()` |
| `search.php`, `searchform.php` | výsledky hledání a vyhledávací formulář | `<form role="search">`, `<label>` |
| `404.php` | vtipná chybová stránka | „Tahle stezka nikam nevede“ |
| `index.php` | záložní šablona (WordPress ji vyžaduje) | – |
| `template-parts/karta-prispevku.php` | jedna karta článku ve výpisu | `<article>`, náhledový obrázek |
| `assets/css/medailon.css` | všechny styly (CSS3) | proměnné, Grid, Flexbox, media queries, animace |
| `assets/js/medailon.js` | menu na mobilu, podmenu, tlačítko Nahoru | `aria-expanded`, klávesa Esc |
| `assets/fonts/` | písma Cinzel a Alegreya Sans (licence OFL) | `@font-face` v CSS |

### Hierarchie šablon: který soubor vykreslí kterou stránku

| Adresa | Soubor |
|---|---|
| `/` | `front-page.php` |
| `/zaklinac-4/`, `/studio/` … | `page.php` |
| `/novinky/` | `home.php` |
| `/zaklinac-4-miri-na-rok-2028/` | `single.php` |
| `/category/zaklinac/` | `archive.php` |
| `/?s=Ciri` | `search.php` |
| neexistující adresa | `404.php` |

### Ukázka: registrace menu a připojení stylů (`functions.php`)

```php
function medailon_nastaveni() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( array( 'hlavni' => 'Hlavní menu' ) );
}
add_action( 'after_setup_theme', 'medailon_nastaveni' );

function medailon_styly_a_skripty() {
	$adresa = get_template_directory_uri();
	wp_enqueue_style( 'medailon', $adresa . '/assets/css/medailon.css' );
	wp_enqueue_script( 'medailon', $adresa . '/assets/js/medailon.js' );
}
add_action( 'wp_enqueue_scripts', 'medailon_styly_a_skripty' );
```

`add_action` znamená: „až WordPress dojde do tohoto místa, zavolej moji funkci“. `add_filter` dovolí upravit hodnotu, třeba přidat šipku ↗ k externím odkazům v menu.

### Ukázka: CSS proměnné a responzivní mřížka (`medailon.css`)

```css
:root {
	--bg: #121417;
	--text: #ece2cc;
	--accent: #a3222a;
	--gold: #d4ad5b;
}

.karty {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(min(100%, 15rem), 1fr));
	gap: 1rem;
}

h1 {
	font-size: clamp(2rem, 1.4rem + 3vw, 3.4rem);
}

@media (min-width: 900px) {
	.menu-prepinac {
		display: none;
	}
}

@media (prefers-reduced-motion: reduce) {
	* {
		animation-duration: 0.01ms !important;
	}
}
```

- **proměnné** (`--gold`) drží barvy na jednom místě,
- **Grid** s `auto-fill` sám mění počet sloupců podle šířky,
- **`clamp()`** plynule mění velikost písma,
- **media queries** (600, 900, 1200 px) přepínají rozložení pro mobil, tablet a počítač,
- **`prefers-reduced-motion`** vypne animace lidem, kterým pohyb vadí.

## 4. Plugin `plugin/medailon-setup/`

| Soubor | K čemu slouží |
|---|---|
| `medailon-setup.php` | hlavička pluginu; při aktivaci spustí instalaci |
| `includes/class-instalator.php` | samotná instalace po krocích |
| `content/obsah.json` | seznam stránek, novinek, kategorií, menu, formuláře a ankety |
| `content/stranky/*.html` | texty stránek v blokovém formátu WordPressu |
| `content/prispevky/*.html` | texty novinek |
| `content/sources.json` | popisky, alt texty a zdroje obrázků |
| `content/gallery/*.webp` | obrázky galerie |

Co plugin vytvoří (v tomto pořadí): nastavení a trvalé odkazy → kategorie → obrázky → formulář a anketu ve Forminatoru → 9 stránek → 4 novinky → úvodní stránku a stránku novinek → hlavní menu → úklid ukázkového obsahu.

**Proč nic nezdvojí:** před vytvořením každé věci ji nejdřív hledá (stránku podle adresy, obrázek podle názvu souboru, menu podle názvu). Když existuje, přeskočí ji.

**Proč běží po částech:** bezplatný hosting Endora dovolí skriptu běžet jen 10 sekund. Plugin si hlídá čas a po každém kroku si uloží, kde skončil.

## 5. Kde je splněné zadání

| Požadavek | Kde | Jak ukázat |
|---|---|---|
| CMS na hostingu | WordPress | přihlásit se do `/wp-admin/` |
| 5+ propojených stránek | 9 stránek + 4 novinky | menu, blok „Pokračujte dál“ na konci stránek |
| Menu + 3 externí odkazy | Oficiální weby: CD PROJEKT RED, The Witcher, Cyberpunk 2077, GOG | otevřou se v novém panelu, mají šipku ↗ |
| 2 úrovně nadpisů | `h1`, `h2`, `h3` | Ctrl+U → hledat `<h2` |
| Odstavce | všechny stránky | `<p>` |
| Víceúrovňový seznam | Zaklínač 4 („Co zatím víme“), Cyberpunk a budoucnost | Ctrl+U → vnořené `<ul>` / `<ol>` |
| Tabulka 5×5 se sloučenými buňkami | Sága Zaklínač (6 sloupců, 9 řádků) | Ctrl+U → hledat `rowspan`, `colspan` |
| Iframe | video YouTube (Zaklínač 4), mapa (Studio) | `<iframe>` s `title` a `loading="lazy"` |
| Fotogalerie | Galerie, 12 obrázků | kliknout → zvětšení (lightbox) |
| Kontaktní formulář | Kontakt | odeslat → Forminator → Odeslání |
| Navíc | vyhledávání, anketa, novinky, časová osa, stránka 404 | hledat „Ciri“, hlasovat |
| Responzivita | celý web | F12 → Ctrl+Shift+M → šířka 375 px |

### Ukázka: tabulka se sloučenými buňkami

```html
<thead>
  <tr>
    <th scope="col" rowspan="2">Série</th>
    <th scope="col" rowspan="2">Hra / rozšíření</th>
    <th scope="colgroup" colspan="2">Vydání</th>
    <th scope="col" rowspan="2">Engine</th>
    <th scope="col" rowspan="2">Hlavní postava</th>
  </tr>
  <tr>
    <th scope="col">Rok</th>
    <th scope="col">Platformy při vydání</th>
  </tr>
</thead>
```

`colspan="2"` spojí dvě buňky vedle sebe, `rowspan="2"` dvě buňky pod sebou.

## 6. Databáze

WordPress ukládá všechno do databáze MySQL/MariaDB. Na hostingu se na ni dá podívat přes phpMyAdmin.

| Tabulka | Co obsahuje |
|---|---|
| `wp_posts` | stránky, novinky, obrázky, položky menu |
| `wp_postmeta` | doplňkové údaje (alt texty, nastavení) |
| `wp_options` | nastavení webu |
| `wp_terms` | kategorie a štítky |
| `wp_frmt_form_entry`, `wp_frmt_form_entry_meta` | zprávy z formuláře a hlasy z ankety |

## 7. Pravděpodobné otázky

**Proč WordPress?** Je nejrozšířenější CMS, je zdarma, česky a obsah se upravuje bez programování.

**Proč vlastní šablona?** Zadání chce HTML5 a CSS3. Vlastní šablonu mám celou pod kontrolou a umím vysvětlit každý soubor. Nepoužívám page builder ani CSS framework.

**Proč plugin Forminator?** Jeden bezplatný plugin zvládne formulář i anketu, ukládá zprávy do databáze a má ochranu proti robotům (honeypot).

**Jak funguje menu na mobilu?** Tlačítko Menu v JavaScriptu přepíná atribut `aria-expanded` a třídu, podle které CSS menu ukáže nebo schová. Bez JavaScriptu je menu vidět celé.

**Jak je web přístupný?** Odkaz Přeskočit na obsah, viditelný rámeček u prvku vybraného klávesnicí (`:focus-visible`), podmenu ovladatelné klávesnicí (`:focus-within`), popisky polí formuláře, české alt texty u obrázků a dostatečný kontrast barev.

**Proč v kódu nejsou komentáře?** Tak to chtělo zadání; vysvětlení jsou v dokumentaci.

**Smíte používat názvy her?** Web je nekomerční fanouškovské dílo podle pravidel CD PROJEKT RED pro fanouškovský obsah a na každé stránce má prohlášení, že není oficiální.

**Jak web spustíte u sebe?** V terminálu `npm run web` a v prohlížeči `http://127.0.0.1:9400`.

**Jak web dostanete na hosting?** Nainstaluji WordPress, plugin Forminator, nahraji `dist/medailon.zip` jako šablonu a `dist/medailon-setup.zip` jako plugin a aktivuji ho.

## 8. Screenshoty

![Úvodní stránka na počítači](screenshots/vyrez-uvod-1280.png)

![Stránka Sága Zaklínač s tabulkou na počítači](screenshots/vyrez-saga-zaklinac-1280.png)

![Úvodní stránka na mobilu](screenshots/vyrez-uvod-375.png)
