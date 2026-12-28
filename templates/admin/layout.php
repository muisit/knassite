<!doctype html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> | KNAS-beheer</title>
  <link rel="icon" type="image/x-icon" href="<?= asset('images/brand/knas-favicon.ico') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head>
<body>
  <header>
    <a href="<?= url('/admin') ?>">KNAS-beheer</a>
    <?php if ($user): ?>
    <nav>
      <a href="<?= url('/admin/pages') ?>">Pagina’s</a>
      <a href="<?= url('/admin/lists/news') ?>">Nieuws</a>
      <a href="<?= url('/admin/lists/tournaments') ?>">Wedstrijden</a>
      <a href="<?= url('/admin/lists/clubs') ?>">Clubs</a>
      <a href="<?= url('/admin/media') ?>">Bestanden</a>
      <?php if ($user['role'] === 'admin'): ?><a href="<?= url('/admin/users') ?>">Gebruikers</a><?php endif ?>
      <a href="<?= url('/admin/profile') ?>">Profiel</a>
    </nav>
    <?php endif ?>
    <?php if ($user): ?>
    <form method="post" action="<?= url('/admin/logout') ?>">
      <?= csrf_field() ?>
      <span><?= e($user['display_name']) ?></span>
      <button type="submit">Uitloggen</button>
    </form>
    <?php endif ?>
  </header>
  <main<?= !$user ? ' class="narrow"' : (empty($wide) ? '' : ' class="wide"') ?>>
    <h1><?= e($title) ?></h1>
    <?php if ($flash): ?>
    <p class="<?= e($flash[0]) ?>" role="<?= $flash[0] === 'error' ? 'alert' : 'status' ?>"><?= e($flash[1]) ?></p>
    <?php endif ?>
    <?= $content ?>
  </main>
</body>
</html>
