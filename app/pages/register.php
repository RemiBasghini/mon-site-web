<?php
// Fichier : register.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Page d'inscription utilisateur. 

$title = 'Inscription - OneSeat';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $birth_date = $_POST['birth_date'] ?? null;

    $errors = [];

    if ($first_name === '' || $last_name === '' || $email === '' || $password === '' || $confirm_password === '') {
        $errors[] = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Un compte existe déjà avec cet e-mail.';
        }
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (first_name, last_name, email, password_hash, birth_date, role)
            VALUES (:fn, :ln, :e, :p, :b, 'user')
        ");

        $stmt->execute([
            'fn' => $first_name,
            'ln' => $last_name,
            'e' => $email,
            'p' => $password_hash,
            'b' => $birth_date
        ]);

        echo "<p class='success'>Inscription réussie ! Vous pouvez maintenant vous connecter.</p>";
    } else {
        foreach ($errors as $error) {
            echo "<p class='error'>$error</p>";
        }
    }
}
?>

<section class="register">
    <div class="container">
        <h1>Créer un compte</h1>
        <form method="post" class="form-register">
            <label>Prénom :</label>
            <input type="text" name="first_name" required>

            <label>Nom :</label>
            <input type="text" name="last_name" required>

            <label>E-mail :</label>
            <input type="email" name="email" required>

            <label>Date de naissance :</label>
            <input type="date" name="birth_date" required>

            <label>Mot de passe :</label>
            <input type="password" name="password" required>

            <label>Confirmer le mot de passe :</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" class="btn">Créer mon compte</button>
        </form>
    </div>
</section>