<?php
// Fichier : login.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page de connexion utilisateur. 

$title = 'Connexion - OneSeat';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    if ($email === '' || $password === '') {
        $errors[] = 'Tous les champs sont obligatoires.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];

            header('Location: ' . url('index.php'));
            exit;
        } else {
            $errors[] = 'Identifiants incorrects.';
        }
    }

    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
}
?>

<section class="login">
    <div class="container">
        <h1>Connexion</h1>

        <form method="post" class="form-login">
            <label>E-mail :</label>
            <input type="email" name="email" required>

            <label>Mot de passe :</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn">Se connecter</button>
        </form>

        <p class="link-register">
            Pas encore de compte ?
            <a href="<?= e(url('index.php?page=register')) ?>">Créer un compte</a>
        </p>
    </div>
</section>