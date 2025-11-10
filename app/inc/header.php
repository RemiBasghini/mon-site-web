<?php
// Fichier : header.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : En-tête du site et structure principale. 

$config = require __DIR__ . '/config.php';
$title = $title ?? $config['app_name'];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
  <div class="page-wrapper">
    
    <header class="site-header">
      <div class="container">

        <a href="<?= e(url('index.php')) ?>" class="logo">
          <span class="logo-o">O</span>ne<span class="logo-light">Seat</span>
        </a>

        <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>

        <?php if (isset($_SESSION['user_id'])): ?>
          <nav class="nav logged-in main-nav">
            <a href="<?= e(url()) ?>">Accueil</a>
            <a href="<?= e(url('index.php?page=catalogue')) ?>">Catalogue</a>
            <a href="<?= e(url('index.php?page=interviews')) ?>">Interviews</a>
            <a href="<?= e(url('index.php?page=exclusifs')) ?>">Contenus exclusifs</a>
            <div class="separator"></div>
            <a href="<?= e(url('index.php?page=account')) ?>">Mon compte</a>
            <a href="<?= e(url('index.php?page=logout')) ?>">Déconnexion</a>
          </nav>
        <?php else: ?>
          <nav class="nav main-nav">
            <a href="<?= e(url()) ?>">Accueil</a>
            <a href="<?= e(url('index.php?page=catalogue')) ?>">Catalogue</a>
            <a href="<?= e(url('index.php?page=login')) ?>">Connexion</a>
            <a class="cta" href="<?= e(url('index.php?page=register')) ?>">Inscription</a>
          </nav>
        <?php endif; ?>
      </div>
    </header>

    <main class="site-main">