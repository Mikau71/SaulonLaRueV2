<article class="news-card">
  <a class="news-card-link" href="/pages/actualite.php?id=<?= site_escape($article['id']) ?>">
    <?php if (($article['image'] ?? '') !== ''): ?>
      <img class="news-card-image" src="<?= site_escape($article['image']) ?>" alt="<?= site_escape($article['title']) ?>" loading="lazy">
    <?php endif; ?>
    <time datetime="<?= site_escape($article['date']) ?>"><?= site_escape(site_format_date($article['date'])) ?></time>
    <h3><?= site_escape($article['title']) ?></h3>
    <p><?= nl2br(site_escape($article['summary'])) ?></p>
  </a>
</article>
