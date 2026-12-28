<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<p class="muted">Loginnaam: <?= e($user['username']) ?> · rol: <?= e($user['role']) ?></p>
<form method="post" action="<?= url('/admin/profile') ?>">
  <?= csrf_field() ?>
  <label for="display_name">Naam</label>
  <input id="display_name" name="display_name" value="<?= e($form['display_name']) ?>" maxlength="100" autocomplete="name" required>
  <label for="email">E-mailadres</label>
  <input id="email" name="email" type="email" value="<?= e($form['email']) ?>" maxlength="190" autocomplete="email" required>
  <hr>
  <label for="password">Nieuw wachtwoord <span class="muted">(leeg laten om niet te wijzigen)</span></label>
  <input id="password" name="password" type="password" autocomplete="new-password">
  <label for="repeat">Herhaal het nieuwe wachtwoord</label>
  <input id="repeat" name="repeat" type="password" autocomplete="new-password">
  <label for="current">Huidig wachtwoord <span class="muted">(nodig bij een nieuw adres of wachtwoord)</span></label>
  <input id="current" name="current" type="password" autocomplete="current-password">
  <button type="submit">Opslaan</button>
</form>

<hr>
<h2>API-sleutel</h2>
<p class="muted">Met je sleutel kunnen programma’s en AI-agents namens jou pagina’s, nieuws, wedstrijden, clubs en
bestanden wijzigen, en pagina’s publiceren. Gebruikers beheren kan er niet mee. Geef de sleutel alleen aan
iets dat je vertrouwt. Hij blijft geldig tot je hem intrekt of je wachtwoord wijzigt.</p>
<?php if ($key === null): ?>
<form method="post" action="<?= url('/admin/profile') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="op" value="key-create">
  <button type="submit">Sleutel maken</button>
</form>
<?php else: ?>
<label for="api-key">Deze tekst geef je aan je agents</label>
<textarea id="api-key" rows="6" readonly>Je kunt de KNAS-website aanpassen via de API op <?= e($apiUrl) ?>

Stuur bij elk verzoek de header: Authorization: Bearer <?= e($key['api_key']) ?>

Lees eerst GET <?= e($apiUrl) ?> voor de uitleg.</textarea>
<p class="muted">Gemaakt: <?= e(local_time($key['created_at'])) ?> · laatst gebruikt: <?= e(local_time($key['last_used_at'])) ?></p>
<form method="post" action="<?= url('/admin/profile') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="op" value="key-revoke">
  <button type="submit" class="danger">Intrekken</button>
</form>
<?php endif ?>
