<?php
// Eerste twee pagina's van sjabloon naar database.
declare(strict_types=1);

require_once APP_DIR . '/pages.php';

return function (): void {
    import_page('ereleden');
    import_page('clubs-documenten');
};
