<h1>Médicaments et stock</h1>

<?php if ($alertes['rupture'] || $alertes['bas'] || $alertes['perime']): ?>
  <div class="alertes">
    <strong>Alertes :</strong>
    <?= $alertes['rupture'] ?> en rupture · <?= $alertes['bas'] ?> stock bas · <?= $alertes['perime'] ?> périmé(s)
  </div>
<?php endif; ?>

<?php if (in_array(user()['role'], ['gestionnaire', 'administrateur'])): ?>
  <p><a class="btn" href="/medicaments/creer">+ Nouveau médicament</a></p>
<?php endif; ?>

<?php if (!$medicaments): ?>
  <div class="vide">Aucun médicament enregistré pour le moment.</div>
<?php else: ?>
<table>
  <tr><th>Nom</th><th>Forme</th><th>Dosage</th><th>Stock</th><th>État</th><th>Expiration</th><th></th></tr>
  <?php foreach ($medicaments as $m): [$lib, $cls] = statut_stock($m); $per = statut_peremption($m); ?>
  <tr>
    <td><?= e($m['nom']) ?></td>
    <td><?= e($m['forme']) ?></td>
    <td><?= e($m['dosage']) ?></td>
    <td><strong><?= (int)$m['stock'] ?></strong> <small>(seuil <?= (int)$m['seuil_alerte'] ?>)</small></td>
    <td><span class="badge <?= $cls ?>"><?= $lib ?></span></td>
    <td>
      <?= e($m['date_expiration']) ?: '—' ?>
      <?php if ($per): ?><span class="badge <?= $per[1] ?>"><?= $per[0] ?></span><?php endif; ?>
    </td>
    <td><a href="/medicaments/<?= $m['id'] ?>">Voir</a></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
