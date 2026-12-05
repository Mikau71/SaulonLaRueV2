<?php
require_once __DIR__ . '/content.php';
$newsContent = site_load_content();
$articles = $newsContent['news'];
usort($articles, static function (array $left, array $right): int {
    return strcmp($right['date'], $left['date']);
});
?>
<h2 class="title">Actualités récentes</h2>
<?php if ($articles === []): ?>
  <div class="page-placeholder">
    <p>Aucune actualité publiée pour le moment.</p>
  </div>
<?php else: ?>
  <div class="news-grid">
    <?php foreach ($articles as $article): ?>
      <?php require __DIR__ . '/news-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<h2 class="title news-gallery-title">Photos de la commune</h2>
<?php if ($newsContent['photos'] === []): ?>
  <div class="page-placeholder">
    <p>Aucune photo publiée pour le moment.</p>
  </div>
<?php else: ?>
  <div class="photo-grid">
    <?php foreach ($newsContent['photos'] as $photo): ?>
      <figure class="photo-card">
        <img src="<?= site_escape($photo['file']) ?>" alt="<?= site_escape($photo['caption']) ?>" loading="lazy">
        <figcaption><?= site_escape($photo['caption']) ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
