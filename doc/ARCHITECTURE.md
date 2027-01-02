# Architectuur van de KNAS-website

Dit document beschrijft hoe de site in elkaar zit, waarom dat zo is en wat nog ter discussie staat.
Installeren en beheren staat in de [README](../README.md).

## Doel en uitgangspunten

De site is omgezet van een React-applicatie (`CB-ICT/KNAS-Website`, gepubliceerd via GitHub Pages)
naar iets dat op gewone hosting draait.

- PHP 8.3 en cron, met MariaDB voor het beheer en de inhoud. Geen Node, Composer, framework of bouwstap.
- De inhoudspagina's vragen een database; startpagina, nieuws, kalender en clubzoeker blijven ook
  zonder werken.
- Code in de repository is wat op de server draait. De inhoud van omgezette pagina's staat alleen in
  de database.
- Uiterlijk en inhoud zijn gelijk aan het origineel. De omzetting is geen herontwerp.

## Overzicht

```text
                          cron
                           │
  knas.nl, nahouw.net ──► bin/sync.php ──► var/data/*.json
                                      └──► public/uploads/news/, PDF in public/docs/
                                                  │
  bezoeker ──► public/index.php ──► app/router.php ──► templates/ ──► HTML
                                       │
                                  app/content.php ──► app/data/*.php  (vaste inhoud)
                                                  └─► var/data, anders app/seed
```

| Map | Inhoud |
|---|---|
| `public/` | Webroot: `index.php`, CSS, JavaScript, lettertypen, afbeeldingen, documenten |
| `app/` | Routing, inhoudslogica, synchronisatie |
| `app/data/` | Vaste, met de hand beheerde inhoud als PHP-arrays |
| `app/api/` | JSON-API voor programma's en agents, met haar beschrijving |
| `app/admin/` | Beheer: routing, sessie, inloggen, wachtwoordherstel, gebruikers, mail |
| `app/migrations/` | Databaseschema, één SQL-opdracht per bestand |
| `config/` | `config.php` met databasegegevens, niet in git |
| `app/seed/` | Momentopname van de gesynchroniseerde gegevens |
| `templates/` | `layout.php`, `pages/` (één per paginatype), `partials/`, `admin/` |
| `var/data/` | Door de synchronisatie geschreven, niet in git |
| `bin/` | Commandoregel (`sync.php`, `migrate.php`, `user.php`) |

## Een verzoek

1. `.htaccess` stuurt alles wat geen bestaand bestand is naar `public/index.php`.
2. `dispatch()` in `app/router.php` zoekt het pad op in `app/data/routes.php`: eerst exact, dan op
   voorvoegsel. Niets gevonden betekent de 404-pagina.
3. Het sjabloon uit `templates/pages/` wordt gebufferd en in `templates/layout.php` gezet. Is er geen
   sjabloon, dan komt de gepubliceerde versie uit de database (503 als dat niet lukt).

Elk verzoek leest de gegevens opnieuw van schijf; er is geen cache. Bij deze omvang (tientallen
berichten en wedstrijden) is dat eenvoudiger dan cache-ongeldigheid regelen.

De site bepaalt zelf of hij in een submap staat (`base_path()`). Daarom lopen alle interne links via
`url()` en alle bestanden via `asset()`. `asset()` geeft CSS en JavaScript een versienummer mee.

## Keuzes

### Geen framework

Een router van enkele tientallen regels en gewone PHP-sjablonen zijn genoeg, ook voor het beheer,
en er valt niets bij te werken.
**Nadeel:** escapen gaat met de hand (`e()`, `url()`, `asset()`), en sessies, CSRF en inloggen zijn
zelf geschreven. Een vergeten `e()` wordt niet vanzelf opgemerkt.

### Opbouw op de server, JavaScript als aanvulling

Alle inhoud staat in de HTML. JavaScript regelt alleen menu, filters, tabbladen, het artikelvenster
en de clubzoeker. Kalender- en nieuwsfilters zijn gewone GET-formulieren en werken ook zonder
JavaScript. De clubzoeker (selectie, afstand, kaart) heeft het wel nodig.

**Nadeel:** filterlogica bestaat twee keer, in PHP (eerste weergave) en in JavaScript (daarna).
De gecombineerde nieuwsfilters staan in `NEWS_COMBINED_FILTERS` én in `site.js`. Wijzig ze samen.

### Echte URL's

`/wedstrijden/kalender` in plaats van `#/wedstrijden/kalender`. Dat is beter voor zoekmachines en
delen, maar vraagt URL-herschrijving in de webserver. Oude `#/`-adressen worden in de browser
doorgestuurd.

### Inhoudspagina's als blokken in de database

De inhoudspagina's staan als blokken in de database (zie hieronder); zonder database zijn ze niet
beschikbaar. Startpagina, nieuws, kalender en clubzoeker hebben een sjabloon in `templates/pages/`,
omdat ze eigen logica hebben. Alleen hun vaste teksten komen uit de database. Lukt dat niet, dan tonen
ze de automatische inhoud met korte koppen uit `app/page_texts.php`.

### Vaste inhoud in PHP-bestanden

Menu, footer, contactgegevens, iconen en routes staan in `app/data/`. Dat vraagt
geen database en wijzigingen zijn in git te volgen.
**Nadeel:** alleen iemand die bestanden kan bewerken, kan de inhoud aanpassen.

### Eén bevroren stylesheet

`public/assets/css/site.css` is de ongecomprimeerde CSS uit de oorspronkelijke bouw, inclusief de
Tailwind-hulpklassen die toen gebruikt werden, met onderaan aanvullingen voor deze versie.
**Gevolg:** een nieuwe Tailwind-klasse in een sjabloon doet niets. Nieuwe opmaak is gewone CSS.

### Niets van derden laden, behalve de kaart

Lettertypen, iconen en Leaflet worden meegeleverd. Alleen kaarttegels (OpenStreetMap) en het zoeken
op plaats of postcode (PDOK) gaan vanuit de browser naar buiten. De publieke site zet geen cookies.
Daarnaast zoekt de server bij PDOK de coördinaten op als in het beheer een club een (nieuw) adres
krijgt; alleen postcode en huisnummer worden verstuurd.

## Beheer

`dispatch()` geeft alles onder `/admin` door aan `app/admin/router.php`. Elke pagina behalve inloggen
en wachtwoordherstel vraagt een ingelogde gebruiker; gebruikersbeheer vraagt de rol `admin`, een
`editor` beheert alleen het eigen profiel (en later de inhoud).

Uitgangspunten:

- **Elk formulier heeft een CSRF-token**; de router weigert een POST zonder.
- **De gebruiker wordt elk verzoek opnieuw gelezen.** Uitschakelen werkt direct, en
  `session_version` ophogen beëindigt alle sessies.
- **Wachtwoorden** met Argon2id. Links om er een in te stellen zijn eenmalig; de database bewaart
  alleen de hash van het token.
- **Niets verraden:** inloggen en herstel zeggen niet of een account bestaat.
- **Begrensd:** 5 pogingen per naam en IP-adres of 20 per IP-adres per kwartier.
- **Tijden** staan in de database in UTC.
- **Geen scripts:** de Content-Security-Policy staat geen inline JavaScript of bronnen van derden toe.

De keuzes en het databaseschema staan uitgebreider in [CMS-PLAN.md](CMS-PLAN.md).

## API

`dispatch()` geeft alles onder `/api` door aan `app/api/router.php`. Uitgangspunten:

- **Een sleutel in plaats van een sessie** (`Authorization: Bearer`). Elke gebruiker heeft er hooguit één. Die
  verloopt niet en is in het profiel terug te lezen, dus de database bewaart haar leesbaar: houd reservekopieën afgeschermd.
  Een nieuw wachtwoord trekt de sleutel in. CSRF speelt niet,
  omdat een browser de sleutel niet vanzelf meestuurt.
- **Dezelfde regels als het beheer.** Opslaan, controleren en publiceren gebruiken de functies van de
  editor en de formulieren. Wel is de API strenger: onbekende velden en waarden geven een fout in
  plaats van stil te vervallen (`app/api/input.php`).
- **Versienummers** zijn verplicht bij wijzigen, zodat niemand ongemerkt werk van een ander overschrijft.
- **Zelfbeschrijvend:** `GET /api` geeft `app/api/api.md`, `GET /api/schema` volgt uit `app/blocks.php`
  en `app/lists.php`. Een nieuw bloktype werkt dus vanzelf; pas `api.md` aan als de werkwijze wijzigt.

Geen gebruikersbeheer.

## Inhoud uit de database

Een pagina is een lijst blokken. Het gewone blok is een sectie met daarin onderdelen (tekst, kaarten,
tabel, uitklaplijst enzovoort). `app/blocks.php` beschrijft per blok en onderdeel de velden; daaruit
volgen het eigenschappenvenster van de editor en de controles. De opmaak staat in `templates/blocks/` en `templates/parts/`.
"Snel naar" volgt uit de blokken. Het anker van een blok is niet te bewerken, omdat adressen in
`routes.php` ernaar verwijzen.

`pages` bewaart het concept, `page_revisions` elke gepubliceerde versie; de site toont de actuele.
Een pagina omzetten: inhoud als JSON in `app/migrations/content/`, een PHP-migratie die `import_page()`
aanroept, en het sjabloon plus de regel onder `meta` in `routes.php` verwijderen.
Details en volgorde: [CMS-PLAN-PAGINAS.md](CMS-PLAN-PAGINAS.md).

## Visuele editor

`/admin/pages/{pagina}/edit` toont de pagina in een iframe, met de echte sjablonen. Code:
`app/admin/editor.php`, `public/assets/js/editor.js` (scherm) en `editor-text.js` (opmaak).

- **Alleen de server bouwt HTML.** De editor houdt de pagina als JSON bij en laat haar na een
  wijziging in de opbouw opnieuw opbouwen. Typen past alleen het tekstveld en de JSON aan.
- **Sjablonen wijzen hun velden aan** met de functies uit `app/edit.php` (`t()`, `m()`, `mb()`,
  `ed_node()`). Op de publieke site voegen die niets toe. Gebruik ze ook in een nieuw sjabloon, anders
  is de tekst alleen in het eigenschappenvenster te bewerken.
- **Opmaak** staat als tekst in de JSON: `**vet**`, `_cursief_`, `[tekst](link)` en
  `[tekst]{serif large orange mark-yellow}`, en een afbeelding in de tekst als
  `![beschrijving](uploads/foto.jpg){right small}` (`left`, `center` of `right`; `small` of `large`);
  een `\` maakt van een teken gewoon tekst. Kleuren en
  letters zijn een vaste keuze (`TEXT_STYLES` in `app/blocks.php`, klassen in `site.css`,
  en de werkbalk in `templates/admin/editor.php`).

## Lijsten

Clubs, eigen nieuwsberichten en handmatige wedstrijden staan per regel als JSON in `list_items`.
De velden per lijst staan in `app/lists.php`; de formulieren en controles zijn dezelfde als die van
de blokken. Anders dan bij pagina's is er geen concept en geen historie: opslaan staat direct op de
site, en het vinkje "Zichtbaar" verbergt een regel.

Een eigen nieuwsbericht of wedstrijd wijkt voor dezelfde uit de synchronisatie (zelfde kenmerk
of adres). Zonder database ontbreken deze regels: nieuws en kalender tonen dan alleen het
gesynchroniseerde deel, en de clubzoeker meldt dat de lijst niet beschikbaar is.

## Uploads

`app/media.php` slaat bestanden op in `public/uploads/`, met gegevens in de tabel `media`.

Een geüploade foto is hooguit 2000 px aan de lange zijde; de browser verkleint al vóór het versturen
(`public/assets/js/upload.js`). Naast de foto komen versies van 320 en 960 px breed (`naam.w320.jpg`,
`app/images.php`), die niet in `media` staan. De sjablonen kiezen met `image_src()` een passend formaat.
Nieuwsfoto's hebben geen kleinere versies.

Bestanden zijn in te delen in categorieën met subcategorieën (`app/media_categories.php`, tabel
`media_categories`); een bestand staat in hooguit één categorie. Eén categorie kan gemarkeerd zijn als
'Nieuws' en één als 'Collectie'. De foto's van knas.nl staan ook in `media`, in de categorie 'Nieuws':
de synchronisatie zet ze in `public/uploads/news/` en meldt ze aan. In `public/images/news/` staan alleen
nog de foto's bij `app/seed/news.json`.

Een nieuwsbericht zonder eigen foto krijgt een foto uit 'Collectie', gekozen op de trefwoorden van de
categorieën (`app/news_photos.php`). De synchronisatie legt de keuze vast (tabel `news_photo_links`); in
het beheer is zij per bericht aan te passen (`/admin/news-photos`), ook bij berichten met een eigen foto. Een
vervanging van een eigen foto staat op de kaart en in het artikel; de synchronisatie haalt de vervangen
foto dan niet meer op. Een foto bij een bericht zonder eigen foto staat alleen op de kaart. Zonder database of zonder foto's in de collectie heeft zo'n bericht geen foto.

Uitgangspunten:

- De soort volgt uit de inhoud (`finfo`), niet uit de naam; de extensie bepalen wij.
- Foto's worden opnieuw opgeslagen en verkleind. Daarmee verdwijnen ook gegevens zoals de locatie.
- In de uploadmap voert de webserver niets uit (`public/uploads/.htaccess`).
- Ook alle foto's voor pagina's en lijsten staan hier, niet in git (migratie 012). In
  `public/images/` blijven de logo's, de nieuwsfoto's bij `app/seed/` en `fencing-01` t/m `-10`,
  die de synchronisatie als reservefoto gebruikt. Bij een nieuwe installatie komen de foto's uit de
  reservekopie van `public/uploads/`: zet ze terug vóór `bin/migrate.php`.
- Een bestand dat in een concept of op de site staat, kan niet worden verwijderd.

## Synchronisatie

`bin/sync.php` kent drie taken: `news`, `calendar` en `international`. Ze zijn omzettingen van de
drie Node-scripts.

| Taak | Bron | Resultaat |
|---|---|---|
| `news` | RSS en tracker van knas.nl, de 60 nieuwste | `news.json` en foto's |
| `calendar` | nahouw.net, Nederlandse wedstrijden | `calendar.json` |
| `international` | pagina met aanmeldingen op knas.nl | PDF en `international.json` |

Uitgangspunten:

- **Bij twijfel blijft het oude staan.** Een onbereikbare bron, een lege lijst of een kalender die
  meer dan een kwart korter is, overschrijft niets.
- **Schrijven gebeurt in één keer** (tijdelijk bestand, dan hernoemen).
- **Er draait er maar één tegelijk** (bestandsslot).
- **Cron merkt problemen op:** waarschuwingen gaan naar stderr, en bij een mislukte taak is de
  afsluitcode niet nul. Een mislukte taak houdt de andere niet tegen.

De nieuwstekst wordt opnieuw opgebouwd uit een lijst toegestane tags, met alle tekst ge-escaped.
De sjablonen tonen die HTML ongefilterd, dus **deze opschoning is de beveiliging** tegen
ongewenste code van de bron. Pas `sanitize_body()` in `app/sync/news.php` met dat in gedachten aan.

Het lezen van de bronnen gaat met reguliere expressies, net als in het origineel. Een wijziging in
de opmaak van knas.nl of nahouw.net kan het breken.

## Verschillen met het origineel

- Synchronisatie via cron op de server in plaats van GitHub Actions. Gegevens worden niet meer
  in git vastgelegd.
- Een verversing is direct zichtbaar; er hoeft niets opnieuw gebouwd te worden.
- Artikelen worden na elkaar opgehaald in plaats van vijf tegelijk.
- Wedstrijden die niet op de Nahouw-overzichtspagina staan, zijn afgesplitst naar
  een eigen lijst in het beheer. In het origineel stonden ze in het gegenereerde kalenderbestand,
  waardoor de beveiliging tegen te korte lijsten elke verversing weigerde.
- Niet overgenomen: de styleguide, de build als één HTML-bestand en de mappen `archive/` en `Content/`.

## Discussiepunten

1. **Inhoudsbeheer.** Pagina's en lijsten staan in de database; menu, footer en contactgegevens
   nog niet (zie [CMS-PLAN-PAGINAS.md](CMS-PLAN-PAGINAS.md)).
2. **Uitrol.** Gesynchroniseerde bestanden staan niet in git. Na een nieuwe installatie ontbreekt
   `internationale-aanmeldingen-actueel.pdf` tot de eerste synchronisatie. Bij uitrol met rsync wordt
   het bestand overgeslagen (zie de README).
3. **Handmatige wedstrijden.** Ze werken niet vanzelf bij en moeten na afloop opgeruimd worden. Is er
   een Nahouw-bron die ze wel bevat?
4. **Tailwind.** De resterende hulpklassen (vooral in het artikelvenster) kunnen vervangen worden
   door gewone CSS, zodat er één manier van opmaken overblijft.
5. **Tests.** Er zijn geen automatische tests. De synchronisatie is de eerste kandidaat: opgeslagen
   voorbeeldpagina's van de bronnen met de verwachte uitvoer.
   Een bericht van knas.nl is lokaal aan te passen (`app/news_override.php`): een eigen bericht met hetzelfde
   kenmerk gaat voor, en de synchronisatie verwijdert het samen met het origineel.
6. **Opruimen.** De synchronisatie bewaart de 60 nieuwste berichten van knas.nl en verwijdert daarna de foto's
   in de categorie 'Nieuws' die nergens meer bij horen. Eigen nieuws uit het beheer blijft staan.
7. **Repositorygrootte.** Afbeeldingen en documenten (ruim 20 MB) staan in git.
