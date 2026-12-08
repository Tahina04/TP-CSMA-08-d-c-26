# CSMA – Gestion des médicaments

Application web FlightPHP + SQLite pour le centre de santé CSMA.

## Prérequis
- PHP >= 8.1 avec l'extension `pdo_sqlite` (vérifier : `php -m | grep -i sqlite`)
- Composer

## Installation
```bash
composer install           # télécharge FlightPHP dans vendor/ (ignoré par Git)
php database/init.php      # crée database/csma.sqlite à partir de schema.sql et seed.sql
php -S localhost:8000 -t public
```
Puis ouvrir http://localhost:8000

Si `composer install` échoue (réseau, Packagist inaccessible) : télécharger FlightPHP 3.19.5 depuis GitHub
(https://github.com/flightphp/core/releases), le placer dans `vendor/flightphp/core` et créer `vendor/autoload.php` contenant
`<?php require_once __DIR__ . '/flightphp/core/flight/autoload.php';`.

## Comptes de démonstration
| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@csma.mg | admin123 |
| Gestionnaire | gest@csma.mg | gest123 |
| Utilisateur | user@csma.mg | user123 |

## Règles de travail
- Une branche par fonctionnalité (`feature/patients`, `feature/auth`...), fusion dans `main` après relecture.
- Messages de commit courts, à l'impératif : `Ajoute la pagination des patients`.

## Fonctionnalités
- Authentification (inscription, connexion, déconnexion) et rôles : utilisateur, gestionnaire, administrateur
- Patients : liste paginée, détail, création, modification, suppression logique
- Médicaments : liste avec alertes (rupture, stock bas, périmé, expire bientôt), détail, création, modification
- Stock : approvisionnement (gestionnaire/admin) et dispensation à un patient (tous les rôles connectés)
  - la dispensation décrémente le stock dans une transaction ; refusée si stock insuffisant ou médicament périmé
  - un médicament déjà délivré ne peut pas être supprimé (historique conservé)
