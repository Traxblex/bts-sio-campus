<div class="auth">
  <h1>Créer un compte</h1>
  <p class="muted">Le compte est gratuit. Il sert à partager tes cours et à échanger avec la promo.</p>
  <?= erreurs_formulaire($erreurs) ?>
  <form method="post" action="index.php?page=inscription" class="form">
    <?= csrf_field() ?>
    <label>Pseudo<input type="text" name="pseudo" required maxlength="30" autocomplete="nickname" value="<?= e($d['pseudo']) ?>"></label>
    <label>E-mail<input type="email" name="email" required autocomplete="email" value="<?= e($d['email']) ?>"></label>
    <label>Option
      <select name="option_sio">
        <option value="">Pas encore choisie (SIO1)</option>
        <option value="SLAM" <?= $d['option_sio'] === 'SLAM' ? 'selected' : '' ?>>SLAM, développement</option>
        <option value="SISR" <?= $d['option_sio'] === 'SISR' ? 'selected' : '' ?>>SISR, réseaux et systèmes</option>
      </select>
    </label>
    <div class="form-row">
      <label>Mot de passe<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
      <label>Confirmation<input type="password" name="password2" required minlength="8" autocomplete="new-password"></label>
    </div>
    <button class="btn btn-block" type="submit">Créer mon compte</button>
  </form>
  <p class="muted">Tu as déjà un compte ? <a href="index.php?page=connexion">Connecte-toi</a>.</p>
</div>
