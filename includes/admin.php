<?php
declare(strict_types=1);

function admin_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    if (ini_get('session.use_strict_mode') !== '1' && ini_set('session.use_strict_mode', '1') === false) {
        throw new RuntimeException('Impossible d’activer le mode de session strict.');
    }
    if (ini_get('session.use_only_cookies') !== '1' && ini_set('session.use_only_cookies', '1') === false) {
        throw new RuntimeException('Impossible de limiter la session aux cookies.');
    }
    session_name('saulon_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if (!session_start()) {
        throw new RuntimeException('Impossible de démarrer la session administrateur.');
    }
}

function admin_credentials(): ?array
{
    $propertiesFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'admin.properties.php';
    if (!is_file($propertiesFile) || !is_readable($propertiesFile)) {
        return null;
    }

    $properties = require $propertiesFile;
    if (!is_array($properties)) {
        return null;
    }

    $username = $properties['username'] ?? null;
    $passwordHash = $properties['password_hash'] ?? null;

    if (!is_string($username) || trim($username) === '' || !is_string($passwordHash) || $passwordHash === '') {
        return null;
    }

    $passwordInfo = password_get_info($passwordHash);
    if (!isset($passwordInfo['algo']) || $passwordInfo['algo'] === null) {
        return null;
    }

    return ['username' => $username, 'password_hash' => $passwordHash];
}

function admin_csrf_token(): string
{
    admin_start_session();

    if (!isset($_SESSION['admin_csrf']) || !is_string($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf'];
}

function admin_verify_csrf(): void
{
    admin_start_session();
    $provided = $_POST['_csrf'] ?? '';

    if (!is_string($provided) || !isset($_SESSION['admin_csrf']) || !hash_equals($_SESSION['admin_csrf'], $provided)) {
        http_response_code(403);
        exit('Requête refusée. Rechargez la page et réessayez.');
    }
}

function admin_is_authenticated(): bool
{
    admin_start_session();

    if (($_SESSION['admin_authenticated'] ?? false) !== true) {
        return false;
    }

    $lastActivity = $_SESSION['admin_last_activity'] ?? 0;
    if (!is_int($lastActivity) || time() - $lastActivity > 28800) {
        unset($_SESSION['admin_authenticated'], $_SESSION['admin_last_activity']);
        return false;
    }

    $_SESSION['admin_last_activity'] = time();
    return true;
}

function admin_require_authenticated(): void
{
    if (!admin_is_authenticated()) {
        header('Location: /admin/login.php', true, 303);
        exit;
    }
}

function admin_authenticate(string $username, string $password): bool
{
    $credentials = admin_credentials();
    if ($credentials === null) {
        return false;
    }

    $usernameMatches = hash_equals($credentials['username'], $username);
    $passwordMatches = password_verify($password, $credentials['password_hash']);
    if (!$usernameMatches || !$passwordMatches) {
        return false;
    }

    admin_start_session();
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Impossible de renouveler la session administrateur.');
    }

    $_SESSION['admin_authenticated'] = true;
    $_SESSION['admin_last_activity'] = time();
    unset($_SESSION['admin_csrf']);
    return true;
}

function admin_login_rate_limit(string $action): array
{
    if (!in_array($action, ['check', 'failure', 'clear'], true)) {
        throw new InvalidArgumentException('Action de limitation de connexion invalide.');
    }

    $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR
        . 'saulon-admin-rate-' . substr(hash('sha256', __DIR__), 0, 16) . '.json';
    $handle = fopen($file, 'c+');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        if (is_resource($handle)) {
            fclose($handle);
        }
        throw new RuntimeException('Impossible de vérifier les tentatives de connexion.');
    }

    try {
        rewind($handle);
        $raw = stream_get_contents($handle);
        if ($raw === false) {
            throw new RuntimeException('Impossible de lire les tentatives de connexion.');
        }

        try {
            $attempts = $raw === '' ? [] : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Le registre des tentatives de connexion est invalide.', 0, $exception);
        }

        if (!is_array($attempts)) {
            throw new RuntimeException('Le registre des tentatives de connexion est invalide.');
        }

        $now = time();
        foreach ($attempts as $key => $entry) {
            if (!is_array($entry) || !isset($entry['started'], $entry['count']) || $now - $entry['started'] >= 86400) {
                unset($attempts[$key]);
            }
        }

        $address = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
            ? $_SERVER['REMOTE_ADDR']
            : 'unknown';
        $key = hash('sha256', $address);
        $entry = $attempts[$key] ?? ['started' => $now, 'count' => 0];

        if (!is_int($entry['started']) || !is_int($entry['count'])) {
            throw new RuntimeException('Le registre des tentatives de connexion est invalide.');
        }
        if ($now - $entry['started'] >= 900) {
            $entry = ['started' => $now, 'count' => 0];
        }

        $blocked = $entry['count'] >= 5;
        if ($action === 'failure' && !$blocked) {
            $entry['count']++;
            $attempts[$key] = $entry;
        } elseif ($action === 'clear') {
            unset($attempts[$key]);
            $blocked = false;
        }

        if ($action !== 'check' || count($attempts) > 0) {
            $encoded = json_encode($attempts, JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $encoded) !== strlen($encoded) || !fflush($handle)) {
                throw new RuntimeException('Impossible d’enregistrer les tentatives de connexion.');
            }
        }

        return ['blocked' => $blocked, 'attempts' => $entry['count']];
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function admin_post_text(string $field, int $maxLength, bool $required = true): string
{
    $value = $_POST[$field] ?? '';
    if (!is_string($value)) {
        throw new InvalidArgumentException('Un champ du formulaire est invalide.');
    }

    $value = trim(str_replace(["\r\n", "\r"], "\n", $value));
    if ($value === '' && !$required) {
        return '';
    }
    if (strlen($value) > $maxLength * 4 || preg_match('/\A.{1,' . $maxLength . '}\z/us', $value) !== 1) {
        throw new InvalidArgumentException('Un champ dépasse la longueur autorisée.');
    }

    return $value;
}

function admin_store_upload(string $field, array $allowedMimeTypes, int $maxBytes): ?string
{
    if (!isset($_FILES[$field])) {
        return null;
    }

    $upload = $_FILES[$field];
    if (!is_array($upload) || !isset($upload['error'], $upload['tmp_name']) || !is_int($upload['error']) || !is_string($upload['tmp_name'])) {
        throw new InvalidArgumentException('Le fichier envoyé est invalide.');
    }
    if ($upload['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
        throw new InvalidArgumentException('Le téléversement du fichier a échoué.');
    }

    $size = filesize($upload['tmp_name']);
    if ($size === false || $size < 1 || $size > $maxBytes) {
        throw new InvalidArgumentException('Le fichier dépasse la taille maximale autorisée.');
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($upload['tmp_name']);
    if (!is_string($mimeType) || !isset($allowedMimeTypes[$mimeType])) {
        throw new InvalidArgumentException('Le format du fichier n’est pas autorisé.');
    }

    $directory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Impossible de préparer le dossier des fichiers publics.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMimeTypes[$mimeType];
    $destination = $directory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($upload['tmp_name'], $destination)) {
        throw new RuntimeException('Impossible d’enregistrer le fichier téléversé.');
    }

    return '/uploads/' . $filename;
}

function admin_delete_upload(string $publicPath): void
{
    if (preg_match('#\A/uploads/([a-f0-9]{32}\.(?:pdf|jpg|png|webp))\z#', $publicPath, $matches) !== 1) {
        throw new InvalidArgumentException('Le chemin du fichier à supprimer est invalide.');
    }

    $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $matches[1];
    if (is_file($file) && !unlink($file)) {
        throw new RuntimeException('Impossible de supprimer le fichier téléversé.');
    }
}
