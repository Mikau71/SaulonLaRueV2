<?php
$pageTitle = 'Adjoints';
$pageCategory = 'Vie municipale > Conseil municipal';
$pageLead = 'Les adjoint(e)s au maire.';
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
          src="/uploads/Photo-Eric-DESQUIREZ-3.png"
          alt="Eric Desquirez, adjoint au maire de Saulon-la-Rue"
          width="285"
          height="381"
          loading="lazy">
        <h2 class="title mayor-name">Eric DESQUIREZ</h2>
        <p>Eric DESQUIREZ est le premier adjoint au maire de Saulon-la-Rue.</p>
        <hr class="mayor-separator">
        <img
          class="mayor-portrait"
          src="/uploads/pascaleRemondini.png"
          alt="Pascale Remondini, deuxième adjointe au maire de Saulon-la-Rue"
          width="120"
          height="160"
          loading="lazy">
        <h2 class="title mayor-name">Pascale REMONDINI</h2>
        <p>Pascale REMONDINI est la deuxième adjointe au maire de Saulon-la-Rue.</p>
        <hr class="mayor-separator">
        <img
          class="mayor-portrait"
          src="/uploads/Photo-Eric-SENET-1.png"
          alt="Eric Senet, troisième adjoint au maire de Saulon-la-Rue"
          width="341"
          height="439"
          loading="lazy">
        <h2 class="title mayor-name">Eric SENET</h2>
        <p>Eric SENET est le troisième adjoint au maire de Saulon-la-Rue.</p>
      <?php endif; ?>
      <p><a class="link" href="/index.php">Retour à l’accueil</a></p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

<script src="/assets/js/site.js" defer></script>
</body>
</html>