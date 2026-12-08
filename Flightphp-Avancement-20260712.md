# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | RAKOTONIAINA Tahina Arison Sarobidy |
| ETU 1 (numéro étudiant du membre 1) | 4256 |
| Membre 2 (nom, prénom) | … |
| ETU 2 (numéro étudiant du membre 2) | … |
| Contexte choisi (gargote, papeterie, autre) | autre : centre de santé CSMA (gestion des médicaments) |
| Nom du projet | CSMA – Gestion des médicaments |
| Adresse du dépôt Git | https://github.com/Tahina04/TP-CSMA-08-d-c-26.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | En cours | … |
| 2 | Environnement installé | En cours | … |
| 3 | Premier « Hello » avec Flight | Terminé | 2026-12-08 |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | En cours | … |
| 6 | Première entité de bout en bout (clients) | Terminé | 2026-12-08 |
| 7 | Authentification et rôles | Terminé | 2026-12-08 |
| 8 | Maquettes et retours visuels | En cours | … |
| 9 | Jalon de fin de séance | En cours | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [ ] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.4.26)
- [ ] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ ] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** `composer install` échouait avec « curl error 28 : SSL connection timeout » vers repo.packagist.org (problème de connexion, pas du projet). Solution : télécharger FlightPHP 3.19.5 depuis GitHub, le placer dans `vendor/flightphp/core` et créer un `vendor/autoload.php` minimal qui charge `flight/autoload.php`. Composer affichait aussi de nombreux « Deprecation Notice » avec PHP 8.4 : ils sont sans gravité et n'empêchent pas l'application de fonctionner.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / ~~squelette~~ (barrer la mention inutile)
- [ ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête HTTP (méthode + URL) à `public/index.php`, seul point d'entrée du site.
Flight compare la méthode et l'URL aux routes déclarées dans `app/routes.php` et exécute la fonction de la route correspondante, qui vérifie les droits et interroge la base via PDO.
Cette fonction rend une vue (`app/views/`) dans le gabarit `layout.php`, et le HTML obtenu est renvoyé au navigateur comme réponse.

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir l'accueil, s'inscrire, se connecter | Oui | Oui | Oui | Oui |
| Lister et voir les patients | Non | Oui | Oui | Oui |
| Créer / modifier un patient | Non | Non | Oui | Oui |
| Supprimer un patient (suppression logique) | Non | Non | Non | Oui |
| Lister et voir les médicaments et le stock | Non | Oui | Oui | Oui |
| Créer / modifier un médicament | Non | Non | Oui | Oui |
| Approvisionner le stock | Non | Non | Oui | Oui |
| Supprimer un médicament (jamais délivré) | Non | Non | Non | Oui |
| Délivrer un médicament à un patient | Non | Oui | Oui | Oui |
| Voir la liste des dispensations | Non | Oui | Oui | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Cinq entités : `users` (nom, email unique, mot de passe haché, rôle limité par un `CHECK` à utilisateur / gestionnaire / administrateur), `patients`, `medicaments` (stock, seuil d'alerte, date d'expiration), `dispensations` (patient, médicament, utilisateur, quantité) et `approvisionnements` (médicament, utilisateur, quantité).
Clés primaires auto-incrémentées, clés étrangères activées avec `PRAGMA foreign_keys = ON`, `CHECK (stock >= 0)` et `CHECK (quantite > 0)` pour empêcher les valeurs absurdes au niveau de la base.
Suppression logique pour les patients (colonne `actif`) afin de garder l'historique des dispensations ; un médicament déjà délivré ne peut pas être supprimé, et un médicament jamais délivré est supprimé définitivement.
La base est créée par le script `database/init.php`, qui exécute `schema.sql` et `seed.sql` et crée trois comptes de démonstration (un par rôle) avec des mots de passe hachés par `password_hash`.

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

Dans notre contexte (centre de santé), l'entité « clients » correspond aux **patients**.

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 2026-12-08 | … |
| Pagination | [x] | 2026-12-08 | … |
| Détail | [x] | 2026-12-08 | … |
| Page 404 pour un identifiant inexistant | [x] | 2026-12-08 | … |
| Formulaire de création avec validation côté serveur | [x] | 2026-12-08 | … |
| Modification | [x] | 2026-12-08 | … |
| Suppression avec confirmation | [x] | 2026-12-08 | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Organisation : `public/index.php` comme unique point d'entrée, `app/bootstrap.php` pour la configuration et la connexion PDO, `app/routes.php` pour les routes, `app/helpers.php` pour les fonctions communes, `app/views/` pour l'affichage et `database/` pour les scripts SQL. Cette séparation garde les routes lisibles et évite de mélanger HTML et accès à la base.
Sécurité des données : requêtes préparées PDO partout (protection contre l'injection SQL) et `htmlspecialchars` via la fonction `e()` pour tout affichage (protection contre XSS). La suppression passe par POST (jamais par un lien GET) avec une confirmation JavaScript.
Validation côté serveur : nom et prénom obligatoires, date de naissance au format valide et non future, téléphone au format contrôlé. En cas d'erreur, le formulaire est réaffiché avec les valeurs saisies et un message sous chaque champ.
Gestion des erreurs : un identifiant inexistant ou un patient supprimé logiquement déclenche la page 404 ; un rôle insuffisant déclenche une réponse 403. La pagination borne le numéro de page pour éviter les pages vides.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 2026-12-08 | … |
| Connexion avec mot de passe haché | [x] | 2026-12-08 | … |
| Déconnexion | [x] | 2026-12-08 | … |
| Protection des pages selon le rôle | [x] | 2026-12-08 | … |
| Contrôle des droits sur chaque route | [x] | 2026-12-08 | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

- Sans être connecté, ouvrir `/patients` redirige vers `/login` avec un message d'erreur.
- Connecté avec le compte « utilisateur », ouvrir `/patients/creer` ou `/medicaments/creer` renvoie une erreur 403 (accès refusé).
- Changer l'identifiant dans l'adresse (`/patients/999`, `/medicaments/999`) renvoie la page 404 et non une erreur PHP.
- Une dispensation supérieure au stock ou portant sur un médicament périmé est refusée côté serveur, même si le formulaire est contourné, et le stock reste inchangé.
- Le mot de passe est stocké haché avec `password_hash` et vérifié avec `password_verify` ; l'identifiant de session est régénéré à la connexion.

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** couleur principale verte (#1b7f5c, associée à la santé) sur fond gris clair, police système (`system-ui`) pour rester léger. Composants : en-tête de navigation avec le nom et le rôle de l'utilisateur connecté, tableaux pour les listes, messages flash verts (succès) et rouges (erreur), badges de couleur pour l'état du stock (OK, stock bas, rupture, expire bientôt, périmé), bandeau d'alertes en haut de la liste des médicaments, et bouton qui passe à « Envoi… » pendant l'envoi d'un formulaire.

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-08 | … | Structure du projet, base SQLite, patients (CRUD, pagination, validation), authentification et rôles, médicaments, stock, approvisionnements et dispensations | Dépôt Git, schéma du modèle de données, maquettes, pistes de recherche | `composer install` impossible (timeout Packagist), contourné avec FlightPHP placé dans `vendor/` |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** application complète de gestion des patients, des médicaments et du stock, avec rôles, alertes de stock bas ou de péremption, et dispensations qui décrémentent le stock de façon sûre (transaction).

**Difficultés principales du projet :** installation des dépendances sans accès à Packagist ; garantir qu'un stock ne devient jamais négatif (résolu par un `UPDATE ... WHERE stock >= ?` dans une transaction).

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …