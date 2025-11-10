<?php
// Fichier : db.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Connexion à la base de données via PDO. 

$config = require __DIR__ . '/config.php';

try {
    $dsn =  'mysql:host=' . $config['db']['host'] .
            ';port=' . $config['db']['port'] .
            ';dbname=' . $config['db']['name'] .
            ';charset=utf8mb4';

    $pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur de connexion à la base de données.';
    exit;
}