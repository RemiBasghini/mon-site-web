<?php
// Fichier : config.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Configuration globale de l'application. 

return [

    'app_name' => 'OneSeat - Plateforme numérique de théâtre en ligne',
    'base_url' => 'http://localhost:8888/oneseat/public',

    'db' => [
        'host' => 'localhost',
        'port' => '8889',
        'name' => 'oneseat_db',
        'user' => 'root',
        'pass' => 'root'
    ],

    'upload_dir' => __DIR__ . '/../../public/assets/img/uploads',

    'currency' => 'EUR'
];