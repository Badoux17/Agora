<?php
$page_en_cours = 'forum';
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
        <div class="logo">
            AGORA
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
            <i class="fa-solid fa-user"></i>
        </a>
    </header>

    <main class="content-area">
        <h1>Bienvenue sur Agora</h1>
        <p>Le contenu de votre page s'affichera ici.</p>
    </main>
</div>

</body>
</html>
