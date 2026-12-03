<header class="bandeau bandeau-matiere" style="--c:<?= e($matiere['color']) ?>">
  <nav class="breadcrumb"><a href="index.php?page=cours">Cours</a> / <span><?= e($matiere['name']) ?></span></nav>
  <div class="bandeau-ligne">
    <div>
      <h1><?= e($matiere['name']) ?></h1>
      <p class="lead"><?= e($matiere['description']) ?></p>
    </div>
    <a class="btn btn-clair" href="index.php?page=publier&amp;matiere=<?= e($matiere['slug']) ?>">Ajouter un cours</a>
  </div>
</header>

<div class="two-cols">
  <section>
    <h2>Cours officiels <span class="muted compteur">(<?= count($officiels) ?>)</span></h2>
    <?php if ($officiels): ?>
      <ul class="lignes"><?php foreach ($officiels as $c) echo ligne_cours($c, false); ?></ul>
    <?php else: ?><p class="muted">Cette matière n’a pas encore de cours officiel.</p><?php endif; ?>

    <h2 class="mt">Cours des étudiants <span class="muted compteur">(<?= count($communaute) ?>)</span></h2>
    <?php if ($communaute): ?>
      <ul class="lignes"><?php foreach ($communaute as $c) echo ligne_cours($c, false); ?></ul>
    <?php else: ?>
      <p class="muted">Personne n’a encore partagé de cours en <?= e($matiere['name']) ?>. <a href="index.php?page=publier&amp;matiere=<?= e($matiere['slug']) ?>">Partager ma fiche</a></p>
    <?php endif; ?>
  </section>
  <aside class="colonne-forum">
    <h2>Discussions</h2>
    <?php if ($sujets): ?>
      <ul class="lignes compact"><?php foreach ($sujets as $t) echo ligne_sujet($t, false); ?></ul>
    <?php else: ?><p class="muted">Personne n’a encore ouvert de discussion sur cette matière.</p><?php endif; ?>
    <p class="small"><a href="index.php?page=nouveau_sujet&amp;matiere=<?= e($matiere['slug']) ?>">Poser une question en <?= e($matiere['name']) ?></a></p>
  </aside>
</div>
