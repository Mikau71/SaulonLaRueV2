<!DOCTYPE html>
<html lang="fr">
<?php
$pageTitle = $pageTitle ?? 'Page';
$pageCategory = $pageCategory ?? 'Commune';
$pageLead = $pageLead ?? 'Les informations de Saulon-la-Rue sur cette rubrique.';
require __DIR__ . '/head.php';
?>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>

<?php require __DIR__ . '/header.php'; ?>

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
        <h2 class="title">Contenu à venir</h2>
        <div class="page-placeholder">
          <p>Cette page est en cours de rédaction. Son contenu sera ajouté prochainement.</p>
        </div>
      <?php endif; ?>
      <p><a class="link" href="/index.php">Retour à l’accueil</a></p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>

<script src="/assets/js/site.js" defer></script>
</body>
</html>
