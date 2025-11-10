<?php
// Fichier : functions.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne 
// Description : Fonctions utilitaires globales. 

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string {
    $base = (require __DIR__ . '/config.php')['base_url'];
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}