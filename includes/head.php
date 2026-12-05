<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle . ' — Saulon-la-Rue', ENT_QUOTES, 'UTF-8') : 'Saulon-la-Rue – Site de la commune' ?></title>
<meta name="description" content="Site officiel de la commune de Saulon-la-Rue, entre Dijon et Beaune.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script>
try {
  const savedTheme = localStorage.getItem('saulon-theme');
  if (savedTheme === 'light' || savedTheme === 'dark') {
    document.documentElement.dataset.theme = savedTheme;
  }
} catch (error) {
  console.error('Impossible de lire la préférence de thème enregistrée.', error);
}
</script>
<link rel="stylesheet" href="/assets/css/style.css">
<?php if (!empty($adminPage)): ?>
<link rel="stylesheet" href="/assets/css/admin.css">
<?php endif; ?>
</head>
