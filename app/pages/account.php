<?php
// Fichier : account.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Espace personnel de l'utilisateur connecté. 

if (!isset($_SESSION['user_id'])) {
  header('Location: ' . url('index.php?page=login'));
  exit;
}

$title = 'Mon compte - OneSeat';

$stmt = $pdo->prepare("SELECT first_name, last_name, email, birth_date FROM users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("
  SELECT v.title, v.price_cents, p.created_at
  FROM purchases p
  JOIN videos v ON v.id = p.video_id
  WHERE p.user_id = :id
  ORDER BY p.created_at DESC
");
$stmt->execute(['id' => $_SESSION['user_id']]);
$purchases = $stmt->fetchAll();

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $birth_date = $_POST['birth_date'] ?? null;

    if ($first_name === '' || $last_name === '' || $email === '') {
      $errors[] = 'Tous les champs obligatoires doivent être remplis.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Adresse e-mail invalide.';
    }

    if (empty($errors)) {
      $stmt = $pdo->prepare("
        UPDATE users
        SET first_name = :f, last_name = :l, email = :e, birth_date = :b
        WHERE id = :id
      ");
      $stmt->execute([
        'f' => $first_name,
        'l' => $last_name,
        'e' => $email,
        'b' => $birth_date,
        'id' => $_SESSION['user_id']
      ]);

      $success = true;
      $_SESSION['user_name'] = $first_name . ' ' . $last_name;
    }
}
?>

<section class="account">
  <div class="container">
    <h1>Mon compte</h1>

    <?php if ($success): ?>
      <p class="success">Vos informations ont été mises à jour.</p>
    <?php endif; ?>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="account-content">
      <div class="profile-info">
        <h2>Mes informations personnelles</h2>
        <form method="post" class="form">
          <label>Prénom *</label>
          <input type="text" name="first_name" value="<?= e($user['first_name']) ?>" required>

          <label>Nom *</label>
          <input type="text" name="last_name" value="<?= e($user['last_name']) ?>" required>

          <label>Email *</label>
          <input type="email" name="email" value="<?= e($user['email']) ?>" required>

          <label>Date de naissance</label>
          <input type="date" name="birth_date" value="<?= e($user['birth_date']) ?>">

          <button type="submit" class="btn">Mettre à jour</button>
        </form>
      </div>

      <div class="purchase-history">
        <h2>Mes achats</h2>
        <?php if (count($purchases) === 0): ?>
          <p>Vous n'avez encore acheté aucune captation.</p>
        <?php else: ?>
          <ul>
            <?php foreach ($purchases as $p): ?>
              <li>
                <strong><?= e($p['title']) ?></strong>
                - <?= number_format($p['price_cents'] / 100, 2, ',', ' ') ?> €
                <span class="date">(<?= date('d/m/Y', strtotime($p['created_at'])) ?>)</span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>