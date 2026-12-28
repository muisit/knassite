# Plan: CMS, stap 1: gebruikersbeheer

Status: stap 1 tot en met 5 zijn uitgevoerd; gebruikersbeheer staat op https://schermen.org/admin.

## Doel en afbakening

Een afgeschermd beheerdeel onder `/admin` met inloggen, wachtwoord herstellen en beheer van
gebruikers. Daarna gaat het CMS vooral de pagina's beheren, stap voor stap uitgebreid. Dat krijgt
een eigen plan en valt buiten deze stap. Tweestapsverificatie is nu niet nodig.

Uitgangspunten blijven: PHP 8.3 zonder framework, Composer of bouwstap. Nieuw zijn een database
(MariaDB), sessies, een sessiecookie (alleen onder `/admin`) en uitgaande mail. De publieke site
blijft zonder database werken, zodat een databasestoring die niet raakt.

## Database

De server draait MariaDB 10.6; de database is nog leeg. Tijden staan in UTC, engine InnoDB. De
database staat standaard op `latin1`, dus elke tabel krijgt expliciet `utf8mb4`.

### `users`

| Kolom | Type | Toelichting |
|---|---|---|
| `id` | INT UNSIGNED, PK | Vaste sleutel; login, naam en adres mogen wijzigen |
| `username` | VARCHAR(32), uniek | Loginnaam, niet hoofdlettergevoelig |
| `display_name` | VARCHAR(100) | |
| `email` | VARCHAR(190), uniek | |
| `password_hash` | VARCHAR(255), NULL | NULL = nog geen wachtwoord ingesteld |
| `role` | VARCHAR(16) | `admin` of `editor`, gecontroleerd in PHP |
| `is_active` * | TINYINT(1) | Uitschakelen zonder te verwijderen |
| `session_version` * | INT UNSIGNED | Ophogen logt alle sessies van de gebruiker uit |
| `last_login_at` | DATETIME, NULL | |
| `password_changed_at` * | DATETIME, NULL | |
| `created_at` * | DATETIME | |
| `created_by` * | INT UNSIGNED, NULL | |
| `updated_at` | DATETIME | Wijzigt niet bij alleen inloggen |
| `updated_by` | INT UNSIGNED, NULL | |

\* = toegevoegd aan de gevraagde velden. `created_by` en `updated_by` verwijzen naar `users.id`
(`ON DELETE SET NULL`). NULL betekent: via de commandoregel.

**Wachtwoorden.** `password_hash()` met Argon2id in plaats van phpass. Die functie zit in PHP, maakt
zelf een salt en bewaart die in de hash. Een aparte kolom voor de seed is dus niet nodig. Met
`password_needs_rehash()` worden hashes bij het inloggen vanzelf bijgewerkt.

### `password_tokens`

| Kolom | Toelichting |
|---|---|
| `id`, `user_id` | Verwijdert mee met de gebruiker |
| `token_hash` CHAR(64), uniek | SHA-256 van het token; het token zelf staat alleen in de mail |
| `purpose` | `reset` (1 uur geldig) of `invite` (72 uur geldig) |
| `expires_at`, `used_at`, `created_at` | Eenmalig te gebruiken |

### `login_attempts`

`id`, `username`, `ip`, `kind` (`login` of `reset`), `created_at`. Dient om raden en mailbommen af te
remmen. Oude regels worden bij gebruik opgeruimd.

### `schema_migrations`

Houdt bij welke bestanden uit `app/migrations/` zijn uitgevoerd (`php bin/migrate.php`).

## Pagina's

| Pad | Wat | Wie |
|---|---|---|
| `/admin` | Startpagina | ingelogd |
| `/admin/login` | Inloggen met loginnaam of e-mailadres | iedereen |
| `/admin/logout` | Uitloggen (alleen POST) | ingelogd |
| `/admin/forgot-password` | Herstellink aanvragen | iedereen |
| `/admin/reset-password?token=…` | Nieuw wachtwoord instellen | met geldig token |
| `/admin/profile` | Eigen naam, adres en wachtwoord | ingelogd |
| `/admin/users` | Overzicht | admin |
| `/admin/users/new` | Gebruiker toevoegen | admin |
| `/admin/users/{id}` | Bewerken, uitschakelen, verwijderen | admin |

Niet ingelogd op een afgeschermd pad leidt naar `/admin/login`, en na inloggen terug.

## CRUD voor gebruikers

**Overzicht.** Tabel met loginnaam, naam, e-mail, rol, actief en laatste login. Sorteren op naam;
zoeken en bladeren zijn bij dit aantal niet nodig.

**Toevoegen.** Loginnaam, naam, e-mail en rol. De beheerder kiest geen wachtwoord: de gebruiker
krijgt een uitnodiging per mail en stelt het zelf in.

**Bewerken.** Dezelfde velden plus actief. Knop "Stuur herstellink". Onderaan wie wanneer het laatst
wijzigde.

**Verwijderen.** Met bevestiging. Uitschakelen is de gewone weg; verwijderen is voor vergissingen.

**Regels.**
- Jezelf uitschakelen, verwijderen of je eigen rol verlagen kan niet.
- Er blijft altijd minstens één actieve admin.
- Loginnaam: 3 tot 32 tekens, `a-z 0-9 . _ -`.
- Wachtwoord: minstens 12 tekens, verder geen samenstellingsregels.
- Een wijziging van rol, wachtwoord of actief logt bestaande sessies uit.

## Beveiliging

- **HTTPS verplicht.** De server stuurt `http://` nu niet door; dat regelen we eerst.
- Sessiecookie `Secure`, `HttpOnly`, `SameSite=Lax`, pad `/admin`. Nieuw sessie-id na inloggen.
  Verlopen na 2 uur stilte en uiterlijk na 12 uur.
- CSRF-token in elk formulier. Alle queries als prepared statements (PDO).
- Inloggen en herstel geven dezelfde melding, of een account nu bestaat of niet.
- Na 5 mislukte pogingen per naam en adres, of 20 per adres, een kwartier wachten.
  Zo kan een buitenstaander niet eenvoudig een account op slot zetten.
- De herstelpagina verbruikt het token pas bij het opslaan (mailscanners openen links).
- Links in mail gebruiken het adres uit de configuratie, niet de `Host`-header.
- Beheerpagina's krijgen `no-store`, `noindex` en `Referrer-Policy: no-referrer`.

"Verborgen" betekent hier: niet gelinkt en niet geïndexeerd. De bescherming is de login, niet het pad.

## Opzet in de code

```text
app/admin/        routing, sessie en rechten, CSRF, gebruikers, mail
app/db.php        PDO-verbinding
app/migrations/   001-users.sql
templates/admin/  eigen layout en pagina's
config/           config.php (niet in git), config.example.php, .htaccess
bin/migrate.php
bin/user.php      gebruiker aanmaken, wachtwoord instellen, herstellink tonen
```

`dispatch()` geeft alles onder `/admin` door aan de beheerrouter.

`config/config.php` bevat de databasegegevens, het adres van de site en de afzender van de mail. Het
staat buiten de webroot en wordt bij het uitrollen met rsync overgeslagen.

## Eerste gebruiker

```sh
php bin/migrate.php
php bin/user.php create --username=michiel --name="Michiel" --email=michiel@muisit.nl --role=admin
```

Zonder wachtwoord. Michiel stelt het zelf in via "Wachtwoord vergeten". Komt de mail niet aan, dan
toont `php bin/user.php reset-link michiel` de link op de commandoregel.

## Mail

Verzenden met `mail()` van PHP via de server, afzender `noreply@schermen.org`. SPF voor
`schermen.org` staat goed; DMARC staat op `p=none`. Of de mail in de inbox komt, moet blijken uit een
proef. Zo niet, dan sturen we via SMTP met een mailbox.

## Rollen

| | admin | editor |
|---|---|---|
| Eigen profiel | ja | ja |
| Inhoud bewerken (later) | ja | ja |
| Gebruikers beheren | ja | nee |

## Lokaal testen

`docker compose up` geeft PHP 8.3 met Apache en MariaDB 10.6 (zie de README). Elke stap wordt daar
getest voordat die wordt uitgerold.

## Volgorde van bouwen

1. HTTPS-doorverwijzing, configuratie, databaseverbinding en migraties.
2. `bin/user.php`, inloggen, uitloggen, afscherming.
3. Wachtwoord vergeten en instellen, met mailproef.
4. Gebruikersbeheer en profiel.
5. `README.md` en `ARCHITECTURE.md` bijwerken, uitrollen.

## Open punten

1. **Rollen.** Rechten per pagina of onderdeel en goedkeuren van
   publicaties kunnen wachten tot het paginabeheer.
2. **Paginabeheer (volgende stap).** De teksten staan nu in `templates/pages/*.php`. Te bepalen: wat
   daarvan naar de database gaat, hoe bewerken eruitziet en welke pagina's eerst.
3. **Logboek** van wie wat wijzigde (`audit_log`): nu niet voorzien; `updated_by` toont alleen de
   laatste wijziging.
4. **Taal** van het beheer: voorstel is Nederlandse teksten met Engelse paden.
