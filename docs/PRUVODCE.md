# Medailon – velký průvodce projektem

Školní projekt MSI3 · [Jméno Příjmení] · [třída] · 2026

Tento průvodce vysvětluje **úplně všechno** o webu Medailon, a to tak jednoduše, aby to pochopil i úplný začátečník. Nemusíte umět programovat. Stačí číst postupně od začátku. Každá kapitola navazuje na tu předchozí.

**Jak průvodce číst:**

- Kapitoly 1–3 vysvětlují, co je web, WordPress a databáze. To je základ, který se hodí u obhajoby.
- Kapitoly 4–9 popisují můj projekt: co je v které složce a v kterém souboru.
- Kapitoly 10–13 jsou návody: jak web spustit, jak ho nahrát na internet a jak ho upravovat.
- Kapitoly 14–16 jsou k obhajobě: kde je splněné zadání, otázky a odpovědi a slovníček.

## 1. Co je vlastně web

### 1.1 Web jako kniha v knihovně

Představte si **knihovnu**. Knihovna je velká budova, kde jsou uložené knihy. Když chcete knihu, přijdete k pultu, řeknete knihovnici název a ona vám knihu přinese.

Na internetu je to úplně stejné:

| Knihovna | Internet |
|---|---|
| budova s knihami | **server** (počítač, který je pořád zapnutý a má uložené weby) |
| vy u pultu | **prohlížeč** (Chrome, Firefox, Edge) |
| název knihy | **adresa** (např. `https://medailon.cz/studio/`) |
| knihovnice | **webový server a WordPress**, které stránku najdou a pošlou |
| kniha, kterou dostanete | **webová stránka**, kterou vidíte na obrazovce |

Když do prohlížeče napíšete adresu a zmáčknete Enter, prohlížeč „dojde k pultu“ serveru a řekne: „Prosím stránku `/studio/`.“ Server ji připraví a pošle zpátky. Prohlížeč ji pak nakreslí na obrazovku.

### 1.2 Z čeho se stránka skládá: HTML, CSS a JavaScript

Každá webová stránka je postavená ze tří „materiálů“. Pomůže přirovnání k **domu**:

| Materiál | Co to je | V domě je to |
|---|---|---|
| **HTML** | obsah a stavba stránky: nadpisy, odstavce, obrázky, odkazy, tabulky | zdi, místnosti, dveře, okna |
| **CSS** | vzhled: barvy, písma, rozložení, velikosti, animace | omítka, barva zdí, nábytek, tapety |
| **JavaScript** | chování: co se stane, když na něco kliknete | elektřina: vypínače, zvonek, světla |

Ukázka HTML, tedy kousek „zdí“ stránky:

```html
<h1>Zaklínač 4</h1>
<p>Zaklínač 4 je další velká hra ze světa Zaklínače.</p>
<a href="/galerie/">Prohlédnout galerii</a>
```

- `<h1>` je **nadpis** první úrovně (největší),
- `<p>` je **odstavec** textu (z anglického *paragraph*),
- `<a href="…">` je **odkaz** (kliknete a přejdete jinam).

Ukázka CSS, tedy „omítka“:

```css
h1 {
	color: #d4ad5b;
	font-family: "Cinzel", serif;
}
```

Tohle říká: „Všechny nadpisy `h1` obarvi zlatou barvou a napiš písmem Cinzel.“

**HTML5** a **CSS3** jsou prostě nejnovější verze těchto jazyků. Zadání chce, aby web byl postavený právě v nich.

### 1.3 Co je redakční systém (CMS)

Psát každou stránku ručně v HTML je pracné. Kdybyste chtěli opravit jedno slovo, museli byste otevřít soubor, najít ho, opravit a nahrát znovu na server.

Proto existují **redakční systémy** (anglicky *CMS – Content Management System*, „systém pro správu obsahu“). Redakční systém je program, který běží na serveru a má **administraci**: stránku, kde se přihlásíte a texty píšete jako ve Wordu. Redakční systém z nich pak sám vyrobí HTML.

Je to jako rozdíl mezi tím, když si **dům postavíte sami z cihel**, a když si koupíte **dům, kde můžete jen přestavovat nábytek** a nemusíte řešit zdi.

Já jsem použil nejrozšířenější redakční systém na světě: **WordPress**.

## 2. Jak funguje WordPress

### 2.1 Čtyři části WordPressu

WordPress se skládá ze čtyř hlavních částí:

1. **PHP** – programovací jazyk, ve kterém je WordPress napsaný. PHP běží na serveru (ne v prohlížeči). Je to „kuchař“, který stránku uvaří.
2. **Databáze** – „spíž“ nebo „kartotéka“, kde jsou uložené všechny texty, nastavení a seznam obrázků. Používá se databáze **MySQL** nebo **MariaDB**.
3. **Šablona** (anglicky *theme*) – určuje, **jak web vypadá**. Je to „recept“, podle kterého kuchař stránku servíruje.
4. **Pluginy** – doplňky, které přidávají nové funkce. Jako aplikace v mobilu.

### 2.2 Co se stane, když otevřete stránku

Krok za krokem, co se děje, když návštěvník napíše adresu `https://medailon.cz/studio/`:

1. **Prohlížeč** pošle serveru požadavek: „Chci stránku `/studio/`.“
2. **Server** spustí WordPress (program v PHP).
3. **WordPress** se podívá do **databáze** a zeptá se: „Máš stránku, která se jmenuje `studio`?“ Databáze odpoví: „Ano, tady je její nadpis a text.“
4. WordPress vybere správný **soubor šablony**. Pro běžnou stránku je to soubor `page.php`.
5. Šablona vezme nadpis a text z databáze a „obalí“ je hlavičkou, menu a patičkou. Vznikne **HTML**.
6. Server pošle HTML zpátky **prohlížeči**.
7. Prohlížeč si podle HTML stáhne ještě **CSS** (vzhled), **JavaScript** (chování), **písma** a **obrázky** a vše nakreslí.

Celé to trvá zlomek sekundy.

### 2.3 Bloky

Texty se ve WordPressu píšou v **blokovém editoru**. Každý kousek obsahu je **blok**: odstavec je blok, nadpis je blok, obrázek je blok, seznam je blok. Bloky se dají přesouvat jako kostky Lega.

V souborech se bloky poznají podle zvláštních značek:

```html
<!-- wp:paragraph -->
<p>Toto je odstavec.</p>
<!-- /wp:paragraph -->
```

`<!-- wp:paragraph -->` znamená „tady začíná blok Odstavec“ a `<!-- /wp:paragraph -->` „tady končí“. Nejsou to komentáře pro lidi, ale značky pro WordPress.

### 2.4 Administrace

Administrace je „zákulisí“ webu. Najdete ji na adrese webu s koncovkou `/wp-admin/`, například `https://medailon.cz/wp-admin/`. Po přihlášení vidíte vlevo menu:

| Položka | K čemu je |
|---|---|
| **Nástěnka** | úvodní přehled |
| **Příspěvky** | novinky (články s datem) |
| **Média** | nahrané obrázky |
| **Stránky** | stálé stránky (Studio, Galerie, Kontakt …) |
| **Vzhled** | šablony, menu, přizpůsobení |
| **Pluginy** | doplňky |
| **Forminator** | kontaktní formulář a anketa |
| **Nastavení** | název webu, úvodní stránka, adresy |

**Stránka vs. příspěvek:** stránka je stálá (Studio, Kontakt), příspěvek je novinka s datem, která se řadí od nejnovější.

## 3. Databáze

### 3.1 Co je databáze

Databáze je jako **velká skříň s šuplíky** (tabulkami). V každém šuplíku jsou **kartičky** (řádky). Každá kartička má kolonky (sloupce), třeba „nadpis“, „text“, „datum“.

WordPress si do databáze ukládá všechno, co na webu vytvoříte. Šablona a pluginy jsou soubory, ale **obsah je v databázi**.

### 3.2 Které „šuplíky“ používá můj web

| Tabulka | Co v ní je |
|---|---|
| `wp_posts` | stránky, novinky, obrázky, položky menu |
| `wp_postmeta` | doplňkové údaje: alt texty obrázků, nastavení formuláře |
| `wp_options` | nastavení webu: název, úvodní stránka, tvar adres |
| `wp_terms` | kategorie (Zaklínač, Cyberpunk, Studio) a štítky |
| `wp_users` | uživatelé administrace (heslo je zašifrované) |
| `wp_frmt_form_entry`, `wp_frmt_form_entry_meta` | zprávy z kontaktního formuláře a hlasy z ankety |

### 3.3 Musím s databází něco dělat?

**Ne.** WordPress ji obsluhuje sám. Vy píšete v administraci a WordPress vše uloží.

- **Lokálně** na vašem počítači se používá malá databáze SQLite, která se po vypnutí smaže. Nic nenastavujete.
- **Na hostingu** ji buď založí instalátor sám (Endora), nebo ji založíte v administraci hostingu jedním tlačítkem a údaje opíšete do instalace WordPressu (Webzdarma, VEDOS).
- Podívat se do ní můžete přes **phpMyAdmin** v administraci hostingu. Nic tam ale neměňte.

## 4. Projekt Medailon v kostce

### 4.1 O čem web je

Medailon je **neoficiální fanouškovský web o hrách polského studia CD PROJEKT RED**: o sérii Zaklínač (The Witcher), o Cyberpunku 2077 a o studiu samotném. Je to školní projekt, nic neprodává a nemá reklamy.

Proč „Medailon“? Zaklínači nosí na krku medailon, který se rozechvěje, když je poblíž magie. Logo webu je proto kulatý medailon, který jsem nakreslil sám v SVG. Když na logo najedete myší, opravdu se rozechvěje.

### 4.2 Mapa webu

| Stránka | Adresa | Co na ní je |
|---|---|---|
| Úvod | `/` | velký nadpis, tlačítka, karty sekcí, 3 nejnovější novinky, časová osa 1994–2028 |
| Zaklínač 4 | `/zaklinac-4/` | text o hře, video z YouTube, víceúrovňový seznam „Co zatím víme“ |
| Sága Zaklínač | `/saga-zaklinac/` | knihy, všechny hry, **tabulka se sloučenými buňkami** |
| Cyberpunk a budoucnost | `/cyberpunk-a-budoucnost/` | Cyberpunk 2077, číslovaný vnořený seznam projektů |
| Studio | `/studio/` | historie firmy, **mapa** sídla ve Varšavě |
| Galerie | `/galerie/` | 12 obrázků ve 3 skupinách, zvětšení po kliknutí |
| Novinky | `/novinky/` | 4 články |
| Kontakt | `/kontakt/` | **kontaktní formulář** a **anketa** |
| Zdroje a info | `/zdroje/` | odkud jsou fakta, prohlášení, ochrana osobních údajů |

Každá stránka má na konci rámeček **Pokračujte dál** s odkazy na další stránky. Tak jsou všechny stránky propojené.

### 4.3 Menu

```text
Úvod
Hry ▾
    Zaklínač 4
    Sága Zaklínač
    Cyberpunk a budoucnost
Studio
Galerie
Novinky
Kontakt
Oficiální weby ▾
    CD PROJEKT RED ↗
    The Witcher ↗
    Cyberpunk 2077 ↗
    GOG ↗
```

Šipka ↗ znamená, že odkaz vede **ven z webu** a otevře se v novém panelu. Všechny odkazy z menu jsou ještě jednou dole v patičce.

![Úvodní stránka na počítači](screenshots/vyrez-uvod-1280.png)

## 5. Složky projektu

Celý projekt je jedna složka (`Z:\dan-help`, na GitHubu `dan-help`). Uvnitř je:

| Složka nebo soubor | Co v ní je | Přirovnání |
|---|---|---|
| `theme/medailon/` | **šablona** – vzhled webu | recept a nádobí |
| `plugin/medailon-setup/` | **instalační plugin** – vytvoří obsah | stěhováci, kteří přivezou nábytek |
| `plugin/medailon-setup/content/` | texty stránek a novinek, obrázky | krabice s nábytkem |
| `dist/` | **zipy** k nahrání na hosting | zabalený balík k odeslání |
| `docs/` | dokumentace a snímky obrazovky | návod k obsluze |
| `scripts/` | pomocné programy v Pythonu (kontroly, zipy, PDF) | nářadí |
| `local/` | nastavení pro spuštění na vlastním počítači | – |
| `README.md` | krátký popis projektu | obálka |
| `package.json` | příkazy pro spuštění (`npm run web`) | – |
| `.gitignore` | seznam souborů, které se nemají dávat na GitHub (hesla, dočasná data) | – |

## 6. Šablona `theme/medailon/` – soubor po souboru

Šablona je složka s několika soubory. Většina je v jazyce **PHP**. PHP soubory obsahují HTML a uvnitř něj kousky PHP kódu v značkách `<?php … ?>`. PHP kód doplní věci, které se mění: nadpis stránky, text z databáze, menu.

### 6.1 Jak WordPress vybere soubor (hierarchie šablon)

WordPress má pravidla, který soubor použít pro kterou stránku. Říká se tomu **hierarchie šablon**.

| Když návštěvník otevře | WordPress použije |
|---|---|
| úvodní stránku `/` | `front-page.php` |
| obyčejnou stránku (`/studio/`) | `page.php` |
| stránku Novinky (`/novinky/`) | `home.php` |
| jeden článek | `single.php` |
| kategorii nebo štítek (`/category/zaklinac/`) | `archive.php` |
| výsledky hledání (`/?s=Ciri`) | `search.php` |
| adresu, která neexistuje | `404.php` |
| cokoli jiného | `index.php` (záchrana) |

Každý z těchto souborů vypadá skoro stejně:

```php
<?php
get_header();
while ( have_posts() ) :
	the_post();
	the_title( '<h1>', '</h1>' );
	the_content();
endwhile;
get_footer();
```

Česky přeloženo:

1. `get_header()` – „vlož hlavičku“ (soubor `header.php`),
2. `while ( have_posts() ) : the_post();` – „dokud máš co zobrazit, vezmi další kus obsahu“,
3. `the_title()` – „napiš nadpis“,
4. `the_content()` – „napiš text z editoru“,
5. `get_footer()` – „vlož patičku“ (soubor `footer.php`).

### 6.2 `style.css` – občanský průkaz šablony

Obsahuje jen hlavičku: název šablony, autora, popis, verzi a požadavky (WordPress 6.5+, PHP 8.1+). WordPress z ní čte údaje, které vidíte ve **Vzhled → Šablony**. Samotné styly jsou v jiném souboru (`assets/css/medailon.css`).

### 6.3 `functions.php` – mozek šablony

Tento soubor WordPress načte jako první. Říká WordPressu, co šablona umí a co má udělat. Používá **háčky**.

**Co je háček (hook):** WordPress při vytváření stránky prochází různá „místa“ a na každém se zeptá: „Chce tady někdo něco udělat?“ Háček je jako **zastávka autobusu**: když tam autobus (WordPress) přijede, nastoupí vaše funkce.

- `add_action( 'místo', 'moje_funkce' )` – „až WordPress přijede na toto místo, spusť moji funkci“,
- `add_filter( 'místo', 'moje_funkce' )` – „až WordPress bude mít tuto hodnotu, dej mi ji upravit“.

Co přesně dělají funkce v `functions.php`:

| Funkce | Co dělá jednoduše |
|---|---|
| `medailon_nastaveni` | zapne titulek v záložce prohlížeče, náhledové obrázky a zaregistruje místo pro **Hlavní menu** |
| `medailon_styly_a_skripty` | připojí ke každé stránce soubor se styly (CSS) a se skriptem (JS) |
| `medailon_predneseni_pisem` | řekne prohlížeči, ať si písma stáhne co nejdřív |
| `medailon_autor`, `medailon_meta_autor` | zjistí jméno autora a zapíše ho do kódu stránky (`<meta name="author">`) |
| `medailon_prizpusobeni` | přidá do **Vzhled → Přizpůsobit** políčko pro jméno autora |
| `medailon_atributy_odkazu` | k odkazům ven přidá `rel="noopener"` (bezpečnost) |
| `medailon_titulek_polozky` | k odkazům ven v menu přidá šipku ↗ |
| `medailon_prepinac_podmenu` | k položkám s podmenu (Hry, Oficiální weby) přidá malé tlačítko se šipkou |
| `medailon_id_polozky` | v patičce odstraní ID položek, aby se na stránce neopakovala dvě stejná ID |
| `medailon_konec_vytahu`, `medailon_delka_vytahu` | úryvek článku má 28 slov a končí třemi tečkami |
| `medailon_bloky_stranky` | na úvodní stránce oddělí úvodní text a tlačítka (patří nahoru do velkého pruhu) od zbytku |
| `medailon_logo` | vrátí obrázek loga (medailon) v SVG |
| `medailon_karty_dotazu` | vypíše seznam článků jako karty a pod ně čísla stránek |

Ukázka – registrace menu a připojení stylů:

```php
function medailon_nastaveni() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( array( 'hlavni' => 'Hlavní menu' ) );
}
add_action( 'after_setup_theme', 'medailon_nastaveni' );
```

- `add_theme_support( 'title-tag' )` – WordPress sám napíše název stránky do záložky prohlížeče,
- `add_theme_support( 'post-thumbnails' )` – články mohou mít náhledový obrázek,
- `register_nav_menus(…)` – v administraci vznikne místo „Hlavní menu“, kam se dá menu přiřadit,
- `add_action( 'after_setup_theme', … )` – to vše se má stát hned, jak se šablona načte.

### 6.4 `header.php` – hlavička každé stránky

Tento soubor je na **začátku každé stránky**. Obsahuje:

- `<!DOCTYPE html>` – „toto je HTML5“,
- `<html lang="cs-CZ">` – „stránka je česky“,
- `<head>` – neviditelné informace: kódování znaků, název, odkazy na styly,
- odkaz **Přeskočit na obsah** – je schovaný; objeví se, když zmáčknete klávesu Tab. Pomáhá lidem, kteří ovládají web klávesnicí nebo čtečkou pro nevidomé, aby nemuseli procházet celé menu,
- **logo** s odkazem na úvod,
- tlačítko **Menu** (jen na mobilu),
- **navigaci** `<nav>` s hlavním menu,
- **vyhledávací pole**,
- začátek hlavního obsahu `<main id="obsah">`.

Malý trik na začátku: kód `<html class="no-js">` a krátký skript, který `no-js` přepíše na `js`. Díky tomu CSS ví, jestli v prohlížeči běží JavaScript. Když neběží, menu se ukáže celé rozbalené, takže web funguje vždycky.

### 6.5 `footer.php` – patička každé stránky

Na **konci každé stránky**:

- logo,
- prohlášení „Toto je neoficiální fanouškovské dílo, které není schváleno ani podporováno společností CD PROJEKT RED.“ (vyžadují ho pravidla CD PROJEKT RED pro fanoušky),
- celé menu ještě jednou,
- řádek „Školní projekt MSI3 – jméno autora, 2026“ a odkazy na Zdroje a Ochranu osobních údajů,
- tlačítko **Nahoru**.

### 6.6 Ostatní soubory šablony

| Soubor | Co dělá jednoduše |
|---|---|
| `front-page.php` | úvodní stránka: velký pruh s medailonem, nadpisem „Medailon“, textem a tlačítky; pod ním zbytek obsahu |
| `page.php` | obyčejná stránka: nadpis a text |
| `single.php` | jeden článek: datum, kategorie, nadpis, obrázek, text, štítky, odkazy na předchozí a další článek |
| `home.php` | stránka Novinky: nadpis, úvodní text a karty všech článků |
| `archive.php` | články jedné kategorie nebo štítku |
| `search.php` | výsledky hledání; když nic nenajde, napíše „nic jsme nenašli“ a nabídne nové hledání |
| `searchform.php` | vyhledávací políčko s popiskem „Hledat na webu“ |
| `404.php` | stránka „Tahle stezka nikam nevede“, když adresa neexistuje |
| `index.php` | záložní soubor; WordPress ho vyžaduje, jinak šablonu nepřijme |
| `template-parts/karta-prispevku.php` | jedna karta článku: obrázek, datum, nadpis, úryvek, „Číst dál“ |
| `screenshot.png` | náhled šablony v administraci |
| `assets/fonts/` | písma **Cinzel** (nadpisy) a **Alegreya Sans** (text) a jejich licence |

### 6.7 `assets/css/medailon.css` – všechny styly

Tady je celý vzhled webu. Nejdůležitější věci z CSS3:

**Proměnné** – barvy jsou uložené na jednom místě a jinde se jen „zavolají“ jménem. Když chci změnit zlatou, změním ji na jednom řádku.

```css
:root {
	--bg: #121417;
	--surface: #1c2026;
	--text: #ece2cc;
	--accent: #a3222a;
	--gold: #d4ad5b;
}

a {
	color: var(--gold);
}
```

| Proměnná | Barva | Kde je |
|---|---|---|
| `--bg` | tmavá ocel | pozadí |
| `--surface` | o kousek světlejší | karty, rámečky |
| `--text` | pergamen | text |
| `--accent` | krvavě červená | tlačítka, proužky |
| `--gold` | zlatá medailonu | odkazy, nadpisy h2, logo |

Barvy mají dostatečný **kontrast** (podle pravidel přístupnosti WCAG AA), takže se text dobře čte.

**Flexbox** – skládá věci **do řady** a zarovná je. Používá se v hlavičce (logo vlevo, menu vpravo), v menu a u tlačítek.

**Grid (mřížka)** – skládá věci **do tabulky řádků a sloupců**. Používá se u karet na úvodu, u novinek a v patičce.

```css
.karty {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(min(100%, 15rem), 1fr));
	gap: 1rem;
}
```

Česky: „Udělej mřížku. Do řádku dej tolik sloupců, kolik se jich vejde, každý aspoň 15rem široký. Mezi nimi mezera 1rem.“ Na mobilu se vejde jeden sloupec, na počítači tři nebo čtyři. Samo.

**`clamp()`** – plynulá velikost písma:

```css
h1 {
	font-size: clamp(2rem, 1.4rem + 3vw, 3.4rem);
}
```

Česky: „Nadpis ať je nejméně 2rem a nejvíc 3,4rem, a mezi tím ať roste podle šířky okna.“

**Media queries** – pravidla „když je okno aspoň tak široké“:

```css
@media (min-width: 900px) {
	.menu-prepinac {
		display: none;
	}
}
```

Česky: „Když je okno široké aspoň 900 pixelů (počítač), schovej tlačítko Menu.“ Web používá zlomy **600 px** (velký telefon), **900 px** (tablet/počítač) a **1200 px** (velký monitor). Styly jsou psané **mobile-first**: nejdřív pro mobil, potom se rozšiřují pro větší obrazovky.

**`aspect-ratio` a `object-fit`** – video, mapa a obrázky mají vždy poměr stran 16 : 9 a obrázek se ořízne, aby se nedeformoval.

**Animace a přechody:**

- medailon na úvodu se pomalu vznáší nahoru a dolů,
- logo se při najetí myší rozechvěje,
- nadpis a položky časové osy se plynule objeví,
- karty se při najetí myší zvednou.

**`prefers-reduced-motion`** – některým lidem pohyb na obrazovce vadí (točí se jim hlava). Když si to nastaví v systému, web všechny animace vypne.

**`:focus-visible`** – když ovládáte web klávesnicí (Tab), vybraný prvek má zlatý rámeček, abyste věděli, kde jste.

**`:focus-within`** – podmenu se otevře nejen myší, ale i když se na něj dostanete klávesnicí.

### 6.8 `assets/js/medailon.js` – chování

Malý JavaScript (bez knihoven). Dělá pět věcí:

1. **Tlačítko Menu na mobilu** – po kliknutí ukáže nebo schová menu. Zároveň mění `aria-expanded` z `false` na `true`, aby čtečka pro nevidomé věděla, že je menu otevřené.
2. **Tlačítka podmenu** – otevřou a zavřou podmenu Hry a Oficiální weby. Když otevřete jedno, druhé se zavře.
3. **Klávesa Esc** – zavře otevřené podmenu nebo menu.
4. **Klik mimo menu** – zavře podmenu.
5. **Tlačítko Nahoru** – objeví se, když sjedete dolů, a po kliknutí plynule vyjede nahoru.

## 7. Instalační plugin `plugin/medailon-setup/`

### 7.1 Proč plugin existuje

Kdybych na hostingu musel ručně vytvořit 9 stránek, 4 články, 12 obrázků, menu, formulář a anketu, trvalo by to hodinu a snadno bych udělal chybu. Plugin to udělá **sám za pár sekund**. Funguje to stejně na mém počítači i na hostingu.

### 7.2 Soubory pluginu

| Soubor | Co v něm je |
|---|---|
| `medailon-setup.php` | hlavička pluginu; řekne WordPressu „při aktivaci spusť instalaci“ |
| `includes/class-instalator.php` | samotná instalace rozdělená na kroky |
| `content/obsah.json` | „nákupní seznam“: jaké stránky, články, kategorie, menu, formulář a anketu vytvořit |
| `content/stranky/*.html` | texty 9 stránek |
| `content/prispevky/*.html` | texty 4 novinek |
| `content/sources.json` | popisky, alt texty a zdroje obrázků |
| `content/gallery/*.webp` | 12 obrázků galerie |

### 7.3 Co plugin udělá a v jakém pořadí

1. **Nastavení** – hezké adresy (`/studio/` místo `/?page_id=5`), český formát data, vypne komentáře.
2. **Kategorie** – Zaklínač, Cyberpunk, Studio.
3. **Obrázky** – nahraje 12 obrázků do Médií a vyplní jejich popisky.
4. **Formulář a anketa** – vytvoří je v pluginu Forminator.
5. **Stránky** – vytvoří 9 stránek. Do Galerie vloží obrázky, do Kontaktu formulář a anketu.
6. **Novinky** – vytvoří 4 články s datem, kategorií, štítky a obrázkem.
7. **Úvodní stránka** – nastaví, že úvod je stránka „Úvod“ a články jsou na stránce „Novinky“.
8. **Menu** – vytvoří Hlavní menu i s podmenu a odkazy ven.
9. **Doplnění** – kdyby formulář vznikl později než stránka Kontakt, doplní ho tam.
10. **Úklid** – smaže ukázkový článek „Ahoj všichni!“ a ukázkovou stránku, které má každý nový WordPress.
11. **Dokončení** – obnoví adresy.

### 7.4 Proč nic nezdvojí

Než plugin něco vytvoří, **nejdřív se podívá, jestli to už neexistuje**. Stránku hledá podle adresy, obrázek podle názvu souboru, menu podle názvu. Když to najde, přeskočí to. Takže když plugin spustíte dvakrát, nic se nezdvojí. Je to jako když jdete nakoupit podle seznamu, ale nejdřív se podíváte do lednice, co už doma máte.

### 7.5 Proč běží po částech

Bezplatné hostingy dovolí programu běžet jen pár sekund (Endora 10 sekund). Plugin si proto hlídá čas. Když mu dochází, uloží si, kde skončil, a pokračuje při dalším načtení administrace. V administraci je rámeček **Medailon – instalace obsahu** s tlačítkem **Pokračovat v instalaci**.

## 8. Formulář a anketa (Forminator)

**Forminator** je bezplatný plugin, který umí formuláře a ankety.

**Kontaktní formulář** na stránce Kontakt má pole:

- **Jméno** (povinné),
- **E-mail** (povinný, musí to být platná adresa),
- **Předmět** – výběr: Dotaz / Návrh na článek / Chyba na webu / Jiné,
- **Zpráva** (povinná),
- **Souhlas** se zpracováním osobních údajů s odkazem na pravidla (povinný).

Proti robotům má **honeypot** („hrnec s medem“): skryté pole, které člověk nevidí, ale robot ho vyplní. Takovou zprávu Forminator zahodí.

Po odeslání se ukáže poděkování a zpráva se **uloží do databáze**. Přečtete ji v administraci: **Forminator → Odeslání** (Submissions).

**Anketa** se ptá: „Na kterou novinku od CD PROJEKT RED se těšíte nejvíc?“ Odpovědi: Zaklínač 4, Songs of the Past, Cyberpunk 2, Remake prvního Zaklínače, Project Hadar. Po hlasování se ukáže graf výsledků.

![Kontaktní formulář](screenshots/vyrez-kontakt-1280.png)

## 9. Obsah, obrázky a zdroje

- **Fakta** jsou podle stavu k 12. 12. 2026 a pocházejí z oficiálních tiskových zpráv CD PROJEKT RED. Seznam zdrojů je na stránce Zdroje a info a v souboru `docs/ZDROJE.md`.
- **Obrázky** v galerii jsou zatím **zástupné** – tmavý obrázek s medailonem a nápisem „Sem patří: …“. Nahradit je můžete vlastními snímky z her (fotorežim) nebo oficiálními obrázky z tiskového webu CD PROJEKT RED.
- **Písma** jsou uložená přímo na webu, takže se nic nestahuje od Googlu. Mají svobodnou licenci OFL.
- **Video** je z oficiálního kanálu The Witcher na YouTube, vložené přes `youtube-nocookie.com` (méně sledování).
- **Mapa** je z OpenStreetMap (svobodná mapa, nevyžaduje registraci).

![Galerie](screenshots/vyrez-galerie-1280.png)

## 10. Jak web spustit na vlastním počítači

Na spuštění u sebe nepotřebujete hosting, PHP ani databázi. Používá se **WordPress Playground** – WordPress, který běží celý na vašem počítači.

**Co musí být nainstalované:** Node.js (verze 20 nebo novější). Na tomto počítači už je.

**Postup:**

1. Otevřete složku projektu `Z:\dan-help`.
2. Do adresního řádku průzkumníka napište `powershell` a zmáčkněte Enter. Otevře se černé okno (terminál) rovnou v této složce.
3. Poprvé napište `npm install` a Enter (stáhne potřebné programy, stačí jednou).
4. Napište `npm run web` a Enter.
5. Počkejte 1–3 minuty, až se objeví řádek `Ready! WordPress is running on http://127.0.0.1:9400`.
6. Otevřete prohlížeč a napište adresu `http://127.0.0.1:9400`. Web je hotový i s obsahem.
7. Administrace je na `http://127.0.0.1:9400/wp-admin/` – jste přihlášení automaticky.
8. Až skončíte, v terminálu zmáčkněte **Ctrl+C**.

**Pozor:** lokální web si nic nepamatuje. Po vypnutí se vše smaže a při dalším spuštění se vytvoří znovu. Lokálně se po odeslání formuláře může místo poděkování ukázat chyba – je to kvůli malé databázi SQLite. Na skutečném hostingu s MySQL to funguje.

## 11. Jak web nahrát na internet (hosting)

**Hosting** je pronájem místa na serveru, kde bude web pořád zapnutý a dostupný všem. K nahrání potřebujete jen dva soubory ze složky `dist/`:

- `dist/medailon.zip` – šablona,
- `dist/medailon-setup.zip` – instalační plugin.

### 11.1 Webzdarma.cz

1. Zaregistrujte se na **webzdarma.cz** a založte web (dostanete adresu zdarma).
2. V administraci Webzdarma nastavte **PHP 8.1 nebo novější** (starší nebude fungovat).
3. Založte **databázi MySQL** a opište si: název databáze, uživatele, heslo a server.
4. Opište si i **údaje k FTP**: server, uživatel, heslo.
5. Stáhněte český WordPress z `https://cs.wordpress.org/download/` a rozbalte ho.
6. Stáhněte a nainstalujte program **WinSCP** nebo **FileZilla** (přenáší soubory na server).
7. V programu se připojte údaji k FTP.
8. Nahrajte **obsah** složky `wordpress` (ne složku samotnou) do hlavní složky webu.
9. Otevřete adresu svého webu. Spustí se instalace WordPressu:
   - vyberte češtinu,
   - vyplňte údaje databáze z bodu 3,
   - název webu: **Medailon**,
   - uživatelské jméno: **ne** „admin“, vymyslete jiné,
   - heslo: dlouhé a silné, uložte si ho bezpečně (ne do projektu),
   - váš e-mail.
10. Pokračujte částí **11.3 Společný postup**.

Kdyby web hlásil „kritickou chybu“ nebo byl bílý, Webzdarma má možná málo paměti. Pak použijte Endoru.

### 11.2 Endora.cz

1. Na **endora.cz** si založte účet a bezplatný tarif **FREE**. Pozor: FREE potřebuje **vlastní doménu** (např. `medailon.cz`), kterou si koupíte zvlášť.
2. V administraci Endory nainstalujte **WordPress na 1 klik**. Vyplňte název, jiné jméno než „admin“ a silné heslo.
3. Zkontrolujte, že web běží na PHP 8.1 nebo novějším.
4. Pokračujte částí **11.3 Společný postup**.

### 11.3 Společný postup (na každém hostingu)

1. Přihlaste se do administrace: adresa webu + `/wp-admin/`.
2. **Forminator:** Pluginy → Instalace pluginů → do hledání napište „Forminator“ → **Instalovat** → **Aktivovat**.
3. **Šablona:** Vzhled → Šablony → **Přidat novou** → **Nahrát šablonu** → vyberte `dist/medailon.zip` → **Instalovat** → **Aktivovat**.
4. **Plugin s obsahem:** Pluginy → Instalace pluginů → **Nahrát plugin** → vyberte `dist/medailon-setup.zip` → **Instalovat** → **Aktivovat**.
5. Nahoře se objeví rámeček **Medailon – instalace obsahu**. Když u všech kroků není „hotovo“, klikejte na **Pokračovat v instalaci**, dokud nebude.
6. **Vaše jméno:** Vzhled → Přizpůsobit → **Školní projekt** → napište jméno a příjmení → **Publikovat**.
7. Otevřete web a projděte všechny stránky.
8. Plugin `medailon-setup` už nepotřebujete: Pluginy → Deaktivovat → Smazat. Obsah zůstane.

### 11.4 Když něco nejde

| Problém | Co udělat |
|---|---|
| zip nejde nahrát (je moc velký, „odkaz vypršel“) | rozbalte zipy u sebe a přes FTP nahrajte složku `medailon` do `wp-content/themes/` a složku `medailon-setup` do `wp-content/plugins/`; pak je aktivujte |
| instalace obsahu se zastaví | klikněte na **Pokračovat v instalaci** |
| na stránce Kontakt je „Sem patří kontaktní formulář“ | Forminator není aktivní; aktivujte ho a načtěte administraci znovu |
| stránky hlásí „nenalezeno“ (404) | Nastavení → Trvalé odkazy → **Uložit změny** |
| chybí menu | Vzhled → Menu → zaškrtněte umístění „Hlavní menu“ → Uložit |
| bílá stránka nebo „kritická chyba“ | zkontrolujte, že je PHP 8.1 nebo novější |

### 11.5 Bezpečnost

- Heslo silné a jedinečné, uživatel jiný než „admin“.
- Hesla **nikdy** nedávejte do projektu ani na GitHub.
- Zapněte HTTPS (zámeček v prohlížeči), většina hostingů ho má zdarma.
- Pravidelně aktualizujte WordPress a pluginy (Nástěnka → Aktualizace).

## 12. Jak web upravovat

**Upravit stránku:** Stránky → najeďte na stránku → **Upravit** → přepište text → **Aktualizovat**.

**Přidat novinku:** Příspěvky → **Přidat nový** → napište nadpis a text → vpravo vyberte **kategorii**, přidejte **štítky** a **náhledový obrázek** → **Publikovat**. Článek se sám objeví na úvodu i v Novinkách.

**Vyměnit obrázek v galerii:** otevřete stránku Galerie → klikněte na obrázek → **Nahradit** → nahrajte nový → vyplňte **alternativní text** (co je na obrázku) a **popisek** se zdrojem.

**Upravit menu:** Vzhled → Menu → položky přetahujte myší. Odsazením doprava vznikne podpoložka.

**Přečíst zprávy z formuláře:** Forminator → **Odeslání**. Výsledky ankety: Forminator → **Ankety**.

## 13. Pomocné programy ve složce `scripts/`

Jsou v Pythonu. Pro běžné používání webu je nepotřebujete, slouží ke kontrole a k sestavení.

| Příkaz | Co dělá |
|---|---|
| `python scripts/sestav_zipy.py` | zabalí šablonu a plugin do zipů v `dist/` |
| `python scripts/doplnit_udaje.py --autor "Jméno Příjmení" --trida "3.B"` | doplní jméno a třídu do všech souborů |
| `python scripts/sestav_pdf.py docs/PRUVODCE.md PRUVODCE.pdf` | vytvoří toto PDF |
| `python scripts/test_webu.py` | automaticky vyzkouší menu, hledání, galerii, formulář, anketu (web musí běžet) |
| `python scripts/validace.py` | zkontroluje HTML a CSS validátorem W3C |
| `python scripts/kontrola_odkazu.py` | zkontroluje, že žádný odkaz nevede do prázdna |
| `python scripts/screenshoty.py` | nafotí všechny stránky na mobilu, tabletu a počítači |
| `python scripts/kontrola_komentaru.py` | zkontroluje, že v kódu nejsou komentáře (chtělo to zadání) |
| `python scripts/vytvor_obrazky.py` | vytvoří zástupné obrázky galerie |

**Co kontroly ukázaly:** všech 26 automatických testů prošlo, validátor nenašel v mé šabloně žádnou chybu, žádný odkaz nevede do prázdna a na žádné šířce obrazovky web nepřetéká do strany.

## 14. Kde je splněné zadání

| Bod zadání | Kde je splněný | Jak to ukázat učiteli |
|---|---|---|
| redakční systém na hostingu | WordPress | otevřít `/wp-admin/` a přihlásit se |
| HTML5 a CSS3 | celá šablona | Ctrl+U (zdrojový kód) → `<!DOCTYPE html>`, `<header>`, `<nav>`, `<main>`, `<footer>` |
| aspoň 5 propojených stránek | 9 stránek + 4 novinky | proklikat menu a rámečky „Pokračujte dál“ |
| menu se stránkami | Hlavní menu | najet myší na „Hry“; na mobilu tlačítko Menu |
| aspoň 3 odkazy na cizí weby | Oficiální weby: CD PROJEKT RED, The Witcher, Cyberpunk 2077, GOG | kliknout – otevřou se v novém panelu, mají ↗ |
| aspoň 2 úrovně nadpisů | `h1`, `h2`, `h3` | Ctrl+U → Ctrl+F → `<h2` |
| text v odstavcích | všechny stránky | Ctrl+U → `<p>` |
| víceúrovňový seznam | Zaklínač 4 („Co zatím víme“, 3 úrovně), Cyberpunk a budoucnost | ukázat na stránce, v kódu vnořené `<ul>` a `<ol>` |
| tabulka 5×5 se sloučenými buňkami | Sága Zaklínač (6 sloupců, 9 her) | Ctrl+U → hledat `rowspan` a `colspan` |
| iframe | video na Zaklínač 4, mapa na Studio | pustit video, posunout mapou |
| fotogalerie | Galerie | kliknout na obrázek → zvětší se, Esc zavře |
| kontaktní formulář | Kontakt | odeslat zprávu → Forminator → Odeslání |
| další nápady | vyhledávání, anketa, novinky, časová osa, stránka 404, tlačítko Nahoru | hledat „Ciri“, hlasovat, napsat špatnou adresu |
| responzivita | celý web | F12 → Ctrl+Shift+M → zvolit šířku telefonu |

### 14.1 Tabulka se sloučenými buňkami podrobně

```html
<tr>
	<th scope="col" rowspan="2">Série</th>
	<th scope="colgroup" colspan="2">Vydání</th>
</tr>
```

- `colspan="2"` – buňka je **široká přes dva sloupce** (nadpis „Vydání“ je nad sloupci „Rok“ a „Platformy“),
- `rowspan="2"` – buňka je **vysoká přes dva řádky**,
- v těle tabulky je „Zaklínač“ přes 7 řádků, engine „REDengine 3“ přes 4 řádky a „Geralt z Rivie“ přes 6 řádků,
- `<caption>` je nadpis tabulky, `<thead>` hlavička, `<tbody>` tělo, `<tfoot>` patička se zdroji,
- `scope` říká čtečce pro nevidomé, ke kterým buňkám nadpis patří.

![Tabulka se sloučenými buňkami](screenshots/vyrez-saga-zaklinac-1280.png)

### 14.2 Iframe podrobně

```html
<iframe src="https://www.youtube-nocookie.com/embed/9m71sMCwWFU"
	title="The Witcher 4 – World on the Brink"
	loading="lazy" allowfullscreen></iframe>
```

- **iframe** je „okno do jiné stránky“ – uvnitř mojí stránky běží kus YouTube nebo mapy,
- `src` – adresa, co se má v okně ukázat,
- `title` – popis pro čtečky pro nevidomé,
- `loading="lazy"` – načte se, až k němu sjedete (stránka je rychlejší),
- `allowfullscreen` – video jde pustit přes celou obrazovku.

### 14.3 Responzivita

![Úvodní stránka na mobilu](screenshots/vyrez-uvod-375.png)

Na mobilu se menu schová za tlačítko, karty se seřadí pod sebe, písmo se zmenší a tabulka se dá posouvat do strany prstem.

## 15. Otázky u obhajoby a odpovědi

**Co je redakční systém?**
Program na serveru, ve kterém se obsah webu upravuje v administraci bez psaní HTML. Já používám WordPress.

**Proč WordPress?**
Je nejrozšířenější, zdarma, česky a dá se ovládat bez programování.

**Jak WordPress funguje?**
Je napsaný v PHP. Obsah ukládá do databáze MySQL. Když návštěvník otevře stránku, WordPress vezme obsah z databáze, šablona z něj udělá HTML a to se pošle do prohlížeče.

**Co je šablona?**
Soubory, které určují vzhled webu. Moje šablona se jmenuje Medailon a napsal jsem ji sám v PHP, HTML5 a CSS3.

**Co je plugin?**
Doplněk, který přidá funkci. Používám Forminator (formulář a anketa) a svůj plugin medailon-setup (vytvoří obsah).

**Co je háček (hook)?**
Místo ve WordPressu, kam se dá připojit vlastní funkce. Třeba `add_action( 'wp_enqueue_scripts', … )` připojí moje CSS a JavaScript.

**Kde je tabulka se sloučenými buňkami?**
Na stránce Sága Zaklínač. `colspan` spojuje buňky vedle sebe, `rowspan` pod sebou.

**Kde je víceúrovňový seznam?**
Na stránce Zaklínač 4 – „Co zatím víme“ má tři úrovně.

**Jak funguje iframe?**
Vloží do stránky jinou stránku – video z YouTube a mapu z OpenStreetMap.

**Jak funguje galerie?**
Je to blok Galerie z WordPressu se zapnutým zvětšením po kliknutí (lightbox).

**Kam se ukládají zprávy z formuláře?**
Do databáze WordPressu. V administraci jsou ve Forminator → Odeslání.

**Jak je web responzivní?**
CSS je psané nejdřív pro mobil a media queries ho rozšiřují pro větší obrazovky (600, 900, 1200 px). Grid sám mění počet sloupců a `clamp()` velikost písma.

**Co je CSS proměnná?**
Pojmenovaná hodnota, třeba `--gold` pro zlatou. Když ji změním na jednom místě, změní se všude.

**K čemu je JavaScript na vašem webu?**
Otevírá menu na mobilu, podmenu, zavírá je klávesou Esc a ovládá tlačítko Nahoru.

**Jak je web přístupný (pro lidi s postižením)?**
Odkaz Přeskočit na obsah, viditelný rámeček při ovládání klávesnicí, menu ovladatelné klávesnicí, popisky formuláře, alt texty obrázků, dobrý kontrast a vypnutí animací pro lidi, kterým pohyb vadí.

**Proč v kódu nejsou komentáře?**
Chtělo to zadání. Vysvětlení jsou v dokumentaci.

**Smíte používat názvy a obrázky her?**
Web je nekomerční fanouškovské dílo podle pravidel CD PROJEKT RED pro fanoušky a na každé stránce má prohlášení, že není oficiální. Obrázky jsou zatím zástupné.

**Jak jste zajistili bezpečnost?**
Silné heslo, jiný uživatel než admin, hesla nejsou na GitHubu, výstupy v šabloně jsou ošetřené (`esc_html`, `esc_url`) a odkazy ven mají `rel="noopener"`.

**Co se stane, když zadám adresu, která neexistuje?**
Ukáže se vtipná stránka 404 „Tahle stezka nikam nevede“ s vyhledáváním.

![Stránka 404](screenshots/vyrez-404-1280.png)

## 16. Slovníček

| Slovo | Co znamená |
|---|---|
| **administrace** | zákulisí webu na adrese `/wp-admin/`, kde se web upravuje |
| **alt text** | popis obrázku pro nevidomé a pro případ, že se obrázek nenačte |
| **blok** | jeden kousek obsahu v editoru WordPressu (odstavec, nadpis, obrázek) |
| **CMS / redakční systém** | program pro správu obsahu webu (WordPress) |
| **CSS** | jazyk pro vzhled stránky |
| **databáze** | uložiště dat (MySQL, MariaDB, SQLite) |
| **doména** | jméno webu, např. `medailon.cz` |
| **Flexbox** | způsob, jak v CSS skládat věci do řady |
| **FTP** | způsob, jak nahrát soubory na server (programy WinSCP, FileZilla) |
| **Grid** | způsob, jak v CSS skládat věci do mřížky |
| **háček (hook)** | místo ve WordPressu, kam se připojí vlastní funkce |
| **honeypot** | skryté pole ve formuláři proti robotům |
| **hosting** | pronájem místa na serveru pro web |
| **HTML** | jazyk pro stavbu a obsah stránky |
| **iframe** | okno do jiné stránky uvnitř mojí stránky |
| **JavaScript** | jazyk pro chování stránky v prohlížeči |
| **lightbox** | zvětšení obrázku přes celou obrazovku |
| **media query** | pravidlo CSS „když je okno aspoň tak široké“ |
| **menu** | navigace s odkazy na stránky |
| **PHP** | programovací jazyk, ve kterém je WordPress |
| **plugin** | doplněk do WordPressu |
| **prohlížeč** | Chrome, Firefox, Edge |
| **responzivní** | web, který se přizpůsobí mobilu, tabletu i počítači |
| **server** | počítač, který web „podává“ návštěvníkům |
| **slug** | konec adresy stránky, např. `studio` v `/studio/` |
| **šablona (theme)** | soubory, které určují vzhled webu |
| **zip** | zabalený soubor, ve kterém se šablona a plugin nahrávají |
