# Nasazení na hosting

Web se na hosting dostane ve třech krocích: **nainstalovat WordPress**, **nahrát šablonu a pluginy ze složky `dist/`**, **aktivovat je**. Obsah pak vytvoří plugin `medailon-setup` sám.

Potřebujete:

- `dist/medailon.zip` (šablona),
- `dist/medailon-setup.zip` (instalační plugin),
- plugin **Forminator** (nainstaluje se přímo z administrace WordPressu).

## Varianta A: Endora (zdarma)

Tarif **FREE** je zdarma, vyžaduje ale vlastní doménu (u Endory nebo jinde) a na webu zobrazuje reklamu hostingu. PHP 8, 1 GB místa, jedna databáze, skript smí běžet nejvýš 10 sekund (instalační plugin s tím počítá).

1. Na <https://www.endora.cz/> si založte účet a webhosting FREE k doméně.
2. V administraci Endory najděte instalaci aplikací (**WordPress na 1 klik**) a WordPress nainstalujte. Zvolte češtinu, **vlastní uživatelské jméno** (ne „admin“) a **silné heslo**. Heslo si uložte do správce hesel, nikdy ne do repozitáře.
3. V administraci Endory zkontrolujte v nastavení PHP, že web běží na **PHP 8.1 nebo novějším**.
4. Pokračujte částí **Společný postup**.

## Varianta B: VEDOS (dříve WEDOS)

Značka WEDOS se přejmenovala na VEDOS (adresa wedos.cz přesměruje na vedos.cz). Podle aktuálního návodu na MojeWebovka.cz (listopad 2026) má klasický webhosting VEDOS (LowCost, NoLimit, Extra) **instalátor aplikací zrušený**. Máte dvě možnosti:

### B1: Hosting WP (WordPress předinstalovaný)

Objednejte na <https://vedos.cz/wordpress-hosting/> tarif s předinstalovaným WordPressem. Přihlašovací údaje do WordPressu přijdou e-mailem, heslo si hned změňte. Pak **Společný postup**.

### B2: Klasický webhosting a ruční instalace přes FTP

1. V administraci VEDOS u webhostingu založte **databázi** (MariaDB) a poznamenejte si název databáze, uživatele, heslo a server (host).
2. Stáhněte český WordPress z <https://cs.wordpress.org/download/> a rozbalte ho.
3. Nainstalujte FTP klienta (například **WinSCP** nebo **FileZilla**) a připojte se údaji z administrace VEDOS (Webhosting → FTP): server, uživatel, heslo, protokol **FTPS/SFTP**, pokud je k dispozici.
4. Obsah složky `wordpress/` nahrajte do kořenové složky webu (u VEDOS `www/domains/vase-domena.cz/`).
5. Otevřete adresu webu. Spustí se instalátor: vyplňte údaje databáze, název webu **Medailon**, vlastní uživatelské jméno, silné heslo a e-mail.
6. V administraci hostingu nastavte **PHP 8.1 nebo novější**.
7. Pokračujte částí **Společný postup**.

## Společný postup (všechny hostingy)

1. Přihlaste se do WordPressu (`https://vase-domena.cz/wp-admin/`).
2. **Pluginy → Instalace pluginů**, vyhledejte **Forminator** (autor WPMU DEV), **Instalovat** a **Aktivovat**.
3. **Vzhled → Šablony → Přidat novou → Nahrát šablonu**, vyberte `dist/medailon.zip`, **Instalovat**, **Aktivovat**.
4. **Pluginy → Instalace pluginů → Nahrát plugin**, vyberte `dist/medailon-setup.zip`, **Instalovat**, **Aktivovat**.
5. Nahoře v administraci se objeví rámeček **Medailon – instalace obsahu**. Pokud u všech kroků nesvítí „hotovo“, klikněte na **Pokračovat v instalaci** (na pomalém hostingu i několikrát). Nic se nezdvojí.
6. **Vzhled → Přizpůsobit → Školní projekt**: vyplňte své jméno a příjmení.
7. **Nastavení → Obecné**: zkontrolujte název webu, popis a časové pásmo Praha.
8. Otevřete web a projděte všechny stránky (kontrolní seznam je v kapitole Splnění zadání).
9. Po úspěšné instalaci plugin `medailon-setup` deaktivujte a smažte (Pluginy → Deaktivovat → Smazat); obsah zůstane.

Nakonec doplňte adresu webu do `README.md` (`python scripts/doplnit_udaje.py --adresa "https://…"`).

## Ruční cesta (kdyby plugin nešel nahrát)

1. Nastavení → Trvalé odkazy → **Název příspěvku**.
2. Příspěvky → Rubriky: vytvořte Zaklínač, Cyberpunk, Studio.
3. Média → Přidat: nahrajte obrázky z `plugin/medailon-setup/content/gallery/` a vyplňte alt texty podle `sources.json`.
4. Forminator: vytvořte formulář (Jméno, E-mail, Předmět – výběr Dotaz / Návrh na článek / Chyba na webu / Jiné, Zpráva, Souhlas GDPR s odkazem na `/zdroje/#ochrana-udaju`; v Behavior zapněte honeypot a děkovnou zprávu) a anketu se pěti odpověďmi a zobrazením výsledků po hlasování.
5. Pro každou stránku z `content/stranky/` vytvořte stránku se stejným názvem a slugem, v editoru přepněte na **Editor kódu** (Ctrl+Shift+Alt+M) a vložte obsah souboru. Značky `{{galerie:…}}` nahraďte blokem Galerie s obrázky dané skupiny (odkaz: Rozbalit po kliknutí), `{{formular:kontakt}}` a `{{anketa:novinky}}` blokem Shortcode s kódem z Forminatoru.
6. Stejně vytvořte 4 příspěvky z `content/prispevky/` (datum, kategorie a štítky podle `obsah.json`).
7. Nastavení → Zobrazení: statická úvodní stránka **Úvod**, stránka příspěvků **Novinky**. Nastavení → Soukromí: stránka **Zdroje a info**.
8. Vzhled → Menu: vytvořte „Hlavní menu“ podle kapitoly Splnění zadání a přiřaďte ho do umístění **Hlavní menu**.

## Bezpečnost

- Silné, jedinečné heslo a jiné uživatelské jméno než „admin“.
- Hesla, přístupy k FTP a soubor `wp-config.php` **nikdy nedávejte do repozitáře** (soubor `.gitignore` je vylučuje).
- Používejte zabezpečené připojení (HTTPS na webu, FTPS/SFTP při nahrávání). Na Endoře i VEDOS lze zapnout certifikát Let's Encrypt zdarma.
- Pravidelně aktualizujte WordPress, Forminator a šablonu (Nástěnka → Aktualizace).
- Nepotřebné pluginy a šablony smažte.

## Řešení problémů

| Problém | Řešení |
|---|---|
| Po nahrání zipu: „Odkaz, který jste použili, vypršel“ / soubor je příliš velký | Hosting má malý limit nahrávání. Zipy mají jen stovky kB, zkuste to znovu; jinak šablonu nahrajte přes FTP rozbalenou do `wp-content/themes/medailon/` a plugin do `wp-content/plugins/medailon-setup/`. |
| Instalace obsahu se zastaví | Klikněte na **Pokračovat v instalaci**. Plugin běží po částech kvůli časovému limitu hostingu. |
| Na stránce Kontakt je text „Sem patří kontaktní formulář“ | Forminator nebyl aktivní. Aktivujte ho a načtěte administraci znovu, formulář se doplní sám. |
| Odkazy vedou na chybu 404 | Nastavení → Trvalé odkazy → **Uložit změny** (obnoví pravidla). |
| Menu chybí | Vzhled → Menu → zaškrtnout umístění **Hlavní menu** u „Hlavní menu“ a uložit. |
| Bílá stránka nebo „kritická chyba“ | Zkontrolujte verzi PHP (8.1+). Pomocí FTP přejmenujte složku problematického pluginu. |
| Mapa nebo video se nenačte | Prohlížeč může blokovat obsah třetích stran (rozšíření proti sledování). Zkuste jiný prohlížeč. |
