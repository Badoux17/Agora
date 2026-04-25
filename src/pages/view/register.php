<?php
require_once __DIR__ . "/../../api/auth_api.php";

if (is_logged_in()) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Agora</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="split-container">
    <div class="left-panel">
        <div class="form-wrapper">
            <h2 class="form-title">INSCRIPTION</h2>

            <?php if (isset($_GET['error'])): ?>
                <p class="error-msg">Erreur lors de l'inscription. Vérifiez vos informations.</p>
            <?php endif; ?>

            <form method="post" action="../controller/register_action.php">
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