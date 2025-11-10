<?php
// Fichier : cancel.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page affichée lorsque le paiement est annulé.

$title = 'Paiement annulé – OneSeat';
?>

<section class="cancel">
  <div class="container">
    <h1>Paiement annulé</h1>
    <p>Le paiement a été interrompu. Vous pouvez réessayer depuis le catalogue.</p>
    <a class="btn" href="<?= e(url('index.php?page=catalogue')) ?>">Retour au catalogue</a>
  </div>
</section>
