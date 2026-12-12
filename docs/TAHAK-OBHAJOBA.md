# Tahák k obhajobě

**Co je redakční systém (CMS)?**
Program, ve kterém se obsah webu upravuje v administraci bez psaní HTML. Já používám WordPress: je napsaný v PHP, obsah ukládá do databáze MySQL/MariaDB a vzhled určuje šablona.

**Co se stane, když návštěvník otevře stránku?**
Prohlížeč pošle požadavek na server → WordPress zjistí z adresy, co se má zobrazit → načte obsah z databáze → vybere soubor šablony (např. `page.php`) → ten vygeneruje HTML → prohlížeč ho zobrazí a načte CSS a JS.

**Proč vlastní šablona?**
Zadání chce HTML5 a CSS3. Vlastní šablonu mám celou pod kontrolou a umím vysvětlit každý soubor. Nepoužívám page builder ani CSS framework.

**Kde je tabulka se sloučenými buňkami?**
Stránka Sága Zaklínač. `colspan="2"` u „Vydání“ v hlavičce a `colspan="6"` v patičce, `rowspan` u série, enginu REDengine 3 a postavy Geralt. Je vložená v bloku Vlastní HTML.

**Kde je víceúrovňový seznam?**
Zaklínač 4 („Co zatím víme“, tři úrovně) a Cyberpunk a budoucnost (číslovaný vnořený seznam).

**Jak funguje iframe?**
Vloží do stránky jinou stránku: video z YouTube (adresa youtube-nocookie.com kvůli soukromí) a mapu z OpenStreetMap. Má `title` pro čtečky, `loading="lazy"` (načte se, až k němu sjedu) a poměr 16 : 9 přes CSS `aspect-ratio`.

**Jak funguje galerie?**
Blok Galerie z WordPressu, obrázky mají zapnuté „Rozbalit po kliknutí“ (lightbox). Alt texty jsou česky.

**Kam se ukládají zprávy z formuláře?**
Plugin Forminator je ukládá do databáze WordPressu, v administraci jsou ve Forminator → Odeslání. Formulář má povinný souhlas a honeypot (skryté pole proti robotům).

**Proč je web responzivní?**
CSS je psané mobile-first: základ pro telefon, media queries pro 600, 900 a 1200 px. Grid s `auto-fill` sám mění počet sloupců, `clamp()` plynule mění velikost písma. Na mobilu je menu za tlačítkem.

**Co jsou háčky (hooks)?**
Místa ve WordPressu, kam se dá připojit vlastní funkce. `add_action( 'wp_enqueue_scripts', … )` připojí moje CSS a JS, `add_filter` upraví hodnotu, např. přidá šipku ↗ k externím odkazům v menu.

**K čemu je plugin medailon-setup?**
Jedním kliknutím vytvoří stránky, novinky, menu, galerii, formulář a anketu. Opakované spuštění nic nezdvojí, protože každou věc nejdřív hledá. Na hostingu s limitem 10 sekund běží po částech.

**Proč v kódu nejsou komentáře?**
Tak to chtělo zadání; vysvětlení jsou v dokumentaci (Jak to funguje).

**Smíte používat obrázky a názvy z her?**
Web je nekomerční fanouškovské dílo podle Fan Content Guidelines CD PROJEKT RED a na každé stránce má prohlášení, že není oficiální. Obrázky jsou zatím zástupné, nahradím je vlastními screenshoty nebo oficiálními tiskovými materiály se zdrojem.

**Jak jste ošetřili bezpečnost?**
Silné heslo a jiný uživatel než „admin“, HTTPS, žádná hesla v repozitáři, výstupy v šabloně escapované (`esc_html`, `esc_url`), externí odkazy s `rel="noopener"`.

**Přístupnost?**
Odkaz Přeskočit na obsah, viditelný fokus (`:focus-visible`), menu ovladatelné klávesnicí (`:focus-within`, `aria-expanded`), popisky formulářů, kontrast podle WCAG AA, vypnutí animací při `prefers-reduced-motion`.
