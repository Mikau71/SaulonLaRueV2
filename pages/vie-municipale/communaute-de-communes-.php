<?php
$pageTitle = 'Communauté de communes';
$pageCategory = 'Vie municipale';
$pageLead = 'La communauté de communes de Saulon-la-Rue est une structure intercommunale regroupant plusieurs communes. Elle a pour objectif de mutualiser les ressources et de coordonner les actions pour le développement économique, social et environnemental du territoire.';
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
        <p>Au 1er janvier 2017, la Communauté de Communes du Sud Dijonnais a fusionné avec la Communauté de Communes du Pays de Nuits-Saint-Georges et la Communauté de Communes de Gevrey-Chambertin</p>
        <p>La Communauté de Communes de Gevrey-Chambertin et de Nuits-Saint-Georges est composée de 32 communes et compte environ 30 000 habitants</p>
        <p><strong>La commune fait désormais partie de la Communauté de Communes de Gevrey-Chambertin et de Nuits-Saint-Georges</strong></p>
        <br>
        <p>Communauté de communes de Gevrey-Chambertin et de Nuits-Saint-Georges :
            <p>3, rue Jean Moulin - B.P. 40029 - 21701 Nuits-Saint-Georges Cedex</p>
            <p>Tél. 03 80 27 04 70</p>
            <p>Télécopie : 03 80 23 69 06</p>
            <p>Président : Pascal GRAPPIN</p>
        </p>
        <p><a class="link" href="/index.php">Retour à l’accueil</a></p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

<script src="/assets/js/site.js" defer></script>
</body>
</html>
