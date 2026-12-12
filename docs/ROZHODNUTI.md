# Rozhodnutí, omezení a zdroje

## Technická rozhodnutí

| Rozhodnutí | Proč |
|---|---|
| Vlastní klasická šablona `medailon` bez page builderu, bez CSS frameworku a bez jQuery | Zadání chce ručně psané HTML5 a CSS3. Klasická šablona (PHP soubory) je pro výuku přehlednější než bloková šablona: každá stránka webu má svůj soubor, který jde ukázat a vysvětlit. |
| Šablona má navíc `index.php` | WordPress bez souboru `index.php` klasickou šablonu vůbec nenačte. Je to poslední záchrana v hierarchii šablon, když žádný jiný soubor nesedí. |
| Jediný doplňkový plugin: Forminator | Formulář i anketu zvládne jeden bezplatný plugin. Ukládá zprávy do databáze, má ochranu honeypot a souhlas s GDPR. Další pluginy nejsou potřeba: hledání, galerie s lightboxem i výpis novinek umí WordPress sám. |
| Instalační plugin `medailon-setup` | Celý obsah (9 stránek, 4 novinky, menu, galerie, formulář, anketa, nastavení) vznikne jedním kliknutím, a to stejně lokálně i na hostingu. Text je uložený v souborech `content/`, takže je jediný zdroj pravdy a jde ho i ručně vložit do editoru kódu. |
| Instalace probíhá po částech s časovým limitem | Bezplatný hosting Endora povoluje skriptu běžet jen 10 sekund. Plugin si hlídá čas, po každém kroku si uloží stav a při dalším načtení administrace pokračuje. Opakované spuštění nic nezdvojí, protože každou věc nejdřív hledá podle jejího slugu. |
| Při importu se vytvářejí jen tři velikosti obrázků | Šetří čas i místo na hostingu (stačí `medium`, `large` a velikost pro karty novinek). |
| Existující stránky plugin nepřepisuje | Když student stránku v editoru upraví a plugin se spustí znovu, úpravy zůstanou. |
| Galerie a formuláře se do stránek doplňují přes značky `{{galerie:…}}`, `{{formular:kontakt}}`, `{{anketa:novinky}}` | ID obrázků a formulářů se liší web od webu, proto je plugin dosazuje až při instalaci. |
| Pokud Forminator chybí, stránka Kontakt dostane viditelný zástupný odstavec | Po aktivaci Forminatoru plugin formulář a anketu vytvoří a zástupce sám nahradí. |
| Odkazy v obsahu jsou relativní ke kořeni webu (`/studio/`) | Když WordPress běží v podsložce, plugin je při instalaci přepíše na správnou cestu. |
| Jméno autora v patičce a v `<meta name="author">` jde změnit v Přizpůsobení (Vzhled → Přizpůsobit → Školní projekt) | Student nemusí sahat do kódu. Skript `scripts/doplnit_udaje.py` jméno navíc doplní do hlaviček šablony, pluginu a dokumentace. |
| Položky menu „Hry“ a „Oficiální weby“ jsou odkazy (`/#sekce-webu`, `/zdroje/#oficialni-weby`) a vedle nich je tlačítko pro podmenu | Odkaz funguje i bez JavaScriptu, tlačítko s `aria-expanded` ovládá podmenu na mobilu a z klávesnice. |
| Patička vypisuje stejné menu jako hlavička, ale bez atributů `id` | Na stránce by jinak byla duplicitní ID a validátor by hlásil chyby. |
| Písma Cinzel (nadpisy) a Alegreya Sans (text), uložená přímo v šabloně jako WOFF2 | Obě mají licenci SIL OFL bez vyhrazeného názvu, takže je lze zmenšit jen na potřebné znaky. Web nic nestahuje od Googlu. |
| Mapa z OpenStreetMap místo Google Map | Nevyžaduje klíč API a neposílá data Googlu. |
| Video přes `youtube-nocookie.com` | Režim YouTube se zvýšenou ochranou soukromí. |
| Na stránce Zaklínač 4 je vložený nejnovější trailer z prosince 2026 (World on the Brink), starší trailer z roku 2024 je jen odkazem | Nejnovější oficiální materiál, oba z kanálu The Witcher. |
| Skripty jsou v Pythonu, Node.js je jen pro WordPress Playground a validátor vnu | Python je běžně dostupný a skripty jsou krátké. |

## Odchylky od výchozího znění zadání

| Bod zadání | Co je jinak a proč |
|---|---|
| Platformy Zaklínače 4 | Zadání počítá s tím, že platformy nejsou oznámené. Studio je oznámilo 11. 12. 2026 (PC, PS5, Xbox Series X\|S), proto je tabulka uvádí. Přesné datum vydání oznámené není. |
| Název firmy | Od 10. 8. 2026 se společnost jmenuje CD PROJEKT RED S.A. (dříve CD PROJEKT S.A.). Web používá nový název. |
| Hosting WEDOS | Značka WEDOS se přejmenovala na VEDOS a wedos.cz přesměrovává na vedos.cz. Návod proto mluví o VEDOS. Na klasickém webhostingu VEDOS už není instalátor aplikací (aktualizace návodu MojeWebovka.cz z listopadu 2026), WordPress se tam nahrává přes FTP. |
| Obrázky | Vlastní screenshoty ani tiskové materiály k dispozici nejsou, proto jsou v galerii zástupné obrázky „Sem patří: …“. Seznam, co kam patří, je v kapitole Správa obsahu. |

## Známá omezení

- Zástupné obrázky je potřeba nahradit skutečnými snímky (vlastní fotorežim nebo oficiální press kit).
- Bezplatný tarif Endora zobrazuje reklamu hostingu a vyžaduje vlastní doménu.
- Forminator po aktualizaci může měnit vzhled svých prvků. Šablona ho styluje přes jeho třídy (`.forminator-ui`).
- Rozbalovací seznam „Předmět“ ve formuláři Forminator vykresluje vlastním skriptem (select2).
- Validátor W3C hlásí na stránce Galerie chyby v prázdném okně lightboxu, které do stránky vkládá samo jádro WordPressu (obrázek do něj doplní až JavaScript po kliknutí), a na stránce Kontakt u skrytého pole proti robotům (honeypot) z Forminatoru. Nejde o kód šablony; skript `scripts/validace.py` je vypisuje zvlášť jako cizí kód.
- Hlášky ankety Forminatoru (např. „You have already voted“) jsou anglicky, pokud se k pluginu nestáhne český překlad (Nástěnka → Aktualizace → Aktualizovat překlady).
- V lokálním WordPress Playground (databáze SQLite místo MySQL) se po odeslání formuláře nezobrazí poděkování, protože Forminator používá dotaz `LAST_INSERT_ID(…)`, který SQLite nezná. Zpráva se přesto uloží. Na hostingu s MySQL/MariaDB (Endora, VEDOS) se poděkování zobrazí normálně.
- Fakta odpovídají stavu k 12. 12. 2026. Data vydání her se mohou změnit.

## Zdroje

Úplný seznam zdrojů faktů, obrázků, písem a nástrojů je v kapitole Zdroje (`docs/ZDROJE.md`).
