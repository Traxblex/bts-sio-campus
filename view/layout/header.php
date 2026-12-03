<?php
$me = current_user();
$rubriques = [
    'accueil' => ['accueil'],
    'cours' => ['cours', 'matiere', 'lecon', 'publier', 'aide_qcm'],
    'forum' => ['forum', 'sujet', 'nouveau_sujet'],
];
$actif = fn($rubrique) => in_array($page, $rubriques[$rubrique], true) ? ' aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle) . ', ' : '' ?><?= SITE_NAME ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.9.0/build/styles/github-dark.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="public/asset/css/style.css?v=6">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="brand" href="index.php"><?= SITE_NAME ?></a>
    <button class="burger" type="button" aria-expanded="false" aria-controls="mainnav" data-toggle-nav>Menu</button>
    <nav class="mainnav" id="mainnav">
      <a href="index.php"<?= $actif('accueil') ?>>Accueil</a>
      <a href="index.php?page=cours"<?= $actif('cours') ?>>Cours</a>
      <a href="index.php?page=forum"<?= $actif('forum') ?>>Forum</a>
      <form class="search" action="index.php" method="get" role="search">
        <input type="hidden" name="page" value="recherche">
        <input type="search" name="q" placeholder="Rechercher un cours ou un sujet" value="<?= e($page === 'recherche' ? ($_GET['q'] ?? '') : '') ?>" aria-label="Rechercher">
      </form>
      <?php if ($me): ?>
        <a class="btn btn-sm" href="index.php?page=publier">Publier un cours</a>
        <a href="index.php?page=profil&amp;id=<?= $me['id'] ?>"<?= $page === 'profil' ? ' aria-current="page"' : '' ?>><?= e($me['pseudo']) ?></a>
        <form action="index.php?page=deconnexion" method="post" class="inline"><?= csrf_field() ?><button class="link-btn" type="submit">Déconnexion</button></form>
      <?php else: ?>
        <a href="index.php?page=connexion"<?= $page === 'connexion' ? ' aria-current="page"' : '' ?>>Connexion</a>
        <a class="btn btn-sm" href="index.php?page=inscription">Créer un compte</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="page">
<div class="container">
<?php foreach (lire_flashs() as [$type, $message]): ?>
  <div class="flash flash-<?= e($type) ?>" role="status"><?= e($message) ?></div>
<?php endforeach; ?>
