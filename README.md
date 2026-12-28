# KNAS-website (PHP)

Website van de Koninklijke Nederlandse Algemene Schermbond. PHP 8.3, zonder framework,
Composer, Node of bouwstap: de bestanden in deze map zijn de site. Onder `/admin` zit een beheerdeel
met een database; de publieke site werkt zonder.

Opzet en ontwerpkeuzes: [doc/ARCHITECTURE.md](doc/ARCHITECTURE.md).

## Vereisten

- PHP 8.3 of nieuwer met `json` en `openssl`
- Voor het beheer: MariaDB, `pdo_mysql`, `mbstring`, uitgaande mail en HTTPS
- Aanbevolen voor de synchronisatie: `curl` en `gd` (zonder `gd` worden nieuwsfoto's niet verkleind)
- Apache met `mod_rewrite` en `.htaccess` (of nginx, zie hieronder)
- Cron

## Installeren

1. Zet de hele map op de server, bij voorkeur buiten de webroot.
2. Laat de webroot (document root) naar `public/` wijzen.
3. De gebruiker waaronder cron draait moet kunnen schrijven in `var/`, `public/images/news/`
   en `public/docs/topsport/`. De webserver hoeft alleen te lezen.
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
rsync -av --chmod=D755,F644 --exclude=.git --exclude='/docker*' --exclude='/var/data' --exclude='/config/config.php' --exclude='*-actueel.pdf' ./ server:/pad/naar/knassite/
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

Alleen de publieke site kan ook zonder Docker:

```sh
php -S localhost:8000 -t public public/index.php
```

## Database

Alleen het beheer gebruikt een database (zie [doc/CMS-PLAN.md](doc/CMS-PLAN.md)). Op de server:

1. Kopieer `config/config.example.php` naar `config/config.php` en vul de databasegegevens in.
2. Maak of werk de tabellen bij: `php bin/migrate.php` (opnieuw na elke uitrol met nieuwe migraties).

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
| Teksten van een pagina | `templates/pages/<pagina>.php` |
| Welk adres bij welke pagina hoort, titels en omschrijvingen | `app/data/routes.php` |
| Menu, footer, contactgegevens | `app/data/navigation.php` |
| Clubs | `app/data/clubs.php` |
| Wedstrijden die niet op Nahouw staan | `app/data/extra-tournaments.php` |
| Redactionele nieuwsberichten | `app/data/editorial-news.php` |
| Vormgeving | `public/assets/css/site.css` |
| Interactie | `public/assets/js/` |

`site.css` bevat ook een vaste set Tailwind-hulpklassen (uit de oorspronkelijke bouw).
Een nieuwe Tailwind-klasse in een sjabloon doet dus niets; schrijf daarvoor gewone CSS.

## Gegevens

`bin/sync.php` schrijft naar `var/data/`. Zolang daar niets staat, gebruikt de site de
meegeleverde momentopname in `app/seed/`. Mislukt een bron, dan blijven de bestaande gegevens staan.

De kalendersynchronisatie weigert een nieuwe lijst als die meer dan een kwart korter is dan de vorige,
omdat dat meestal op een storing wijst. Is de kortere lijst terecht, verwijder dan eenmalig
`var/data/calendar.json` én zet `"items": []` in `app/seed/calendar.json`.

## Herkomst

Omgezet van de React-versie (`CB-ICT/KNAS-Website`). Iconen: [Lucide](https://lucide.dev) (ISC).
Kaart: [Leaflet](https://leafletjs.com) (BSD-2). Lettertypen: Hanken Grotesk en Libre Caslon Text (OFL).
