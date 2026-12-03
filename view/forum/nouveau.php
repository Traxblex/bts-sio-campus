<div class="page-head narrow">
  <h1>Nouveau sujet</h1>
  <p class="lead">Avec un titre précis et ton code ou ton énoncé, tu obtiendras des réponses plus vite.</p>
</div>
<div class="narrow"><?= erreurs_formulaire($erreurs) ?></div>
<form method="post" action="index.php?page=nouveau_sujet" class="form narrow">
  <?= csrf_field() ?>
  <label>Matière
    <select name="subject_id">
      <option value="0">Général, vie de la promo</option>
      <?php foreach ($matieres as $m): ?>
        <option value="<?= $m['id'] ?>" <?= $d['subject_id'] === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Titre<input type="text" name="title" required maxlength="160" value="<?= e($d['title']) ?>" placeholder="Par exemple : erreur « Undefined index » dans mon formulaire PHP"></label>
  <label>Message</label>
  <?= editeur_markdown('content', $d['content'], "Explique ton problème et colle ton code entre ```", 12) ?>
  <div class="form-actions">
    <button class="btn" type="submit">Publier</button>
    <a class="btn btn-ghost" href="index.php?page=forum">Annuler</a>
  </div>
</form>
