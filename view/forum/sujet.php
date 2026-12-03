<?php
$id = (int) $sujet['id'];
$action = "index.php?page=sujet&amp;id=$id";
$afficherMessage = function ($m, $estSujet = false) use ($sujet, $action) {
    ?>
    <article class="post<?= $estSujet ? ' post-op' : '' ?>" id="<?= $estSujet ? 'sujet' : 'm' . $m['id'] ?>">
      <p class="comment-head">
        <a href="index.php?page=profil&amp;id=<?= $m['user_id'] ?>"><strong><?= e($m['pseudo']) ?></strong></a><?php
        if (($m['role'] ?? '') === 'admin') echo ' (équipe)';
        elseif (!$estSujet && $m['user_id'] == $sujet['user_id']) echo ' (auteur du sujet)'; ?>,
        <span class="muted"><?= time_ago($m['created_at']) ?></span>
        <?php if (!$estSujet && can_edit($m['user_id'])): ?>
          <form method="post" action="<?= $action ?>" class="inline right" data-confirm="Supprimer ce message ?"><?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_post"><input type="hidden" name="post_id" value="<?= $m['id'] ?>">
            <button class="link-btn small" type="submit">Supprimer</button>
          </form>
        <?php endif; ?>
      </p>
      <div class="prose"><?= markdown($m['content']) ?></div>
    </article>
    <?php
};
?>
<nav class="breadcrumb"><a href="index.php?page=forum">Forum</a> /
  <?php if ($sujet['subject_name']): ?><a href="index.php?page=forum&amp;matiere=<?= e($sujet['subject_slug']) ?>"><?= e($sujet['subject_name']) ?></a><?php else: ?><a href="index.php?page=forum&amp;matiere=general">Général</a><?php endif; ?>
</nav>

<div class="thread-page">
  <header class="thread-head">
    <h1><?= e($sujet['title']) ?></h1>
    <p class="muted"><?= $sujet['resolved'] ? 'Sujet résolu. ' : '' ?><?= $sujet['nb_posts'] ? pluriel((int) $sujet['nb_posts'], 'réponse') : 'Pas encore de réponse' ?>, sujet ouvert <?= time_ago($sujet['created_at']) ?>.</p>
    <?php if (can_edit($sujet['user_id'])): ?>
      <div class="thread-tools">
        <form method="post" action="<?= $action ?>" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle_resolved">
          <button class="btn btn-sm btn-ghost" type="submit"><?= $sujet['resolved'] ? 'Rouvrir le sujet' : 'Marquer comme résolu' ?></button></form>
        <form method="post" action="<?= $action ?>" class="inline" data-confirm="Supprimer ce sujet et toutes ses réponses ?"><?= csrf_field() ?><input type="hidden" name="action" value="delete_thread">
          <button class="btn btn-sm btn-danger" type="submit">Supprimer</button></form>
      </div>
    <?php endif; ?>
  </header>

  <?php $afficherMessage([...$sujet, 'role' => $roleAuteur], true); ?>
  <?php foreach ($messages as $m) $afficherMessage($m); ?>
  <span id="fin"></span>

  <?php if (current_user()): ?>
    <form method="post" action="<?= $action ?>" class="reply-form"><?= csrf_field() ?><input type="hidden" name="action" value="reply">
      <h2>Ta réponse</h2>
      <?= editeur_markdown('content', '', 'Aide ton camarade. Le code placé entre ``` est mis en forme.', 6) ?>
      <button class="btn" type="submit">Répondre</button>
    </form>
  <?php else: ?>
    <p class="muted"><a href="index.php?page=connexion&amp;next=<?= urlencode("index.php?page=sujet&id=$id") ?>">Connecte-toi</a> ou <a href="index.php?page=inscription">crée un compte</a> pour répondre.</p>
  <?php endif; ?>
</div>
