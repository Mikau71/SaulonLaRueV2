<?php
$pageTitle = 'Accès au village';
$pageCategory = 'Vie municipale';
$pageLead = 'Localisez Saulon-la-Rue sur la carte.';
require __DIR__ . '/../../includes/head.php';
?>

<body>
<a class="skip" href="#contenu">Aller au contenu</a>

<?php require __DIR__ . '/../../includes/header.php'; ?>

<main id="contenu">
  <section class="page-hero">
    <div class="wrap">
      <p class="page-category"><?= htmlspecialchars($pageCategory, ENT_QUOTES, 'UTF-8') ?></p>
      <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
      <?php if ($pageLead !== ''): ?>
        <p class="page-lead"><?= htmlspecialchars($pageLead, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
    </div>
  </section>

  <section class="block">
    <div class="wrap page-content">
      <?php if (isset($pageContentFile)): ?>
        <?php require $pageContentFile; ?>
      <?php else: ?>
        <h2 class="title">Localiser Saulon-la-Rue</h2>
        <iframe
          class="map-frame"
          src="https://www.google.com/maps?q=Saulon-la-Rue%2C%20France&amp;output=embed"
          title="Carte Google Maps de Saulon-la-Rue"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen>
        </iframe>
      <?php endif; ?>
      <p><a class="link" href="/index.php">Retour à l’accueil</a></p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

<script src="/assets/js/site.js" defer></script>
</body>
</html>