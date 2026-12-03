<header class="profile-head">
  <h1><?= e($profil['pseudo']) ?></h1>
  <?php
  $presentation = ($profil['role'] === 'admin' ? 'compte de l’équipe, ' : '')
      . ($profil['option_sio'] ? 'option ' . e($profil['option_sio']) . ', ' : '')
      . 'membre depuis ' . date('m/Y', strtotime($profil['created_at']));
  ?>
  <p class="muted"><?= ucfirst($presentation) ?>.</p>
  <?php if ($profil['bio']): ?><p><?= nl2br(e($profil['bio'])) ?></p><?php endif; ?>
  <p class="meta">
    <?= pluriel(count($liste), 'cours publié', 'cours publiés') ?>, <?= pluriel($likes, 'mention utile reçue', 'mentions utile reçues') ?>, <?= pluriel($nbMessages, 'message') ?> sur le forum et dans les commentaires.
    <?php if ($qcm['nb']): ?><?= pluriel((int) $qcm['nb'], 'QCM fait', 'QCM faits') ?>, avec <?= (int) $qcm['moyenne'] ?> % de bonnes réponses en moyenne.<?php else: ?>Aucun QCM fait pour l’instant.<?php endif; ?>
  </p>
</header>

<div class="two-cols">
  <section>
    <h2>Cours publiés</h2>
    <?php if ($liste): ?>
      <ul class="lignes"><?php foreach ($liste as $c) echo ligne_cours($c); ?></ul>
    <?php else: ?>
      <p class="muted">Aucun cours publié pour l’instant.<?php if ($estMoi): ?> <a href="index.php?page=publier">Publier mon premier cours</a><?php endif; ?></p>
    <?php endif; ?>
  </section>
  <aside>
    <h2>Sujets ouverts</h2>
    <?php if ($sujets): ?>
      <ul class="lignes compact"><?php foreach ($sujets as $t) echo ligne_sujet($t); ?></ul>
    <?php else: ?><p class="muted">Aucun sujet ouvert sur le forum.</p><?php endif; ?>

    <?php if ($estMoi): ?>
      <details class="settings" open>
        <summary>Modifier mon profil</summary>
        <form method="post" action="index.php?page=profil&amp;id=<?= $profil['id'] ?>" class="form"><?= csrf_field() ?><input type="hidden" name="action" value="profile">
          <label>Option
            <select name="option_sio">
              <option value="">Pas encore choisie (SIO1)</option>
              <option value="SLAM" <?= $profil['option_sio'] === 'SLAM' ? 'selected' : '' ?>>SLAM</option>
              <option value="SISR" <?= $profil['option_sio'] === 'SISR' ? 'selected' : '' ?>>SISR</option>
            </select>
          </label>
          <label>Bio<textarea name="bio" rows="3" maxlength="500"><?= e($profil['bio']) ?></textarea></label>
          <button class="btn" type="submit">Enregistrer</button>
        </form>
      </details>
      <details class="settings">
        <summary>Changer de mot de passe</summary>
        <form method="post" action="index.php?page=profil&amp;id=<?= $profil['id'] ?>" class="form"><?= csrf_field() ?><input type="hidden" name="action" value="password">
          <label>Mot de passe actuel<input type="password" name="current_password" required autocomplete="current-password"></label>
          <label>Nouveau mot de passe<input type="password" name="new_password" required minlength="8" autocomplete="new-password"></label>
          <button class="btn" type="submit">Changer</button>
        </form>
      </details>
    <?php endif; ?>
  </aside>
</div>
