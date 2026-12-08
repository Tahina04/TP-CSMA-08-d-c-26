<h1><?= e($titre) ?></h1>
<form method="post" action="<?= e($action) ?>">
  <?php foreach ([
      'nom' => ['Nom', 'text'], 'forme' => ['Forme (comprimé, sirop...)', 'text'], 'dosage' => ['Dosage', 'text'],
      'stock' => ['Stock', 'number'], 'seuil_alerte' => ["Seuil d'alerte", 'number'], 'date_expiration' => ["Date d'expiration", 'date'],
  ] as $champ => [$lib, $type]): ?>
    <label><?= $lib ?>
      <input name="<?= $champ ?>" type="<?= $type ?>" <?= $type === 'number' ? 'min="0"' : '' ?>
             value="<?= e($m[$champ] ?? '') ?>">
    </label>
    <?php if (isset($erreurs[$champ])): ?><div class="err"><?= e($erreurs[$champ]) ?></div><?php endif; ?>
  <?php endforeach; ?>
  <p><button type="submit" class="btn">Enregistrer</button> <a href="/medicaments">Annuler</a></p>
</form>
