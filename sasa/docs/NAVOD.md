# Garáž Peräjärvi – návod k webu

Školní projekt MSI3 · [Jméno Příjmení] · [třída] · 2026

Garáž Peräjärvi je neoficiální fanouškovský web o hře My Summer Car a jejím pokračování My Winter Car. Web je postavený **čistě ve WordPressu**: používá výchozí šablonu Twenty Twenty-Five, obsah je napsaný v blokovém editoru, vzhled je nastavený v Editoru webu (Vzhled → Editor) a formulář s anketou jsou z pluginu Forminator. Nemá žádnou vlastní šablonu ani vlastní plugin a nikde se neprogramuje v PHP.

## 1. Co je ve složce `sasa`

```text
sasa/
  export/garaz-perajarvi.xml   celý web v jednom souboru pro import do WordPressu
  obsah/stranky/               texty 10 stránek (blokové HTML pro Editor kódu)
  obsah/prispevky/             texty 4 příspěvků
  obsah/obrazky/               9 obrázků galerie (zatím zástupné)
  obsah/sablona/               záhlaví, zápatí, stránka 404, barvy a doplňkové CSS
  obsah/web.json               názvy stránek, menu, galerie, formulář, anketa
  docs/                        tento návod a screenshoty
  nastroje/                    skripty pro sestavení exportu a testování
  local/                       nastavení pro lokální spuštění (WordPress Playground)
```

Pro nasazení na hosting stačí soubor **`export/garaz-perajarvi.xml`**. Všechno ostatní jsou zdrojové texty (dají se ručně vložit do editoru) a pomůcky.

## 2. Mapa webu

| Stránka | Adresa | Co na ní je |
|---|---|---|
| Úvod | `/` | úvodní blok s tlačítky, karty sekcí, 3 nejnovější příspěvky, časová osa |
| O hře | `/o-hre/` | **video z YouTube přes iframe**, **víceúrovňový seznam** „Co všechno hlídat“ |
| Satsuma | `/satsuma/` | projektové auto, **číslovaný víceúrovňový seznam** postupu stavby |
| Vozidla | `/vozidla/` | **tabulka 6 × 11 se sloučenými buňkami** (`rowspan`, `colspan`) |
| Svět hry | `/svet-hry/` | **mapa OpenStreetMap přes iframe** |
| My Winter Car | `/my-winter-car/` | pokračování hry, srovnání obou dílů |
| Galerie | `/galerie/` | **fotogalerie** 9 obrázků ve 3 skupinách, zvětšení po kliknutí |
| Novinky | `/novinky/` | stránka příspěvků (4 příspěvky ve 3 rubrikách) |
| Kontakt | `/kontakt/` | **kontaktní formulář** a **anketa** (Forminator) |
| Zdroje a info | `/zdroje/` | zdroje, prohlášení o neoficiálním webu, ochrana osobních údajů |

Menu (v záhlaví, dvě úrovně): Úvod · **Hra ▸** O hře, Satsuma, Vozidla, Svět hry · My Winter Car · Galerie · Novinky · Kontakt · **Odkazy ven ▸** My Summer Car na Steamu, My Winter Car na Steamu, Kanál autora na YouTube, Wikipedie. Externí odkazy se otevírají v nové kartě a mají ikonku ↗. Zápatí opakuje odkazy na všechny stránky i externí weby. V záhlaví je vyhledávání a stránka 404 má vlastní text („Satsuma nenastartovala“).

![Úvodní stránka](screenshoty/uvod-1280.png)

## 3. Nasazení na hosting (rychlá cesta přes import, asi 20 minut)

### 3.1 Instalace WordPressu

WordPress nainstalujte přesně podle kapitoly „Nasazení na hosting“ v hlavním návodu projektu (Endora: instalace na 1 klik; VEDOS: Hosting WP, nebo ruční nahrání přes FTP). Při instalaci zvolte **češtinu**, vlastní uživatelské jméno (ne „admin“) a silné heslo. Web musí běžet na PHP 8.1 nebo novějším.

> Import dělejte hned na **čerstvé instalaci**, dokud v ní nic neupravujete. Nejdřív neotvírejte Editor webu, jinak se může stát, že si WordPress vytvoří vlastní nastavení vzhledu dřív než import.

### 3.2 Šablona a pluginy

1. **Vzhled → Šablony**: aktivujte **Twenty Twenty-Five** (v novém WordPressu 7 je výchozí jiná šablona, Twenty Twenty-Five je ale v instalaci vždy přibalená; když chybí, **Přidat šablonu** → vyhledat „Twenty Twenty-Five“).
2. **Pluginy → Přidat plugin**: vyhledejte **Forminator** (autor WPMU DEV), **Instalovat**, **Aktivovat**.
3. Stejně nainstalujte a aktivujte plugin **WordPress Importer** (autor wordpressdotorg). Je to oficiální importér WordPressu.

### 3.3 Import obsahu

1. **Nástroje → Import → WordPress → Spustit import**.
2. Vyberte soubor `sasa/export/garaz-perajarvi.xml` a klikněte na **Nahrát soubor a importovat**.
3. U autora nechte přiřazení ke svému účtu a **zaškrtněte „Stáhnout a importovat přiložené soubory“** (stáhnou se obrázky galerie z GitHubu).
4. Klikněte na **Odeslat**. Import trvá asi minutu. Na konci se objeví „Vše je hotovo“.

Import vytvoří stránky, příspěvky, rubriky a štítky, obrázky v knihovně médií, záhlaví s menu a vyhledáváním, zápatí, stránku 404, barvy a doplňkové CSS a v pluginu Forminator kontaktní formulář a anketu.

### 3.4 Nastavení po importu

1. **Nastavení → Zobrazování**: „Na úvodní stránce zobrazit“ → **Statickou stránku**, Úvodní stránka **Úvod**, Stránka s příspěvky **Novinky** → Uložit.
2. **Nastavení → Trvalé odkazy**: **Název příspěvku** → Uložit. (Bez toho by nefungovaly adresy jako `/o-hre/`.)
3. **Nastavení → Obecné**: Název webu **Garáž Peräjärvi**, Popis **Neoficiální fanouškovský web o hře My Summer Car**, časové pásmo **Praha**.
4. **Příspěvky**: smažte ukázkový příspěvek „Ahoj všichni!“. **Stránky**: smažte „Zkušební stránku“.
5. **Vzhled → Editor → Vzory → Zápatí**: místo `[Jméno Příjmení]` napište své jméno. Totéž na stránce **Zdroje a info** (sekce Autor).
6. Projděte web podle kontrolního seznamu v kapitole 6.

### 3.5 Když něco nefunguje

| Problém | Řešení |
|---|---|
| Na Kontaktu není formulář nebo anketa | Forminator → Forms (Polls) → u položky ikona kódu zkopíruje shortcode. Na stránce Kontakt vyměňte v bloku Shortcode číslo v `[forminator_form id="…"]`, resp. `[forminator_poll id="…"]`. |
| Web nemá barvy a záhlaví je obyčejné | Import proběhl do šablony, která nebyla aktivní. Aktivujte Twenty Twenty-Five a import spusťte znovu (nic se nezdvojí, existující položky importér přeskočí). |
| Galerie je bez obrázků | Při importu nebylo zaškrtnuté stažení příloh, nebo hosting nesmí stahovat soubory z internetu. Obrázky nahrajte ručně (kapitola 5). |
| Adresy stránek vracejí chybu 404 | Nastavení → Trvalé odkazy → Název příspěvku → Uložit. |
| Soubor XML nejde nahrát (limit velikosti) | Soubor má asi 150 kB, limit hostingu bývá vyšší. Jinak použijte ruční cestu (kapitola 4). |

## 4. Ruční cesta: celý web naklikaný v administraci

Tahle cesta se hodí, když import nejde použít, nebo když chcete učiteli ukázat, že web umíte postavit sami. Všechno se dělá jen v administraci WordPressu.

1. **Šablona a pluginy**: aktivujte Twenty Twenty-Five a Forminator (kapitola 3.2).
2. **Barvy a CSS**: Vzhled → Editor → **Styly** → Barvy → Paleta: nastavte barvy podle tabulky níže. Pak v pravém horním menu stylů (tři tečky) → **Doplňkové CSS** a vložte obsah souboru `obsah/sablona/dodatecne.css`.

| Název v paletě | Barva | Použití |
|---|---|---|
| Base | `#F7F3E6` | pozadí |
| Contrast | `#1D2A22` | text, záhlaví, zápatí |
| Accent 1 | `#E8B21C` | hořčicově žlutá, zvýraznění |
| Accent 2 | `#A8431F` | rezavá, tlačítka |
| Accent 3 | `#245566` | barva jezera, odkazy |
| Accent 4 | `#56624F` | mech, linky tabulky |
| Accent 5 | `#ECE4CC` | bříza, pozadí karet |

3. **Obrázky**: Média → Přidat soubor, nahrajte 9 obrázků z `obsah/obrazky/`. U každého vyplňte **Alternativní text** a **Popisek** podle `obsah/web.json`.
4. **Formulář**: Forminator → Forms → Create → Blank. Pole: **Name** (Jméno), **Email** (E-mail), **Select** (Téma: Dotaz / Tip na článek / Chyba na webu / Vlastní snímek do galerie / Jiné), **Textarea** (Zpráva), **GDPR Approval** (Souhlas, text s odkazem na `/zdroje/`). Všechna pole povinná. V **Behavior** nastavte děkovnou zprávu, v **Settings → Security** zapněte **Honeypot**. Publish.
5. **Anketa**: Forminator → Polls → Create. Otázka „Které vozidlo z My Summer Car máte nejradši?“, odpovědi Satsuma, Hayosiko, Ferndale, Kekmet, Jonnez ES, Loďka. Výsledky zobrazit **po hlasování**. Publish.
6. **Stránky**: pro každý soubor z `obsah/stranky/` vytvořte stránku (Stránky → Přidat stránku) s názvem podle tabulky v kapitole 2. V editoru přepněte na **Editor kódu** (Ctrl+Shift+Alt+M, nebo tři tečky vpravo nahoře) a vložte obsah souboru. Pak přepněte zpět na vizuální editor. Značky nahraďte bloky:
   - `{{GALERIE:satsuma}}` (a další) → blok **Galerie** s obrázky dané skupiny; v nastavení obrázků zapněte **Zvětšit po kliknutí**,
   - `{{FORMULAR}}` a `{{ANKETA}}` → blok **Shortcode** s kódem z Forminatoru.
7. **Příspěvky**: Příspěvky → Rubriky: vytvořte My Summer Car, My Winter Car, Rady a tipy. Pak vytvořte 4 příspěvky ze souborů v `obsah/prispevky/` (názvy, rubriky a štítky jsou v `obsah/web.json`).
8. **Záhlaví**: Vzhled → Editor → **Vzory → Záhlaví → Header**. Do bloku Navigace přidejte položky menu z kapitoly 2 (u „Hra“ a „Odkazy ven“ přidejte **podmenu**; u externích odkazů zapněte **Otevřít v nové záložce**). Za navigaci vložte blok **Hledat**.
9. **Zápatí**: Vzory → Zápatí: text o neoficiálním webu, „Školní projekt MSI3 – jméno, 2026“, dva bloky Navigace (stránky webu, odkazy ven).
10. **Stránka 404**: Vzhled → Editor → **Šablony → Stránka 404**: nadpis „Satsuma nenastartovala“ a text podle `obsah/sablona/404.html`.
11. Dokončete podle kapitoly 3.4.

## 5. Správa obsahu

- **Výměna zástupných obrázků za vlastní screenshoty**: ve hře udělejte snímek obrazovky (na Steamu F12, ukládá se do složky screenshotů Steamu). Zmenšete ho na šířku 1600 px a uložte jako WebP nebo JPG. Otevřete stránku **Galerie** v editoru, klikněte na zástupný obrázek a v liště nad ním zvolte **Nahradit → Nahrát**. Alt text (vpravo v nastavení bloku) a popisek pod obrázkem upravte podle skutečného obsahu. Zástupný obrázek pak můžete smazat v **Média → Knihovna**. Co kam patří, je napsané přímo na zástupném obrázku.
- **Úprava stránky**: Stránky → najet na název → Upravit. Uložit tlačítkem **Aktualizovat**.
- **Nová novinka**: Příspěvky → Přidat příspěvek, vyberte rubriku a přidejte štítky. Na úvodní stránce se objeví automaticky.
- **Úprava menu**: Vzhled → Editor → Vzory → Záhlaví (nebo Navigace).
- **Zprávy z formuláře**: Forminator → **Submissions** → vybrat formulář. Zprávy jsou uložené v databázi, takže jsou vidět i tehdy, když hosting neodesílá e-maily.
- **Výsledky ankety**: Forminator → Polls → u ankety **View Submissions**.

## 6. Splnění zadání a jak to ukázat učiteli

| Požadavek | Kde | Jak ukázat |
|---|---|---|
| Redakční systém na hostingu | WordPress | přihlásit se do `/wp-admin/` |
| HTML5 a CSS3 | celý web | pravým tlačítkem → Zobrazit zdrojový kód: `<header>`, `<nav>`, `<main>`, `<footer>`, `<figure>`; CSS: proměnné `--wp--preset--color--…`, Flexbox a Grid z bloků, `aspect-ratio` u iframů, `@media`, přechody u karet |
| Aspoň 5 propojených stránek | 10 stránek | menu, odkazy v textu a blok „Pokračujte dál“ na konci každé stránky |
| Menu + 3 externí odkazy | záhlaví a zápatí | podmenu „Odkazy ven“ se 4 odkazy |
| Dvě úrovně nadpisů | každá stránka | název stránky `h1`, sekce `h2`, podsekce `h3` |
| Text v odstavcích | každá stránka | bloky Odstavec |
| Víceúrovňový seznam | O hře, Satsuma, My Winter Car, Zdroje | odrážky se 3 úrovněmi na stránce O hře |
| Tabulka 5 × 5 se sloučenými buňkami | Vozidla | ve zdrojovém kódu hledat `rowspan` a `colspan` |
| iframe | O hře (YouTube), Svět hry (mapa) | ve zdrojovém kódu hledat `<iframe` |
| Fotogalerie | Galerie | kliknutí na obrázek ho zvětší (lightbox WordPressu) |
| Kontaktní formulář | Kontakt | odeslat zprávu → Forminator → Submissions |
| Něco navíc | | vyhledávání v záhlaví, anketa, vlastní stránka 404, časová osa na úvodu |
| Responzivita | celý web | zúžit okno nebo F12 → režim zařízení: menu se schová pod ikonu, tabulka se posouvá do strany |

![Tabulka se sloučenými buňkami](screenshoty/vozidla-1280.png)

![Kontaktní formulář a anketa](screenshoty/kontakt-1280.png)

![Mobilní zobrazení](screenshoty/o-hre-375-vyrez.png)

## 7. Jak web funguje

**WordPress** je redakční systém napsaný v PHP. Obsah (stránky, příspěvky, obrázky, menu i nastavení vzhledu) ukládá do databáze. Když návštěvník otevře stránku, WordPress podle adresy najde obsah v databázi, vybere šablonu stránky a z bloků poskládá HTML, které pošle prohlížeči.

**Bloková šablona Twenty Twenty-Five** se skládá z šablon (stránka, příspěvek, archiv, vyhledávání, 404) a vzorů (záhlaví, zápatí). Když je upravíte v Editoru webu, WordPress uloží upravenou verzi do databáze a použije ji místo původní. Proto se dají vyexportovat a importovat i záhlaví, zápatí a stránka 404.

**Bloky** jsou kousky obsahu (Odstavec, Nadpis, Seznam, Galerie, Tlačítka, Sloupce…). V Editoru kódu jsou vidět jako HTML se značkami `<!-- wp:paragraph -->`. Tabulka se sloučenými buňkami a iframy jsou v bloku **Vlastní HTML**, protože běžný blok Tabulka neumí slučovat buňky.

**Styly**: barvy jsou nastavené v paletě (Vzhled → Editor → Styly). WordPress z nich vytvoří CSS proměnné, například `--wp--preset--color--accent-1`. Doplňkové CSS (soubor `obsah/sablona/dodatecne.css`) přidává vzhled tabulky, karet, časové osy, iframů a ikonky ↗ u externích odkazů. Používá CSS proměnné, Flexbox, `aspect-ratio`, přechody a `@media (prefers-reduced-motion)`.

**Forminator** ukládá formuláře a ankety jako zvláštní typ obsahu a odeslané zprávy do vlastních tabulek v databázi. Ochrana proti spamu je skrytá past (honeypot).

**Export a import**: soubor XML je standardní export WordPressu (Nástroje → Export). Obsahuje všechny stránky, příspěvky, obrázky (jako odkazy ke stažení), záhlaví, zápatí, styly a formuláře. Importér je na novém webu vytvoří znovu.

## 8. Lokální spuštění a sestavení exportu

Pro vyzkoušení na vlastním počítači stačí Node.js (Docker ani PHP nejsou potřeba). Jednou spusťte `npm install` a pak (z kořene repozitáře nebo ze složky `sasa`):

| Příkaz | Co udělá | Adresa |
|---|---|---|
| `npm run sasa` | spustí hotový web Garáž Peräjärvi | <http://127.0.0.1:9410> |
| `npm run sasa:import` | čistý český WordPress s Twenty Twenty-Five, Forminatorem a importérem, připravený na import podle kapitoly 3.3 | <http://127.0.0.1:9411> |
| `npm run sasa:export` | znovu sestaví `export/garaz-perajarvi.xml` po úpravě textů v `obsah/` | – |

Pozor: `npm run web` spouští první projekt (Medailon), ne tento web. Server se zastaví klávesami Ctrl+C. Import na čistém WordPressu jde vyzkoušet i automaticky: `python sasa/nastroje/import_jako_student.py http://127.0.0.1:9411`.

Skript `nastroje/sestav_web.php` se spouští jen v tomto lokálním WordPressu: nahraje obrázky, vytvoří stránky, formulář, záhlaví a styly a uloží export do `export/garaz-perajarvi.xml`. Na hosting se nenahrává. Další pomůcky: `nastroje/vytvor_obrazky.py` (zástupné obrázky), `nastroje/screenshoty.py` (screenshoty v šířkách 375, 768 a 1280 px).

## 9. Tahák k obhajobě

**Jaký redakční systém a proč?** WordPress: je zdarma, v češtině, nabízí ho většina hostingů a obsah se upravuje v blokovém editoru bez programování.

**Programoval jste něco?** Ne. Web je postavený jen nástroji WordPressu: šablona Twenty Twenty-Five, blokový editor, Editor webu, doplňkové CSS a plugin Forminator.

**Kde je HTML5 a CSS3?** WordPress z bloků generuje sémantické HTML5 (`header`, `nav`, `main`, `figure`, `footer`). CSS3 je ve stylech šablony a v doplňkovém CSS: proměnné, Flexbox, `aspect-ratio`, přechody, media queries.

**Jak jste udělal sloučené buňky?** V bloku Vlastní HTML atributy `rowspan` (sloučení řádků, např. skupina „Osobní auta“) a `colspan` (sloučení sloupců, „Původ a využití“ a patička tabulky).

**Kam chodí zprávy z formuláře?** Do databáze, v administraci Forminator → Submissions.

**Proč je web responzivní?** Šablona Twenty Twenty-Five je responzivní. Menu se na mobilu schová pod ikonu, sloupce se seřadí pod sebe, tabulka se posouvá v obalu s `overflow-x: auto`.

**Odkud jsou fakta?** Stránka hry na Steamu, anglická Wikipedie a herní média, seznam je na stránce Zdroje a info.

## 10. Rozhodnutí a omezení

- **Twenty Twenty-Five místo nové výchozí šablony**: je přibalená ve WordPressu 6.7 až 7.x, takže funguje i na hostingu se starší verzí WordPressu. Je dobře zdokumentovaná a podporuje Editor webu.
- **Obrázky jsou zástupné**: oficiální press kit hra nemá a obrázky z internetu bez svolení použít nejde. Na každém zástupném obrázku je napsané, jaký vlastní snímek ze hry na jeho místo patří.
- **Obrázky se při importu stahují z GitHubu** (veřejný repozitář). Když repozitář přestane být veřejný, obrázky nahrajte ručně.
- **Fakta jsou ke dni 13. 12. 2026.** Hra My Winter Car je v předběžném přístupu a údaje se mohou změnit.
- **Mapa ukazuje celé Finsko**, protože herní kraj je smyšlený.
- **Validace HTML** (Nu HTML Checker): stránky Úvod, O hře, Satsuma, Vozidla, Svět hry, My Winter Car, Novinky, Zdroje a info a stránka 404 jsou bez chyb. Zbylé hlášky vytváří samotný WordPress v okně pro zvětšení obrázků v galerii (prázdný obrázek, který se doplní až po kliknutí) a Forminator u zaškrtávacího pole souhlasu. Bez vlastního kódu je opravit nejde a na funkci webu nemají vliv.
- **Podmenu z klávesnice** se otevírá šipkou vedle položky (Tab na šipku, Enter). Myší se otevírá najetím, na mobilu je celé menu pod ikonou.
- **Texty Forminatoru** (například „Your vote has been saved“ po hlasování) jsou anglicky, protože plugin nemá úplný český překlad.
