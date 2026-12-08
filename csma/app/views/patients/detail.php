<h1><?= e($p['prenom']) ?> <?= e($p['nom']) ?></h1>
<p>Né(e) le : <?= e($p['date_naissance']) ?></p>
<p>Téléphone : <?= e($p['telephone']) ?: '—' ?></p>
<p>Adresse : <?= e($p['adresse']) ?: '—' ?></p>

<h2>Dernières dispensations</h2>
<?php if (!$dispensations): ?>
  <div class="vide">Aucun médicament délivré à ce patient.</div>
<?php else: ?>
  <table>
    <tr><th>Date</th><th>Médicament</th><th>Quantité</th></tr>
    <?php foreach ($dispensations as $d): ?>
      <tr><td><?= e($d['date_dispensation']) ?></td><td><?= e($d['medicament']) ?></td><td><?= (int)$d['quantite'] ?></td></tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
<p><a class="btn" href="/dispensations/creer?patient_id=<?= $p['id'] ?>">Délivrer un médicament</a></p>

<a class="btn" href="/patients">Retour</a>
<?php if (in_array(user()['role'], ['gestionnaire', 'administrateur'])): ?>
  <a class="btn" href="/patients/<?= $p['id'] ?>/modifier">Modifier</a>
<?php endif; ?>
<?php if (user()['role'] === 'administrateur'): ?>
  <form method="post" action="/patients/<?= $p['id'] ?>/supprimer" style="display:inline"
        onsubmit="return confirm('Supprimer ce patient ?')">
    <button type="submit" class="btn danger">Supprimer</button>
  </form>
<?php endif; ?>
