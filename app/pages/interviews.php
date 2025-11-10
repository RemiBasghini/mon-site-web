<?php
// Fichier : interviews.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page listant les interviews exclusives.

$title = 'Interviews – OneSeat';
?>

<section class="catalogue">
  <div class="container">
    <h1>Interviews</h1>
    <p>Découvrez les entretiens exclusifs avec les comédiens, metteurs en scène, etc...</p>

    <div class="search-bar">
      <input type="text" id="searchInterviews" placeholder="Rechercher une interview..." />
    </div>

    <div class="video-grid">

      <article class="video-card">
        <div class="thumb">
          <img src="<?= e(url('assets/img/interview1.jpg')) ?>" alt="Interview 1">
        </div>
        <div class="info">
          <h2>Entretien avec C. Dubois</h2>
          <p>
            Le metteur en scène des <em>Misérables</em> évoque les défis de l’adaptation 
            et sa vision du théâtre contemporain.
          </p>
          <a class="btn" href="<?= e(url('index.php?page=interview-detail&slug=entretien-c-dubois')) ?>">Voir le détail</a>
        </div>
      </article>

      <article class="video-card">
        <div class="thumb">
          <img src="<?= e(url('assets/img/interview2.jpg')) ?>" alt="Interview 2">
        </div>
        <div class="info">
          <h2>Rencontre avec E. Martin</h2>
          <p>
            Retour sur la mise en scène de <em>Cyrano de Bergerac</em> 
            et la construction du personnage de Roxane.
          </p>
          <a class="btn" href="<?= e(url('index.php?page=interview-detail&slug=rencontre-e-martin')) ?>">Voir le détail</a>
        </div>
      </article>

    </div>
  </div>
</section>
