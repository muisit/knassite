<?php
// De overige inhoudspagina's van sjabloon naar database.
declare(strict_types=1);

require_once APP_DIR . '/pages.php';

return function (): void {
    foreach ([
        'bestuur',
        'clubs-ledenadministratie',
        'clubs-oprichten',
        'clubs-veilig',
        'contact',
        'eerste-stappen',
        'lidmaatschap',
        'meldpunt',
        'opleidingen',
        'over-knas',
        'privacy',
        'ranglijsten',
        'scheidsrechters',
        'schermen',
        'topsport',
        'topsport-aanmelden',
        'topsport-talent',
        'topsport-titels',
        'veelgestelde-vragen',
        'voor-clubs',
        'wedstrijden-overzicht',
        'wedstrijdinformatie',
        'wedstrijdregels',
    ] as $name) {
        import_page($name);
    }
};
