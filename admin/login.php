<?php
require_once __DIR__ . '/../includes/admin.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Méthode non autorisée.');
}

admin_start_session();
if (admin_is_authenticated()) {
    header('Location: /admin/index.php', true, 303);
    exit;
}

$configured = admin_credentials() !== null;
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    admin_verify_csrf();

    if (!$configured) {
        $error = 'La connexion administrateur doit être configurée sur le serveur.';
    } else {
        $rate = admin_login_rate_limit('check');
        if ($rate['blocked']) {
            $error = 'Trop de tentatives de connexion. Réessayez dans 15 minutes.';
        } else {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            if (!is_string($username) || !is_string($password)) {
                $error = 'Identifiant ou mot de passe invalide.';
            } elseif (admin_authenticate($username, $password)) {
                admin_login_rate_limit('clear');
                header('Location: /admin/index.php', true, 303);
                exit;
            } else {
                admin_login_rate_limit('failure');
                $error = 'Identifiant ou mot de passe invalide.';
            }
        }
    }
}

$csrf = admin_csrf_token();
?>
<!DOCTYPE html>
<html lang="fr">
<?php
$pageTitle = 'Connexion administrateur';
$adminPage = true;
require __DIR__ . '/../includes/head.php';
?>
<body>
<main class="admin-page">
  <section class="admin-card admin-login">
    <a class="admin-home" href="/index.php">← Retour au site</a>
    <h1>Administration</h1>
    <p>Connectez-vous pour gérer les contenus de la commune.</p>

    <?php if (!$configured): ?>
      <p class="admin-message admin-error">La connexion n’est pas encore configurée. Vérifiez le fichier <code>storage/admin.properties.php</code>.</p>
    <?php elseif ($error !== ''): ?>
      <p class="admin-message admin-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($configured): ?>
      <form method="post" action="/admin/login.php">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
        <label for="username">Identifiant</label>
        <input id="username" name="username" type="text" autocomplete="username" required>
        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="admin-button" type="submit">Se connecter</button>
      </form>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
