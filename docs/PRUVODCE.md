# Medailon – velký průvodce projektem

Školní projekt MSI3 · [Jméno Příjmení] · [třída] · 2026

Tento průvodce vysvětluje **úplně všechno** o webu Medailon, a to tak jednoduše, aby to pochopil i úplný začátečník. Nemusíte umět programovat. Stačí číst postupně od začátku. Každá kapitola navazuje na tu předchozí.

**Jak průvodce číst:**

- Kapitoly 1–3 vysvětlují, co je web, WordPress a databáze. To je základ, který se hodí u obhajoby.
- Kapitoly 4–9 popisují můj projekt: co je v které složce a v kterém souboru.
- Kapitoly 10–13 jsou návody: jak web spustit, jak ho nahrát na internet a jak ho upravovat.
- Kapitoly 14–16 jsou k obhajobě: kde je splněné zadání, otázky a odpovědi a slovníček.
- **Část B (kapitoly 17–30)** je kód: celý obsah každého souboru s čísly řádků a vysvětlením, co dělá který řádek, a slovník všech tříd CSS.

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

# Část B – kód do posledního řádku

## 17. Jak číst kód

### 17.1 Jak vypadá výpis

Každý soubor je vypsaný celý. Vlevo je **číslo řádku**. U výpisu je tabulka, která říká, co dělají jednotlivé řádky. Barvy jen pomáhají číst: klíčová slova, texty a čísla mají každé svou barvu.

### 17.2 PHP v kostce

| Zápis | Co znamená | Příklad |
|---|---|---|
| `<?php … ?>` | začátek a konec kódu PHP uvnitř HTML | `<?php the_title(); ?>` |
| `$jmeno` | **proměnná** – pojmenovaná krabička na hodnotu | `$adresa = 'https://…';` |
| `=` | ulož hodnotu do proměnné | `$a = 5;` |
| `===`, `!==` | je přesně stejné / není stejné | `'' === $autor` |
| `!` | „ne“ (obrácení) | `! have_posts()` = „nejsou žádné příspěvky“ |
| `&&`, `\|\|` | „a zároveň“, „nebo“ | |
| `function nazev( $a ) { … }` | **funkce** – pojmenovaný kus kódu, který jde spustit | |
| `return` | funkce vrátí výsledek a skončí | |
| `array( 'a' => 1 )` | **pole** – seznam hodnot; `=>` přiřazuje hodnotu ke klíči | `array( 'hlavni' => 'Hlavní menu' )` |
| `$pole['klic']` | hodnota z pole podle klíče | `$stranka['slug']` |
| `if ( … ) { … } else { … }` | podmínka: když platí, udělej…, jinak… | |
| `foreach ( $seznam as $polozka )` | pro každou položku seznamu udělej… | |
| `while ( … ) :` … `endwhile;` | dokud platí, opakuj | smyčka WordPressu |
| `echo` | vypiš do stránky | `echo '<p>Ahoj</p>';` |
| `.` | spojení textů | `'Ahoj ' . $jmeno` |
| `a ? b : c` | když a, tak b, jinak c | |
| `??` | „když hodnota chybí, použij tuhle“ | `$x['rel'] ?? ''` |
| `const` | **konstanta** – hodnota, která se nemění | `const MEDAILON_AUTOR = '…';` |
| `class Nazev { … }` | **třída** – balík funkcí (metod) pod jedním jménem | `class Medailon_Instalator` |
| `self::metoda()` | zavolej metodu ze stejné třídy | |
| `public` / `private` / `static` | metodu jde volat zvenku / jen uvnitř třídy / bez vytváření objektu | |

**Ošetření výstupu.** Všechno, co šablona vypisuje do stránky, projde funkcí, která z textu odstraní nebezpečné znaky. Útočník tak nemůže do stránky podstrčit vlastní kód.

| Funkce | Kdy se používá |
|---|---|
| `esc_html()` | běžný text mezi značkami |
| `esc_attr()` | hodnota atributu, např. `content="…"` |
| `esc_url()` | adresa odkazu |
| `sanitize_text_field()` | vyčistí text, který zadal uživatel |

### 17.3 Nejpoužívanější funkce WordPressu

| Funkce | Co dělá |
|---|---|
| `get_header()`, `get_footer()` | vloží `header.php`, `footer.php` |
| `have_posts()`, `the_post()` | je ještě něco k zobrazení? / vezmi to |
| `the_title()`, `the_content()` | vypíše nadpis / text z editoru |
| `the_ID()` | vypíše číslo stránky nebo článku |
| `the_permalink()` | vypíše adresu článku |
| `get_the_date()` | datum článku |
| `post_class()`, `body_class()` | vypíše třídy podle typu obsahu (např. `page`, `post`, `home`) |
| `bloginfo( 'name' )` | název webu (Medailon) |
| `home_url( '/' )` | adresa úvodní stránky |
| `get_template_directory_uri()` | adresa složky šablony |
| `wp_head()`, `wp_footer()` | místo, kam WordPress a pluginy vloží své styly a skripty |
| `wp_nav_menu()` | vypíše menu |
| `get_search_form()` | vloží `searchform.php` |
| `get_template_part()` | vloží kousek šablony ze složky `template-parts` |
| `get_option()`, `update_option()` | přečte / uloží nastavení v databázi (tabulka `wp_options`) |
| `add_action()`, `add_filter()` | připojí funkci na háček |

### 17.4 JavaScript v kostce

| Zápis | Co znamená |
|---|---|
| `const x = …` | proměnná, která se už nezmění |
| `(a, b) => { … }` | **šipková funkce** – krátký zápis funkce |
| `document.querySelector('.trida')` | najdi na stránce první prvek s touto třídou |
| `document.querySelectorAll(…)` | najdi všechny |
| `prvek.addEventListener('click', funkce)` | až někdo na prvek klikne, spusť funkci |
| `prvek.classList.toggle('trida', ano)` | přidej nebo odeber třídu |
| `prvek.setAttribute('aria-expanded', 'true')` | nastav atribut |
| `prvek.focus()` | přesuň na prvek fokus klávesnice |

### 17.5 CSS v kostce

**Selektory** – říkají, na co se pravidlo použije:

| Selektor | Vybere |
|---|---|
| `p` | všechny odstavce |
| `.karta` | prvky s třídou `karta` |
| `#obsah` | prvek s `id="obsah"` |
| `.menu a` | odkazy kdekoli uvnitř `.menu` |
| `.menu > li` | `li`, které jsou **přímo** v `.menu` (ne hlouběji) |
| `a:hover` | odkaz, na kterém je myš |
| `:focus-visible` | prvek vybraný klávesnicí |
| `:focus-within` | prvek, uvnitř kterého je fokus |
| `li:last-child` | poslední `li` |
| `::before`, `::after` | „neviditelný“ prvek před / za obsahem, dá se nakreslit |
| `::marker` | odrážka nebo číslo v seznamu |
| `[aria-expanded="true"]` | prvek s tímto atributem |
| `:not(.x)` | prvek, který **nemá** třídu `x` |
| `:is(p, h2)` | `p` nebo `h2` |
| `:has(> .x)` | prvek, který má přímo uvnitř `.x` |

**Jednotky:**

| Jednotka | Co znamená |
|---|---|
| `px` | pixel |
| `rem` | velikost písma celé stránky (obvykle 16 px); `2rem` = 32 px |
| `em` | velikost písma aktuálního prvku |
| `vw` | 1 % šířky okna |
| `%` | procento rodiče |
| `fr` | díl volného místa v mřížce |
| `ms`, `s` | milisekundy, sekundy (u animací) |

**Pojmenování tříd (BEM).** Třídy jsou česky a mají systém **blok__prvek--varianta**:

- `karta-prispevku` je **blok** (celá karta),
- `karta-prispevku__nadpis` je **prvek** uvnitř bloku (dvě podtržítka),
- `logo--paticka` je **varianta** bloku (dvě pomlčky): logo, ale v patičce.

Podle názvu tak hned víte, kam třída patří.

## 18. `functions.php` řádek po řádku

{{kod:theme/medailon/functions.php}}

| Řádky | Co dělají |
|---|---|
| 1 | `<?php` – začátek kódu PHP. Soubor obsahuje jen PHP, proto se na konci nezavírá. |
| 3 | Konstanta `MEDAILON_AUTOR` – výchozí jméno autora. Skript `doplnit_udaje.py` sem napíše skutečné jméno. |
| 5 | Začátek funkce `medailon_nastaveni` – co šablona umí. |
| 6 | `title-tag` – WordPress sám napíše `<title>` (název v záložce prohlížeče). |
| 7 | `post-thumbnails` – články mohou mít náhledový obrázek. |
| 8 | `responsive-embeds` – vložená videa se přizpůsobí šířce obrazovky. |
| 9 | `html5` – WordPress bude pro hledání, galerii, popisky, styly a skripty psát moderní HTML5. |
| 10 | Nová velikost obrázku `medailon-karta`: 800 × 450 px, ořezaná (`true`) na poměr 16 : 9. Používají ji karty novinek. |
| 11 | Zaregistruje místo pro menu: klíč `hlavni`, v administraci se jmenuje „Hlavní menu“. |
| 13 | Háček `after_setup_theme` – funkce se spustí hned po načtení šablony. |
| 15–17 | `medailon_verze` – přečte číslo verze ze `style.css`. Přidá se k adrese CSS a JS (`?ver=1.0.0`). Po změně verze si prohlížeč stáhne nové soubory místo starých z paměti. |
| 19–20 | `medailon_styly_a_skripty`; do `$adresa` uloží adresu složky šablony. |
| 21 | `wp_enqueue_style` – připojí `medailon.css`. Parametry: jméno, adresa, závislosti (žádné), verze. |
| 22–31 | `wp_enqueue_script` – připojí `medailon.js`. `defer` = stáhne se souběžně se stránkou a spustí se, až je HTML hotové. `in_footer` = značka `<script>` bude na konci stránky. |
| 33 | Háček `wp_enqueue_scripts` – správné místo pro připojování stylů a skriptů. |
| 35–43 | `medailon_predneseni_pisem` – pro dvě hlavní písma vypíše `<link rel="preload">`: prohlížeč je začne stahovat hned, ne až když je najde v CSS. `crossorigin` je u písem povinné. |
| 44 | Háček `wp_head` s prioritou 2 = vypíše se v `<head>` skoro na začátku. |
| 46–49 | `medailon_autor` – přečte jméno z Přizpůsobení (`get_theme_mod`). `trim` odstraní mezery. Když je prázdné, vrátí konstantu z řádku 3. |
| 51–54 | `medailon_meta_autor` – vypíše `<meta name="author" content="…">`. Priorita 1 = úplně první v `<head>`. |
| 56–80 | `medailon_prizpusobeni` – do Vzhled → Přizpůsobit přidá sekci „Školní projekt“ (`add_section`), uloženou hodnotu `medailon_autor` s čištěním textu (`add_setting`) a textové políčko „Jméno a příjmení autora“ (`add_control`). Háček `customize_register`. |
| 82–84 | `medailon_je_hlavni_menu` – pozná, jestli jde o menu v hlavičce (má `menu_id` `menu-hlavni`), nebo v patičce. |
| 86–88 | `medailon_je_externi` – pozná odkaz ven: v menu má nastavené „otevřít v novém okně“ (`_blank`). |
| 90–97 | `medailon_atributy_odkazu` – k odkazům ven přidá do `rel` slovo `noopener`. Nová záložka pak nemůže ovládat tu původní (bezpečnost). `preg_split` rozdělí text na slova, `array_unique` odstraní duplicity, `implode` je spojí zpět. Filtr `nav_menu_link_attributes`; `10, 2` = priorita 10, funkce dostane 2 parametry. |
| 99–105 | `medailon_titulek_polozky` – k názvu odkazu ven připojí šipku ↗ (`aria-hidden` = čtečka ji nečte) a skrytý text „(otevře se v novém okně)“ pro čtečky. |
| 107–116 | `medailon_prepinac_podmenu` – když má položka hlavního menu podpoložky (třída `menu-item-has-children`), přidá za odkaz tlačítko `podmenu-prepinac` se skrytým textem „Podmenu Hry“. `wp_strip_all_tags` odstraní z názvu HTML. Filtr `walker_nav_menu_start_el` = HTML jedné položky menu. |
| 118–121 | `medailon_id_polozky` – v patičce dá položkám prázdné `id`. Menu je na stránce dvakrát a dvě stejná `id` jsou chyba HTML. |
| 123–126 | Úryvek článku končí `…` místo `[...]`. |
| 128–131 | Úryvek má 28 slov (výchozí je 55). |
| 133–136 | Nadpis archivu bez předpony „Kategorie:“ – ukáže se jen „Zaklínač“. |
| 138–146 | `medailon_bloky_stranky` – `parse_blocks` rozdělí text stránky na bloky. `array_filter` vyhodí prázdné kousky (jen mezery mezi bloky). `array_values` přečísluje seznam. |
| 147–155 | Bloky před prvním nadpisem (`core/heading`) jdou do `$uvod`, vše od prvního nadpisu do `$zbyle`. |
| 156–159 | `$vykresli` – každý blok převede `render_block` zpět na HTML. Funkce vrátí dva texty: úvod (perex a tlačítka do velkého pruhu) a zbytek. |
| 162–170 | `medailon_logo` – logo v SVG (kreslení čarami). `viewBox` 64 × 64 je plátno. Vnější silný kruh, vnitřní tenký kruh, obrys trojúhelníku, menší vyplněný trojúhelník (průhlednost 0,55) a malé kolečko nahoře – očko na řetízek. `currentColor` = barva textu, takže logo je zlaté. `aria-hidden` a `focusable="false"` – je to ozdoba, čtečka i klávesnice ho přeskočí. |
| 172–175 | `medailon_karty_dotazu` – když nejsou žádné články, vrátí `false` a šablona napíše „nic tu není“. |
| 176–181 | Obal `seznam-karet` a v něm pro každý článek `template-parts/karta-prispevku.php`. |
| 182–189 | `the_posts_pagination` – čísla stránek s českými texty „← Novější“, „Starší →“. |
| 190 | Vrátí `true` = něco se vypsalo. |

## 19. `header.php` řádek po řádku

{{kod:theme/medailon/header.php}}

| Řádky | Co dělají |
|---|---|
| 1 | `<!DOCTYPE html>` – stránka je v HTML5. |
| 2 | `<html lang="cs-CZ" class="no-js">` – jazyk vypíše WordPress, třída `no-js` znamená „zatím bez JavaScriptu“. |
| 3 | `<head>` – neviditelná hlavička. |
| 4 | Kódování znaků UTF-8 (správné české znaky). |
| 5 | `viewport` – na mobilu se stránka zobrazí v šířce telefonu. Bez toho by ji mobil zmenšil jako na počítači. |
| 6 | Malý skript přepíše `no-js` na `js`. CSS tak ví, že JavaScript běží. Bez JavaScriptu zůstane menu rozbalené a web jde pořád používat. |
| 7 | `wp_head()` – WordPress sem vloží `<title>`, odkaz na CSS, předčtení písem, `<meta name="author">` a věci z pluginů. |
| 9 | `<body>` s třídami od WordPressu, např. `home`, `page`, `page-id-12`, `logged-in`, `admin-bar`. |
| 10 | `wp_body_open()` – háček pro pluginy hned za `<body>`. |
| 11 | Odkaz **Přeskočit na obsah** vede na `#obsah`. Je schovaný nad okrajem a objeví se po stisku Tab. |
| 12–13 | Hlavička `<header class="hlavicka">` a vnitřní obal, který omezuje šířku. |
| 14 | Odkaz loga na úvodní stránku; `rel="home"` = odkaz na domovskou stránku webu. |
| 15 | Vypíše SVG logo z `functions.php`. |
| 16–19 | Název webu (`bloginfo( 'name' )` = „Medailon“) a popis pod ním. |
| 21–24 | Tlačítko **Menu** pro mobil. `aria-expanded="false"` = menu je zavřené. `aria-controls` říká, který panel tlačítko ovládá. Uvnitř je ikona (tři čárky) a text „Menu“. |
| 25 | Panel s menu a hledáním. Na mobilu se otevírá tlačítkem, na počítači je vidět pořád. |
| 26 | `<nav>` = navigace; `aria-label` ji pojmenuje pro čtečky. |
| 28–37 | `wp_nav_menu` vypíše menu z místa `hlavni`: bez obalového `<div>` (`container => false`), seznam `<ul>` má `id="menu-hlavni"` a třídu `menu`, nejvýš 2 úrovně, a když menu neexistuje, nevypíše nic. |
| 40 | Vyhledávací formulář ze `searchform.php`. |
| 44 | `<main id="obsah">` – začátek hlavního obsahu. `tabindex="-1"` dovolí na něj přesunout fokus odkazem Přeskočit. `<main>` končí v `footer.php`. |

## 20. `footer.php` řádek po řádku

{{kod:theme/medailon/footer.php}}

| Řádky | Co dělají |
|---|---|
| 1 | Konec hlavního obsahu `</main>` (začal v `header.php`). |
| 2–3 | Patička a vnitřní obal. |
| 4–8 | Menší logo (třída `logo--paticka`) s odkazem na úvod. |
| 9 | Prohlášení, že web není oficiální – vyžadují ho pravidla CD PROJEKT RED pro fanouškovský obsah. |
| 11 | Druhá navigace, pojmenovaná „Odkazy v patičce“. |
| 13–22 | Stejné menu jako nahoře, jen s `id` a třídou `menu-paticka`. |
| 25–29 | Řádek autora: „Školní projekt MSI3 – jméno, 2026“ a odkazy na Zdroje a na Ochranu osobních údajů (`#ochrana-udaju` skočí na nadpis s tímto `id`). |
| 31–33 | Tlačítko **Nahoru**. Šipka je pro čtečky skrytá. |
| 35 | `wp_footer()` – sem WordPress vloží `medailon.js`, skripty Forminatoru a zvětšování obrázků. |
| 36–37 | Konec `<body>` a `<html>`. |

## 21. `front-page.php` – úvodní stránka

{{kod:theme/medailon/front-page.php}}

| Řádky | Co dělají |
|---|---|
| 2 | Hlavička. |
| 3–4 | Smyčka WordPressu: vezmi úvodní stránku. |
| 5 | `medailon_bloky_stranky` rozdělí text na úvod a zbytek. `list( $a, $b ) = …` uloží dva výsledky do dvou proměnných. Názvy začínají `medailon_`, aby se nepletly s proměnnými WordPressu. |
| 7 | `<article>` s `id` „post-číslo“ a třídami od WordPressu plus `uvodni-stranka`. |
| 8–9 | Velký úvodní pruh `hero` a jeho obal. |
| 10 | Velký medailon (ozdoba, skrytá pro čtečky). |
| 11 | Malý červený nápis „Neoficiální fanouškovský web“. |
| 12 | Hlavní nadpis `h1` „Medailon“ a pod ním podnadpis „Svět her CD PROJEKT RED“. |
| 13 | Úvodní text a tlačítka z editoru. |
| 16–18 | Zbytek stránky: karty sekcí, novinky, časová osa, Pokračujte dál. |
| 21–22 | Konec smyčky a patička. |

## 22. `page.php` a `single.php`

{{kod:theme/medailon/page.php}}

| Řádky | Co dělají |
|---|---|
| 2–4 | Hlavička a smyčka. |
| 6 | `<article>` s třídou `clanek`. |
| 7–9 | Hlavička článku s nadpisem `h1`. `the_title` dostane, čím nadpis obalit. |
| 10–12 | Text stránky z editoru. |
| 15–16 | Konec smyčky a patička. |

{{kod:theme/medailon/single.php}}

| Řádky | Co dělají |
|---|---|
| 6 | `<article>` s třídami `clanek` a `clanek--prispevek` (varianta pro novinky). |
| 8–11 | Řádek s datem a kategoriemi. `<time datetime="2025-06-03T18:00:00+02:00">` má datum ve tvaru pro počítače, uvnitř je české datum pro lidi. `the_category( ', ' )` vypíše kategorie oddělené čárkou. |
| 12 | Nadpis. |
| 14–18 | Jen když má článek obrázek: `<figure>` s obrázkem ve velikosti `large`. |
| 19–21 | Text článku. |
| 22–24 | Patička článku se štítky, např. „Štítky: Ciri Kovir“. |
| 27–35 | Odkazy na předchozí a další článek. `%title` WordPress nahradí názvem článku. |

## 23. `home.php`, `archive.php`, `search.php`, `searchform.php`, `404.php`, `index.php`

{{kod:theme/medailon/home.php}}

| Řádky | Co dělají |
|---|---|
| 3 | Zjistí číslo stránky, kterou plugin nastavil jako stránku pro novinky (`page_for_posts`). `(int)` = převeď na celé číslo. |
| 7 | Nadpis = název té stránky („Novinky“); kdyby chyběla, napíše „Novinky“. |
| 9–13 | Úvodní text stránky Novinky. `apply_filters( 'the_content', … )` ho zpracuje stejně jako běžný obsah (bloky, odstavce). |
| 14–16 | Karty článků; když žádné nejsou, věta „Zatím tu nejsou žádné články.“ |

{{kod:theme/medailon/archive.php}}

| Řádky | Co dělají |
|---|---|
| 4 | Nadpis archivu, např. „Zaklínač“ (bez „Kategorie:“ díky `functions.php`). |
| 5 | Popis kategorie (plugin ho vyplnil při vytváření kategorií). |
| 7–9 | Karty článků nebo věta, že tu nic není. |

{{kod:theme/medailon/search.php}}

| Řádky | Co dělají |
|---|---|
| 4 | Nadpis „Výsledky hledání: „Ciri““. `get_search_query()` = co člověk hledal, ošetřené `esc_html`. |
| 5–7 | Počet nalezených výsledků (`found_posts`). |
| 9–14 | Karty výsledků. Když není nic, omluva, rada a nové vyhledávací pole. |

{{kod:theme/medailon/searchform.php}}

| Řádky | Co dělají |
|---|---|
| 1 | `wp_unique_id` vytvoří jedinečné `id` (`hledat-1`, `hledat-2` …). Na stránce 404 jsou dvě hledání a každé potřebuje jiné `id`. |
| 2 | `role="search"` pro čtečky; `method="get"` = hledaný text se přidá do adresy (`/?s=Ciri`). |
| 3 | Popisek „Hledat na webu“; `for` ho spojí s polem (kliknutím na popisek se dostanete do pole). Na počítači je schovaný, čtečka ho přečte. |
| 5 | Pole `type="search"` se jménem `s` – podle něj WordPress pozná hledání. `value` = co už bylo hledáno. `placeholder` = šedá nápověda „Např. Ciri“. `autocomplete="off"` vypne nabídku dřívějších hledání. |
| 6 | Tlačítko **Hledat**. |

{{kod:theme/medailon/404.php}}

| Řádky | Co dělají |
|---|---|
| 2 | Třídy `clanek` a `chyba-404`. |
| 4 | Velké „404“ jen jako ozdoba z písma (skryté pro čtečky). |
| 5 | Nadpis „Tahle stezka nikam nevede“. |
| 8 | Vtipný úvodní text (třída `perex` = větší písmo). |
| 10–14 | Seznam tří cest: úvod, novinky, hledání. |
| 15 | Vyhledávací pole. |

{{kod:theme/medailon/index.php}}

| Řádky | Co dělají |
|---|---|
| 4 | Nadpis = název dokumentu, jak by ho napsal WordPress. |
| 6–8 | Karty, nebo „Nic tu zatím není.“ Tento soubor se na webu prakticky nepoužije, ale WordPress bez něj šablonu nepřijme. |

## 24. `template-parts/karta-prispevku.php` – jedna karta

{{kod:theme/medailon/template-parts/karta-prispevku.php}}

| Řádky | Co dělají |
|---|---|
| 1 | `<article>` s třídou `karta-prispevku`. |
| 2–6 | Obrázek jako odkaz na článek (velikost `medailon-karta`). `tabindex="-1"` a `aria-hidden` – klávesnice i čtečka ho přeskočí, protože stejný odkaz je hned v nadpisu. `alt` je prázdný, obrázek jen doprovází nadpis. |
| 7 | Textová část karty. |
| 8–12 | Datum jen u článků. Ve výsledcích hledání mohou být i stránky a ty datum nemají. |
| 13 | Nadpis `h2` s odkazem. |
| 14 | Úryvek (28 slov a `…`). |
| 15 | Odkaz „Číst dál“. Čtečka přečte „Číst dál: název článku“, aby bylo jasné, kam vede. |

## 25. `assets/js/medailon.js` řádek po řádku

{{kod:theme/medailon/assets/js/medailon.js}}

| Řádky | Co dělají |
|---|---|
| 1, 78 | `(() => { … })();` – funkce, která se hned spustí. Proměnné uvnitř nejsou vidět zvenku a nepletou se s jinými skripty. |
| 2 | Najde tlačítko Menu. |
| 3 | Najde panel s menu podle `id`. |
| 4 | Najde všechna tlačítka podmenu a udělá z nich seznam (`Array.from`). |
| 6–9 | `nastavPodmenu` – u tlačítka nastaví `aria-expanded` na `true`/`false` a položce menu (`parentElement` = rodič, tj. `<li>`) přidá nebo odebere třídu `je-otevrene`. CSS pak podmenu ukáže. |
| 11–17 | `zavriPodmenu` – zavře všechna podmenu kromě jednoho (`krome`). |
| 19–25 | `nastavMenu` – otevře nebo zavře mobilní panel: `aria-expanded` u tlačítka a třída `je-otevreny` u panelu. Když tlačítko nebo panel chybí, nedělá nic. |
| 27–31 | Kliknutí na Menu: když je zavřené, otevře ho, a naopak. |
| 33–39 | Kliknutí na šipku podmenu: zjistí, jestli otevřít, zavře ostatní podmenu a toto přepne. |
| 41–44 | Při stisku klávesy: když to není Esc, nic nedělá. |
| 45 | Najde podmenu, ve kterém je právě fokus (`document.activeElement`). |
| 46 | Zavře všechna podmenu. |
| 47–48 | Fokus vrátí na šipku toho podmenu, aby se uživatel klávesnice neztratil. |
| 49–52 | Jinak, když je otevřené mobilní menu, zavře ho a fokus dá na tlačítko Menu. |
| 55–59 | Kliknutí kdekoli mimo navigaci (`closest('.navigace')` hledá navigaci mezi rodiči) zavře podmenu. |
| 61–62 | Najde tlačítko Nahoru. |
| 63–65 | `aktualizuj` – když je stránka posunutá o víc než 600 px, přidá třídu `je-videt` a tlačítko se objeví. |
| 66 | Spustí `aktualizuj` při každém posunu. `passive: true` = prohlížeč nemusí čekat a posouvání je plynulé. |
| 67 | Spustí ji hned jednou (stránka mohla být už posunutá). |
| 68–69 | Kliknutí na Nahoru: `preventDefault` zruší skok na `#`. |
| 70–71 | Plynulý posun nahoru, pokud uživatel nevypnul animace. |
| 72–75 | Fokus přesune na začátek obsahu, aby klávesnice pokračovala odtud. `preventScroll` = bez dalšího skoku. |

## 26. `assets/css/medailon.css` po částech

Soubor má asi 1 600 řádků. Je rozdělený do částí podle toho, čeho se týkají. U každé části je vysvětlení a celý její kód.

### 26.1 Písma (řádky 1–40)

`@font-face` řekne prohlížeči: „Písmo jménem Cinzel najdeš v souboru `cinzel-variabilni.woff2`.“ Cinzel je **variabilní** písmo – jeden soubor umí všechny tloušťky od 400 do 900. Alegreya Sans má čtyři soubory: normální, kurzíva, tučné a tučná kurzíva. `font-display: swap` = dokud se písmo nestáhne, ukáže se náhradní, aby byl text vidět hned.

{{kod:theme/medailon/assets/css/medailon.css:1-40}}

### 26.2 Proměnné (řádky 41–60)

Všechny barvy, písma, šířky a časy jsou na jednom místě.

| Proměnná | Hodnota | K čemu |
|---|---|---|
| `--bg` | `#121417` | pozadí stránky (tmavá ocel) |
| `--surface` | `#1c2026` | pozadí karet a rámečků |
| `--surface-2` | `#262b33` | o něco světlejší plochy (hlavička tabulky) |
| `--steel` | `#3a414b` | čáry a okraje |
| `--text` | `#ece2cc` | hlavní text (pergamen) |
| `--text-muted` | `#bcb29f` | méně důležitý text (data, popisky) |
| `--accent` | `#a3222a` | červená: tlačítka, proužky |
| `--accent-light` | `#e0525a` | světlejší červená: odrážky, malé nápisy |
| `--gold` | `#d4ad5b` | zlatá: odkazy, nadpisy h2, logo |
| `--gold-dark` | `#8c6d2c` | tmavší zlatá: okraje při najetí |
| `--font-nadpisy` | Cinzel | písmo nadpisů |
| `--font-text` | Alegreya Sans | písmo textu |
| `--sirka` | `72rem` | největší šířka stránky (1 152 px) |
| `--sirka-textu` | `46rem` | největší šířka textu (736 px) – delší řádky se špatně čtou |
| `--mezera` | `clamp(1rem, …, 2rem)` | okraj stránky, roste s oknem |
| `--zaobleni` | `0.5rem` | zaoblení rohů |
| `--stin` | | stín karet |
| `--prechod` | `200ms ease` | délka a průběh přechodů |

{{kod:theme/medailon/assets/css/medailon.css:41-60}}

### 26.3 Základ stránky (řádky 61–159)

- `box-sizing: border-box` – šířka prvku zahrnuje i okraj a vnitřní mezeru (snáz se počítá).
- `html` – plynulé posouvání na kotvy; `scroll-padding-top` = při skoku na nadpis se nadpis neschová pod přilepenou hlavičku.
- `body` – barva pozadí s jemnou červenou září nahoře (`radial-gradient`), písmo, velikost a řádkování 1,65.
- `img, svg, iframe` – nikdy nebudou širší než jejich obal (nepřetečou na mobilu).
- `h1`–`h4` – písmo Cinzel, `text-wrap: balance` = řádky nadpisu budou podobně dlouhé.
- `h1`, `h2`, `h3` – plynulé velikosti přes `clamp()`, `h2` je zlatý.
- `a` – zlaté odkazy s podtržením; při najetí se změní barva.
- `:focus-visible` – zlatý rámeček pro ovládání klávesnicí.

{{kod:theme/medailon/assets/css/medailon.css:61-159}}

### 26.4 Skrytý text a odkaz Přeskočit (řádky 160–189)

- `.screen-reader-text` – text, který na obrazovce není vidět, ale čtečka pro nevidomé ho přečte (velikost 1 × 1 px, oříznutý).
- `.preskocit` – odkaz je posunutý nad horní okraj (`top: -10rem`); když dostane fokus (`:focus`), sjede na `top: 1rem`.

{{kod:theme/medailon/assets/css/medailon.css:160-189}}

### 26.5 Hlavička a logo (řádky 190–277)

- `.hlavicka` – `position: sticky` = při posouvání zůstane přilepená nahoře. Poloprůhledné pozadí, a pokud to prohlížeč umí (`@supports`), rozmazání toho, co je pod ní (`backdrop-filter: blur`).
- `.admin-bar .hlavicka` – když jste přihlášení, je nahoře černý pruh WordPressu; hlavička se posune pod něj.
- `.hlavicka__vnitrek` – Flexbox: logo vlevo, zbytek vpravo, `flex-wrap` = na úzké obrazovce se zalomí.
- `.logo` – logo a text vedle sebe.
- `@keyframes chveni` – animace: otočení o −6° a +6°. Spustí se dvakrát při najetí myší na logo.
- `.logo__popis` – na mobilu skrytý, objeví se od 600 px.

{{kod:theme/medailon/assets/css/medailon.css:190-277}}

### 26.6 Mobilní menu a podmenu (řádky 278–446)

- `.menu-prepinac` – tlačítko Menu. Bez JavaScriptu (`.no-js`) je skryté.
- `.menu-prepinac__ikona` a její `::before`, `::after` – tři vodorovné čárky (hamburger). Když je menu otevřené (`[aria-expanded="true"]`), prostřední čárka zmizí a horní a dolní se otočí o 45° a −45°: vznikne křížek.
- `.hlavni-panel` – zabere celou šířku pod logem. S JavaScriptem je skrytý, dokud nemá třídu `je-otevreny`.
- `.menu` – seznam bez odrážek; položky pod sebou oddělené čárou.
- `.menu .current-menu-item` – aktuální stránka je zlatá a podtržená. `:not(.menu-item-type-custom)` – kromě vlastních odkazů, jako je „Hry“, které vedou na kotvu na úvodu.
- `.externi` – šipka ↗.
- `.podmenu-prepinac` – čtvercové tlačítko 44 × 44 px (pohodlné pro prst). Šipka je otočený roh čtverce (`border-right` a `border-bottom` otočené o 45°); po otevření se otočí nahoru.
- `.menu .sub-menu` – podmenu odsazené s červenou čárou vlevo; s JavaScriptem skryté, dokud položka nemá `je-otevrene`.

{{kod:theme/medailon/assets/css/medailon.css:278-446}}

### 26.7 Hledání a tlačítka (řádky 447–534)

- `.hledani` – mřížka: popisek nad řádkem s polem a tlačítkem.
- `.hledani__pole` – tmavé pole, roztáhne se (`flex: 1`); `::placeholder` = barva šedé nápovědy.
- `.hledani__tlacitko, .wp-block-button__link, .wp-element-button` – jeden společný vzhled pro tlačítko Hledat i tlačítka z editoru: červené, výška aspoň 44 px.
- Při najetí se tlačítko zesvětlí a tlačítka z editoru se zvednou o 2 px.
- `.is-style-outline` – druhý styl tlačítka: průhledné se zlatým okrajem („Prohlédnout galerii“).
- `.wp-block-buttons` – skupina tlačítek vedle sebe se zalamováním.

{{kod:theme/medailon/assets/css/medailon.css:447-534}}

### 26.8 Obsah stránek a článků (řádky 535–689)

- `.obsah` – okraje hlavního obsahu; `:focus` bez rámečku (fokus sem přesouvá jen odkaz Přeskočit).
- `.clanek` – text nejvýš 46rem široký a uprostřed.
- `.clanek__hlavicka` – pod nadpisem čára, přes kterou vede přechod z červené do zlaté.
- `.clanek__meta` – šedý řádek s datem a kategorií.
- `.clanek__obrazek img` – obrázek 16 : 9, oříznutý (`object-fit: cover`), se stínem.
- `.perex` – první, větší odstavec stránky.
- `.obsah-clanku ul, ol` a `li` – odsazení a mezery v seznamech; `::marker` = červené odrážky a zlatá tučná čísla.
- `.co-vime` – větší mezery v seznamu „Co zatím víme“ na stránce Zaklínač 4.
- `.projekty` – číslované projekty na stránce Cyberpunk jako rámečky s červenou čárou; vnořený seznam má písmena (`lower-alpha`: a, b, c).
- `.zdroj` – šedý řádek se zdroji pod čárkovanou čarou na konci stránky.
- `.stitky` – štítky článku jako „pilulky“ (`border-radius: 999px`).
- `.navigace-clanku` – odkazy na předchozí a další článek jako dvě karty.

{{kod:theme/medailon/assets/css/medailon.css:535-689}}

### 26.9 Rámeček Pokračujte dál (řádky 690–713)

Rámeček na konci každé stránky: tmavý přechod, zlatý okraj, odkazy bez odrážek a se šipkou „→“ (`li::before`).

{{kod:theme/medailon/assets/css/medailon.css:690-713}}

### 26.10 Úvodní pruh a úvodní stránka (řádky 714–811)

- `.hero` – velký pruh přes celou šířku. Záporný `margin` (`calc(var(--mezera) * -1)`) ho roztáhne přes okraje stránky. Pozadí jsou dvě záře, červená a zlatá.
- `.hero__medailon` – velký medailon se zlatou září (`drop-shadow`) a animací `vznaseni` (6 s nahoru a dolů, pořád dokola).
- `.hero__stitek` – malý červený nápis velkými písmeny s roztaženými mezerami.
- `.hero__nadpis` – obrovský nadpis s animací `vynoreni` (průhlednost 0 → 1 a posun zespodu).
- `.hero__podnadpis` – zlatý podnadpis na vlastním řádku.
- `.uvodni-stranka .obsah-clanku` – na úvodu je obsah širší (72rem), ale odstavce a nadpisy zůstávají v šířce textu (46rem).

{{kod:theme/medailon/assets/css/medailon.css:714-811}}

### 26.11 Karty sekcí a nejnovější novinky (řádky 812–905)

- `.karty` – mřížka karet s automatickým počtem sloupců. Druhý selektor řeší, že klasická šablona vkládá kolem obsahu skupiny ještě `div` `wp-block-group__inner-container`; mřížka se pak použije na něj.
- `.karta` – karta s červeným proužkem nahoře; při najetí nebo fokusu se zvedne o 4 px a proužek zezlátne.
- `.karta h3 a::after` – neviditelná vrstva přes celou kartu: kliknout jde kamkoli na kartu.
- `.wp-block-latest-posts` – blok WordPressu „Nejnovější příspěvky“ jako mřížka karet. `order` přeskládá pořadí: datum nahoru, pak nadpis, pak úryvek. Selektor je zdvojený (`.a.a`), aby měl větší váhu než styly WordPressu.

{{kod:theme/medailon/assets/css/medailon.css:812-905}}

### 26.12 Časová osa (řádky 906–961)

- `.casova-osa` – seznam bez odrážek, odsazený vlevo.
- `::before` na seznamu – svislá čára s přechodem ze zlaté do červené.
- `li` – každá událost je rámeček; jeho `::before` je kolečko na čáře. Při najetí kolečko zčervená a zvětší se.
- `li > strong` – rok velkým zlatým písmem.
- `li:last-child` – poslední událost (budoucnost) má zlatý okraj.

{{kod:theme/medailon/assets/css/medailon.css:906-961}}

### 26.13 Karty článků (řádky 962–1021)

- `.seznam-karet` – mřížka karet; na mobilu 1 sloupec, od 600 px 2, od 1200 px 3.
- `.karta-prispevku` – karta s obrázkem nahoře; `overflow: hidden` ořízne obrázek do zaoblených rohů.
- `.karta-prispevku__obrazek img` – 16 : 9; při najetí na kartu se lehce přiblíží (`scale(1.04)`).
- Ostatní třídy – vnitřní mezery, velikost nadpisu, šedý úryvek, tučné „Číst dál“.

{{kod:theme/medailon/assets/css/medailon.css:962-1021}}

### 26.14 Stránkování, „nic nenalezeno“ a 404 (řádky 1022–1066)

- `.pagination` – čísla stránek jako malá tlačítka; aktuální (`.current`) je červené.
- `.nic-nenalezeno` – rámeček s červenou čarou vlevo.
- `.chyba-404__kod` – obří „404“ jen jako obrys písmen (`-webkit-text-stroke`) s průhlednou výplní.

{{kod:theme/medailon/assets/css/medailon.css:1022-1066}}

### 26.15 Video a mapa (řádky 1067–1091)

`iframe` má plnou šířku a poměr 16 : 9 (`aspect-ratio`), takže se na každé obrazovce správně zmenší. Popisek pod ním je menší a šedý.

{{kod:theme/medailon/assets/css/medailon.css:1067-1091}}

### 26.16 Tabulka (řádky 1092–1161)

- `.tabulka-obal` – `overflow-x: auto` = na úzkém displeji jde tabulku posouvat do strany a nerozbije stránku.
- `.tabulka-her` – nejmenší šířka 44rem; `border-collapse` spojí čáry sousedních buněk.
- `caption` – zlatý nadpis tabulky.
- `thead th` – tmavší hlavička; `th[colspan]` (sloučené přes sloupce) je vycentrované.
- `th[scope="rowgroup"]` – buňky „Zaklínač“ a „Cyberpunk“ mají červený nádech.
- `tr:hover` – řádek pod myší se zvýrazní.
- `td[rowspan]` – buňky sloučené přes řádky jsou svisle uprostřed a mají šedý nádech.
- `tfoot td` – zdroj pod tabulkou menším písmem.

{{kod:theme/medailon/assets/css/medailon.css:1092-1161}}

### 26.17 Citace (řádky 1162–1176)

Citát v rámečku se zlatou čarou vlevo; podpis (`footer`) je menší a šedý.

{{kod:theme/medailon/assets/css/medailon.css:1162-1176}}

### 26.18 Galerie a zvětšení obrázků (řádky 1177–1205)

- `.wp-block-gallery` – mezery mezi obrázky.
- `.wp-block-image img` – obrázky 16 : 9 se zaoblenými rohy; při najetí se zesvětlí (`brightness`).
- `.wp-lightbox-overlay .scrim` – tmavé pozadí za zvětšeným obrázkem (`!important` přebije barvu z WordPressu).
- `.close-button` – barva křížku pro zavření.

{{kod:theme/medailon/assets/css/medailon.css:1177-1205}}

### 26.19 Formulář a anketa (řádky 1206–1297)

Formulář a anketu vytváří Forminator. Protože mají vypnutý vlastní vzhled (`form-style: none`), dostanou vzhled odsud:

- rámeček kolem formuláře a ankety,
- světlé popisky a červená hvězdička u povinných polí,
- tmavá pole s výškou aspoň 44 px; zpráva má výšku aspoň 9rem,
- červené tlačítko Odeslat,
- chybové hlášky světle červené, poděkování ve zlatém rámečku.

{{kod:theme/medailon/assets/css/medailon.css:1206-1297}}

### 26.20 Patička (řádky 1298–1363)

- `.paticka` – nejtmavší pozadí a červená linka nahoře.
- `.paticka__vnitrek` – mřížka; od 600 px dva sloupce (značka a menu v poměru 1 : 2).
- `.menu-paticka` – menu jako mřížka sloupců; položka s podmenu zabere výšku 3 řádků (`grid-row: span 3`).
- `.paticka__autor` – řádek autora přes celou šířku, oddělený čarou.

{{kod:theme/medailon/assets/css/medailon.css:1298-1363}}

### 26.21 Tlačítko Nahoru (řádky 1364–1393)

- `position: fixed` – je pořád v pravém dolním rohu okna.
- S JavaScriptem je neviditelné a posunuté dolů, dokud nemá třídu `je-videt`; pak plynule vyjede.

{{kod:theme/medailon/assets/css/medailon.css:1364-1393}}

### 26.22 Od 600 px a od 783 px (řádky 1394–1430)

- `@media (min-width: 600px)` – na velkém telefonu: objeví se popis loga, novinky ve 2 sloupcích, navigace článků ve 2 sloupcích, patička ve 2 sloupcích.
- `@media (min-width: 783px)` – pruh administrace WordPressu je od této šířky nižší (32 px místo 46 px), tak se o tolik posune hlavička.

{{kod:theme/medailon/assets/css/medailon.css:1394-1430}}

### 26.23 Od 900 px – menu pro počítač (řádky 1431–1550)

- Tlačítko Menu zmizí a panel je vidět pořád, vedle loga.
- Popisek hledání se skryje (čtečka ho přečte), pole je úzké a po kliknutí se rozšíří z 9rem na 13rem.
- Menu je vodorovné (Flexbox).
- Podmenu je **rozbalovací**: visí pod položkou (`position: absolute; top: 100%`), je průhledné a neviditelné a ukáže se při najetí myší (`:hover`), při fokusu klávesnice (`:focus-within`) nebo po kliknutí na šipku (`je-otevrene`). Poslední podmenu (Oficiální weby) se zarovná doprava, aby nevyjelo z okna.
- `transition-duration: 200ms, 200ms, 0s` – průhlednost a posun se mění 200 ms, viditelnost okamžitě, aby se na odkazy v podmenu dalo hned skočit klávesou Tab.

{{kod:theme/medailon/assets/css/medailon.css:1431-1550}}

### 26.24 Od 1200 px, omezení pohybu a tisk (řádky 1551–1596)

- `@media (min-width: 1200px)` – větší logo a menu, širší pole hledání, novinky ve 3 sloupcích.
- `@media (prefers-reduced-motion: reduce)` – když má uživatel v systému zapnuté „omezit pohyb“, všechny animace a přechody trvají 0,01 ms (prakticky zmizí).
- `@media print` – při tisku se skryje hlavička, tlačítko Nahoru, menu v patičce a odkaz Přeskočit; pozadí je bílé a text černý.

{{kod:theme/medailon/assets/css/medailon.css:1551-1596}}

## 27. Slovník všech tříd

Tabulky obsahují **všechny třídy**, které se na webu objeví: moje vlastní, třídy od WordPressu a třídy od Forminatoru. Ve sloupci „Kde“ je soubor nebo místo, kde třída vzniká.

### 27.1 Hlavička a menu

| Třída | Kde | Co dělá |
|---|---|---|
| `preskocit` | `header.php` | odkaz Přeskočit na obsah, viditelný jen při fokusu |
| `hlavicka` | `header.php` | celá hlavička, přilepená nahoře |
| `hlavicka__vnitrek` | `header.php` | vnitřní obal hlavičky, omezuje šířku, Flexbox |
| `logo` | `header.php`, `footer.php` | odkaz s logem a názvem |
| `logo__medailon` | `functions.php` (SVG) | obrázek medailonu, chvění při najetí |
| `logo__text` | `header.php` | obal názvu a popisu pod sebou |
| `logo__nazev` | `header.php`, `footer.php` | nápis „Medailon“ písmem Cinzel |
| `logo__popis` | `header.php` | „Fanouškovský web o hrách CD PROJEKT RED“, od 600 px |
| `logo--paticka` | `footer.php` | menší varianta loga v patičce |
| `menu-prepinac` | `header.php` | tlačítko Menu na mobilu |
| `menu-prepinac__ikona` | `header.php` | ikona tří čárek, mění se v křížek |
| `menu-prepinac__text` | `header.php` | text „Menu“ (bez vlastního stylu) |
| `hlavni-panel` | `header.php` | panel s menu a hledáním |
| `navigace` | `header.php` | `<nav>` hlavního menu; JavaScript podle ní pozná kliknutí mimo menu |
| `menu` | `header.php` (`menu_class`) | seznam položek hlavního menu |
| `sub-menu` | WordPress | vnořený seznam podmenu |
| `menu-item` | WordPress | každá položka menu |
| `menu-item-has-children` | WordPress | položka, která má podmenu (Hry, Oficiální weby) |
| `menu-item-type-custom` | WordPress | položka s vlastní adresou (Hry, odkazy ven) |
| `current-menu-item` | WordPress | položka stránky, na které právě jste |
| `current-menu-ancestor` | WordPress | rodič aktuální položky (např. Hry, když jste na Zaklínač 4) |
| `externi` | `functions.php` | šipka ↗ u odkazu ven |
| `podmenu-prepinac` | `functions.php` | tlačítko se šipkou pro otevření podmenu |
| `screen-reader-text` | šablona i WordPress | text jen pro čtečky pro nevidomé |
| `hledani` | `searchform.php` | celý vyhledávací formulář |
| `hledani__popisek` | `searchform.php` | popisek „Hledat na webu“ |
| `hledani__radek` | `searchform.php` | řádek s polem a tlačítkem |
| `hledani__pole` | `searchform.php` | textové pole |
| `hledani__tlacitko` | `searchform.php` | tlačítko Hledat |

### 27.2 Obsah, články a karty

| Třída | Kde | Co dělá |
|---|---|---|
| `obsah` | `header.php` | `<main>`, hlavní obsah stránky |
| `clanek` | `page.php`, `single.php`, `home.php` … | obal stránky nebo článku v šířce textu |
| `clanek--prispevek` | `single.php` | varianta pro novinku (větší mezera nahoře) |
| `clanek__hlavicka` | šablony | hlavička s nadpisem a barevnou čarou |
| `clanek__nadpis` | šablony | nadpis `h1` |
| `clanek__meta` | `single.php` | řádek s datem a kategorií |
| `clanek__kategorie` | `single.php` | kategorie článku (bez vlastního stylu) |
| `clanek__obrazek` | `single.php` | velký obrázek článku |
| `clanek__popis` | `archive.php`, `search.php` | popis pod nadpisem |
| `clanek__paticka` | `single.php` | patička článku se štítky (bez vlastního stylu) |
| `obsah-clanku` | šablony | text z editoru |
| `perex` | texty stránek, `404.php` | první, větší odstavec |
| `stitky`, `stitky__nadpis` | `single.php` | štítky článku a slovo „Štítky:“ |
| `navigace-clanku`, `navigace-clanku__smer` | `single.php` | předchozí/další článek a nápis nad názvem |
| `nav-links`, `nav-previous`, `nav-next` | WordPress | obal a dva odkazy navigace článků a stránkování |
| `uvodni-stranka` | `front-page.php` | úvodní stránka (širší obsah) |
| `hero` | `front-page.php` | velký úvodní pruh |
| `hero__vnitrek` | `front-page.php` | obal obsahu pruhu |
| `hero__medailon` | `front-page.php` | velký vznášející se medailon |
| `hero__stitek` | `front-page.php` | „Neoficiální fanouškovský web“ |
| `hero__nadpis` | `front-page.php` | „Medailon“ |
| `hero__podnadpis` | `front-page.php` | „Svět her CD PROJEKT RED“ |
| `seznam-karet` | `functions.php` | mřížka karet článků |
| `karta-prispevku` | `karta-prispevku.php` | jedna karta |
| `karta-prispevku__obrazek` | `karta-prispevku.php` | obrázek karty |
| `karta-prispevku__text` | `karta-prispevku.php` | textová část |
| `karta-prispevku__meta` | `karta-prispevku.php` | datum |
| `karta-prispevku__nadpis` | `karta-prispevku.php` | nadpis |
| `karta-prispevku__vytah` | `karta-prispevku.php` | úryvek |
| `karta-prispevku__dal` | `karta-prispevku.php` | „Číst dál“ |
| `pagination`, `page-numbers`, `current` | WordPress | stránkování, čísla stránek, aktuální stránka |
| `nic-nenalezeno` | `home.php`, `search.php` … | rámeček „nic tu není“ |
| `chyba-404`, `chyba-404__kod` | `404.php` | stránka 404 a obří číslo |

### 27.3 Třídy v textech stránek

Tyto třídy jsou napsané přímo v HTML souborech ve složce `plugin/medailon-setup/content/`. V editoru je najdete u bloku v části **Pokročilé → Další třídy CSS**.

| Třída | Na které stránce | Co dělá |
|---|---|---|
| `karty` | Úvod | mřížka karet sekcí webu |
| `karta` | Úvod | jedna karta s červeným proužkem, celá klikací |
| `casova-osa` | Úvod | svislá časová osa 1994–2028 |
| `co-vime` | Zaklínač 4 | víceúrovňový seznam „Co zatím víme“ |
| `projekty` | Cyberpunk a budoucnost | číslovaný seznam projektů v rámečcích |
| `pokracujte-dal` | všechny stránky | rámeček s odkazy na další stránky |
| `zdroj` | několik stránek | řádek se zdroji na konci |
| `citace` | Studio | citát v rámečku |
| `video`, `video__obal` | Zaklínač 4, Cyberpunk | `<figure>` s videem a jeho obal |
| `mapa`, `mapa__obal` | Studio | `<figure>` s mapou a její obal |
| `tabulka-obal` | Sága Zaklínač | posuvný obal tabulky |
| `tabulka-her` | Sága Zaklínač | tabulka se sloučenými buňkami |
| `medailon-ceka-formular`, `medailon-ceka-anketa` | Kontakt | dočasná věta „Sem patří formulář/anketa“, dokud není Forminator; plugin ji pak nahradí |

### 27.4 Patička

| Třída | Kde | Co dělá |
|---|---|---|
| `paticka` | `footer.php` | celá patička |
| `paticka__vnitrek` | `footer.php` | vnitřní mřížka |
| `paticka__znacka` | `footer.php` | logo a prohlášení (bez vlastního stylu) |
| `prohlaseni` | `footer.php` | „Toto je neoficiální fanouškovské dílo…“ kurzívou |
| `paticka__navigace` | `footer.php` | `<nav>` v patičce |
| `menu-paticka` | `footer.php` | menu v patičce jako mřížka |
| `paticka__autor` | `footer.php` | řádek autora |
| `nahoru` | `footer.php` | tlačítko Nahoru |

### 27.5 Stavové třídy (mění je JavaScript nebo WordPress)

| Třída | Kdo ji přidá | Co znamená |
|---|---|---|
| `no-js` | `header.php` | JavaScript (zatím) neběží – menu je rozbalené |
| `js` | skript v `header.php` | JavaScript běží – menu se otevírá tlačítkem |
| `je-otevreny` | `medailon.js` | mobilní panel menu je otevřený |
| `je-otevrene` | `medailon.js` | podmenu je otevřené |
| `je-videt` | `medailon.js` | tlačítko Nahoru je vidět |
| `admin-bar` | WordPress | jste přihlášení a nahoře je pruh administrace |
| `home`, `page`, `single`, `search`, `error404` … | WordPress (`body_class`) | jaký typ stránky se zobrazuje |

### 27.6 Třídy bloků WordPressu

| Třída | Co to je |
|---|---|
| `wp-block-heading` | nadpis z editoru |
| `wp-block-list` | seznam z editoru |
| `wp-block-group` | skupina bloků (obal) |
| `wp-block-group__inner-container` | vnitřní obal skupiny v klasické šabloně |
| `wp-block-buttons` | skupina tlačítek |
| `wp-block-button`, `wp-block-button__link`, `wp-element-button` | tlačítko a jeho odkaz |
| `is-style-outline` | styl tlačítka „Obrys“ |
| `wp-block-gallery` | galerie |
| `wp-block-image` | obrázek |
| `wp-element-caption` | popisek pod obrázkem |
| `wp-lightbox-overlay`, `scrim`, `close-button` | zvětšený obrázek, tmavé pozadí, křížek |
| `wp-block-latest-posts` | blok Nejnovější příspěvky |
| `wp-block-latest-posts__post-title`, `__post-date`, `__post-excerpt` | jeho nadpis, datum a úryvek |

### 27.7 Třídy Forminatoru

| Třída | Co to je |
|---|---|
| `forminator-ui` | každý formulář a anketa |
| `forminator-custom-form` | kontaktní formulář |
| `forminator-poll` | anketa |
| `forminator-poll-header`, `forminator-poll-body`, `forminator-question` | hlavička, tělo a otázka ankety |
| `forminator-row`, `forminator-field` | řádek a pole formuláře |
| `forminator-label` | popisek pole |
| `forminator-required` | hvězdička povinného pole |
| `forminator-description` | doplňující text pod polem |
| `forminator-checkbox__label`, `forminator-radio-label` | text u zaškrtávátka a u odpovědi ankety |
| `forminator-button` | tlačítko Odeslat / Hlasovat |
| `forminator-error-message` | chyba u pole („Toto pole je povinné“) |
| `forminator-response-message` | zpráva po odeslání |
| `forminator-success`, `forminator-error` | zpráva o úspěchu / o chybě |

## 28. `medailon-setup.php` – hlavní soubor pluginu

{{kod:plugin/medailon-setup/medailon-setup.php}}

| Řádky | Co dělají |
|---|---|
| 2–11 | Hlavička pluginu: název, popis, verze, požadavky (WordPress 6.5+, PHP 8.1+), autor, licence. WordPress ji čte a ukáže v seznamu pluginů. |
| 13–15 | Když soubor někdo otevře přímo v prohlížeči (ne přes WordPress), skončí. `ABSPATH` existuje jen uvnitř WordPressu. |
| 17 | Konstanta s cestou ke složce pluginu. |
| 19 | Načte soubor s třídou instalátoru. |
| 21 | Při aktivaci pluginu spusť `pri_aktivaci`. |
| 23 | Při každém načtení administrace spusť `pokracuj_v_administraci` (dokončí, co se nestihlo). |
| 24 | Do administrace vypiš rámeček se stavem instalace. |
| 25 | Tlačítko v rámečku vede na `admin-post.php?action=medailon_setup`; tento háček ho obslouží. |

## 29. `includes/class-instalator.php` – instalátor

### 29.1 Všechny části třídy

| Řádky | Část | Co dělá |
|---|---|---|
| 3–5 | ochrana | soubor nejde spustit mimo WordPress |
| 7 | `class Medailon_Instalator` | začátek třídy |
| 9 | `VOLBA_STAV` | jméno nastavení v databázi, kde je uložené, které kroky jsou hotové |
| 10 | `VOLBA_ZPRAVY` | jméno nastavení se zprávami pro rámeček (např. „Forminator není aktivní“) |
| 11 | `META_ZDROJ` | skrytá poznámka u stránky nebo obrázku „vytvořil mě plugin ze souboru …“; podle ní plugin pozná svůj obsah |
| 13–25 | `KROKY` | seznam 11 kroků a jejich české názvy pro rámeček |
| 27 | `$konec` | čas, kdy musí instalace přestat |
| 29–40 | `pri_aktivaci` | vynuluje stav a zprávy a spustí instalaci |
| 42–49 | `pokracuj_v_administraci` | když nejde o AJAX, uživatel je správce a instalace není hotová, pokračuje |
| 51–59 | `akce_z_administrace` | tlačítko v rámečku: ověří oprávnění, ověří **nonce** (jednorázový klíč v odkazu proti podvrženým odkazům), spustí instalaci znovu a vrátí na Nástěnku |
| 61–64 | `je_hotovo` | hotovo = všech 11 kroků hotových a žádný nečeká |
| 66–77 | `stav` | načte stav z databáze; když chybí nebo je poškozený, vrátí prázdný |
| 79–105 | `spust` | **srdce instalace** – viz 29.2 |
| 107–113 | `casovy_limit` | zjistí, jak dlouho smí PHP běžet (`max_execution_time`), a odečte 3 s rezervu; nejvýš 20 s, nejméně 3 s |
| 115–117 | `dochazi_cas` | je už po termínu? |
| 119–123 | `zprava` | uloží zprávu pro rámeček (posledních 40, bez opakování) |
| 125–155 | `oznameni` | vypíše rámeček v administraci: zelený, když je hotovo, žlutý, když probíhá; seznam kroků se stavem „hotovo / čeká / zatím ne“; zprávy; tlačítko |
| 157–163 | `obsah` | jednou načte `content/obsah.json` a pamatuje si ho (`static`) |
| 165–171 | `zdroje_obrazku` | totéž pro `content/sources.json` |
| 173–184 | `najdi` | najde stránku nebo článek podle adresy (slug) v jakémkoli stavu; vrátí číslo nebo 0 |
| 186–198 | `krok_nastaveni` | tvar adres `/nazev-stranky/`, datum `12. 12. 2026`, čas `18:30`, týden od pondělí, vypnuté komentáře, 9 článků na stránku, časové pásmo Praha |
| 200–215 | `krok_kategorie` | založí kategorie z `obsah.json`, pokud ještě nejsou |
| 217–229 | `id_obrazku` | najde obrázek v Médiích podle skryté poznámky se jménem souboru |
| 231–233 | `omez_velikosti` | při nahrání se vytvoří jen 3 zmenšeniny (`medium`, `large`, `medailon-karta`) – rychlejší a méně souborů |
| 235–278 | `krok_obrazky` | pro každý obrázek ze `sources.json`: přeskočí, když už je; zkontroluje čas; zkopíruje soubor do `wp-content/uploads` (`wp_upload_bits`); vytvoří položku v Médiích (název a popisek = popisek, popis = zdroj); uloží alternativní text a skrytou poznámku; vytvoří zmenšeniny |
| 280–282 | `forminator_je_aktivni` | existuje třída `Forminator_API`? |
| 284–291 | `existuje_modul` | existuje už formulář nebo anketa s uloženým číslem? |
| 293–301 | `krok_formulare` | bez Forminatoru vrátí „čeká“ a napíše zprávu; jinak vytvoří formulář a anketu |
| 303–405 | `vytvor_formular` | sestaví možnosti předmětu, text souhlasu s odkazem, 5 polí (jméno, e-mail, předmět, zpráva, souhlas), každé pole do vlastního řádku, a zavolá `Forminator_API::add_form` s nastavením (viz 29.3); číslo formuláře uloží |
| 407–440 | `vytvor_anketu` | odpovědi z `obsah.json`, `Forminator_API::add_poll`: tlačítko „Hlasovat“, výsledky po hlasování jako pruhy s počtem hlasů; číslo uloží |
| 442–471 | `blok_galerie` | z obrázků jedné skupiny poskládá blok Galerie: každý obrázek jako blok `wp:image` se zapnutým zvětšením (`lightbox`), alternativním textem a popiskem |
| 473–475 | `blok_shortcode` | obalí krátký kód (shortcode) do bloku |
| 477–481 | `blok_ceka` | odstavec „Sem patří …“ s třídou `medailon-ceka-…` |
| 483–489 | `blok_formulare` | `[forminator_form id="…"]`, nebo odstavec „Sem patří formulář“ |
| 491–497 | `blok_ankety` | `[forminator_poll id="…"]`, nebo odstavec „Sem patří anketa“ |
| 499–517 | `priprav_obsah` | přečte HTML stránky ze složky `content`, značky `{{galerie:…}}`, `{{formular:kontakt}}` a `{{anketa:novinky}}` nahradí bloky; když WordPress běží v podsložce, opraví odkazy `href="/…"` |
| 519–547 | `krok_stranky` | pro každou stránku z `obsah.json`: když neexistuje a je čas, vytvoří ji (název, adresa, obsah, pořadí, bez komentářů) a uloží skrytou poznámku |
| 549–590 | `krok_prispevky` | totéž pro novinky, navíc datum, kategorie, štítky a náhledový obrázek |
| 592–614 | `krok_uvodni` | stránku s `uvodni` nastaví jako úvodní, stránku s `prispevky` jako stránku novinek, stránku s `ochrana_udaju` jako zásady ochrany údajů (původní prázdný koncept od WordPressu dá do koše) |
| 616–637 | `pridej_polozku` | přidá položku menu jednoho ze tří druhů: odkaz na stránku, odkaz ven (nové okno, `noopener`), nebo vlastní adresa na webu |
| 639–666 | `krok_menu` | najde nebo vytvoří menu; když je prázdné, přidá položky i podpoložky; přiřadí ho na místo `hlavni` (i když šablona ještě není aktivní) |
| 668–692 | `krok_doplneni` | když Forminator přibyl později, nahradí na stránce Kontakt věty „Sem patří …“ formulářem a anketou |
| 694–710 | `krok_uklid` | ukázkový článek a stránku nového WordPressu dá do koše, ale jen když nejsou od pluginu |
| 712–715 | `krok_dokonceni` | `flush_rewrite_rules` – WordPress znovu sestaví pravidla adres, aby fungovaly hezké adresy |

### 29.2 Jak pracuje `spust` (řádky 79–105)

1. Spočítá čas konce: teď + časový limit.
2. Načte stav.
3. Vypne filtr **kses**. Ten jinak z obsahu maže „nebezpečné“ HTML, a smazal by tak i `iframe` s videem a mapou.
4. Projde všech 11 kroků po pořadě:
   - hotový krok, který nečeká, přeskočí,
   - když dochází čas, skončí,
   - zavolá metodu `krok_` + název kroku (např. `krok_menu`),
   - výsledek `pozdeji` = krok nestihl vše, příště pokračuje stejným krokem,
   - jinak krok zapíše jako hotový; výsledek `ceka` = hotový, ale čeká na Forminator,
   - po každém kroku stav hned uloží, aby se nic neztratilo.
5. Zapne kses zpátky a stav uloží.

### 29.3 Nastavení formuláře

| Nastavení | Hodnota | Význam |
|---|---|---|
| `form-style` | `none` | bez vzhledu Forminatoru, vzhled dá CSS šablony |
| `honeypot` | `true` | skryté pole proti robotům |
| `custom_sequence_enabled` | `false` | vypnuté číslování zpráv (nepotřebujeme ho a lokální databáze SQLite ho neumí) |
| `enable-ajax` | `true` | odešle se bez znovunačtení stránky |
| `store_submissions` | `1` | zprávy se ukládají do databáze |
| `submission-behaviour` | `behaviour-thankyou` | po odeslání ukázat poděkování |
| `thankyou-message` | z `obsah.json` | text poděkování |
| `custom-submit-text` | „Odeslat zprávu“ | text tlačítka |

### 29.4 Celý kód instalátoru

{{kod:plugin/medailon-setup/includes/class-instalator.php}}

## 30. Obsah v souborech JSON

**JSON** je jednoduchý zápis dat: `{ }` je objekt (klíč a hodnota), `[ ]` je seznam, texty jsou v uvozovkách.

### 30.1 `content/obsah.json`

Obsahuje šest částí: `stranky`, `kategorie`, `prispevky`, `menu`, `formular`, `anketa`.

Jedna stránka:

```json
{"slug": "uvod", "nazev": "Úvod", "soubor": "stranky/uvod.html", "poradi": 1, "uvodni": true}
```

| Klíč | Význam |
|---|---|
| `slug` | konec adresy (`/uvod/`) |
| `nazev` | nadpis stránky |
| `soubor` | HTML soubor s textem |
| `poradi` | pořadí mezi stránkami |
| `uvodni` | tato stránka bude úvodní |
| `prispevky` | (u Novinek) na této stránce budou články |
| `ochrana_udaju` | (u Zdrojů) zásady ochrany osobních údajů |

Jedna novinka:

```json
{"slug": "tech-demo-zaklinace-4-v-unreal-engine-5",
 "nazev": "Tech demo Zaklínače 4 v Unreal Engine 5",
 "soubor": "prispevky/tech-demo-zaklinace-4-v-unreal-engine-5.html",
 "datum": "2025-06-03 18:00:00",
 "kategorie": ["zaklinac", "studio"],
 "stitky": ["Zaklínač 4", "Unreal Engine 5", "Ciri", "Kovir"],
 "obrazek": "zaklinac-4-kovir-hory"}
```

Jedna položka menu s podpoložkami:

```json
{"titulek": "Hry", "odkaz": "/#sekce-webu", "podpolozky": [
  {"titulek": "Zaklínač 4", "stranka": "zaklinac-4"},
  {"titulek": "Sága Zaklínač", "stranka": "saga-zaklinac"},
  {"titulek": "Cyberpunk a budoucnost", "stranka": "cyberpunk-a-budoucnost"}]}
```

`stranka` = odkaz na stránku webu, `externi` = odkaz ven, `odkaz` = vlastní adresa na webu.

### 30.2 `content/sources.json`

Obsahuje `skupiny` (Zaklínač 3, Zaklínač 4, Cyberpunk) a `obrazky`. Jeden obrázek:

```json
{"soubor": "zaklinac-3-velen-krajina.webp",
 "skupina": "zaklinac-3",
 "sem_patri": "krajina Velenu při západu slunce",
 "alt": "Bažinatá krajina Velenu se starým mlýnem při západu slunce",
 "popisek": "Velen, kraj bažin a vypálených vesnic",
 "zdroj": "Zástupný obrázek, nahradit vlastním snímkem z fotorežimu hry The Witcher 3: Wild Hunt – Remastered",
 "zastupny": true}
```

| Klíč | Význam |
|---|---|
| `soubor` | jméno souboru ve složce `gallery` |
| `skupina` | do které galerie patří |
| `sem_patri` | co má být na skutečném obrázku (napsáno na zástupném) |
| `alt` | alternativní text pro čtečky |
| `popisek` | popisek pod obrázkem |
| `zdroj` | odkud obrázek je |
| `zastupny` | je to zatím zástupný obrázek |

### 30.3 Texty stránek

Soubory `content/stranky/*.html` a `content/prispevky/*.html` obsahují bloky WordPressu, stejně jako když stránku uložíte v editoru (viz kapitola 2.3). Plugin je jen načte, doplní galerie a formulář a uloží do databáze. Když chcete text změnit na hotovém webu, měňte ho v administraci, ne v těchto souborech.
