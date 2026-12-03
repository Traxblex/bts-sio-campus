<div class="page-head with-action">
  <div>
    <h1>Forum d’entraide</h1>
    <p class="lead">Pose tes questions, aide les autres et partage tes méthodes de révision.</p>
  </div>
  <a class="btn" href="index.php?page=nouveau_sujet<?= $matiere ? '&amp;matiere=' . e($matiere['slug']) : '' ?>">Nouveau sujet</a>
</div>

<div class="forum-layout">
  <aside>
    <h2 class="toc-title">Matières</h2>
    <nav class="side-nav" aria-label="Filtrer par matière">
      <a href="<?= e($lien(['matiere' => ''])) ?>"<?= $slug === '' ? ' aria-current="page"' : '' ?>>Toutes</a>
      <a href="<?= e($lien(['matiere' => 'general'])) ?>"<?= $slug === 'general' ? ' aria-current="page"' : '' ?>>Général</a>
      <?php foreach ($matieres as $m): ?>
        <a href="<?= e($lien(['matiere' => $m['slug']])) ?>"<?= $slug === $m['slug'] ? ' aria-current="page"' : '' ?>><?= e($m['name']) ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <section>
    <nav class="filtres" aria-label="Filtrer les sujets">
      <a href="<?= e($lien(['filtre' => ''])) ?>"<?= $filtre === '' ? ' aria-current="page"' : '' ?>>Récents</a>
      <a href="<?= e($lien(['filtre' => 'sans-reponse'])) ?>"<?= $filtre === 'sans-reponse' ? ' aria-current="page"' : '' ?>>Sans réponse</a>
      <a href="<?= e($lien(['filtre' => 'resolus'])) ?>"<?= $filtre === 'resolus' ? ' aria-current="page"' : '' ?>>Résolus</a>
    </nav>
    <?php if ($sujets): ?>
      <ul class="lignes"><?php foreach ($sujets as $t) echo ligne_sujet($t); ?></ul>
    <?php else: ?>
      <p class="muted">Aucun sujet ne correspond à ce filtre. <a href="index.php?page=nouveau_sujet">Lancer la discussion</a></p>
    <?php endif; ?>
  </section>
</div>
