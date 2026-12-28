<?php
// Vaste teksten van de startpagina, het nieuws, de kalender en de clubzoeker.
declare(strict_types=1);

require_once APP_DIR . '/pages.php';

return function (): void {
    foreach (['home', 'nieuws', 'wedstrijden', 'verenigingen'] as $name) {
        import_page($name);
    }
};
