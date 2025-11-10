<?php
// Fichier : video.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page de détail et de lecture d'une captation. 

$title = 'Captation - OneSeat';

if (!isset($_GET['slug']) || $_GET['slug'] === '') {
    http_response_code(400);
    echo '<p>Paramètre manquant.</p>';
    return;
}

$slug = $_GET['slug'];

$stmt = $pdo->prepare("SELECT * FROM videos WHERE slug = :slug AND published = 1 LIMIT 1");
$stmt->execute(['slug' => $slug]);
$video = $stmt->fetch();

if (!$video) {
    http_response_code(404);
    echo '<p>Captation introuvable.</p>';
    return;
}

if (empty($video['video_path'])) {
    $video['video_path'] = 'storage/videos/' . $video['slug'] . '.mp4';
}
?>

<section class="video-detail">
    <div class="container">
        <h1><?= e($video['title']) ?></h1>
        <p class="meta">
            <?= e($video['location']) ?> - <?= date('d/m/Y', strtotime($video['capture_date'])) ?>
        </p>

        <div class="detail-layout">
            <div class="poster">
                <img src="<?= e(url($video['thumbnail_path'])) ?>" alt="Affiche de <?= e($video['title']) ?>">
            </div>
            <div class="info">
                <p><?= e($video['description']) ?></p>
                <p><strong>Durée :</strong> <?= e($video['duration_minutes']) ?> min</p>
                <p><strong>Metteur en scène :</strong> <?= e($video['director']) ?></p>
                <p><strong>Distribution :</strong> <?= e($video['cast']) ?></p>
                <p class="price">
                    <?php if ($video['is_premium']): ?>
                        Prix : <?= number_format($video['price_cents'] / 100, 2, ',', ' ') ?> €
                    <?php else: ?>
                        Gratuit
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <div class="player-area">
            <?php
            $has_access = false;

            if (!$video['is_premium']) {
                $has_access = true;
            }

            if (isset($_SESSION['user_id'])) {
                $stmt = $pdo->prepare("SELECT 1 FROM purchases WHERE user_id = :u AND video_id = :v LIMIT 1");
                $stmt->execute([
                    'u' => $_SESSION['user_id'],
                    'v' => $video['id']
                ]);
                if ($stmt->fetch()) {
                    $has_access = true;
                }
            }

            $relativePath = ltrim($video['video_path'], '/');
            $publicRoot = realpath(__DIR__ . '/../../public');
            $file_path = $publicRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            $file_exists = is_file($file_path);

            if ($has_access && $file_exists): ?>
                <video controls width="100%" poster="<?= e(url($video['thumbnail_path'])) ?>">
                    <source src="<?= e(url($video['video_path'])) ?>" type="video/mp4">
                    Votre navigateur ne prend pas en charge la lecture vidéo. 
                </video>

            <?php elseif ($has_access && !$file_exists): ?>
                    <div class="locked">
                        <p>La vidéo n'est pas encore disponible. Veuillez réessayer plus tard.</p>
                    </div>

            <?php else: ?>
                <div class="locked">
                    <p>Cette captation est réservée aux utilisateurs ayant effectué un achat.</p>
                    <a class="btn" href="<?= e(url('index.php?page=checkout&id=' . $video['id'])) ?>">Acheter cette captation</a>
                </div>
            <?php endif; ?>
        </div>

        <p><a href="<?= e(url('index.php?page=catalogue')) ?>" class="back-link">← Retour au catalogue</a></p>
    </div>
</section>