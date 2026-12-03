<section class="bandeau accueil-haut">
  <div class="accueil-texte">
    <h1>Les cours du BTS SIO, avec un QCM à la fin de chacun</h1>
    <p class="lead">Du PHP aux VLAN, de la CEJM à la synthèse de culture générale : chaque matière du BTS a ses cours de référence. Les étudiants publient aussi leurs fiches et s’entraident sur le forum.</p>
    <form class="recherche-accueil" action="index.php" method="get" role="search">
      <input type="hidden" name="page" value="recherche">
      <label class="sr-only" for="q-accueil">Rechercher dans les cours et le forum</label>
      <input id="q-accueil" type="search" name="q" placeholder="Chercher une notion : jointure, VLAN, present perfect…">
      <button class="btn btn-clair" type="submit">Rechercher</button>
    </form>
    <p class="accueil-liens">
      <a href="index.php?page=cours">Voir toutes les matières</a>
      <?php if (current_user()): ?>
        <a href="index.php?page=publier">Partager un cours</a>
      <?php else: ?>
        <a href="index.php?page=inscription">Créer un compte pour enregistrer tes scores</a>
      <?php endif; ?>
    </p>
  </div>
  <?php if ($question): ?>
    <div class="question-jour">
      <?= $question['html'] ?>
      <p class="small"><a href="index.php?page=lecon&amp;id=<?= (int) $question['cours']['id'] ?>">Lire le cours et faire le QCM complet</a></p>
    </div>
  <?php endif; ?>
</section>

<section class="catalogue">
  <h2>Les matières</h2>
  <?php foreach (MatiereModel::categories() as $categorie => $libelle): ?>
    <div class="categorie">
      <h3><?= e($libelle) ?></h3>
      <?= liste_matieres($matieres->parCategorie($categorie)) ?>
    </div>
  <?php endforeach; ?>
</section>

<div class="two-cols section">
  <section>
    <h2>Cours les plus consultés</h2>
    <ul class="lignes"><?php foreach ($populaires as $c) echo ligne_cours($c); ?></ul>
  </section>
  <aside class="colonne-forum">
    <h2>Sur le forum</h2>
    <ul class="lignes compact"><?php foreach ($sujets as $t) echo ligne_sujet($t); ?></ul>
    <p class="small"><a href="index.php?page=forum">Voir tout le forum</a> ou <a href="index.php?page=nouveau_sujet">poser une question</a>.</p>

    <h2 class="mt">Partagés par les étudiants</h2>
    <?php if ($communaute): ?>
      <ul class="lignes compact">
        <?php foreach ($communaute as $c): ?>
          <li class="ligne"><a class="ligne-titre" href="index.php?page=lecon&amp;id=<?= $c['id'] ?>"><?= e($c['title']) ?></a>
            <p class="meta"><?= e($c['subject_name']) ?>, par <?= e($c['pseudo']) ?>, <?= time_ago($c['created_at']) ?>.</p></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="muted">Aucun étudiant n’a encore partagé de cours. Tu peux <a href="index.php?page=publier">publier le premier</a>.</p>
    <?php endif; ?>
  </aside>
</div>
