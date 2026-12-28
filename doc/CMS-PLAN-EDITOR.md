# Plan: CMS, stap 3: visuele editor

Status: stap 1 tot en met 6 zijn lokaal uitgevoerd en nog niet uitgerold. De keuze uit stap 1 is eigen code, zonder bibliotheek. Vervolg op
[CMS-PLAN-PAGINAS.md](CMS-PLAN-PAGINAS.md).

## Doel en afbakening

De formulieren voor pagina's worden vervangen door een editor over het hele scherm, waarin de pagina
eruitziet als op de site. Blokken sleep je vanaf de zijkant op hun plek, teksten typ je in de pagina
zelf en de opmaak staat in een werkbalk bovenin.

Ongewijzigd blijven: de blokken als JSON in de database, concept en publiceren, historie en de
sjablonen die de publieke site opbouwen. Buiten deze stap: een vrije opmaak (eigen kolombreedtes,
marges, blokken die over elkaar liggen), bewerken op telefoon of tablet, en de lijsten (clubs, nieuws,
wedstrijden), die hun formulier houden.

## Opzet van het scherm

```text
┌──────────────────────────────────────────────────────────────────────┐
│ ← Pagina's │ Stijl ▾ Letter ▾ Grootte ▾  B  I  Kleur  Markering     │
│            │ Lijst  Link  Afbeelding │ ↶ ↷ │ Opslaan  Publiceren    │
├──────────────┬───────────────────────────────────────────────────────┤
│ Blokken      │                                                       │
│  Sectie      │     de pagina in de echte opmaak (iframe);            │
│  Oproep      │     teksten aanklikken en typen,                      │
│ Onderdelen   │     blokken slepen aan een greep                      │
│  Tekst       │                                                       │
│  Kaarten …   │                                                       │
├──────────────┤                                                       │
│ Eigenschappen│                                                       │
│  van wat je  │                                                       │
│  selecteert  │                                                       │
└──────────────┴───────────────────────────────────────────────────────┘
```

- **Zijbalk, boven:** de blokken en de onderdelen die in een sectie passen. Een onderdeel dat je
  tussen twee blokken laat vallen, krijgt vanzelf een sectie om zich heen.
- **In de pagina:** slepen om te plaatsen en te verplaatsen, met een lijn die toont waar het komt.
  Bij elk blok en onderdeel: omhoog, omlaag, kopiëren en verwijderen.
- **Zijbalk, onder:** wat je niet in de pagina kunt typen: achtergrond, breedte, pictogram, foto,
  adres van een knop, naam in "Snel naar". Deze velden volgen uit `app/blocks.php`, zoals de huidige
  formulieren.
- **Kaarten, stappen, tabelrijen en dergelijke:** een knop "+" in de pagina voegt er een toe.

## Techniek

### De server blijft de enige die HTML opbouwt

Er komen geen tweede sjablonen in JavaScript. De editor houdt de pagina als JSON bij.

- De sjablonen krijgen in bewerkstand kenmerken die zeggen welk veld waar staat
  (`data-field="blocks.2.parts.0.text"`). Op de publieke site verandert er niets.
- Typen past alleen de tekst in de browser en in de JSON aan.
- Verandert de opbouw (slepen, toevoegen, een eigenschap), dan stuurt de editor het blok naar de
  server en zet de teruggestuurde HTML ervoor in de plaats.
- Opslaan stuurt de JSON. De controles van nu (`clean_fields`, `field_errors`, versienummer)
  blijven gelden.

### Geen bouwstap

Gewone JavaScript in `public/assets/js/editor*.js`, zonder Node. Voor het typen in de pagina is een
meegeleverde bibliotheek denkbaar, zoals Leaflet nu. Stap 1 beslist: eigen code, of Squire (klein,
MIT) als eigen code te veel browsergedrag moet opvangen. Een complete paginabouwer zoals GrapesJS
past niet: die maakt eigen HTML en zet de sjablonen opzij.

### Opslag van de opmaak

De tekstvelden houden hun eenvoudige opmaak, uitgebreid met wat de werkbalk kan:

| Werkbalk | In de JSON |
|---|---|
| Vet, link, opsomming, tussenkop | zoals nu: `**vet**`, `[tekst](link)`, `- `, `## ` |
| Cursief | `_cursief_` |
| Lettertype, grootte, kleur, markering | `[tekst]{serif groot oranje markeer-geel}` |

De editor zet dit om naar opgemaakte tekst en weer terug. Er komt geen HTML in de database. Daardoor
blijft alles ge-escaped, hoeft er niets omgezet te worden en kan een agent de inhoud lezen en schrijven.

Lettertypen en kleuren zijn een **vaste keuze uit de huisstijl**: de twee lettertypen van de site,
vier groottes, ongeveer zes tekstkleuren en vier markeringen. Ze worden CSS-klassen, zodat de site
samenhangend blijft en het beveiligingsbeleid geen inline stijlen hoeft toe te staan.

Opmaak kan in lange teksten (inleiding, tekst, antwoord, tabelcel). Koppen, knopteksten en namen
blijven kale tekst: hun vorm hoort bij het blok. De werkbalk is daar grijs. Plakken uit Word of een
website houdt alleen over wat in de tabel hierboven staat.

### Links en afbeeldingen

- **Link:** tekst selecteren, dan kiezen uit de pagina's van de site en de uploads, of een adres
  invullen. Klikken op een link geeft aanpassen en verwijderen.
- **Afbeelding:** een kiesvenster met de mediabibliotheek, met uploaden in hetzelfde venster.
- **Nieuw onderdeel "Afbeelding":** foto, alt-tekst, onderschrift en breedte. Nu kan een foto alleen
  in vaste plekken (paginakop, personen, fototegels).
- **Afbeelding in de tekst** (later toegevoegd): met de cursor in een lopende tekst voegt de werkbalk
  de foto daar in, standaard rechts met de tekst eromheen. Plek, grootte en beschrijving staan bij de
  eigenschappen. Op een smal scherm staat de foto over de volle breedte.

## Aandachtspunten

- **Niets kwijtraken.** `:mail:` in linkteksten, `{aantal-verenigingen}`, en `|` in tabellen moeten
  heen en terug gelijk blijven. Automatische onderdelen (topsportnieuws) zijn zichtbaar, niet te typen.
- **Ankers.** Een nieuw blok heet nu `blok-<positie>`; na slepen verandert dat adres. Nieuwe blokken
  krijgen daarom bij het aanmaken een vast anker. Bestaande ankers blijven.
- **Vaste pagina's.** Start, nieuws, kalender en clubzoeker: alleen teksten en foto's aanpassen,
  niet slepen.
- **Opslaan.** Met de hand, met een waarschuwing bij verlaten zonder opslaan. Ongedaan maken geldt
  tot het verlaten van de editor; daarna is er de historie van gepubliceerde versies.
- **Beveiligingsbeleid.** Het beheer krijgt voor het iframe `frame-ancestors 'self'`; scripts blijven
  beperkt tot eigen bestanden. In het iframe draaien de scripts van de site niet, dus tabbladen en
  uitklaplijsten regelt de editor zelf (alles bereikbaar om te bewerken).
- **Controle.** De publieke HTML van alle pagina's moet voor en na gelijk zijn. Elke tekst uit de
  database moet na openen en opslaan zonder wijziging gelijk zijn.

## Volgorde van bouwen

1. **Proef:** een tekstsectie in het iframe bewerken, met vet, cursief en link, en opslaan. Hier
   valt de keuze eigen code of bibliotheek.
2. **Opmaak:** de hele werkbalk, `markup()` uitbreiden, linkvenster, plakken.
3. **Opbouwen:** zijbalk, slepen, verplaatsen, verwijderen, eigenschappen.
4. **Afbeeldingen:** kiesvenster en het onderdeel "Afbeelding".
5. **Alle blokken en onderdelen** bewerkbaar maken (ongeveer veertig sjablonen), en de vaste pagina's.
6. **Afronden:** publiceren en historie in de editor, oude formulieren voor pagina's verwijderen,
   README en ARCHITECTURE.md bijwerken.

## Agents

Het formaat blijft gelijk, dus agents hebben de editor niet nodig. Wel hebben ze een ingang nodig om
een pagina te lezen, als concept op te slaan en eventueel te publiceren, met dezelfde controles als
de editor. Dat kan als opdracht op de server (`bin/page.php`) of als API met een sleutel. Voorstel:
apart plannen, na de editor.

## Beslissingen

1. Kleuren en letters zijn een vaste keuze uit de huisstijl.
2. In de zijbalk staan blokken en onderdelen.
3. Een ingang voor agents komt later.
