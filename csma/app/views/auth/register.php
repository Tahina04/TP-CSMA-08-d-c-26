<h1>Inscription</h1>
<form method="post" action="/register">
  <label>Nom <input name="nom" value="<?= e($old['nom'] ?? '') ?>"></label>
  <?php if (isset($erreurs['nom'])): ?><div class="err"><?= e($erreurs['nom']) ?></div><?php endif; ?>
  <label>Email <input name="email" value="<?= e($old['email'] ?? '') ?>"></label>
  <?php if (isset($erreurs['email'])): ?><div class="err"><?= e($erreurs['email']) ?></div><?php endif; ?>
  <label>Mot de passe <input name="mot_de_passe" type="password"></label>
  <?php if (isset($erreurs['mot_de_passe'])): ?><div class="err"><?= e($erreurs['mot_de_passe']) ?></div><?php endif; ?>
  <p><button type="submit" class="btn">Créer mon compte</button></p>
</form>
