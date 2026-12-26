<ul class="k-grid k-grid--3 k-news-grid">
  <?php foreach ($items as $item): ?>
  <li><?php partial('news-card', ['item' => $item, 'heading' => 'h3']) ?></li>
  <?php endforeach ?>
</ul>
