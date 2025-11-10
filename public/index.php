<?php
// Fichier : index.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Point d'entrée principal de l'application. 

ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require __DIR__ . '/../app/inc/functions.php';
require __DIR__ . '/../app/inc/db.php';

$page = $_GET['page'] ?? 'home';

// Routage des pages publiques
$publicPages = [
    'home' => __DIR__ . '/../app/pages/home.php',
    'catalogue' => __DIR__ . '/../app/pages/catalogue.php',
    'video' => __DIR__ . '/../app/pages/video.php',
    'login' => __DIR__ . '/../app/pages/login.php',
    'logout' => __DIR__ . '/../app/pages/logout.php',
    'register' => __DIR__ . '/../app/pages/register.php',
    'mentions' => __DIR__ . '/../app/pages/mentions.php',
    'privacy' => __DIR__ . '/../app/pages/privacy.php',
    'checkout' => __DIR__ . '/../app/pages/checkout.php',
    'success' => __DIR__ . '/../app/pages/success.php',
    'cancel' => __DIR__ . '/../app/pages/cancel.php',
    'interviews' => __DIR__ . '/../app/pages/interviews.php',
    'exclusifs' => __DIR__ . '/../app/pages/exclusifs.php',
    'account' => __DIR__ . '/../app/pages/account.php',
    'interview-detail' => __DIR__ . '/../app/pages/interview-detail.php',
    'exclusif-detail' => __DIR__ . '/../app/pages/exclusif-detail.php'
];

// Gestion des pages inexistantes
if (!array_key_exists($page, $publicPages)) {
    http_response_code(404);
    $page = 'home';
}

// Rendu de la page
ob_start();
require $publicPages[$page];
$content = ob_get_clean();

require __DIR__ . '/../app/inc/header.php';
echo $content;
require __DIR__ . '/../app/inc/footer.php';