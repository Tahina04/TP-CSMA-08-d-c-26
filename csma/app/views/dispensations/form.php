<h1><?= e($titre) ?></h1>
<form method="post" action="/dispensations">
  <label>Patient
    <select name="patient_id">
      <option value="">— choisir —</option>
      <?php foreach ($patients as $p): ?>
        <option value="<?= $p['id'] ?>" <?= (string)($old['patient_id'] ?? '') === (string)$p['id'] ? 'selected' : '' ?>>
          <?= e($p['nom'] . ' ' . $p['prenom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <?php if (isset($erreurs['patient_id'])): ?><div class="err"><?= e($erreurs['patient_id']) ?></div><?php endif; ?>

  <label>Médicament
    <select name="medicament_id">
      <option value="">— choisir —</option>
      <?php foreach ($medicaments as $m): ?>
        <option value="<?= $m['id'] ?>" <?= (string)($old['medicament_id'] ?? '') === (string)$m['id'] ? 'selected' : '' ?>>
          <?= e($m['nom'] . ' ' . $m['dosage']) ?> — stock : <?= (int)$m['stock'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <?php if (isset($erreurs['medicament_id'])): ?><div class="err"><?= e($erreurs['medicament_id']) ?></div><?php endif; ?>

  <label>Quantité <input name="quantite" type="number" min="1" value="<?= e($old['quantite'] ?? 1) ?>"></label>
  <?php if (isset($erreurs['quantite'])): ?><div class="err"><?= e($erreurs['quantite']) ?></div><?php endif; ?>

  <p><button type="submit" class="btn">Valider la dispensation</button> <a href="/dispensations">Annuler</a></p>
</form>
