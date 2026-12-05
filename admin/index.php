<?php
require_once __DIR__ . '/../includes/admin.php';
require_once __DIR__ . '/../includes/content.php';
admin_require_authenticated();

$content = site_load_content();
$error = '';
$success = $_SESSION['admin_flash'] ?? '';
unset($_SESSION['admin_flash']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Méthode non autorisée.');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    admin_verify_csrf();
    $pendingNewsImage = null;

    try {
        $action = admin_post_text('action', 30);
        if ($action === 'save_council') {
            $date = admin_post_text('council_date', 10);
            if (!site_is_valid_date($date)) {
                throw new InvalidArgumentException('Choisissez une date de conseil valide.');
            }

            $council = [
                'title' => admin_post_text('council_title', 120),
                'date' => $date,
                'type' => admin_post_text('council_type', 80, false),
                'agendaUrl' => site_validate_agenda_url(admin_post_text('agenda_url', 500, false)),
            ];
            $uploadedAgenda = admin_store_upload('agenda_pdf', ['application/pdf' => 'pdf'], 20 * 1024 * 1024);
            if ($uploadedAgenda !== null) {
                $council['agendaUrl'] = $uploadedAgenda;
            }
            $content['council'] = $council;
            site_save_content($content);
            $_SESSION['admin_flash'] = 'Les informations du conseil municipal ont été enregistrées.';
        } elseif ($action === 'save_news') {
            $date = admin_post_text('news_date', 10);
            if (!site_is_valid_date($date)) {
                throw new InvalidArgumentException('Choisissez une date valide pour l’actualité.');
            }

            $newsId = admin_post_text('news_id', 24, false);
            if ($newsId !== '' && preg_match('/\A[a-f0-9]{24}\z/', $newsId) !== 1) {
                throw new InvalidArgumentException('L’identifiant de l’actualité est invalide.');
            }

            $existingArticleIndex = null;
            $existingArticle = null;
            foreach ($content['news'] as $index => $candidate) {
                if ($newsId !== '' && $candidate['id'] === $newsId) {
                    $existingArticleIndex = $index;
                    $existingArticle = $candidate;
                    break;
                }
            }
            if ($newsId !== '' && $existingArticle === null) {
                throw new InvalidArgumentException('Cette actualité n’existe plus.');
            }

            $previousImage = is_array($existingArticle) ? ($existingArticle['image'] ?? '') : '';
            $article = [
                'id' => $newsId === '' ? bin2hex(random_bytes(12)) : $newsId,
                'title' => admin_post_text('news_title', 140),
                'date' => $date,
                'summary' => admin_post_text('news_summary', 1200),
                'image' => $previousImage,
            ];
            $pendingNewsImage = admin_store_upload('news_image', [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ], 8 * 1024 * 1024);
            if ($pendingNewsImage !== null) {
                $article['image'] = $pendingNewsImage;
            }

            if ($newsId === '') {
                array_unshift($content['news'], $article);
            } else {
                $content['news'][$existingArticleIndex] = $article;
            }
            site_save_content($content);
            $newImage = $pendingNewsImage;
            $pendingNewsImage = null;
            $_SESSION['admin_flash'] = $newsId === ''
                ? 'L’actualité a été publiée.'
                : 'L’actualité a été mise à jour.';
            if ($newImage !== null && $previousImage !== '') {
                try {
                    admin_delete_upload($previousImage);
                } catch (RuntimeException $exception) {
                    error_log('Ancienne photo d’actualité non supprimée : ' . $exception->getMessage());
                    $_SESSION['admin_flash'] .= ' La précédente photo n’a pas pu être supprimée.';
                }
            }
        } elseif ($action === 'delete_news') {
            $newsId = admin_post_text('news_id', 24);
            $newsToDelete = null;
            $remaining = [];
            foreach ($content['news'] as $article) {
                if ($article['id'] === $newsId) {
                    $newsToDelete = $article;
                } else {
                    $remaining[] = $article;
                }
            }
            if ($newsToDelete === null) {
                throw new InvalidArgumentException('Cette actualité n’existe plus.');
            }
            $content['news'] = $remaining;
            site_save_content($content);
            $_SESSION['admin_flash'] = 'L’actualité a été supprimée.';
            if (($newsToDelete['image'] ?? '') !== '') {
                try {
                    admin_delete_upload($newsToDelete['image']);
                } catch (RuntimeException $exception) {
                    error_log('Photo d’actualité non supprimée : ' . $exception->getMessage());
                    $_SESSION['admin_flash'] .= ' Sa photo n’a pas pu être supprimée.';
                }
            }
        } elseif ($action === 'add_photo') {
            $caption = admin_post_text('photo_caption', 140);
            $photoFile = admin_store_upload('photo_file', [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ], 8 * 1024 * 1024);
            if ($photoFile === null) {
                throw new InvalidArgumentException('Sélectionnez une photo à téléverser.');
            }
            array_unshift($content['photos'], [
                'id' => bin2hex(random_bytes(12)),
                'caption' => $caption,
                'file' => $photoFile,
            ]);
            site_save_content($content);
            $_SESSION['admin_flash'] = 'La photo a été ajoutée à la galerie.';
        } elseif ($action === 'delete_photo') {
            $photoId = admin_post_text('photo_id', 24);
            $photoToDelete = null;
            $remaining = [];
            foreach ($content['photos'] as $photo) {
                if ($photo['id'] === $photoId) {
                    $photoToDelete = $photo;
                } else {
                    $remaining[] = $photo;
                }
            }
            if ($photoToDelete === null) {
                throw new InvalidArgumentException('Cette photo n’existe plus.');
            }
            $content['photos'] = $remaining;
            site_save_content($content);
            try {
                admin_delete_upload($photoToDelete['file']);
                $_SESSION['admin_flash'] = 'La photo a été supprimée.';
            } catch (RuntimeException $exception) {
                error_log('Fichier photo non supprimé après retrait de la galerie : ' . $exception->getMessage());
                $_SESSION['admin_flash'] = 'La photo a été retirée de la galerie, mais son fichier n’a pas pu être supprimé.';
            }
        } else {
            throw new InvalidArgumentException('Action d’administration inconnue.');
        }

        header('Location: /admin/index.php', true, 303);
        exit;
    } catch (InvalidArgumentException $exception) {
        if ($pendingNewsImage !== null) {
            try {
                admin_delete_upload($pendingNewsImage);
            } catch (RuntimeException $cleanupException) {
                error_log('Photo d’actualité temporaire non supprimée : ' . $cleanupException->getMessage());
            }
        }
        $error = $exception->getMessage();
        $content = site_load_content();
    } catch (RuntimeException $exception) {
        if ($pendingNewsImage !== null) {
            try {
                admin_delete_upload($pendingNewsImage);
            } catch (RuntimeException $cleanupException) {
                error_log('Photo d’actualité temporaire non supprimée : ' . $cleanupException->getMessage());
            }
        }
        error_log('Erreur administration Saulon-la-Rue : ' . $exception->getMessage());
        $error = 'Enregistrement impossible. Vérifiez les permissions du serveur et réessayez.';
        $content = site_load_content();
    }
}

$newsHistory = $content['news'];
usort($newsHistory, static function (array $left, array $right): int {
    return strcmp($right['date'], $left['date']);
});
$csrf = admin_csrf_token();
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$pageTitle = 'Gestion du site';
$adminPage = true;
require __DIR__ . '/../includes/head.php';
?>
<body>
<main class="admin-page admin-dashboard">
  <header class="admin-header">
    <div>
      <a class="admin-home" href="/index.php">Saulon-la-Rue</a>
      <h1>Gestion du site</h1>
    </div>
    <form method="post" action="/admin/logout.php">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
      <button class="admin-button admin-button-secondary" type="submit">Se déconnecter</button>
    </form>
  </header>

  <?php if ($success !== ''): ?>
    <p class="admin-message admin-success"><?= htmlspecialchars((string) $success, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <?php if ($error !== ''): ?>
    <p class="admin-message admin-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>

  <nav class="admin-nav" aria-label="Sections d’administration">
    <a href="#conseil">Prochain conseil</a>
    <a href="#actualites">Actualités</a>
    <a href="#photos">Photos</a>
  </nav>

  <section class="admin-section" id="conseil">
    <section class="admin-card">
    <h2>Prochain conseil municipal</h2>
    <form method="post" action="/admin/index.php" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="action" value="save_council">
      <label for="council-title">Titre</label>
      <input id="council-title" name="council_title" maxlength="120" value="<?= htmlspecialchars($content['council']['title'], ENT_QUOTES, 'UTF-8') ?>" required>
      <div class="admin-fields">
        <div>
          <label for="council-date">Date</label>
          <input id="council-date" name="council_date" type="date" value="<?= htmlspecialchars($content['council']['date'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
          <label for="council-type">Précision</label>
          <input id="council-type" name="council_type" maxlength="80" value="<?= htmlspecialchars($content['council']['type'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Séance publique">
        </div>
      </div>
      <label for="agenda-url">Lien actuel de l’ordre du jour</label>
      <input id="agenda-url" name="agenda_url" type="text" inputmode="url" maxlength="500" value="<?= htmlspecialchars($content['council']['agendaUrl'], ENT_QUOTES, 'UTF-8') ?>" placeholder="https://…/ordre-du-jour.pdf">
      <label for="agenda-pdf">Ou téléverser un PDF (20 Mo maximum)</label>
      <input id="agenda-pdf" name="agenda_pdf" type="file" accept="application/pdf,.pdf">
      <button class="admin-button" type="submit">Enregistrer le conseil</button>
    </form>
    </section>
  </section>

  <section class="admin-section" id="actualites">
    <h2 class="admin-section-title">Actualités</h2>
    <div class="admin-section-grid">
      <section class="admin-card">
    <h3>Nouvelle actualité</h3>
    <form method="post" action="/admin/index.php" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="action" value="save_news">
      <input type="hidden" name="news_id" value="">
      <label for="news-title">Titre</label>
      <input id="news-title" name="news_title" maxlength="140" required>
      <label for="news-date">Date</label>
      <input id="news-date" name="news_date" type="date" value="<?= date('Y-m-d') ?>" required>
      <label for="news-summary">Résumé</label>
      <textarea id="news-summary" name="news_summary" rows="4" maxlength="1200" required></textarea>
      <label for="news-image-new">Photo (JPEG, PNG ou WebP, 8 Mo maximum, facultative)</label>
      <input id="news-image-new" name="news_image" type="file" accept="image/jpeg,image/png,image/webp">
      <button class="admin-button" type="submit">Publier l’actualité</button>
    </form>
      </section>

      <section class="admin-card">
    <h3>Historique des actualités</h3>
    <?php if ($newsHistory === []): ?>
      <p class="admin-muted">Aucune actualité publiée.</p>
    <?php else: ?>
      <?php foreach ($newsHistory as $article): ?>
        <article class="admin-item">
          <details class="admin-news-details">
            <summary>
              <strong><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></strong>
              <time datetime="<?= htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(site_format_date($article['date']), ENT_QUOTES, 'UTF-8') ?></time>
            </summary>
          <form method="post" action="/admin/index.php" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="save_news">
            <input type="hidden" name="news_id" value="<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="news-title-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>">Titre</label>
            <input id="news-title-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>" name="news_title" maxlength="140" value="<?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="news-date-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>">Date</label>
            <input id="news-date-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>" name="news_date" type="date" value="<?= htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="news-summary-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>">Résumé</label>
            <textarea id="news-summary-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>" name="news_summary" rows="3" maxlength="1200" required><?= htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8') ?></textarea>
            <?php if (($article['image'] ?? '') !== ''): ?>
              <img class="admin-news-image" src="<?= htmlspecialchars($article['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <label for="news-image-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>"><?= ($article['image'] ?? '') !== '' ? 'Remplacer la photo' : 'Ajouter une photo' ?> (JPEG, PNG ou WebP, 8 Mo maximum)</label>
            <input id="news-image-<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>" name="news_image" type="file" accept="image/jpeg,image/png,image/webp">
            <div class="admin-actions">
              <button class="admin-button" type="submit">Enregistrer les modifications</button>
            </div>
          </form>
          </details>
          <form method="post" action="/admin/index.php" onsubmit="return confirm('Supprimer cette actualité ?')">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="delete_news">
            <input type="hidden" name="news_id" value="<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>">
            <button class="admin-button admin-button-danger" type="submit">Supprimer</button>
          </form>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
      </section>
    </div>
  </section>

  <section class="admin-section" id="photos">
    <h2 class="admin-section-title">Photos</h2>
    <div class="admin-section-grid">
      <section class="admin-card">
    <h3>Ajouter une photo à la galerie</h3>
    <form method="post" action="/admin/index.php" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="action" value="add_photo">
      <label for="photo-caption">Légende</label>
      <input id="photo-caption" name="photo_caption" maxlength="140" required>
      <label for="photo-file">Photo (JPEG, PNG ou WebP, 8 Mo maximum)</label>
      <input id="photo-file" name="photo_file" type="file" accept="image/jpeg,image/png,image/webp" required>
      <button class="admin-button" type="submit">Ajouter à la galerie</button>
    </form>
      </section>

      <section class="admin-card">
    <h3>Galerie</h3>
    <?php if ($content['photos'] === []): ?>
      <p class="admin-muted">Aucune photo publiée.</p>
    <?php else: ?>
      <div class="admin-photo-list">
        <?php foreach ($content['photos'] as $photo): ?>
          <article class="admin-photo-item">
            <img src="<?= htmlspecialchars($photo['file'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8') ?>">
            <p><?= htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8') ?></p>
            <form method="post" action="/admin/index.php" onsubmit="return confirm('Supprimer cette photo ?')">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
              <input type="hidden" name="action" value="delete_photo">
              <input type="hidden" name="photo_id" value="<?= htmlspecialchars($photo['id'], ENT_QUOTES, 'UTF-8') ?>">
              <button class="admin-button admin-button-danger" type="submit">Supprimer</button>
            </form>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
      </section>
    </div>
  </section>
</main>
</body>
</html>
