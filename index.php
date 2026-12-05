<?php
require_once __DIR__ . '/includes/content.php';
$siteContent = site_load_content();
$council = $siteContent['council'];
$recentNews = $siteContent['news'];
usort($recentNews, static function (array $left, array $right): int {
    return strcmp($right['date'], $left['date']);
});
$recentNews = array_slice($recentNews, 0, 3);
?>
<!DOCTYPE html>
<html lang="fr">
<?php require __DIR__ . '/includes/head.php'; ?>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>

<?php require __DIR__ . '/includes/header.php'; ?>

<main id="contenu">
<section class="hero">
  <div class="wrap">
    <h1>Saulon-la-Rue</h1>
    <p class="lead">Village de la plaine bourguignonne, à 15 minutes de Dijon et 20 minutes de Beaune.</p>
    <form class="search" role="search" onsubmit="return false">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input id="q" type="search" placeholder="Que cherchez-vous ? (déchets, cantine, médecin…)" aria-label="Rechercher une page du site" autocomplete="off">
      <div class="results" id="results" role="listbox"></div>
    </form>
    <div class="chips">
      <a href="/pages/vie-municipale/accueil-en-mairie.php">Mairie</a>
      <a href="/pages/environnement/collecte-tri-selectif.php">Tri</a>
      <a href="/pages/sante/pharmacie.php">Pharmacie</a>
      <a href="/pages/services/bus.php">Bus</a>
    </div>
  </div>
</section>

<section class="block home-news"><div class="wrap">
  <div class="home-news-heading">
    <h2 class="title">Actualités de la commune</h2>
    <a class="link" href="/pages/actualites.php">Toutes les actualités</a>
  </div>
  <?php if ($recentNews === []): ?>
    <div class="page-placeholder"><p>Aucune actualité publiée pour le moment.</p></div>
  <?php else: ?>
    <div class="news-grid">
      <?php foreach ($recentNews as $article): ?>
        <?php require __DIR__ . '/includes/news-card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div></section>

<section class="block"><div class="wrap">
  <h2 class="title">Tout de suite</h2>
  <div class="bento">
    <?php if ($council['agendaUrl'] !== ''): ?>
      <a class="tile big" href="<?= site_escape($council['agendaUrl']) ?>">
    <?php else: ?>
      <div class="tile big">
    <?php endif; ?>
      <div><b><?= site_escape($council['title']) ?></b><span><?= site_escape($council['type']) ?></span></div>
      <div class="date"><?= site_escape(site_format_date($council['date'], true)) ?><small><?= site_escape(site_format_date($council['date'])) ?></small></div>
      <em class="pill" style="font-style:normal"><?= $council['agendaUrl'] !== '' ? 'Lire l’ordre du jour (PDF)' : 'Ordre du jour à venir' ?></em>
    <?php if ($council['agendaUrl'] !== ''): ?>
      </a>
    <?php else: ?>
      </div>
    <?php endif; ?>
    <a class="tile" href="/pages/vie-municipale/accueil-en-mairie.php"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6"/></svg><div><b>Mairie</b><span>Contact et accueil</span></div></a>
    <a class="tile" href="/pages/environnement/collecte-tri-selectif.php"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg><div><b>Tri et déchets</b><span>Collectes, déchèterie</span></div></a>
    <a class="tile" href="/pages/services/restauration-scolaire.php"><svg viewBox="0 0 24 24"><path d="M12 3 2 8l10 5 10-5-10-5zM6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/></svg><div><b>École et enfance</b><span>Cantine, périscolaire</span></div></a>
    <a class="tile" href="/pages/demarches/carte-nationale-d-identite.php"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M14 10h4M14 14h4M6 16c.5-1.5 5.5-1.5 6 0"/></svg><div><b>Démarches</b><span>Carte d’identité, préfecture</span></div></a>
    <a class="tile sos" href="/pages/sante/defibrillateur.php"><svg viewBox="0 0 24 24"><path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"/></svg><div><b>Urgence : défibrillateur</b><span>Où le trouver dans le village · 112 · 15 · 18</span></div></a>
    <a class="tile" href="/pages/sante/medecine-generale.php"><svg viewBox="0 0 24 24"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg><div><b>Santé</b><span>Médecins, soins</span></div></a>
    <a class="tile" href="/pages/vie-municipale/salle-de-rencontre-.php"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><div><b>Salle de rencontre</b><span>Réservation</span></div></a>
    <a class="tile wide" href="/pages/actualites.php"><svg viewBox="0 0 24 24"><path d="M4 5h13v14H6a2 2 0 0 1-2-2V5zM17 9h3v8a2 2 0 0 1-2 2M8 9h5M8 13h5"/></svg><div><b>Agenda des évènements</b><span>Les rendez-vous à venir dans la commune</span></div></a>
    <a class="tile" href="/pages/urbanisme/urbanisme.php"><svg viewBox="0 0 24 24"><path d="M3 21h18M6 21V8l6-4 6 4v13M10 21v-5h4v5"/></svg><div><b>Urbanisme</b><span>Permis, P.L.U.</span></div></a>
    <a class="tile" href="https://www.saulonlarue.fr/retour-en-images-.html"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/></svg><div><b>Retour en images</b><span>Évènements passés</span></div></a>
  </div>
</div></section>

<section class="block" style="padding-top:0"><div class="wrap village">
  <div>
    <h2 class="title">Le village</h2>
    <p>Saulon-la-Rue est un petit village rural de la plaine, sur la route de l’abbaye de Cîteaux. Cultures, ruisseaux, canal de la Cent-Fonts et lavoirs en font le charme.</p>
    <p>La Route des Grands Crus est toute proche, de Marsannay-la-Côte à Chambolle-Musigny. La commune est rattachée au canton de Nuits-Saint-Georges.</p>
    <p><a class="link" href="/pages/vie-municipale/histoire.php">Lire l’histoire du village</a></p>
  </div>
  <div class="dist">
    <div><b>15 min</b><span>de Dijon</span></div>
    <div><b>20 min</b><span>de Beaune</span></div>
    <div><b>Cîteaux</b><span>sur la route de Seurre</span></div>
  </div>
</div></section>

<section class="block" style="padding-top:0"><div class="wrap">
  <h2 class="title">Tout le site</h2>
  <div class="themes" id="themes"></div>
</div></section>

<section class="block" style="padding-top:0"><div class="wrap">
  <div class="mail">
    <div><h2>Les infos municipales dans votre boîte mail</h2>
    <p>Envoyez votre adresse à la mairie pour rejoindre la liste de diffusion.</p></div>
    <a class="pill" href="mailto:mairie@saulonlarue.fr?subject=Inscription%20liste%20de%20diffusion">S’inscrire par mail</a>
  </div>
</div></section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="/assets/js/site.js" defer></script>
</body>
</html>
