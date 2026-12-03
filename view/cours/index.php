<div class="page-head">
  <h1>Tous les cours</h1>
  <p class="lead">Choisis une matière pour suivre ses cours dans l’ordre, ou parcours les derniers cours publiés.</p>
</div>

<section class="catalogue catalogue-page">
  <?php foreach (MatiereModel::categories() as $categorie => $libelle): ?>
    <div class="categorie">
      <h2><?= e($libelle) ?></h2>
      <?= liste_matieres($matieres->parCategorie($categorie)) ?>
    </div>
  <?php endforeach; ?>
</section>

<section class="section">
  <div class="titre-et-filtres">
    <h2>Derniers cours publiés</h2>
    <nav class="filtres" aria-label="Filtrer par source">
      <a href="index.php?page=cours"<?= $source === 'tous' ? ' aria-current="page"' : '' ?>>Tous</a>
      <a href="index.php?page=cours&amp;source=officiels"<?= $source === 'officiels' ? ' aria-current="page"' : '' ?>>Cours officiels</a>
      <a href="index.php?page=cours&amp;source=communaute"<?= $source === 'communaute' ? ' aria-current="page"' : '' ?>>Cours des étudiants</a>
    </nav>
  </div>
  <?php if ($liste): ?>
    <ul class="lignes"><?php foreach ($liste as $c) echo ligne_cours($c); ?></ul>
  <?php else: ?>
    <p class="muted">Aucun cours ne correspond à ce filtre. <a href="index.php?page=publier">Publier un cours</a></p>
  <?php endif; ?>
</section>
