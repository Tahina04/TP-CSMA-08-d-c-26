<h1>Patients</h1>
<?php if (in_array(user()['role'], ['gestionnaire', 'administrateur'])): ?>
  <p><a class="btn" href="/patients/creer">+ Nouveau patient</a></p>
<?php endif; ?>

<?php if (!$patients): ?>
  <div class="vide">Aucun patient enregistré pour le moment.</div>
<?php else: ?>
<table>
  <tr><th>Nom</th><th>Prénom</th><th>Naissance</th><th>Téléphone</th><th></th></tr>
  <?php foreach ($patients as $p): ?>
  <tr>
    <td><?= e($p['nom']) ?></td><td><?= e($p['prenom']) ?></td>
    <td><?= e($p['date_naissance']) ?></td><td><?= e($p['telephone']) ?></td>
    <td><a href="/patients/<?= $p['id'] ?>">Voir</a></td>
  </tr>
  <?php endforeach; ?>
</table>
<p>
  <?php if ($page > 1): ?><a href="/patients?page=<?= $page - 1 ?>">← Précédent</a><?php endif; ?>
  Page <?= $page ?> / <?= $pages ?>
  <?php if ($page < $pages): ?><a href="/patients?page=<?= $page + 1 ?>">Suivant →</a><?php endif; ?>
</p>
<?php endif; ?>
