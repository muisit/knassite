# Architectuur van de KNAS-website

Dit document beschrijft hoe de site in elkaar zit, waarom dat zo is en wat nog ter discussie staat.
Installeren en beheren staat in de [README](../README.md).

## Doel en uitgangspunten

De site is omgezet van een React-applicatie (`CB-ICT/KNAS-Website`, gepubliceerd via GitHub Pages)
naar iets dat op gewone hosting draait.

- PHP 8.3 en cron, met MariaDB voor het beheer. Geen Node, Composer, framework of bouwstap.
- De publieke site heeft geen database nodig; alleen `/admin` gebruikt er een.
- Wat in de repository staat is wat op de server draait.
- Uiterlijk en inhoud zijn gelijk aan het origineel. De omzetting is geen herontwerp.

## Overzicht

```text
                          cron
                           │
  knas.nl, nahouw.net ──► bin/sync.php ──► var/data/*.json
                                      └──► public/images/news/, PDF in public/docs/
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
3. Het sjabloon uit `templates/pages/` wordt gebufferd en in `templates/layout.php` gezet.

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

### Statische pagina's als platte HTML

De meeste sjablonen in `templates/pages/` zijn eenmalig gegenereerd uit de React-componenten en
daarna leesbaar opgemaakt. Het migratiescript zit niet in de repository: vanaf nu zijn de sjablonen
de bron en bewerk je ze direct.

**Nadeel:** herhaalde blokken (paginakop, kruimelpad, tabellen) staan per pagina uitgeschreven.
Een wijziging in zo'n blok moet op meerdere plekken.

### Vaste inhoud in PHP-bestanden

Menu, routes, clubs, redactioneel nieuws en handmatige wedstrijden staan in `app/data/`. Dat vraagt
geen database en wijzigingen zijn in git te volgen.
**Nadeel:** alleen iemand die bestanden kan bewerken, kan de inhoud aanpassen.

### Eén bevroren stylesheet

`public/assets/css/site.css` is de ongecomprimeerde CSS uit de oorspronkelijke bouw, inclusief de
Tailwind-hulpklassen die toen gebruikt werden, met onderaan aanvullingen voor deze versie.
**Gevolg:** een nieuwe Tailwind-klasse in een sjabloon doet niets. Nieuwe opmaak is gewone CSS.

### Niets van derden laden, behalve de kaart

Lettertypen, iconen en Leaflet worden meegeleverd. Alleen kaarttegels (OpenStreetMap) en het zoeken
op plaats of postcode (PDOK) gaan vanuit de browser naar buiten. De publieke site zet geen cookies.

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
  `app/data/extra-tournaments.php`. In het origineel stonden ze in het gegenereerde kalenderbestand,
  waardoor de beveiliging tegen te korte lijsten elke verversing weigerde.
- Niet overgenomen: de styleguide, de build als één HTML-bestand en de mappen `archive/` en `Content/`.

## Discussiepunten

1. **Inhoudsbeheer.** Er is nu een beheerdeel met gebruikers; het bewerken van pagina's is de
   volgende stap. Te bepalen: wat van `templates/pages/` naar de database gaat en hoe bewerken werkt.
2. **Uitrol.** Gesynchroniseerde bestanden staan niet in git. Na een nieuwe installatie ontbreekt
   `internationale-aanmeldingen-actueel.pdf` tot de eerste synchronisatie. Bij uitrol met rsync wordt
   het bestand overgeslagen (zie de README).
3. **Handmatige wedstrijden.** Ze werken niet vanzelf bij en moeten na afloop opgeruimd worden. Is er
   een Nahouw-bron die ze wel bevat?
4. **Herhaling in sjablonen.** Paginakop en kruimelpad kunnen naar `partials/`. Loont zodra er vaker
   aan de opmaak gewerkt wordt.
5. **Tailwind.** De resterende hulpklassen (vooral in het artikelvenster) kunnen vervangen worden
   door gewone CSS, zodat er één manier van opmaken overblijft.
6. **Tests.** Er zijn geen automatische tests. De synchronisatie is de eerste kandidaat: opgeslagen
   voorbeeldpagina's van de bronnen met de verwachte uitvoer.
7. **Foto's opruimen.** Nieuwsfoto's van verwijderde berichten blijven staan, net als in het origineel.
8. **Repositorygrootte.** Afbeeldingen en documenten (ruim 20 MB) staan in git.
9. **De oude repository.** Zolang daar nog aan gewerkt wordt, moeten wijzigingen met de hand worden
   overgenomen. Wanneer stopt die?
