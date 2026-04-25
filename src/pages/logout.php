<?php
require_once __DIR__ . "/../api/auth_api.php";

logout_user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnexion - Agora</title>
    <link rel="stylesheet" href="Style/login.css">
</head>
<body>

<div class="split-container">

    <div class="left-panel">
        <div class="form-wrapper">
            <h2 class="form-title" style="text-align: center; margin-bottom: 50px;">DÉCONNEXION</h2>

            <p style="text-align: center; color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 50px;">
                Vous avez été déconnecté de votre compte <strong style="color: #3a6919;">Agora</strong> avec succès.
            </p>

            <div class="submit-group" style="display: flex; justify-content: center;">
                <a href="login.php" class="btn-submit" style="text-decoration: none;">Se reconnecter &#9658;</a>
            </div>
        </div>
    </div>

    <div class="right-panel">
        <h1 class="brand-logo">Agora</h1>
    </div>

</div>

</body>
</html>