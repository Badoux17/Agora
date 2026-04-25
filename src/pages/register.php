<?php
require_once __DIR__ . "/../api/auth_api.php";

$message = "";
$msgType = ""; // Permet de savoir si c'est un succès ou une erreur

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!empty($login) && !empty($email) && !empty($password)) {
        if (register_user($login, $email, $password, $role)) {
            $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            $msgType = "success";
        } else {
            $message = "Erreur. Le login ou l'email est peut-être déjà utilisé.";
            $msgType = "error";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
        $msgType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Agora</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="view/login.css">
</head>
<body>

<div class="split-container">

    <div class="left-panel">
        <div class="form-wrapper">
            <h2 class="form-title">INSCRIPTION</h2>

            <?php if ($message): ?>
                <p class="<?php echo $msgType === 'success' ? 'success-msg' : 'error-msg'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form method="post" action="register.php">
                <div class="input-group">
                    <label>Identifiant (Login)</label>
                    <input type="text" name="login" required>
                </div>

                <div class="input-group">
                    <label>Adresse email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>

                <div class="input-group">
                    <label>Rôle</label>
                    <select name="role" required>
                        <option value="student">Étudiant</option>
                        <option value="tutor">Tuteur</option>
                    </select>
                </div>

                <div class="submit-group">
                    <button type="submit" class="btn-submit">S'inscrire &#9658;</button>
                </div>
            </form>

            <p class="register-link">Déjà inscrit ? <a href="login.php">Se connecter ici</a></p>
        </div>
    </div>

    <div class="right-panel">
        <h1 class="brand-logo">Agora</h1>
    </div>

</div>

</body>
</html>