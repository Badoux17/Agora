<?php
require_once __DIR__ . "/../../api/auth_api.php";

$error = "";

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if (login_user($login, $password)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Identifiants invalides ou compte inactif.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Agora</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="view/login.css">
</head>
<body>

<div class="split-container">

    <div class="left-panel">
        <div class="form-wrapper">
            <h2 class="form-title">CONNEXION</h2>

            <?php if ($error): ?>
                <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="post" action="login.php">
                <div class="input-group">
                    <label>Adresse email</label>
                    <input type="text" name="login" required>
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>

                <div class="submit-group">
                    <button type="submit" class="btn-submit">Valider &#9658;</button>
                </div>
            </form>

            <p class="register-link">Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
        </div>
    </div>

    <div class="right-panel">
        <h1 class="brand-logo">Agora</h1>
    </div>

</div>

</body>
</html>