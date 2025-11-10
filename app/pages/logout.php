<?php
// Fichier : logout.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Déconnexion de l’utilisateur et redirection vers l’accueil.

session_start();
session_unset();
session_destroy();

header('Location: ' . 'index.php');
exit;
