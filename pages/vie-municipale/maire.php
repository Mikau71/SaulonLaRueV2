<?php
$pageTitle = 'Maire';
$pageCategory = 'Vie municipale > Conseil municipal';
$pageLead = 'Monsieur le maire.';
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
        <img
          class="mayor-portrait"
          src="/uploads/Photo-PhilippeRupin.jpg"
          alt="Philippe Rupin, maire de Saulon-la-Rue"
          width="341"
          height="512"
          loading="lazy">
        <h2 class="title">Philippe RUPIN</h2>
        <p>Philippe RUPIN est le maire de Saulon-la-Rue depuis 2020. Il est également conseiller départemental du canton de Genlis.</p>
      <?php endif; ?>
      <p><a class="link" href="/index.php">Retour à l’accueil</a></p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

<script src="/assets/js/site.js" defer></script>
</body>
</html>