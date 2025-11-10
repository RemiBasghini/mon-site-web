<?php
// Fichier : exclusif-detail.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page de détail pour la lecture d’un contenu exclusif.

$title = 'Contenu exclusif – OneSeat';

// Vérifie la connexion utilisateur
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . url('index.php?page=login'));
    exit;
}

$slug = $_GET['slug'] ?? '';

$exclusifs = [
  'coulisses-antigone' => [
    'title' => "Dans les coulisses d’Antigone",
    'video' => 'storage/videos/exclusif1.mp4',
    'description' => "Découvrez les répétitions et la préparation scénique de la pièce <em>Antigone</em>, 
                      filmées en immersion au Théâtre Agora de Marseille."
  ],
  'lecture-textes-creation' => [
    'title' => "Lecture publique : textes en création",
    'video' => 'storage/videos/exclusif2.mp4',
    'description' => "Une séance intime au Studio OneSeat où les comédiens lisent des extraits d’œuvres inédites 
                      en collaboration avec les auteurs."
  ]
];

$exclusif = $exclusifs[$slug] ?? null;
?>

<?php if (!$exclusif): ?>
  <section class="catalogue">
    <div class="container">
      <h1>Contenu introuvable</h1>
      <p>Désolé, ce contenu exclusif n’existe pas ou a été supprimé.</p>
    </div>
  </section>
<?php else: ?>
  <section class="video-detail">
    <div class="container">
      <h1><?= e($exclusif['title']) ?></h1>

      <div class="video-player">
        <video controls width="100%">
          <source src="<?= e(url($exclusif['video'])) ?>" type="video/mp4">
          Votre navigateur ne supporte pas la lecture vidéo.
        </video>
      </div>

      <div class="video-description">
        <p><?= $exclusif['description'] ?></p>
      </div>

      <div class="back-link">
        <a href="<?= e(url('index.php?page=exclusifs')) ?>">← Retour aux contenus exclusifs</a>
      </div>
    </div>
  </section>
<?php endif; ?>
