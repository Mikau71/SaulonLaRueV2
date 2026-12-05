<?php if ($newsDetailArticle === null): ?>
  <div class="page-placeholder">
    <p>Cette actualité n’est plus disponible.</p>
    <p><a class="link" href="/pages/actualites.php">Consulter toutes les actualités</a></p>
  </div>
<?php else: ?>
  <article class="news-detail">
    <time datetime="<?= site_escape($newsDetailArticle['date']) ?>"><?= site_escape(site_format_date($newsDetailArticle['date'])) ?></time>
    <?php if (($newsDetailArticle['image'] ?? '') !== ''): ?>
      <img class="news-detail-image" src="<?= site_escape($newsDetailArticle['image']) ?>" alt="<?= site_escape($newsDetailArticle['title']) ?>">
    <?php endif; ?>
    <div class="news-detail-body"><?= nl2br(site_escape($newsDetailArticle['summary'])) ?></div>
  </article>
  <p><a class="link" href="/pages/actualites.php">← Toutes les actualités</a></p>
<?php endif; ?>
