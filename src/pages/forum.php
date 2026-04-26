<?php
require_once __DIR__ . "/../api/profil_api.php";


global $pdo;
$user_id = $_SESSION['user_id'];
$user_login = $_SESSION['user_login'] ?? 'Utilisateur';
$page_en_cours = 'forum';
$stmt = $pdo->prepare("SELECT picture, color_banner FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$userData = $stmt->fetch();
$avatarId = (int)$userData['picture'];
$bannerColor = $userData['color_banner'];


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="Style/forum.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="main-container">
    <header class="navbar">
        <div class="logo-container">
            <div class="logo-circle">
                <svg viewBox="0 0 24 24" fill="none" stroke="#383838" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transform: rotate(-20deg); width: 28px; height: 28px;">
                    <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                    <circle cx="8" cy="12" r="1.5" fill="#383838" stroke="none"></circle>
                    <circle cx="12" cy="12" r="1.5" fill="#383838" stroke="none"></circle>
                    <circle cx="16" cy="12" r="1.5" fill="#383838" stroke="none"></circle>
                </svg>
            </div>

            <div class="logo-text">
                <h1>AGORA</h1>
                <p class="police_text">Ticket solution</p>
            </div>

        </div>

        <nav class="nav-oval">
            <a href="ticket.php" <?php if($page_en_cours == 'ticket') { echo 'class="active"'; } ?> title="Tickets">
                <i class="fa-solid fa-ticket"></i>
            </a>
            <a href="forum.php" <?php if($page_en_cours == 'forum') { echo 'class="active"'; } ?> title="Forum">
                <i class="fa-solid fa-comments"></i>
            </a>
            <a href="logout.php" <?php if($page_en_cours == 'logout') { echo 'class="active"'; } ?> title="Logout">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </nav>

        <a href="profil.php" class="user-link <?php if($page_en_cours == 'profil') { echo 'active-profile'; } ?>" title="Mon Profil">
            <?= getAvatarSvg($avatarId) ?>
        </a>
    </header>

    <main class="content-area">
        <h1>Bienvenue sur Agora</h1>
        <p>Le contenu de votre page s'affichera ici.</p>
    </main>
</div>

</body>
</html>
