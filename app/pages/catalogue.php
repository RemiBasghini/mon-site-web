<?php
// Fichier : catalogue.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page catalogue affichant la liste des captations disponibles. 

$title = 'Catalogue - OneSeat';

$stmt = $pdo->query("SELECT * FROM videos WHERE published = 1 ORDER BY created_at DESC");
$videos = $stmt->fetchAll();
?>

<section class="catalogue">
    <div class="container">
        <h1>Catalogue des captations</h1>
        <p>Découvrez notre sélection de pièces disponibles à l'achat ou en libre accès.</p>

        <?php if (count($videos) === 0): ?>
            <p>Aucune captation disponible pour le moment.</p>
        <?php else: ?>

            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Rechercher une captation...">
            </div>

            <div class="video-grid">
                <?php foreach ($videos as $v): ?>
                    <article class="video-card">
                        <div class="thumb">
                            <img src="<?= e(url($v['thumbnail_path'])) ?>" alt="Affiche de <?= e($v['title']) ?>">
                        </div>
                        <div class="info">
                            <h2><?= e($v['title']) ?></h2>
                            <p class="meta">
                                <?= e($v['location']) ?> - <?= date('d/m/Y', strtotime($v['capture_date'])) ?>
                            </p>
                            <p><?= e($v['description']) ?></p>
                            <p class="price">
                                <?php if ($v['is_premium']): ?>
                                    <?= number_format($v['price_cents'] / 100, 2, ',', ' ') ?> €
                                <?php else: ?>
                                    Gratuit
                                <?php endif; ?>
                            </p>
                            <a class="btn" href="<?= e(url('index.php?page=video&slug=' . $v['slug'])) ?>">Détails</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
</section>