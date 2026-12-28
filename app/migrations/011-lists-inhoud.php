<?php
// Clubs, eigen nieuwsberichten en handmatige wedstrijden van bestanden naar de database.
declare(strict_types=1);

require_once APP_DIR . '/lists.php';

return function (): void {
    foreach (['clubs', 'news', 'tournaments'] as $list) {
        import_list($list);
    }
};
