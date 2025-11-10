<?php
// Fichier : checkout.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page de paiement d'une captation via Stripe. 

require __DIR__ . '/../inc/stripe.php';
$title = 'Paiement - OneSeat';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . url('index.php?page=login'));
    exit;
}

if (!isset($_GET['id'])) {
    echo '<p>Erreur : captation non spécifiée.</p>';
    return;
}
$video_id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM videos WHERE id = :id AND published = 1 LIMIT 1");
$stmt->execute(['id' => $video_id]);
$video = $stmt->fetch();

if (!$video) {
    echo '<p>Captation introuvable.</p>';
    return;
}

$stmt = $pdo->prepare("SELECT first_name, last_name, email FROM users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

$stripe_public_key = 'pk_test_51SOFkxGtr0KswExBucBq3KM2h7uTD7ir0phyySwfLu5UQzAj3isgUr1ueAROGLyRDMcXVhaLX1WatUwODo34BZxP000kl9u2j1';

$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'mode' => 'payment',
    'line_items' => [[
        'price_data' => [
            'currency' => 'eur',
            'unit_amount' => $video['price_cents'],
            'product_data' => [
                'name' => $video['title'],
                'description' => $video['description'],
            ],
        ],
        'quantity' => 1,
    ]],
    'success_url' => url('index.php?page=success&session_id={CHECKOUT_SESSION_ID}'),
    'cancel_url' => url('index.php?page=cancel'),
    'metadata' => [
        'user_id' => $_SESSION['user_id'],
        'video_id' => $video['id']
    ],
]);
?>

<section class="checkout">
    <div class="container">
        <h1 style="text-align:center;">Récapitulatif de votre commande</h1>

        <p><strong>Captation :</strong> <?= e($video['title']) ?></p>
        <p><strong>Montant :</strong> <?= number_format($video['price_cents'] / 100, 2, ',', ' ') ?> €</p>

        <h2>Vos informations</h2>
        <p><strong>Nom :</strong> <?= e($user['last_name']) ?></p>
        <p><strong>Prénom :</strong> <?= e($user['first_name']) ?></p>
        <p><strong>Email :</strong> <?= e($user['email']) ?></p>

        <div style="margin-top:20px; padding:12px; background:#1b1624; border:1px solid #30294a; border-radius:8px; font-style:italic;">
            Vous allez être redirigé vers la plateforme sécurisée <strong>Stripe</strong> pour effectuer votre paiement.<br>
            Merci de ne pas actualiser la page pendant la redirection. 
        </div>

        <button id="checkoutButton" class="btn" style="margin-top:25px;">Procéder au paiement</button>

        <script src="https://js.stripe.com/v3/"></script>
        <script>
            const stripe = Stripe('<?= e($stripe_public_key) ?>');
            document.getElementById('checkoutButton').addEventListener('click', () => {
                stripe.redirectToCheckout({ sessionId: '<?= e($checkout_session->id) ?>' });
            });
        </script>
    </div>
</section>