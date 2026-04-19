<?php

require_once __DIR__ . "/../api/auth_api.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = isset($_POST['login']) ? $_POST['login'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';

    if (!empty($login) && !empty($email) && !empty($password)) {
        if (register_user($login, $email, $password, $role)) {
            $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        } else {
            $message = "Erreur lors de l'inscription. Le login ou l'email est peut-être déjà utilisé.";
        }
    } else {
        $message = "Erreur lors de l'inscription. Le login ou l'email est peut-être déjà utilisé.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Helpdesk</title>
</head>
<body>
    <h2>Créer un compte</h2>
    <?php if ($message): ?>
        <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <form method="post" action="register.php">
        <div>
            <label>Identifiant (Login) :</label><br>
            <input type="text" name="login" required>
        </div>
        <div>
            <label>Email :</label><br>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Mot de passe :</label><br>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Rôle :</label><br>
            <select name="role">
                <option value="student">Étudiant</option>
                <option value="tutor">Tuteur</option>
            </select>
        </div>
        <br>
        <button type="submit">S'inscrire</button>
    </form>
    <p>Déjà inscrit ? <a href="login.php">Se connecter ici</a></p>
</body>
</html>
