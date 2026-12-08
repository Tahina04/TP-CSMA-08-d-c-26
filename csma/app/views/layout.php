<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> – CSMA</title>
  <style>
    :root { --vert:#1b7f5c; --gris:#f4f6f5; --rouge:#c0392b; }
    body { font-family: system-ui, sans-serif; margin:0; background:var(--gris); color:#222; }
    header { background:var(--vert); color:#fff; padding:12px 24px; display:flex; gap:16px; align-items:center; }
    header a, header button { color:#fff; text-decoration:none; background:none; border:0; cursor:pointer; font:inherit; }
    header .sp { flex:1; }
    main { max-width:900px; margin:24px auto; background:#fff; padding:24px; border-radius:8px; }
    table { width:100%; border-collapse:collapse; } th,td { padding:8px; border-bottom:1px solid #ddd; text-align:left; }
    .btn { background:var(--vert); color:#fff; border:0; padding:8px 14px; border-radius:6px; cursor:pointer; text-decoration:none; display:inline-block; }
    .btn.danger { background:var(--rouge); } .btn[disabled]{opacity:.6}
    .msg { padding:10px 14px; border-radius:6px; margin-bottom:16px; }
    .msg.succes { background:#d4efdf; } .msg.erreur { background:#f5b7b1; }
    .err { color:var(--rouge); font-size:.85em; } label { display:block; margin-top:12px; }
    input { width:100%; padding:8px; box-sizing:border-box; }
    .badge { padding:2px 8px; border-radius:10px; font-size:.8em; color:#fff; }
    .badge.vert { background:#1b7f5c; } .badge.orange { background:#d68910; } .badge.rouge { background:#c0392b; }
    select { width:100%; padding:8px; box-sizing:border-box; }
    .alertes { background:#fef5e7; border-left:4px solid #d68910; padding:10px 14px; margin-bottom:16px; }
    .vide { text-align:center; color:#777; padding:32px; }
  </style>
</head>
<body>
<header>
  <strong>CSMA</strong>
  <a href="/">Accueil</a>
  <?php if (user()): ?><a href="/patients">Patients</a><a href="/medicaments">Médicaments</a><a href="/dispensations">Dispensations</a><?php endif; ?>
  <span class="sp"></span>
  <?php if (user()): ?>
    <span><?= e(user()['nom']) ?> (<?= e(user()['role']) ?>)</span>
    <form method="post" action="/logout" style="margin:0"><button>Déconnexion</button></form>
  <?php else: ?>
    <a href="/login">Connexion</a><a href="/register">Inscription</a>
  <?php endif; ?>
</header>
<main>
  <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="msg <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
  <?php endif; ?>
  <?= $content ?>
</main>
<script>
  // Retour visuel après une action : bouton désactivé pendant l'envoi
  document.querySelectorAll('form').forEach(f => f.addEventListener('submit', () => {
    const b = f.querySelector('button[type=submit]');
    if (b) { b.disabled = true; b.textContent = 'Envoi…'; }
  }));
</script>
</body>
</html>
