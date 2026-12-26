<?php
$nav = navigation();
$contact = $nav['contact'];
$external = ' target="_blank" rel="noopener noreferrer"';
?>
<footer class="k-footer k-on-dark">
  <div class="k-container">
    <div class="k-footer__grid">
      <section class="k-footer__brand" aria-labelledby="k-footer-contact">
        <img src="<?= asset('images/brand/knas-logo.png') ?>" alt="" width="56" height="56">
        <h2 id="k-footer-contact" class="k-footer__heading">KNAS</h2>
        <address class="k-footer__address">
          <?= e($contact['name']) ?><br>
          <?= e($contact['street']) ?><br>
          <?= e($contact['city']) ?><br>
          <a href="mailto:<?= e($contact['email']) ?>"><?= e($contact['email']) ?></a>
        </address>
        <ul class="k-footer__social" aria-label="KNAS op sociale media">
          <?php foreach ($nav['social'] as $link): ?>
          <li><a href="<?= e($link['href']) ?>"<?= $external ?> aria-label="<?= e($link['label']) ?> (opent in nieuw venster)" title="<?= e($link['label']) ?>"><?= icon($link['id']) ?></a></li>
          <?php endforeach ?>
        </ul>
      </section>

      <nav class="k-footer__nav" aria-label="Footer">
        <?php foreach ($nav['main'] as $item):
            $links = $item['footerLinks'] ?? array_slice(array_merge(...array_column($item['groups'], 'links')), 0, 3); ?>
        <div>
          <h2 class="k-footer__heading"><a href="<?= url($item['href']) ?>"><?= e($item['label']) ?></a></h2>
          <?php if ($links): ?>
          <ul>
            <?php foreach ($links as $link): $isExternal = !empty($link['external']); ?>
            <li><a href="<?= $isExternal ? asset($link['href']) : url($link['href']) ?>"<?= $isExternal ? $external : '' ?>><?= e($link['label']) ?><?php if ($isExternal): ?><span class="k-visually-hidden"> (externe site)</span><?php endif ?></a></li>
            <?php endforeach ?>
          </ul>
          <?php endif ?>
        </div>
        <?php endforeach ?>
      </nav>
    </div>

    <div class="k-footer__bottom">
      <p>© <?= date('Y') ?> Koninklijke Nederlandse Algemene Schermbond · Foto's: Emmie, tenzij anders vermeld</p>
      <ul>
        <?php foreach ($nav['legal'] as $link): $isExternal = !empty($link['external']); ?>
        <li><a href="<?= $isExternal ? asset($link['href']) : url($link['href']) ?>"<?= $isExternal ? $external : '' ?>><?= e($link['label']) ?><?php if ($isExternal): ?><span class="k-visually-hidden"> (opent in nieuw venster)</span><?php endif ?></a></li>
        <?php endforeach ?>
      </ul>
    </div>
  </div>
</footer>
