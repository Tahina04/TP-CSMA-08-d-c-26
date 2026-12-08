<h1>Dispensations</h1>
<p><a class="btn" href="/dispensations/creer">+ Délivrer un médicament</a></p>
<?php if (!$dispensations): ?>
  <div class="vide">Aucune dispensation enregistrée pour le moment.</div>
<?php else: ?>
<table>
  <tr><th>Date</th><th>Patient</th><th>Médicament</th><th>Quantité</th><th>Par</th></tr>
  <?php foreach ($dispensations as $d): ?>
  <tr>
    <td><?= e($d['date_dispensation']) ?></td>
    <td><?= e($d['prenom'] . ' ' . $d['nom']) ?></td>
    <td><?= e($d['medicament']) ?></td>
    <td><?= (int)$d['quantite'] ?></td>
    <td><?= e($d['auteur']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<p><small>50 dernières dispensations.</small></p>
<?php endif; ?>
