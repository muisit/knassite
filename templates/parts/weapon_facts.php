<?php $slug = fn (array $weapon): string => trim((string) preg_replace('~[^a-z0-9]+~', '-', lower($weapon['name'])), '-'); ?>
<div class="k-rule-weapons" role="group" aria-label="Wapenregels">
<?php foreach ($part['items'] as $i => $weapon): ?>
  <button data-toggle="rules" data-value="<?= e($slug($weapon)) ?>" type="button" aria-pressed="<?= $i ? 'false' : 'true' ?>" class="<?= $i ? '' : 'is-active' ?>"><?= e($weapon['name']) ?></button>
<?php endforeach ?>
</div>
<?php foreach ($part['items'] as $i => $weapon): ?>
<dl class="k-rule-weapon-facts" data-panel="rules" data-value="<?= e($slug($weapon)) ?>"<?= $i ? ' hidden=""' : '' ?> aria-live="polite">
<?php foreach ($weapon['facts'] as $fact): ?>
  <div>
    <dt><?= e($fact['term']) ?></dt>
    <dd><?= markup($fact['value']) ?></dd>
  </div>
<?php endforeach ?>
</dl>
<?php endforeach ?>
