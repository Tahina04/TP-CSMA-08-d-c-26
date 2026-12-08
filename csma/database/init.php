<?php
// Recrée la base SQLite à partir de schema.sql puis seed.sql
$file = __DIR__ . '/csma.sqlite';
if (file_exists($file)) unlink($file);
$pdo = new PDO('sqlite:' . $file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));
echo "Base créée.\n";
