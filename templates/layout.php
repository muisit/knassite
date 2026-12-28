<!doctype html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="theme-color" content="#002a56">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="nl_NL">
  <meta property="og:site_name" content="KNAS">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta name="twitter:card" content="summary">
  <link rel="icon" type="image/x-icon" href="<?= asset('images/brand/knas-favicon.ico') ?>">
  <link rel="apple-touch-icon" href="<?= asset('images/brand/knas-logo.png') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/site.css') ?>">
  <?php if (empty($preview) && !editing()): ?>
  <script>
    // Oude adressen met een hekje (#/pad) doorsturen naar het echte adres.
    (function redirectHash() {
      if (location.hash.indexOf('#/') === 0) location.replace(<?= json_encode(base_path(), JSON_HEX_TAG) ?> + location.hash.slice(1));
      else addEventListener('hashchange', redirectHash, { once: true });
    })();
  </script>
  <?php endif ?>
<?php if (editing()): ?>
  <link rel="stylesheet" href="<?= asset('assets/css/editor-canvas.css') ?>">
<?php else: ?>
  <?php if ($page === 'verenigingen'): ?>
  <script src="<?= asset('assets/vendor/leaflet/leaflet.js') ?>" defer></script>
  <script src="<?= asset('assets/js/clubs.js') ?>" defer></script>
  <?php endif ?>
  <script src="<?= asset('assets/js/site.js') ?>" defer></script>
<?php endif ?>
</head>
<body class="bg-[#f8f9fa] text-[#191c1d]"<?php if ($scrollTo): ?> data-scroll-to="<?= e($scrollTo) ?>"<?php endif ?>>
  <div class="flex flex-col min-h-screen bg-[#f8f9fa] font-sans antialiased selection:bg-royal-orange/30 selection:text-primary">
    <?php partial('header', ['path' => $path]) ?>
    <main id="main" tabindex="-1" class="flex-1 flex flex-col focus:outline-none">
      <div class="k-route-view flex-1 flex flex-col">
        <?= $content ?>
      </div>
    </main>
    <?php partial('footer') ?>
  </div>
  <?php if ($article): partial('article', ['item' => $article]); endif ?>
</body>
</html>
