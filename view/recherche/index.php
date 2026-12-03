<div class="page-head">
  <h1>Recherche</h1>
  <form action="index.php" method="get" class="search-big" role="search">
    <input type="hidden" name="page" value="recherche">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Par exemple : jointure, boucle for, contrat de travail, present perfect" aria-label="Rechercher" autofocus>
    <button class="btn" type="submit">Rechercher</button>
  </form>
</div>

<?php if ($q !== '' && mb_strlen($q) < 2): ?>
  <p class="muted">Tape au moins 2 caractères pour lancer la recherche.</p>
<?php elseif ($q !== ''): ?>
  <h2>Cours (<?= count($liste) ?>)</h2>
  <?php if ($liste): ?>
    <ul class="lignes"><?php foreach ($liste as $c) echo ligne_cours($c); ?></ul>
  <?php else: ?><p class="muted">Aucun cours ne correspond à « <?= e($q) ?> ».</p><?php endif; ?>

  <h2 class="mt">Discussions (<?= count($sujets) ?>)</h2>
  <?php if ($sujets): ?>
    <ul class="lignes"><?php foreach ($sujets as $t) echo ligne_sujet($t); ?></ul>
  <?php else: ?><p class="muted">Aucune discussion ne correspond. Tu peux <a href="index.php?page=nouveau_sujet">poser la question sur le forum</a>.</p><?php endif; ?>
<?php endif; ?>
