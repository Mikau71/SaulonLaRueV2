<?php
declare(strict_types=1);

function site_content_file(): string
{
    return __DIR__ . '/../storage/site-content.json';
}

function site_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_is_valid_date(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    return $date !== false
        && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
        && $date->format('Y-m-d') === $value;
}

function site_validate_agenda_url(string $value): string
{
    $value = trim($value);
    if ($value === '') {
        return '';
    }

    if (preg_match('#\A/uploads/([a-f0-9]{32}\.pdf)\z#', $value, $matches) === 1) {
        if (!is_file(__DIR__ . '/../uploads/' . $matches[1])) {
            throw new InvalidArgumentException('Le PDF sélectionné est introuvable dans le dossier des téléversements.');
        }
        return '/uploads/' . $matches[1];
    }

    $scheme = parse_url($value, PHP_URL_SCHEME);
    if (filter_var($value, FILTER_VALIDATE_URL) === false
        || !is_string($scheme)
        || !in_array(strtolower($scheme), ['http', 'https'], true)) {
        throw new InvalidArgumentException('L’adresse de l’ordre du jour doit être une URL HTTP(S) valide.');
    }

    return $value;
}

function site_validate_content(array $content): array
{
    if (!isset($content['council'], $content['news'], $content['photos'])
        || !is_array($content['council'])
        || !is_array($content['news'])
        || !is_array($content['photos'])) {
        throw new RuntimeException('Le contenu du site ne respecte pas le format attendu.');
    }

    $council = $content['council'];
    foreach (['title', 'date', 'type', 'agendaUrl'] as $field) {
        if (!isset($council[$field]) || !is_string($council[$field])) {
            throw new RuntimeException('Les informations du conseil municipal sont invalides.');
        }
    }
    if (!site_is_valid_date($council['date'])) {
        throw new RuntimeException('La date du conseil municipal est invalide.');
    }
    $content['council']['agendaUrl'] = site_validate_agenda_url($council['agendaUrl']);

    foreach ($content['news'] as $article) {
        if (!is_array($article)
            || !isset($article['id'], $article['title'], $article['date'], $article['summary'])
            || !is_string($article['id'])
            || preg_match('/\A[a-f0-9]{24}\z/', $article['id']) !== 1
            || !is_string($article['title'])
            || !is_string($article['date'])
            || !site_is_valid_date($article['date'])
            || !is_string($article['summary'])) {
            throw new RuntimeException('Une actualité enregistrée est invalide.');
        }
        if (array_key_exists('image', $article)
            && (!is_string($article['image'])
                || ($article['image'] !== ''
                    && preg_match('#\A/uploads/[a-f0-9]{32}\.(?:jpg|png|webp)\z#', $article['image']) !== 1))) {
            throw new RuntimeException('La photo d’une actualité est invalide.');
        }
    }

    foreach ($content['photos'] as $photo) {
        if (!is_array($photo)
            || !isset($photo['id'], $photo['caption'], $photo['file'])
            || !is_string($photo['id'])
            || preg_match('/\A[a-f0-9]{24}\z/', $photo['id']) !== 1
            || !is_string($photo['caption'])
            || !is_string($photo['file'])
            || preg_match('#\A/uploads/[a-f0-9]{32}\.(?:jpg|png|webp)\z#', $photo['file']) !== 1) {
            throw new RuntimeException('Une photo enregistrée est invalide.');
        }
    }

    return $content;
}

function site_load_content(): array
{
    $file = site_content_file();
    $handle = fopen($file, 'rb');
    if ($handle === false) {
        throw new RuntimeException('Impossible d’ouvrir le fichier de contenu du site.');
    }

    try {
        if (!flock($handle, LOCK_SH)) {
            throw new RuntimeException('Impossible de verrouiller le fichier de contenu du site.');
        }
        $json = stream_get_contents($handle);
        flock($handle, LOCK_UN);
    } finally {
        fclose($handle);
    }

    if ($json === false) {
        throw new RuntimeException('Impossible de lire le fichier de contenu du site.');
    }

    try {
        $content = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new RuntimeException('Le fichier de contenu du site contient un JSON invalide.', 0, $exception);
    }
    if (!is_array($content)) {
        throw new RuntimeException('Le contenu du site est invalide.');
    }

    return site_validate_content($content);
}

function site_save_content(array $content): void
{
    $content = site_validate_content($content);
    try {
        $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new RuntimeException('Impossible d’encoder le contenu du site.', 0, $exception);
    }

    $handle = fopen(site_content_file(), 'c+');
    if ($handle === false) {
        throw new RuntimeException('Impossible d’ouvrir le fichier de contenu en écriture.');
    }

    $locked = false;
    try {
        if (!flock($handle, LOCK_EX)) {
            throw new RuntimeException('Impossible de verrouiller le fichier de contenu en écriture.');
        }
        $locked = true;
        rewind($handle);
        if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
            throw new RuntimeException('Impossible d’enregistrer le contenu du site.');
        }
    } finally {
        if ($locked) {
            flock($handle, LOCK_UN);
        }
        fclose($handle);
    }
}

function site_format_date(string $value, bool $short = false): string
{
    if (!site_is_valid_date($value)) {
        throw new InvalidArgumentException('Impossible d’afficher une date invalide.');
    }

    $date = new DateTimeImmutable($value);
    $day = (int) $date->format('j');
    $month = (int) $date->format('n') - 1;
    $months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    if ($short) {
        $shortMonths = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
        return $day . ' ' . $shortMonths[$month];
    }

    $days = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    return ucfirst($days[(int) $date->format('w')]) . ' ' . $day . ' ' . $months[$month] . ' ' . $date->format('Y');
}
