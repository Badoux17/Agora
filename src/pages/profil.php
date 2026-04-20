<?php
$page_en_cours = 'profil';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>

<div class="main-container">
    <header class="navbar">
        <div class="logo">
            AGORA
        </div>

        <nav class="nav-oval">
            <a href="home.php"<?php if($page_en_cours == 'home') { echo 'class="active"'; } ?>>Home</a>
            <a href="ticket.php"<?php if($page_en_cours == 'ticket') { echo 'class="active"'; } ?>>Liste</a>
            <a href="forum.php"<?php if($page_en_cours == 'forum') { echo 'class="active"'; } ?>>Forum</a>
        </nav>

        <a href="profil.php"  class="user-link" <?php if($page_en_cours == 'profil') { echo 'class="active-profil"'; }?> title="Mon Profil">
            <span class="user-icon">👤</span>
        </a>
    </header>

    <main class="content-area">
        <h1>Bienvenue sur Agora</h1>
        <p>Le contenu de votre page s'affichera ici.</p>
    </main>
</div>

</body>
</html>