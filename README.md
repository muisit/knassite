# KNAS-website (PHP)

Website van de Koninklijke Nederlandse Algemene Schermbond. PHP 8.3, zonder framework,
Composer, Node of bouwstap. Onder `/admin` zit een beheerdeel. De inhoud van een deel van de pagina's
staat in de database; de overige pagina's en de gesynchroniseerde onderdelen werken zonder.

Opzet en ontwerpkeuzes: [doc/ARCHITECTURE.md](doc/ARCHITECTURE.md).

## Vereisten

- PHP 8.3 of nieuwer met `json` en `openssl`
- Voor uploaden: `fileinfo`, `gd` en bij voorkeur `exif` (anders kunnen telefoonfoto's gekanteld staan)
- Voor het beheer en de pagina's uit de database: MariaDB, `pdo_mysql`, `mbstring`, uitgaande mail en HTTPS
- Aanbevolen voor de synchronisatie: `curl` en `gd` (zonder `gd` worden nieuwsfoto's niet verkleind)
- Apache met `mod_rewrite` en `.htaccess` (of nginx, zie hieronder)
- Cron

## Installeren

1. Zet de hele map op de server, bij voorkeur buiten de webroot.
2. Laat de webroot (document root) naar `public/` wijzen.
3. De gebruiker waaronder cron draait moet kunnen schrijven in `var/`, `public/uploads/news/`
   en `public/docs/topsport/`. De webserver moet kunnen schrijven in `public/uploads/` (ook in `news/`, om
   ongebruikte nieuwsfoto's te kunnen verwijderen), en hoeft de rest
   alleen te lezen. Zet in de PHP-instellingen `upload_max_filesize` op 20M en `post_max_size` op 22M
   (met minder kun je alleen kleinere bestanden uploaden).
4. Zet de synchronisatie in cron, vier keer per dag:

   ```cron
   17 0,6,12,18 * * * php /pad/naar/knassite/bin/sync.php --quiet
   ```

   Met `--quiet` geeft cron alleen uitvoer (en dus mail) als er iets misgaat.

Draai de synchronisatie één keer met de hand om te controleren of alles werkt: `php bin/sync.php`.
Eén onderdeel kan ook: `php bin/sync.php news`, `calendar` of `international`.

Kan de webroot niet naar `public/` wijzen, dan werkt de site ook op `…/knassite/public/`.
De `.htaccess`-bestanden in de andere mappen schermen die af (alleen Apache).

### nginx

```nginx
root /pad/naar/knassite/public;
index index.php;
client_max_body_size 22m;
# Bestanden van gebruikers nooit uitvoeren.
location ^~ /uploads/ { try_files $uri =404; add_header X-Content-Type-Options nosniff; }
location / { try_files $uri /index.php$is_args$args; }
location = /index.php {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_pass unix:/run/php/php8.3-fpm.sock;
}
```

### Bijwerken met rsync

Sla de opgehaalde gegevens over, anders overschrijf je die op de server:

```sh
rsync -av --chmod=D755,F644 --exclude=.git --exclude='/docker*' --exclude='/var/data' --include='/public/uploads/.htaccess' --exclude='/public/uploads/*' --exclude='/config/config.php' --exclude='*-actueel.pdf' ./ server:/pad/naar/knassite/
```

Maak na de eerste keer met kleinere fotoformaten die versies voor de bestaande foto's. Doe dit als de
gebruiker van de webserver, of in ieder geval zo dat die ze mag verwijderen:

```sh
php bin/thumbnails.php
```

Rsync verwijdert op de server niets. Een sjabloon dat naar de database is verhuisd, moet daar wel weg,
anders blijft de site het oude tonen:

```sh
rsync -av --delete --chmod=D755,F644 templates/pages/ server:/pad/naar/knassite/templates/pages/
```

## Lokaal draaien

Met Docker, met PHP 8.3, Apache en MariaDB 10.6 zoals op de server. Mail wordt opgevangen door
Mailpit en staat op <http://localhost:8025>:

```sh
docker compose up -d --build
docker compose exec -u "$(id -u):$(id -g)" php php /var/www/knassite/bin/sync.php
docker compose exec php php /var/www/knassite/bin/migrate.php
docker compose exec db mariadb -u knas_site -plokaal knas_site
docker compose down          # stoppen; met -v wordt ook de database gewist
```

De site staat op <http://localhost:8080>, de database op poort 3307. Andere poorten of een andere
gebruiker dan 1000 geef je mee met `WEB_PORT`, `DB_PORT`, `MAIL_PORT`, `HOST_UID` en `HOST_GID`.

Zonder Docker en database kan ook; de pagina's uit de database tonen dan een foutmelding:

```sh
php -S localhost:8000 -t public public/index.php
```

## Database

Het beheer en de pagina's met inhoud uit de database gebruiken MariaDB (zie
[doc/CMS-PLAN.md](doc/CMS-PLAN.md) en [doc/CMS-PLAN-PAGINAS.md](doc/CMS-PLAN-PAGINAS.md)). Op de server:

1. Kopieer `config/config.example.php` naar `config/config.php` en vul de databasegegevens in.
2. Maak of werk de tabellen bij: `php bin/migrate.php` (opnieuw na elke uitrol met nieuwe migraties).

Zet een migratie een pagina om naar de database, draai `migrate.php` dan direct na het kopiëren van de
bestanden. Tot die tijd toont de pagina een foutmelding. Maak een dagelijkse dump van de database:
de inhoud van die pagina's staat niet in git. Neem ook `public/uploads/` mee in de reservekopie. Daar staan ook de foto's van de pagina's; die staan niet
in git.

Een gebruiker voor `/admin` maak je op de commandoregel:

```sh
php bin/user.php create --username=naam --name="Volledige naam" --email=naam@example.org --role=admin
php bin/user.php password naam
```

In plaats van `password` kan de gebruiker zelf via "Wachtwoord vergeten" een wachtwoord instellen.
Komt de mail niet aan, dan toont `php bin/user.php reset-link naam` de link.

In Docker zet je er `docker compose exec php php /var/www/knassite/` voor, in plaats van `php `.

## Inhoud aanpassen

| Wat | Waar |
|---|---|
| Teksten, opbouw en foto's van de inhoudspagina's | in het beheer, onder `/admin/pages`, met "Bewerken" (visuele editor, op een desktop) |
| Foto's en bestanden uploaden | in het beheer, onder `/admin/media` |
| Categorieën van foto's en bestanden | in het beheer, onder `/admin/media/categories` |
| Koppen en vaste teksten van startpagina, nieuws, kalender en clubzoeker | in het beheer, onder `/admin/pages` |
| Filters, meldingen en knoppen op die pagina's | `templates/pages/<pagina>.php` |
| Welk adres bij welke pagina hoort, titels en omschrijvingen | `app/data/routes.php` |
| Menu, footer, contactgegevens | `app/data/navigation.php` |
| Clubs | in het beheer, onder `/admin/lists/clubs` |
| Wedstrijden die niet op Nahouw staan | in het beheer, onder `/admin/lists/tournaments` |
| Eigen nieuwsberichten | in het beheer, onder `/admin/lists/news` |
| Vormgeving | `public/assets/css/site.css` |
| Interactie | `public/assets/js/` |

`site.css` bevat ook een vaste set Tailwind-hulpklassen (uit de oorspronkelijke bouw).
Een nieuwe Tailwind-klasse in een sjabloon doet dus niets; schrijf daarvoor gewone CSS.

## API voor agents

Onder `/api` zit een JSON-API om pagina's (blokken toevoegen, wijzigen, verwijderen, publiceren), nieuws,
wedstrijden, clubs en bestanden te beheren. Gebruikersbeheer zit er niet in.

1. Maak in het beheer onder **Profiel** je API-sleutel; elke gebruiker heeft er één, voor al zijn agents.
   Het profiel toont de tekst die je aan een agent kunt geven.
2. De agent leest `GET /api` (uitleg) en `GET /api/schema` (soorten blokken en velden). Dezelfde uitleg
   staat in [app/api/api.md](app/api/api.md).

De sleutel werkt namens de gebruiker die hem maakte. Hij blijft geldig tot je hem intrekt of je wachtwoord
wijzigt, en werkt niet als de gebruiker is uitgeschakeld.

## Gegevens

`bin/sync.php` schrijft naar `var/data/`. Zolang daar niets staat, gebruikt de site de
meegeleverde momentopname in `app/seed/`. Mislukt een bron, dan blijven de bestaande gegevens staan.

De kalendersynchronisatie weigert een nieuwe lijst als die meer dan een kwart korter is dan de vorige,
omdat dat meestal op een storing wijst. Is de kortere lijst terecht, verwijder dan eenmalig
`var/data/calendar.json` én zet `"items": []` in `app/seed/calendar.json`.

## Herkomst

Omgezet van de React-versie (`CB-ICT/KNAS-Website`). Iconen: [Lucide](https://lucide.dev) (ISC).
Kaart: [Leaflet](https://leafletjs.com) (BSD-2). Lettertypen: Hanken Grotesk en Libre Caslon Text (OFL).
