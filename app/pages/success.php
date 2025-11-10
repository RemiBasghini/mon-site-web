<?php
// Fichier : success.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page de confirmation après un paiement réussi. 

require __DIR__ . '/../inc/stripe.php';
$title = 'Paiement réussi - OneSeat';

if (!isset($_GET['session_id'])) {
    echo '<p>Session de paiement introuvable.</p>';
    return;
}

$session_id = $_GET['session_id'];

try {
    $checkout_session = \Stripe\Checkout\Session::retrieve($session_id);
} catch (Exception $e) {
    echo '<p>Erreur Stripe : ' . e($e->getMessage()) . '</p>';
    return;
}

$user_id = $checkout_session->metadata->user_id ?? null;
$video_id = $checkout_session->metadata->video_id ?? null;

if (!$user_id || !$video_id) {
    echo '<p>Erreur : informations de commande manquantes.</p>';
    return;
}

$stmt = $pdo->prepare("INSERT IGNORE INTO purchases (user_id, video_id) VALUES (:u, :v)");
$stmt->execute([
    'u' => $user_id,
    'v' => $video_id
]);

$stmt = $pdo->prepare("SELECT slug FROM videos WHERE id = :id");
$stmt->execute(['id' => $video_id]);
$video = $stmt->fetch();

if (!$video) {
    echo '<p>Captation introuvable.</p>';
    return;
}
?>

<section class="payment-success">
    <div class="container">
        <h1>Paiement réussi.</h1>
        <p>Merci pour votre achat ! Votre captation est maintenant disponible.</p>
        <a href="<?= e(url('index.php?page=video&slug=' . $video['slug'])) ?>" class="btn">Voir la captation</a>
    </div>
</section>