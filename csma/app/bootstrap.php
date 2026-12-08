<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/helpers.php';
session_start();

Flight::set('flight.views.path', __DIR__ . '/views');

// Connexion PDO (étape 5)
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/csma.sqlite'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

Flight::map('notFound', function () {
    http_response_code(404);
    page('erreur404', ['titre' => 'Page introuvable']);
});
