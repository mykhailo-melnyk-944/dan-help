# Splnění zadání

Adresa webu: **[doplní se po nasazení]** (dále jen `WEB`). Všechny body lze ukázat přímo na živém webu. „Zdrojový kód“ znamená v prohlížeči pravé tlačítko → **Zobrazit zdrojový kód stránky** (Ctrl+U) a hledání Ctrl+F.

| Požadavek | Kde je splněn | Jak to ukázat učiteli | HTML5 / CSS3 prvek |
|---|---|---|---|
| Redakční systém na hostingu | WordPress 7.1 (česky) na Endoře nebo VEDOS | otevřít `WEB/wp-admin/`, přihlásit se, ukázat Nástěnku a Vzhled → Šablony (aktivní Medailon) | – |
| HTML5 a CSS3 | celá šablona `medailon` | zdrojový kód: `<!DOCTYPE html>`, `<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`; soubor `assets/css/medailon.css` | sémantické prvky, CSS proměnné, Grid, Flexbox |
| Alespoň 5 propojených stránek | 9 stránek: Úvod, Zaklínač 4, Sága Zaklínač, Cyberpunk a budoucnost, Studio, Galerie, Novinky, Kontakt, Zdroje a info (+ 4 novinky) | proklikat menu; na konci každé stránky blok **Pokračujte dál** s odkazy, v textu další odkazy | `<a href>`, `<nav>` |
| Menu se stránkami webu | Hlavní menu v hlavičce s podmenu **Hry** | najet myší na „Hry“; na mobilu tlačítko **Menu**; z klávesnice Tab | `<nav aria-label>`, `<ul>`, `<button aria-expanded>`, `:hover`, `:focus-within` |
| Aspoň 3 odkazy na existující weby | podmenu **Oficiální weby**: CD PROJEKT RED, The Witcher, Cyberpunk 2077, GOG (otevírají se v novém panelu, značka ↗); stejné odkazy v patičce a na stránce Zdroje | kliknout na odkaz; ve zdrojovém kódu `target="_blank" rel="noopener"` | `target`, `rel` |
| Aspoň dvě úrovně nadpisů | každá stránka má jeden `h1` a pod ním `h2`, na stránce Sága Zaklínač i `h3` (jednotlivé hry) | zdrojový kód → hledat `<h1`, `<h2`, `<h3` | `h1`–`h3`, `clamp()` pro velikost |
| Text členěný do odstavců | všechny stránky | zdrojový kód → `<p>` | `<p>`, `line-height` |
| Víceúrovňový seznam | **Zaklínač 4** (`WEB/zaklinac-4/`) – „Co zatím víme“ (3 úrovně); **Cyberpunk a budoucnost** – číslovaný vnořený seznam projektů | zdrojový kód → `<ul class="wp-block-list co-vime">` s vnořenými `<ul>`; `<ol class="… projekty">` s vnořeným `<ol>` | `ul`, `ol`, `li`, `::marker` |
| Tabulka min. 5 × 5 se sloučenými buňkami | **Sága Zaklínač** (`WEB/saga-zaklinac/`) – 6 sloupců, 9 řádků her, dvouřádková hlavička | zdrojový kód → hledat `rowspan` a `colspan` (hlavička „Vydání“ přes 2 sloupce, série, engine REDengine 3 a postava Geralt přes více řádků, patička přes všech 6 sloupců); na mobilu se tabulka posouvá do strany | `table`, `caption`, `thead`, `tbody`, `tfoot`, `th scope`, `colgroup`, `rowspan`, `colspan`, `overflow-x: auto` |
| Iframe – video | **Zaklínač 4** – oficiální trailer z kanálu The Witcher; novinka **Tech demo Zaklínače 4** | spustit video; zdrojový kód → `<iframe src="https://www.youtube-nocookie.com/embed/…"` | `iframe` s `title`, `loading="lazy"`, `allowfullscreen`; `aspect-ratio: 16 / 9` |
| Iframe – mapa | **Studio** (`WEB/studio/`) – mapa sídla CD PROJEKT RED, Jagiellońska 74, Varšava | posunout mapou; zdrojový kód → `openstreetmap.org/export/embed.html` | `iframe`, `figure`, `figcaption` |
| Fotogalerie | **Galerie** (`WEB/galerie/`) – 12 obrázků ve třech skupinách | kliknout na obrázek → zvětšení přes celou obrazovku (lightbox), zavřít Esc | blok Galerie, `figure`, `figcaption`, `img alt`, `object-fit: cover` |
| Kontaktní formulář | **Kontakt** (`WEB/kontakt/`) – jméno, e-mail, předmět, zpráva, souhlas, ochrana proti robotům | odeslat zkušební zprávu → poděkování; v administraci **Forminator → Odeslání** zobrazit uloženou zprávu | `form`, `label`, `input type="email"`, `select`, `textarea`, `required` |
| Další nápady: vyhledávání | pole **Hledat na webu** v hlavičce; výsledky `WEB/?s=Ciri` | napsat „Ciri“ a odeslat; zkusit nesmysl → hláška „nic jsme nenašli“ | `form role="search"`, `input type="search"`, `label` |
| Další nápady: anketa | **Kontakt** – „Na kterou novinku od CD PROJEKT RED se těšíte nejvíc?“ | zahlasovat → zobrazí se výsledky | Forminator anketa |
| Další nápady: novinky | **Novinky** – 4 články s kategoriemi a štítky, 3 nejnovější na úvodu | otevřít článek, kliknout na kategorii nebo štítek | `article`, `time datetime` |
| Další nápady: časová osa | **Úvod** – historie studia 1994 → 2028 | najet myší na bod osy | `ol`, `::before`, `linear-gradient`, `@keyframes` |
| Další nápady: chyba 404, Přeskočit na obsah, Nahoru | `WEB/neexistuje/`; klávesa Tab hned po načtení; tlačítko vpravo dole po odrolování | ukázat | `:focus`, `position: fixed`, `prefers-reduced-motion` |
| Responzivita | celý web, zlomy 600, 900 a 1200 px | v prohlížeči F12 → režim zařízení (Ctrl+Shift+M), šířka 375 px; screenshoty níže | media queries (mobile-first), Grid `auto-fill`, `clamp()` |

## Screenshoty

Všechny stránky jsou nafocené na šířkách 375, 768 a 1280 px ve složce `docs/screenshots/` (`název-šířka.png`). Výběr je v kapitole Přehled projektu.

## Kontrolní seznam po nasazení

- [ ] Úvodní stránka je statická stránka Úvod, menu je v hlavičce i patičce.
- [ ] Všech 9 stránek se otevře, odkazy v menu i v textu fungují.
- [ ] Video na stránce Zaklínač 4 a mapa na stránce Studio se načtou.
- [ ] Tabulka na stránce Sága Zaklínač se na mobilu posouvá do strany.
- [ ] Galerie zvětšuje obrázky.
- [ ] Zkušební zpráva z formuláře je v administraci Forminatoru, anketa ukazuje výsledky.
- [ ] Hledání „Ciri“ najde výsledky.
- [ ] V patičce je vaše jméno.
- [ ] Zástupné obrázky jsou nahrazené vlastními (pokud je máte).
