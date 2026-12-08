<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function page(string $vue, array $data = []): void {
    Flight::render($vue, $data, 'content');
    Flight::render('layout', ['titre' => $data['titre'] ?? 'CSMA']);
}

function flash(string $type, string $msg): void { $_SESSION['flash'] = compact('type', 'msg'); }

function user(): ?array { return $_SESSION['user'] ?? null; }

function exiger_role(array $roles): void {      // étape 7
    $u = user();
    if (!$u) { flash('erreur', 'Connectez-vous d\'abord.'); Flight::redirect('/login'); exit; }
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        page('erreur404', ['titre' => 'Accès refusé']); exit;
    }
}

// ---------- Stock médicaments ----------
function statut_stock(array $m): array {      // [libellé, classe CSS]
    if ((int)$m['stock'] === 0) return ['Rupture', 'rouge'];
    if ((int)$m['stock'] <= (int)$m['seuil_alerte']) return ['Stock bas', 'orange'];
    return ['OK', 'vert'];
}

function statut_peremption(array $m): ?array {
    if (empty($m['date_expiration'])) return null;
    if ($m['date_expiration'] < date('Y-m-d')) return ['Périmé', 'rouge'];
    if ($m['date_expiration'] <= date('Y-m-d', strtotime('+30 days'))) return ['Expire bientôt', 'orange'];
    return null;
}

function trouver_medicament(int $id): array {
    $st = Flight::db()->prepare('SELECT * FROM medicaments WHERE id = ?');
    $st->execute([$id]);
    $m = $st->fetch();
    if (!$m) { Flight::notFound(); exit; }
    return $m;
}

function entier($v, int $min = 0): ?int {
    $r = filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min]]);
    return $r === false ? null : $r;
}
