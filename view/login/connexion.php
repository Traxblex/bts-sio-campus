<div class="auth">
  <h1>Connexion</h1>
  <p class="muted">Connecte-toi pour publier des cours, enregistrer tes scores aux QCM et participer au forum.</p>
  <?php if ($erreur): ?><div class="flash flash-error"><?= e($erreur) ?></div><?php endif; ?>
  <form method="post" action="index.php?page=connexion" class="form">
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <label>E-mail ou pseudo<input type="text" name="login" required autocomplete="username" value="<?= e($identifiant) ?>"></label>
    <label>Mot de passe<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn btn-block" type="submit">Se connecter</button>
  </form>
  <p class="muted">Tu n’as pas encore de compte ? <a href="index.php?page=inscription">Inscris-toi</a>.</p>
</div>
