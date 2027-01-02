<?php
$showPhoto = ($item['hasOwnImage'] ?? true) !== false && !empty($item['image']);
// Afbeeldingen en documenten in de tekst zijn relatief opgeslagen.
$body = isset($item['contentHtml'])
    ? preg_replace_callback('~(src|href)="((?:images|uploads|docs)/[^"]*)"~', fn ($m) => $m[1] === 'src'
        ? image_src(html_entity_decode($m[2]), '(min-width: 48rem) 672px, 100vw')
        : $m[1] . '="' . asset(html_entity_decode($m[2])) . '"', $item['contentHtml'])
    : (!empty($item['markup']) ? markup_blocks($item['fullContent']) : implode('', array_map(
        fn ($block) => '<p>' . e(trim((string) preg_replace('/\s+/', ' ', $block))) . '</p>',
        array_filter(preg_split('/\n\s*\n/', $item['fullContent'] ?? $item['summary']), fn ($b) => trim($b) !== '')
    )));
?>
<div class="k-article-dialog fixed inset-0 z-[200] overflow-y-auto bg-ebony-slate/70 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="article-title" data-article>
  <div class="flex min-h-full items-start justify-center px-3 py-6 md:py-12" data-article-backdrop>
    <article class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
      <a href="<?= url('/nieuws') ?>" class="absolute right-4 top-4 z-10 rounded-full bg-white/90 p-2 text-primary shadow-md transition hover:bg-primary hover:text-white" aria-label="Artikel sluiten" data-article-close><?= icon('x', 'h-5 w-5') ?></a>

      <?php if ($showPhoto): ?>
      <div class="relative">
        <img <?= image_src($item['image'], '(min-width: 48rem) 768px, 100vw') ?> alt="" class="max-h-[420px] w-full object-cover">
        <?php if ($credit = photo_credit($item['image'])): ?><small class="k-photo-credit"><?= e($credit) ?></small><?php endif ?>
      </div>
      <?php else: ?>
      <div class="relative h-28 bg-primary"><div class="absolute inset-0 fencing-mesh-pattern opacity-10" aria-hidden="true"></div></div>
      <?php endif ?>

      <div class="px-6 pb-8 pt-7 md:px-12 md:pb-12 md:pt-10">
        <div class="flex flex-wrap items-center gap-2">
          <span class="rounded-full bg-royal-orange/15 px-3 py-1 font-sans text-xs font-bold uppercase tracking-wider text-[#a85f00]"><?= e($item['category']) ?></span>
          <?php foreach ($item['tags'] ?? [] as $tag): ?>
          <span class="rounded-full bg-surface-container-low px-3 py-1 font-sans text-xs font-semibold text-on-surface-variant"><?= e($tag) ?></span>
          <?php endforeach ?>
        </div>
        <h2 id="article-title" class="mt-4 font-serif text-3xl font-bold leading-tight text-primary md:text-4xl"><?= e($item['title']) ?></h2>
        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 border-b border-piste-silver pb-6 font-sans text-sm text-on-surface-variant">
          <span class="flex items-center gap-1.5"><?= icon('calendar-days', 'h-4 w-4') ?> <?= e(nl_date($item['dateISO'] ?? null) ?: ($item['date'] ?? '')) ?></span>
          <span class="flex items-center gap-1.5"><?= icon('clock', 'h-4 w-4') ?> <?= reading_minutes($item) ?> min lezen</span>
          <?php if (!empty($item['author'])): ?><span class="flex items-center gap-1.5"><?= icon('user', 'h-4 w-4') ?> <?= e($item['author']) ?></span><?php endif ?>
        </div>

        <div class="article-content mt-6"><?= $body ?></div>

        <?php if (!empty($item['attachments'])): ?>
        <div class="mt-8 rounded-xl bg-surface-container-low p-5">
          <p class="font-sans text-xs font-bold uppercase tracking-widest text-primary">Downloads</p>
          <ul class="mt-3 space-y-2">
            <?php foreach ($item['attachments'] as $file): ?>
            <li><a href="<?= e($file['url']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 font-sans text-sm font-semibold text-primary underline-offset-4 hover:underline"><?= icon('download', 'h-4 w-4 shrink-0 text-[#a35700]') ?> <?= e($file['title']) ?><span class="sr-only"> (opent in nieuw venster)</span></a></li>
            <?php endforeach ?>
          </ul>
        </div>
        <?php endif ?>

        <div class="mt-10 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
          <a href="<?= url('/nieuws') ?>" class="rounded-full border border-piste-silver px-6 py-3 text-center font-sans text-sm font-bold text-primary transition hover:border-primary" data-article-close>Terug naar overzicht</a>
        </div>
      </div>
    </article>
  </div>
</div>
