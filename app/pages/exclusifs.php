<?php
// Fichier : exclusifs.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page listant les contenus exclusifs (coulisses, répétitions, extraits, etc.).

$title = 'Contenus exclusifs – OneSeat';
?>

<section class="catalogue">
  <div class="container">
    <h1>Contenus exclusifs</h1>
    <p>Accédez à des vidéos inédites : répétitions, coulisses et extraits de nos productions théâtrales.</p>

    <div class="search-bar">
      <input type="text" id="searchContent" placeholder="Rechercher un contenu exclusif..." />
    </div>

    <div class="video-grid">

      <article class="video-card">
        <div class="thumb">
          <img src="<?= e(url('assets/img/exclusif1.jpg')) ?>" alt="Exclusif 1">
        </div>
        <div class="info">
          <h2>Dans les coulisses d’Antigone</h2>
          <p>Découvrez les préparatifs et l’ambiance avant la première.</p>
          <a class="btn" href="<?= e(url('index.php?page=exclusif-detail&slug=coulisses-antigone')) ?>">Voir le détail</a>
        </div>
      </article>

      <article class="video-card">
        <div class="thumb">
          <img src="<?= e(url('assets/img/exclusif2.jpg')) ?>" alt="Exclusif 2">
        </div>
        <div class="info">
          <h2>Lecture publique : textes en création</h2>
          <p>Une séance où comédiens et auteurs lisent ensemble.</p>
          <a class="btn" href="<?= e(url('index.php?page=exclusif-detail&slug=lecture-textes-creation')) ?>">Voir le détail</a>
        </div>
      </article>

    </div>
  </div>
</section>
