<h1><?= e($titre) ?></h1>
<form method="post" action="<?= e($action) ?>">
  <?php foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'date_naissance' => 'Date de naissance', 'telephone' => 'Téléphone', 'adresse' => 'Adresse'] as $champ => $lib): ?>
    <label><?= $lib ?>
      <input name="<?= $champ ?>" type="<?= $champ === 'date_naissance' ? 'date' : 'text' ?>"
             value="<?= e($p[$champ] ?? '') ?>">
    </label>
    <?php if (isset($erreurs[$champ])): ?><div class="err"><?= e($erreurs[$champ]) ?></div><?php endif; ?>
  <?php endforeach; ?>
  <p><button type="submit" class="btn">Enregistrer</button> <a href="/patients">Annuler</a></p>
</form>
