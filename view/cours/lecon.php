<?php $id = (int) $cours['id']; ?>
<header class="bandeau bandeau-lecon" style="--c:<?= e($cours['color']) ?>">
  <nav class="breadcrumb"><a href="index.php?page=cours">Cours</a> / <a href="index.php?page=matiere&amp;slug=<?= e($cours['subject_slug']) ?>"><?= e($cours['subject_name']) ?></a></nav>
  <h1><?= e($cours['title']) ?></h1>
  <p class="lead"><?= e($cours['summary']) ?></p>
  <p class="meta">
    Niveau <?= level_label($cours['level']) ?>.
    <?= $cours['is_official'] ? 'Cours officiel publié' : 'Publié' ?> par <a href="index.php?page=profil&amp;id=<?= $cours['user_id'] ?>"><?= e($cours['pseudo']) ?></a> <?= time_ago($cours['created_at']) ?>.
    Environ <?= reading_time($cours['content']) ?> min de lecture, <?= pluriel((int) $cours['views'], 'vue') ?>.
  </p>
</header>

<div class="lesson-layout">
  <article class="lesson" data-course-id="<?= $id ?>"<?php if ($me): ?> data-csrf="<?= csrf_token() ?>" data-quiz-scores="<?= e(json_encode((object) $scoresQcm)) ?>"<?php endif; ?>>
    <?php if ($cours['attachment']): ?>
      <p class="attachment">Document joint : <a href="index.php?page=telecharger&amp;id=<?= $id ?>"><?= e($cours['attachment_name']) ?></a> (PDF)</p>
    <?php endif; ?>

    <div class="prose"><?= $html ?></div>

    <div class="lesson-actions" id="actions">
      <form method="post" action="index.php?page=lecon&amp;id=<?= $id ?>"><?= csrf_field() ?><input type="hidden" name="action" value="like">
        <button class="btn <?= $aLike ? '' : 'btn-ghost' ?>" type="submit" aria-pressed="<?= $aLike ? 'true' : 'false' ?>"><?= $aLike ? 'Retirer ma mention utile' : 'Ce cours m’a été utile' ?> (<?= $likes ?>)</button>
      </form>
      <a class="btn btn-ghost" href="index.php?page=nouveau_sujet&amp;matiere=<?= e($cours['subject_slug']) ?>&amp;cours=<?= $id ?>">Poser une question sur ce cours</a>
      <?php if (can_edit($cours['user_id'])): ?>
        <a class="btn btn-ghost" href="index.php?page=publier&amp;id=<?= $id ?>">Modifier</a>
        <form method="post" action="index.php?page=lecon&amp;id=<?= $id ?>" data-confirm="Supprimer définitivement ce cours ?"><?= csrf_field() ?><input type="hidden" name="action" value="delete_course">
          <button class="btn btn-danger" type="submit">Supprimer</button>
        </form>
      <?php endif; ?>
    </div>

    <?php if ($precedent || $suivant): ?>
      <nav class="prev-next" aria-label="Autres cours de la matière">
        <?php if ($precedent): ?><p>Cours précédent : <a href="index.php?page=lecon&amp;id=<?= $precedent['id'] ?>"><?= e($precedent['title']) ?></a></p><?php endif; ?>
        <?php if ($suivant): ?><p class="suivant">Cours suivant : <a href="index.php?page=lecon&amp;id=<?= $suivant['id'] ?>"><?= e($suivant['title']) ?></a></p><?php endif; ?>
      </nav>
    <?php endif; ?>

    <section class="comments" id="commentaires">
      <h2>Commentaires (<?= count($commentaires) ?>)</h2>
      <?php foreach ($commentaires as $c): ?>
        <div class="comment">
          <p class="comment-head">
            <a href="index.php?page=profil&amp;id=<?= $c['user_id'] ?>"><strong><?= e($c['pseudo']) ?></strong></a><?= $c['role'] === 'admin' ? ' (équipe)' : '' ?>,
            <span class="muted"><?= time_ago($c['created_at']) ?></span>
            <?php if (can_edit($c['user_id'])): ?>
              <form method="post" action="index.php?page=lecon&amp;id=<?= $id ?>" class="inline right" data-confirm="Supprimer ce commentaire ?"><?= csrf_field() ?>
                <input type="hidden" name="action" value="delete_comment"><input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                <button class="link-btn small" type="submit">Supprimer</button>
              </form>
            <?php endif; ?>
          </p>
          <div class="prose small-prose"><?= markdown($c['content']) ?></div>
        </div>
      <?php endforeach; ?>

      <?php if ($me): ?>
        <form method="post" action="index.php?page=lecon&amp;id=<?= $id ?>" class="comment-form"><?= csrf_field() ?><input type="hidden" name="action" value="comment">
          <?= editeur_markdown('content', '', 'Une remarque, une question ou un complément ?', 4) ?>
          <button class="btn" type="submit">Commenter</button>
        </form>
      <?php else: ?>
        <p class="muted"><a href="index.php?page=connexion&amp;next=<?= urlencode("index.php?page=lecon&id=$id") ?>">Connecte-toi</a> pour commenter ce cours.</p>
      <?php endif; ?>
    </section>
  </article>

  <?php if (count($sommaire) > 1): ?>
    <aside class="toc">
      <h2 class="toc-title">Sommaire</h2>
      <ul><?php foreach ($sommaire as $t): ?><li><a href="#<?= e($t['id']) ?>"><?= e($t['text']) ?></a></li><?php endforeach; ?></ul>
    </aside>
  <?php endif; ?>
</div>
