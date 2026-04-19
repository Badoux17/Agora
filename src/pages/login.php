<?php
require_once __DIR__ . "/../api/auth_api.php";

$error = "";

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = isset($_POST['login']) ? $_POST['login'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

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
    <title>Connexion - Helpdesk</title>
</head>
<body>
<h2>Connexion au Helpdesk</h2>

<?php if ($error): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" action="login.php">
    <div>
        <label>Identifiant :</label><br>
        <input type="text" name="login" required>
    </div>
    <div>
        <label>Mot de passe :</label><br>
        <input type="password" name="password" required>
    </div>
    <br>
    <button type="submit">Se connecter</button>
</form>
<p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
</body>
</html>