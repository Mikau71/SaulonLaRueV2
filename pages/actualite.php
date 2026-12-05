<?php
require_once __DIR__ . '/../includes/content.php';

$newsArticle = null;
$articleId = $_GET['id'] ?? '';
if (is_string($articleId) && preg_match('/\A[a-f0-9]{24}\z/', $articleId) === 1) {
    $content = site_load_content();
    foreach ($content['news'] as $article) {
        if ($article['id'] === $articleId) {
            $newsArticle = $article;
            break;
        }
    }
}

if ($newsArticle === null) {
    http_response_code(404);
}

$pageTitle = $newsArticle['title'] ?? 'Actualité introuvable';
$pageCategory = 'Actualités';
$pageLead = $newsArticle === null ? 'Cette actualité n’existe pas ou a été supprimée.' : '';
$newsDetailArticle = $newsArticle;
$pageContentFile = __DIR__ . '/../includes/news-detail-content.php';
require __DIR__ . '/../includes/page.php';
