<div class="page-head narrow">
  <h1><?= $cours ? 'Modifier le cours' : 'Partager un cours' ?></h1>
  <p class="lead">Fiche de révision, cours reformulé, TP corrigé : rédige en Markdown et joins un PDF si tu veux.</p>
</div>

<div class="narrow"><?= erreurs_formulaire($erreurs) ?></div>

<form method="post" action="index.php?page=publier<?= $idModif ? '&amp;id=' . $idModif : '' ?>" enctype="multipart/form-data" class="form narrow">
  <?= csrf_field() ?>
  <div class="form-row">
    <label>Matière
      <select name="subject_id" required>
        <option value="">Choisir une matière</option>
        <?php foreach (MatiereModel::categories() as $categorie => $libelle): ?>
          <optgroup label="<?= e($libelle) ?>">
            <?php foreach ($matieres->parCategorie($categorie) as $m): ?>
              <option value="<?= $m['id'] ?>" <?= $d['subject_id'] === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['name']) ?></option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Niveau
      <select name="level">
        <?php foreach (['debutant', 'intermediaire', 'avance'] as $n): ?>
          <option value="<?= $n ?>" <?= $d['level'] === $n ? 'selected' : '' ?>><?= ucfirst(level_label($n)) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
  <label>Titre<input type="text" name="title" maxlength="160" required value="<?= e($d['title']) ?>" placeholder="Par exemple : les jointures SQL avec des exemples"></label>
  <label>Résumé<input type="text" name="summary" maxlength="300" required value="<?= e($d['summary']) ?>" placeholder="En une ou deux phrases, ce qu’on apprend dans ce cours."></label>
  <label>Contenu du cours</label>
  <?= editeur_markdown('content', $d['content'] ?: $modele, 'Écris ton cours ici.', 20) ?>

  <label>Document PDF (facultatif, <?= UPLOAD_MAX_BYTES / 1024 / 1024 ?> Mo au maximum)
    <input type="file" name="attachment" accept="application/pdf">
  </label>
  <?php if (!empty($cours['attachment'])): ?>
    <label class="check"><input type="checkbox" name="remove_attachment" value="1"> Retirer le PDF actuel (<?= e($cours['attachment_name']) ?>)</label>
  <?php endif; ?>

  <div class="form-actions">
    <button class="btn" type="submit"><?= $cours ? 'Enregistrer' : 'Publier le cours' ?></button>
    <a class="btn btn-ghost" href="<?= $cours ? 'index.php?page=lecon&amp;id=' . $idModif : 'index.php?page=cours' ?>">Annuler</a>
  </div>
</form>
