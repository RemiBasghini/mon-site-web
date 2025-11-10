<?php
// Fichier : interview-detail.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page de détail pour la lecture d’une interview.

$title = 'Interview – OneSeat';
$slug = $_GET['slug'] ?? '';

$interviews = [
  'entretien-c-dubois' => [
    'title' => "Entretien avec C. Dubois",
    'video' => 'storage/videos/interview1.mp4',
    'description' => "Le metteur en scène C. Dubois revient sur l’adaptation des <em>Misérables</em> 
                      et partage sa vision du théâtre moderne, entre fidélité au texte et liberté scénique."
  ],
  'rencontre-e-martin' => [
    'title' => "Rencontre avec E. Martin",
    'video' => 'storage/videos/interview2.mp4',
    'description' => "E. Martin, interprète de Roxane dans <em>Cyrano de Bergerac</em>, évoque sa préparation, 
                      les émotions du rôle et l’importance de la relation entre jeu et mise en scène."
  ]
];

$interview = $interviews[$slug] ?? null;
?>

<?php if (!$interview): ?>
  <section class="catalogue">
    <div class="container">
      <h1>Interview introuvable</h1>
      <p>Désolé, cette interview n’existe pas ou a été supprimée.</p>
    </div>
  </section>
<?php else: ?>
  <section class="video-detail">
    <div class="container">
      <h1><?= e($interview['title']) ?></h1>

      <div class="video-player">
        <video controls width="100%">
          <source src="<?= e(url($interview['video'])) ?>" type="video/mp4">
          Votre navigateur ne supporte pas la lecture vidéo.
        </video>
      </div>

      <div class="video-description">
        <p><?= $interview['description'] ?></p>
      </div>

      <div class="back-link">
        <a href="<?= e(url('index.php?page=interviews')) ?>">← Retour aux interviews</a>
      </div>
    </div>
  </section>
<?php endif; ?>
