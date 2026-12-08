<?php [$lib, $cls] = statut_stock($m); $per = statut_peremption($m);
      $peut_gerer = in_array(user()['role'], ['gestionnaire', 'administrateur']); ?>
<h1><?= e($m['nom']) ?> <small><?= e($m['dosage']) ?></small></h1>
<p>Forme : <?= e($m['forme']) ?></p>
<p>Stock : <strong><?= (int)$m['stock'] ?></strong> <span class="badge <?= $cls ?>"><?= $lib ?></span>
   (seuil d'alerte : <?= (int)$m['seuil_alerte'] ?>)</p>
<p>Expiration : <?= e($m['date_expiration']) ?: '—' ?>
   <?php if ($per): ?><span class="badge <?= $per[1] ?>"><?= $per[0] ?></span><?php endif; ?></p>

<?php if ($peut_gerer): ?>
<h2>Approvisionner</h2>
<form method="post" action="/medicaments/<?= $m['id'] ?>/approvisionner" style="max-width:300px">
  <label>Quantité reçue <input name="quantite" type="number" min="1" value="10" required></label>
  <p><button type="submit" class="btn">Ajouter au stock</button></p>
</form>
<?php endif; ?>

<h2>Derniers approvisionnements</h2>
<?php if (!$appros): ?><div class="vide">Aucun approvisionnement enregistré.</div>
<?php else: ?>
<table><tr><th>Date</th><th>Quantité</th><th>Par</th></tr>
  <?php foreach ($appros as $a): ?>
    <tr><td><?= e($a['date_approvisionnement']) ?></td><td>+<?= (int)$a['quantite'] ?></td><td><?= e($a['auteur']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>

<h2>Dernières dispensations</h2>
<?php if (!$dispensations): ?><div class="vide">Jamais délivré.</div>
<?php else: ?>
<table><tr><th>Date</th><th>Patient</th><th>Quantité</th></tr>
  <?php foreach ($dispensations as $d): ?>
    <tr><td><?= e($d['date_dispensation']) ?></td><td><?= e($d['prenom'] . ' ' . $d['nom']) ?></td><td>−<?= (int)$d['quantite'] ?></td></tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>

<p style="margin-top:24px">
  <a class="btn" href="/medicaments">Retour</a>
  <a class="btn" href="/dispensations/creer?medicament_id=<?= $m['id'] ?>">Délivrer</a>
  <?php if ($peut_gerer): ?><a class="btn" href="/medicaments/<?= $m['id'] ?>/modifier">Modifier</a><?php endif; ?>
  <?php if (user()['role'] === 'administrateur'): ?>
    <form method="post" action="/medicaments/<?= $m['id'] ?>/supprimer" style="display:inline"
          onsubmit="return confirm('Supprimer ce médicament ?')">
      <button type="submit" class="btn danger">Supprimer</button>
    </form>
  <?php endif; ?>
</p>
