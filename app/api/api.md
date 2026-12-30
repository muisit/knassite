# API van de KNAS-website

Basisadres: `{base}/api`. Elk verzoek heeft de header `Authorization: Bearer <sleutel>` nodig.
Antwoorden zijn JSON; verzoeken met inhoud ook (`Content-Type: application/json`), behalve uploaden.
Fouten: `{"error": "…", "details": ["…"]}` met status 400, 401, 404, 405, 409, 413, 422 of 503.

## Werkwijze

1. Lees `GET /api/schema`: de soorten blokken en onderdelen met hun velden, de velden van de lijsten,
   de pictogrammen en de beschikbare afbeeldingen.
2. Lees wat je wilt wijzigen en onthoud `version`. Stuur die mee bij het wijzigen. Status 409 betekent
   dat iemand anders intussen wijzigde: lees opnieuw en voer je wijziging daarop uit.
3. Pagina's: wijzigingen komen in het **concept**. Pas `publish` zet ze op de site.
4. Lijsten (clubs, nieuws, wedstrijden): wijzigingen staan **direct op de site**. Verwijderen is definitief.

Publiceer alleen als de gebruiker dat wil. Staat bij een pagina al `unpublished_changes: true` voordat
je begint, dan zijn er wijzigingen van iemand anders die je mee zou publiceren: vraag het eerst.

## Pagina's

| Verzoek | Doet |
|---|---|
| `GET /api/pages` | Alle pagina's met naam, titel, paden en versie |
| `GET /api/pages/{naam}` | Het concept: `title`, `description`, `blocks`, `version` |
| `PUT /api/pages/{naam}` | `{version, title?, description?, blocks?}` vervangt wat je meestuurt |
| `POST /api/pages/{naam}/blocks` | `{version, position?, block}` voegt een blok toe (zonder `position`: achteraan) |
| `PUT /api/pages/{naam}/blocks/{nr}` | `{version, block}` vervangt één blok |
| `DELETE /api/pages/{naam}/blocks/{nr}?version=…` | Verwijdert één blok |
| `GET /api/pages/{naam}/preview` | `{html}`: de inhoud van het concept zoals de site haar toont |
| `POST /api/pages/{naam}/publish` | `{version}` zet het concept op de site |
| `GET /api/pages/{naam}/revisions` | De laatste gepubliceerde versies |
| `POST /api/pages/{naam}/restore` | `{version, revision}` zet een eerdere versie terug als concept |

`{nr}` is de plek in `blocks`, vanaf 0. Een blok of onderdeel stuur je altijd in zijn geheel: een veld
dat je weglaat, wordt leeg. Lees het dus, pas het aan en stuur alles terug.

- Gewone inhoud staat in een blok `section`, met in `parts` de onderdelen (tekst, kaarten, tabel, …).
  Een onderdeel toevoegen of verwijderen is dus: het blok lezen, `parts` aanpassen, het blok vervangen.
- `anchor` niet wijzigen; bij een nieuw blok leeg laten.
- De paginakop (`header`) blijft op zijn plek.
- Bij `fixed_blocks: true` (startpagina, nieuws, kalender, clubs) kun je alleen teksten en foto's wijzigen.
- Nieuwe pagina's maken, en menu, footer en contactgegevens wijzigen, kan niet.

Voorbeeld: een sectie met tekst toevoegen.

```json
{"version": 3, "block": {"type": "section", "title": "Nieuwe kop", "parts": [
  {"type": "text", "style": "prose", "text": "Eerste alinea.\n\nTweede alinea met een [link](/contact)."}
]}}
```

## Opmaak in tekstvelden

`**vet**`, `_cursief_`, `[tekst](link)`, `[tekst]{serif large orange}` (zie `text_styles`) en
`![beschrijving](uploads/foto.jpg){right small}`. In lange velden scheidt een lege regel alinea's,
beginnen opsommingen met `- ` en een tussenkop met `## `. Geen HTML. Links beginnen met `/`, `#`,
`docs/`, `uploads/`, `https://`, `mailto:` of `tel:`.

## Lijsten: `clubs`, `news`, `tournaments`

| Verzoek | Doet |
|---|---|
| `GET /api/lists/{lijst}` | Alle regels, ook de verborgen |
| `GET /api/lists/{lijst}/{id}` | Eén regel |
| `POST /api/lists/{lijst}` | `{data: {…}, visible?}` voegt een regel toe |
| `PATCH /api/lists/{lijst}/{id}` | `{version, data?: {…}, visible?}` wijzigt alleen de genoemde velden |
| `DELETE /api/lists/{lijst}/{id}` | Verwijdert de regel |

Datums zijn `jjjj-mm-dd`. De coördinaten van een club worden bij het adres opgezocht.
`visible: false` verbergt een regel zonder haar te verwijderen.

Een regel in `news` met `data.ref` (bijvoorbeeld `news-4001`) is de lokale versie van dat bericht van knas.nl en
wordt in plaats daarvan getoond; met `visible: false` staat het bericht helemaal niet op de site. De synchronisatie verwijdert haar als het bericht niet meer bij de 60 nieuwste
hoort. Zo'n versie maak je in het beheer; `ref` is via de API niet te zetten. `data.html` is de tekst uit de
tekstverwerker; geef je `text` mee, dan vervangt die tekst haar.

## Bestanden

| Verzoek | Doet |
|---|---|
| `GET /api/media` | Alle geüploade bestanden |
| `POST /api/media` | Upload als `multipart/form-data`: `file`, en optioneel `title`, `alt`, `credit`, `category_id` |
| `PATCH /api/media/{id}` | `{title?, alt?, credit?, category_id?}`; `category_id: null` haalt het bestand uit zijn categorie |
| `DELETE /api/media/{id}` | Verwijdert een bestand dat niet op een pagina of in een lijst staat (zie ook `news` hieronder) |

Toegestaan: JPG, PNG, WebP, PDF, Word, Excel en PowerPoint. Gebruik daarna `path` uit het antwoord
in een afbeeldingsveld of link.

```sh
curl -H "Authorization: Bearer $KNAS_KEY" -F file=@foto.jpg -F alt="Twee schermers" {base}/api/media
```

Elk bestand heeft `news`: de id's van de nieuwsberichten die de foto tonen. Foto's met een `path` onder
`uploads/news/` komen van knas.nl; de synchronisatie voegt ze toe. Zo'n foto is te verwijderen als `news`
leeg is en geen pagina of lijst haar gebruikt. Een geüpload bestand kun je ook verwijderen als een bericht het
toont: dat bericht krijgt dan weer zijn eigen foto, of een andere uit 'Collectie'. Welke foto bij een bericht
staat, kies je in het beheer; dat kan niet via de API. De synchronisatie bewaart de 60 nieuwste berichten en ruimt daarna op: foto's in de categorie
'Nieuws' (met subcategorieën) die nergens bij horen, verdwijnen, ook als jij ze daar hebt gezet.

### Categorieën

Een bestand staat in hooguit één categorie. Categorieën kunnen subcategorieën hebben.

| Verzoek | Doet |
|---|---|
| `GET /api/media-categories` | Alle categorieën in boomvolgorde: `id`, `parent_id`, `name`, `mark`, `keywords`, `path`, `files` |
| `POST /api/media-categories` | `{name, parent_id?, mark?, keywords?}` |
| `GET /api/media-categories/{id}` | Eén categorie |
| `PATCH /api/media-categories/{id}` | `{name?, parent_id?, mark?, keywords?}` |
| `DELETE /api/media-categories/{id}` | Alleen zonder markering en subcategorieën; de bestanden blijven, zonder categorie |

`mark` is `"news"` (hier komen de foto's van knas.nl), `"collection"` of `null`. Elke markering hoort bij
hooguit één categorie: geef je haar aan een andere, dan verhuist ze.

`keywords` is tekst, gescheiden door komma's. Een nieuwsbericht zonder eigen foto krijgt een foto uit de
categorie onder 'Collectie' waarvan de trefwoorden het vaakst in titel en tekst staan; zonder duidelijke
winnaar uit een categorie zonder trefwoorden. De synchronisatie legt die keuze vast; gewijzigde trefwoorden
veranderen bestaande keuzes pas na 'Opnieuw toewijzen' in het beheer, wat niet via de API kan.
