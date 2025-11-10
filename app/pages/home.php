<?php
// Fichier : home.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page d'accueil du site. 

$title = 'Accueil - OneSeat';
?>

<section class="hero">
  <div class="container">
    <h1 class="hero-logo">
      <span class="hero-o">O</span>ne<span class="hero-seat">Seat</span>
    </h1>

    <p class="hero-subtitle">Plateforme numérique de théâtre en ligne.</p>
    <p class="hero-subtext">Captations interviews et contenus exclusifs.</p>

    <a href="<?= e(url('index.php?page=catalogue')) ?>" class="btn">Voir le catalogue</a>
  </div>
</section>

<section class="features">
  <div class="container grid">
    <div class="card">
      <h2>Captations en ligne</h2>
      <p class="hero-description">Accédez à une sélection de pièces filmées en live.</p>
    </div>
    <div class="card">
      <h2>Achat à l'unité</h2>
      <p>Payez seulement ce que vous regardez, simplement et en toute sécurité.</p>
    </div>
    <div class="card">
      <h2>Qualité et sobriété</h2>
      <p>Interface épurée, accessible, pensée pour le confort de lecture.</p>
    </div>
  </div>
</section>