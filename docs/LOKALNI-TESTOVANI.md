# Přehled a lokální spuštění

## Mapa webu

| Stránka | Adresa | Co na ní je |
|---|---|---|
| Úvod | `/` | hero, karty sekcí, 3 nejnovější novinky, časová osa 1994 → 2028 |
| Zaklínač 4 | `/zaklinac-4/` | video z YouTube, víceúrovňový seznam „Co zatím víme“ |
| Sága Zaklínač | `/saga-zaklinac/` | knihy, hry, tabulka se sloučenými buňkami |
| Cyberpunk a budoucnost | `/cyberpunk-a-budoucnost/` | číslovaný vnořený seznam projektů |
| Studio | `/studio/` | historie firmy, mapa sídla |
| Galerie | `/galerie/` | 12 obrázků ve 3 skupinách, zvětšení po kliknutí |
| Novinky | `/novinky/` | 4 články |
| Kontakt | `/kontakt/` | kontaktní formulář a anketa |
| Zdroje a info | `/zdroje/` | zdroje, prohlášení, ochrana osobních údajů |

Menu: Úvod · Hry (Zaklínač 4, Sága Zaklínač, Cyberpunk a budoucnost) · Studio · Galerie · Novinky · Kontakt · Oficiální weby (CD PROJEKT RED, The Witcher, Cyberpunk 2077, GOG). Stejné odkazy jsou v patičce.

![Úvodní stránka](screenshots/uvod-1280.png)

## Lokální spuštění

Potřebujete Node.js 20+ (pro WordPress Playground, nepotřebuje PHP ani databázi), Python 3.11+ a Javu 17 (jen pro validátor).

```bash
npm install
pip install -r scripts/requirements.txt
python -m playwright install chromium
npm run web
```

Web běží na <http://127.0.0.1:9400> (přihlášený administrátor). `npm run web:zipy` spustí čistý WordPress a nainstaluje šablonu a plugin přímo ze zipů v `dist/` (port 9402).

Pozor: Playground používá databázi SQLite. Formulář zprávu uloží, ale poděkování po odeslání se zobrazí až na skutečném hostingu s MySQL (viz Rozhodnutí a omezení).

## Kontroly

Při běžícím webu:

| Příkaz | Co kontroluje |
|---|---|
| `python scripts/test_webu.py` | menu (myš, klávesnice, mobil), hledání, lightbox, formulář, anketa, opakovaná instalace, platnost bloků, debug.log |
| `python scripts/validace.py` | HTML všech stránek a CSS validátorem W3C (vnu) |
| `python scripts/kontrola_odkazu.py` | interní i externí odkazy a kotvy |
| `python scripts/screenshoty.py` | screenshoty na 375, 768 a 1280 px a přetečení do strany |
| `python scripts/kontrola_komentaru.py` | že v kódu nejsou komentáře |
| `python scripts/sestav_zipy.py` | sestaví `dist/medailon.zip` a `dist/medailon-setup.zip` |
| `python scripts/vytvor_obrazky.py` | vytvoří zástupné obrázky galerie |
| `python scripts/doplnit_udaje.py --autor "…"` | doplní jméno, třídu a adresu webu |
