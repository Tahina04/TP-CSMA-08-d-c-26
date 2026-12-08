<?php
// ---------- Accueil ----------
Flight::route('GET /', function () { page('accueil', ['titre' => 'Accueil CSMA']); });

// ---------- Authentification ----------
Flight::route('GET /register', fn() => page('auth/register', ['titre' => 'Inscription', 'old' => [], 'erreurs' => []]));

Flight::route('POST /register', function () {
    $d = Flight::request()->data;
    $nom = trim($d->nom ?? ''); $email = trim($d->email ?? ''); $mdp = $d->mot_de_passe ?? '';
    $erreurs = [];
    if ($nom === '') $erreurs['nom'] = 'Nom obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Email invalide.';
    if (strlen($mdp) < 6) $erreurs['mot_de_passe'] = '6 caractères minimum.';
    if (!$erreurs) {
        $st = Flight::db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) $erreurs['email'] = 'Email déjà utilisé.';
    }
    if ($erreurs) { page('auth/register', ['titre' => 'Inscription', 'old' => compact('nom','email'), 'erreurs' => $erreurs]); return; }

    Flight::db()->prepare('INSERT INTO users (nom,email,mot_de_passe) VALUES (?,?,?)')
        ->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
    flash('succes', 'Compte créé, connectez-vous.');
    Flight::redirect('/login');
});

Flight::route('GET /login', fn() => page('auth/login', ['titre' => 'Connexion']));

Flight::route('POST /login', function () {
    $d = Flight::request()->data;
    $st = Flight::db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([trim($d->email ?? '')]);
    $u = $st->fetch();
    if (!$u || !password_verify($d->mot_de_passe ?? '', $u['mot_de_passe'])) {
        flash('erreur', 'Email ou mot de passe incorrect.');
        Flight::redirect('/login'); return;
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $u['id'], 'nom' => $u['nom'], 'role' => $u['role']];
    flash('succes', 'Bienvenue ' . $u['nom'] . '.');
    Flight::redirect('/patients');
});

Flight::route('POST /logout', function () {
    session_destroy();
    session_start();
    flash('succes', 'Déconnecté.');
    Flight::redirect('/login');
});

// ---------- Patients ----------
function valider_patient($d): array {
    $e = [];
    if (trim($d->nom ?? '') === '') $e['nom'] = 'Nom obligatoire.';
    if (trim($d->prenom ?? '') === '') $e['prenom'] = 'Prénom obligatoire.';
    $dn = $d->date_naissance ?? '';
    $dt = DateTime::createFromFormat('Y-m-d', $dn);
    if (!$dt || $dt->format('Y-m-d') !== $dn || $dn > date('Y-m-d')) $e['date_naissance'] = 'Date invalide.';
    $tel = trim($d->telephone ?? '');
    if ($tel !== '' && !preg_match('/^[0-9 +]{8,15}$/', $tel)) $e['telephone'] = 'Téléphone invalide.';
    return $e;
}

function trouver_patient(int $id): array {
    $st = Flight::db()->prepare('SELECT * FROM patients WHERE id = ? AND actif = 1');
    $st->execute([$id]);
    $p = $st->fetch();
    if (!$p) { Flight::notFound(); exit; }      // page 404
    return $p;
}

// Liste + pagination
Flight::route('GET /patients', function () {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $par_page = 5;
    $page = max(1, (int)(Flight::request()->query['page'] ?? 1));
    $total = (int)Flight::db()->query('SELECT COUNT(*) FROM patients WHERE actif = 1')->fetchColumn();
    $pages = max(1, (int)ceil($total / $par_page));
    $page = min($page, $pages);

    $st = Flight::db()->prepare('SELECT * FROM patients WHERE actif = 1 ORDER BY nom, prenom LIMIT ? OFFSET ?');
    $st->bindValue(1, $par_page, PDO::PARAM_INT);
    $st->bindValue(2, ($page - 1) * $par_page, PDO::PARAM_INT);
    $st->execute();
    page('patients/liste', ['titre' => 'Patients', 'patients' => $st->fetchAll(), 'page' => $page, 'pages' => $pages]);
});

// Création (déclarée AVANT /patients/@id)
Flight::route('GET /patients/creer', function () {
    exiger_role(['gestionnaire', 'administrateur']);
    page('patients/form', ['titre' => 'Nouveau patient', 'p' => [], 'erreurs' => [], 'action' => '/patients']);
});

Flight::route('POST /patients', function () {
    exiger_role(['gestionnaire', 'administrateur']);
    $d = Flight::request()->data;
    $erreurs = valider_patient($d);
    if ($erreurs) {
        page('patients/form', ['titre' => 'Nouveau patient', 'p' => $d->getData(), 'erreurs' => $erreurs, 'action' => '/patients']);
        return;
    }
    Flight::db()->prepare('INSERT INTO patients (nom,prenom,date_naissance,telephone,adresse) VALUES (?,?,?,?,?)')
        ->execute([trim($d->nom), trim($d->prenom), $d->date_naissance, trim($d->telephone ?? ''), trim($d->adresse ?? '')]);
    flash('succes', 'Patient ajouté.');
    Flight::redirect('/patients');
});

// Détail
Flight::route('GET /patients/@id:[0-9]+', function ($id) {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $p = trouver_patient((int)$id);
    $st = Flight::db()->prepare('SELECT d.*, m.nom AS medicament FROM dispensations d
        JOIN medicaments m ON m.id = d.medicament_id WHERE d.patient_id = ? ORDER BY d.id DESC LIMIT 10');
    $st->execute([$p['id']]);
    page('patients/detail', ['titre' => 'Détail patient', 'p' => $p, 'dispensations' => $st->fetchAll()]);
});

// Modification
Flight::route('GET /patients/@id:[0-9]+/modifier', function ($id) {
    exiger_role(['gestionnaire', 'administrateur']);
    page('patients/form', ['titre' => 'Modifier patient', 'p' => trouver_patient((int)$id), 'erreurs' => [], 'action' => "/patients/$id/modifier"]);
});

Flight::route('POST /patients/@id:[0-9]+/modifier', function ($id) {
    exiger_role(['gestionnaire', 'administrateur']);
    trouver_patient((int)$id);
    $d = Flight::request()->data;
    $erreurs = valider_patient($d);
    if ($erreurs) {
        page('patients/form', ['titre' => 'Modifier patient', 'p' => $d->getData(), 'erreurs' => $erreurs, 'action' => "/patients/$id/modifier"]);
        return;
    }
    Flight::db()->prepare('UPDATE patients SET nom=?, prenom=?, date_naissance=?, telephone=?, adresse=? WHERE id=?')
        ->execute([trim($d->nom), trim($d->prenom), $d->date_naissance, trim($d->telephone ?? ''), trim($d->adresse ?? ''), $id]);
    flash('succes', 'Patient modifié.');
    Flight::redirect("/patients/$id");
});

// Suppression logique (POST + confirmation JS dans la vue)
Flight::route('POST /patients/@id:[0-9]+/supprimer', function ($id) {
    exiger_role(['administrateur']);
    trouver_patient((int)$id);
    Flight::db()->prepare('UPDATE patients SET actif = 0 WHERE id = ?')->execute([$id]);
    flash('succes', 'Patient supprimé.');
    Flight::redirect('/patients');
});

// ====================== Médicaments & stock ======================
function valider_medicament($d): array {
    $e = [];
    if (trim($d->nom ?? '') === '') $e['nom'] = 'Nom obligatoire.';
    if (trim($d->forme ?? '') === '') $e['forme'] = 'Forme obligatoire.';
    if (entier($d->stock ?? null) === null) $e['stock'] = 'Entier positif ou nul requis.';
    if (entier($d->seuil_alerte ?? null) === null) $e['seuil_alerte'] = 'Entier positif ou nul requis.';
    $de = $d->date_expiration ?? '';
    if ($de !== '') {
        $dt = DateTime::createFromFormat('Y-m-d', $de);
        if (!$dt || $dt->format('Y-m-d') !== $de) $e['date_expiration'] = 'Date invalide.';
    }
    return $e;
}

Flight::route('GET /medicaments', function () {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $liste = Flight::db()->query('SELECT * FROM medicaments ORDER BY nom')->fetchAll();
    $alertes = ['bas' => 0, 'rupture' => 0, 'perime' => 0];
    foreach ($liste as $m) {
        if ((int)$m['stock'] === 0) $alertes['rupture']++;
        elseif ((int)$m['stock'] <= (int)$m['seuil_alerte']) $alertes['bas']++;
        $per = statut_peremption($m);
        if ($per && $per[0] === 'Périmé') $alertes['perime']++;
    }
    page('medicaments/liste', ['titre' => 'Médicaments', 'medicaments' => $liste, 'alertes' => $alertes]);
});

Flight::route('GET /medicaments/creer', function () {
    exiger_role(['gestionnaire', 'administrateur']);
    page('medicaments/form', ['titre' => 'Nouveau médicament', 'm' => ['seuil_alerte' => 10, 'stock' => 0], 'erreurs' => [], 'action' => '/medicaments']);
});

Flight::route('POST /medicaments', function () {
    exiger_role(['gestionnaire', 'administrateur']);
    $d = Flight::request()->data;
    $erreurs = valider_medicament($d);
    if ($erreurs) {
        page('medicaments/form', ['titre' => 'Nouveau médicament', 'm' => $d->getData(), 'erreurs' => $erreurs, 'action' => '/medicaments']);
        return;
    }
    $db = Flight::db();
    $db->prepare('INSERT INTO medicaments (nom,forme,dosage,stock,seuil_alerte,date_expiration) VALUES (?,?,?,?,?,?)')
       ->execute([trim($d->nom), trim($d->forme), trim($d->dosage ?? ''), (int)$d->stock, (int)$d->seuil_alerte, ($d->date_expiration ?? '') ?: null]);
    flash('succes', 'Médicament ajouté.');
    Flight::redirect('/medicaments');
});

Flight::route('GET /medicaments/@id:[0-9]+', function ($id) {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $m = trouver_medicament((int)$id);
    $db = Flight::db();
    $ap = $db->prepare('SELECT a.*, u.nom AS auteur FROM approvisionnements a JOIN users u ON u.id = a.user_id
                        WHERE a.medicament_id = ? ORDER BY a.id DESC LIMIT 10');
    $ap->execute([$m['id']]);
    $di = $db->prepare('SELECT d.*, p.nom, p.prenom FROM dispensations d JOIN patients p ON p.id = d.patient_id
                        WHERE d.medicament_id = ? ORDER BY d.id DESC LIMIT 10');
    $di->execute([$m['id']]);
    page('medicaments/detail', ['titre' => $m['nom'], 'm' => $m, 'appros' => $ap->fetchAll(), 'dispensations' => $di->fetchAll(), 'erreur_qte' => null]);
});

Flight::route('GET /medicaments/@id:[0-9]+/modifier', function ($id) {
    exiger_role(['gestionnaire', 'administrateur']);
    page('medicaments/form', ['titre' => 'Modifier médicament', 'm' => trouver_medicament((int)$id), 'erreurs' => [], 'action' => "/medicaments/$id/modifier"]);
});

Flight::route('POST /medicaments/@id:[0-9]+/modifier', function ($id) {
    exiger_role(['gestionnaire', 'administrateur']);
    trouver_medicament((int)$id);
    $d = Flight::request()->data;
    $erreurs = valider_medicament($d);
    if ($erreurs) {
        page('medicaments/form', ['titre' => 'Modifier médicament', 'm' => $d->getData(), 'erreurs' => $erreurs, 'action' => "/medicaments/$id/modifier"]);
        return;
    }
    Flight::db()->prepare('UPDATE medicaments SET nom=?, forme=?, dosage=?, stock=?, seuil_alerte=?, date_expiration=? WHERE id=?')
        ->execute([trim($d->nom), trim($d->forme), trim($d->dosage ?? ''), (int)$d->stock, (int)$d->seuil_alerte, ($d->date_expiration ?? '') ?: null, $id]);
    flash('succes', 'Médicament modifié.');
    Flight::redirect("/medicaments/$id");
});

// Approvisionnement : entrée de stock
Flight::route('POST /medicaments/@id:[0-9]+/approvisionner', function ($id) {
    exiger_role(['gestionnaire', 'administrateur']);
    $m = trouver_medicament((int)$id);
    $qte = entier(Flight::request()->data->quantite ?? null, 1);
    if ($qte === null) {
        flash('erreur', 'Quantité invalide : entier supérieur à 0 requis.');
        Flight::redirect("/medicaments/$id"); return;
    }
    $db = Flight::db();
    $db->beginTransaction();
    $db->prepare('UPDATE medicaments SET stock = stock + ? WHERE id = ?')->execute([$qte, $id]);
    $db->prepare('INSERT INTO approvisionnements (medicament_id,user_id,quantite) VALUES (?,?,?)')->execute([$id, user()['id'], $qte]);
    $db->commit();
    flash('succes', "Stock de {$m['nom']} augmenté de $qte.");
    Flight::redirect("/medicaments/$id");
});

Flight::route('POST /medicaments/@id:[0-9]+/supprimer', function ($id) {
    exiger_role(['administrateur']);
    trouver_medicament((int)$id);
    $db = Flight::db();
    $st = $db->prepare('SELECT COUNT(*) FROM dispensations WHERE medicament_id = ?');
    $st->execute([$id]);
    if ((int)$st->fetchColumn() > 0) {
        flash('erreur', 'Suppression impossible : ce médicament a déjà été délivré (historique conservé).');
        Flight::redirect("/medicaments/$id"); return;
    }
    $db->beginTransaction();
    $db->prepare('DELETE FROM approvisionnements WHERE medicament_id = ?')->execute([$id]);
    $db->prepare('DELETE FROM medicaments WHERE id = ?')->execute([$id]);
    $db->commit();
    flash('succes', 'Médicament supprimé.');
    Flight::redirect('/medicaments');
});

// ====================== Dispensations ======================
function donnees_form_dispensation(): array {
    $db = Flight::db();
    return [
        'patients' => $db->query('SELECT id, nom, prenom FROM patients WHERE actif = 1 ORDER BY nom, prenom')->fetchAll(),
        'medicaments' => $db->query('SELECT id, nom, dosage, stock, date_expiration FROM medicaments ORDER BY nom')->fetchAll(),
    ];
}

Flight::route('GET /dispensations', function () {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $liste = Flight::db()->query('SELECT d.*, p.nom, p.prenom, m.nom AS medicament, u.nom AS auteur
        FROM dispensations d
        JOIN patients p ON p.id = d.patient_id
        JOIN medicaments m ON m.id = d.medicament_id
        JOIN users u ON u.id = d.user_id
        ORDER BY d.id DESC LIMIT 50')->fetchAll();
    page('dispensations/liste', ['titre' => 'Dispensations', 'dispensations' => $liste]);
});

Flight::route('GET /dispensations/creer', function () {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $q = Flight::request()->query;
    $old = ['patient_id' => $q['patient_id'] ?? '', 'medicament_id' => $q['medicament_id'] ?? '', 'quantite' => 1];
    page('dispensations/form', ['titre' => 'Délivrer un médicament', 'old' => $old, 'erreurs' => []] + donnees_form_dispensation());
});

Flight::route('POST /dispensations', function () {
    exiger_role(['utilisateur', 'gestionnaire', 'administrateur']);
    $d = Flight::request()->data;
    $pid = entier($d->patient_id ?? null, 1);
    $mid = entier($d->medicament_id ?? null, 1);
    $qte = entier($d->quantite ?? null, 1);
    $erreurs = [];
    $db = Flight::db();

    if ($pid === null) $erreurs['patient_id'] = 'Choisissez un patient.';
    else { $st = $db->prepare('SELECT 1 FROM patients WHERE id = ? AND actif = 1'); $st->execute([$pid]);
           if (!$st->fetch()) $erreurs['patient_id'] = 'Patient introuvable.'; }
    if ($qte === null) $erreurs['quantite'] = 'Quantité : entier supérieur à 0.';
    $med = null;
    if ($mid === null) $erreurs['medicament_id'] = 'Choisissez un médicament.';
    else { $st = $db->prepare('SELECT * FROM medicaments WHERE id = ?'); $st->execute([$mid]);
           $med = $st->fetch();
           if (!$med) $erreurs['medicament_id'] = 'Médicament introuvable.';
           elseif ($med['date_expiration'] && $med['date_expiration'] < date('Y-m-d')) $erreurs['medicament_id'] = 'Médicament périmé : délivrance interdite.'; }

    if (!$erreurs) {
        $db->beginTransaction();
        // Décrément atomique : ne réussit que si le stock est suffisant
        $up = $db->prepare('UPDATE medicaments SET stock = stock - ? WHERE id = ? AND stock >= ?');
        $up->execute([$qte, $mid, $qte]);
        if ($up->rowCount() === 0) {
            $db->rollBack();
            $erreurs['quantite'] = "Stock insuffisant (disponible : {$med['stock']}).";
        } else {
            $db->prepare('INSERT INTO dispensations (patient_id,medicament_id,user_id,quantite) VALUES (?,?,?,?)')
               ->execute([$pid, $mid, user()['id'], $qte]);
            $db->commit();
        }
    }
    if ($erreurs) {
        page('dispensations/form', ['titre' => 'Délivrer un médicament', 'old' => $d->getData(), 'erreurs' => $erreurs] + donnees_form_dispensation());
        return;
    }
    flash('succes', "$qte × {$med['nom']} délivré(s).");
    Flight::redirect('/dispensations');
});
