# Plan: CMS, stap 2: inhoud van pagina's

Status: akkoord; stap 1 tot en met 6 zijn lokaal uitgevoerd en nog niet uitgerold. Vervolg op [CMS-PLAN.md](CMS-PLAN.md).
De formulieren uit dit plan zijn vervangen door de editor uit [CMS-PLAN-EDITOR.md](CMS-PLAN-EDITOR.md).

## Doel en afbakening

Ingelogde gebruikers passen de inhoud van pagina's aan onder `/admin`, opgeslagen in de database.

Buiten deze stap: alles wat `bin/sync.php` ophaalt (nieuws van knas.nl, kalender van Nahouw,
internationale aanmeldingen). Die blokken blijven automatisch.

## Huidige opzet

- `templates/layout.php` met `partials/header.php` en `footer.php` is de gedeelde schil.
- Elke pagina heeft een eigen sjabloon in `templates/pages/` (30 stuks) met de tekst in de HTML.
- De paginakop, het kruimelpad en de "Snel naar"-balk staan per pagina uitgeschreven.
- De inhoud bestaat uit een beperkt aantal terugkerende bouwstenen. Dat maakt beheer haalbaar.

## Kern van het voorstel

### Een pagina is een kop plus een lijst blokken

Elk bloktype heeft een vast sjabloon (`templates/blocks/<type>.php`) en een eigen invulformulier.
De redacteur bepaalt de inhoud en de volgorde; de vormgeving blijft in de code.

| Blok | Inhoud |
|---|---|
| Paginakop | titel, inleiding, knoppen, foto's |
| Sectie | kop, achtergrond, onderdelen en eventueel een zijkader |
| Oproep | titel, tekst en knoppen, onderaan een pagina |
| Wapens, Ranglijsten | de tabbladen van die twee pagina's |
| Vinklijst in kolommen, Documenten in groepen | voor ereleden en documenten |

In een sectie staan onderdelen, zoals tekst, kaarten, tegels, stappen, tabel, uitklaplijst, personen,
documenten en kader. "Snel naar" en het kruimelpad worden uit de pagina opgebouwd. Ankers zoals
`#weapons-start` liggen vast, omdat adressen in `routes.php` ernaar verwijzen.

### Tekstopmaak

Gewone tekstvelden met een kleine, vaste opmaak: `**vet**`, `[tekst](link)` en regels met `-` voor
een opsomming. Geen HTML en geen teksteditor in JavaScript. Alles wordt ge-escaped; links mogen
alleen intern, `https:` of `mailto:` zijn.

### De publieke site leest uit de database

```text
migratie ──► database ◄── opslaan en publiceren ── /admin
                │
                └── gepubliceerde versie ──► publieke site
```

De database is de enige bron van de inhoud. Er worden geen paginabestanden op schijf geschreven en er
is geen terugval. Een concept is pas zichtbaar na publiceren.

Dit vervangt het uitgangspunt uit stap 1 dat de publieke site zonder database werkt. Bij een
databasestoring:

- tonen de omgezette pagina's een foutmelding (503) in de gewone opmaak;
- blijven het menu en de gesynchroniseerde onderdelen werken, zoals nieuws en kalender. Code die
  daarbij ook database-inhoud leest (eigen nieuwsberichten) slaat die dan over.

### Omzetten via migraties

De huidige teksten komen met migraties in de database, per pagina of per groep pagina's.

- De begininhoud staat leesbaar als JSON in `app/migrations/content/`.
- `bin/migrate.php` kan daarvoor ook PHP-migraties uitvoeren (nu alleen SQL).
- Elke migratie draait één keer en overschrijft nooit een bestaande pagina. Een latere wijziging in
  die JSON-bestanden heeft dus geen effect.
- Een omgezet sjabloon in `templates/pages/` verdwijnt. Niet omgezette pagina's werken als voorheen.
- Bij uitrollen: eerst de bestanden, dan direct `php bin/migrate.php`. Tot de migratie klaar is,
  geven de omgezette pagina's een foutmelding.

## Database

| Tabel | Inhoud |
|---|---|
| `pages` | pagina, concept (titel, omschrijving en blokken als JSON), versienummer, gepubliceerde versie, gewijzigd door en op |
| `page_revisions` | elke gepubliceerde versie, met door wie en wanneer; de site toont de actuele |
| `list_items` | clubs, eigen nieuwsberichten en wedstrijden: per regel JSON, zichtbaar, versienummer, gewijzigd door en op |
| `media` | bestand, soort, alt-tekst, fotograaf, geüpload door en op |

De blokken staan als JSON in één veld. Een tabel per bloktype levert hier niets op: een pagina wordt
altijd als geheel gelezen en geschreven. Het versienummer voorkomt dat twee mensen elkaars werk
overschrijven.

## In het beheer

- `/admin/pages`: overzicht met status (gewijzigd, gepubliceerd).
- `/admin/pages/{pagina}`: blokken toevoegen, verplaatsen en verwijderen; per blok een formulier.
- Voorbeeld van het concept in de echte opmaak, voor het publiceren.
- Publiceren, en een eerdere versie terugzetten.
- `/admin/media`: afbeeldingen en documenten uploaden en kiezen.

Alles werkt met gewone formulieren. Admin en editor mogen beide bewerken en publiceren.

## Aandachtspunten

- **Schrijfrechten.** De webserver moet kunnen schrijven in `public/uploads/`.
  Nu hoeft die alleen te lezen. Dit moet op de server geregeld en getest worden.
- **Uploads.** Alleen JPG, PNG, WebP, PDF en Office-documenten, gecontroleerd op inhoud, met een
  maximale grootte. In `public/uploads/` wordt geen PHP uitgevoerd. Verkleinen vraagt `gd`.
- **Uitrol.** `public/uploads/` moet buiten git en rsync blijven.
- **Reservekopie.** De inhoud staat straks niet meer in git. Een dagelijkse dump van de database en
  een kopie van de uploads zijn dan nodig.
- **Lokaal draaien.** De publieke site heeft dan ook lokaal een database nodig (Docker);
  `php -S` alleen is niet meer genoeg. README en ARCHITECTURE.md worden hierop aangepast.
- **Voorbeeld.** Het beheer verbiedt inline JavaScript; de voorbeeldpagina heeft daar een
  aangepaste regel voor nodig.

## Volgorde van bouwen

1. **Proef met twee pagina's** (ereleden en documenten): tabellen, bloksjablonen, migraties met de
   inhoud en tonen vanuit de database. Nog geen beheer. Controle: de HTML voor en na is gelijk.
2. **Bewerken:** formulieren, voorbeeld, publiceren en historie, voor die twee pagina's.
3. **Uploads** en de mediabibliotheek.
4. **Overige inhoudspagina's** in groepen omzetten, met de bloktypes die ze nodig hebben.
5. **Startpagina en koppen** van nieuws, kalender en clubzoeker (alleen de vaste teksten).
6. **Lijsten:** clubs, eigen nieuwsberichten en handmatige wedstrijden, met een eigen formulier per
   soort. Later eventueel menu, footer en contactgegevens.

## Keuzes

- Redacteuren mogen blokken toevoegen, verplaatsen en verwijderen.
- Nieuwe pagina's aanmaken kan niet; adressen en menu blijven in de code.
- Admin en editor publiceren zelf; er is geen goedkeuring.
- Clubs, eigen nieuws en handmatige wedstrijden komen als laatste.
- De oude React-repository wordt niet meer bijgewerkt.
