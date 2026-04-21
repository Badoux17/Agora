<?php
// On indique qu'on est sur la page ticket pour la barre de navigation
$page_en_cours = 'ticket';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agora - Tickets</title>
    <link rel="stylesheet" href="ticket.css"> </head>
<body>

<div class="main-container">
    <header class="navbar">
        <div class="logo">AGORA</div>

        <nav class="nav-oval">
            <a href="home.php"   <?php if($page_en_cours == 'home')   { echo 'class="active"'; } ?>>Home</a>
            <a href="ticket.php" <?php if($page_en_cours == 'ticket') { echo 'class="active"'; } ?>>Ticket</a>
            <a href="forum.php"  <?php if($page_en_cours == 'forum')  { echo 'class="active"'; } ?>>Forum</a>
        </nav>

        <a href="profil.php" class="user-link <?php if($page_en_cours == 'profil') { echo 'active'; } ?>" title="Mon Profil">
            <span class="user-icon">👤</span>
        </a>
    </header>

    <main class="content-area">

        <div class="filter-section">
            <button class="filter-btn">Filtre</button>
        </div>

        <div class="ticket-layout">

            <div class="ticket-list-box">
                <ul class="ticket-list">
                    <li><a href="#">Ticket 1</a></li>
                    <li><a href="#">Ticket 2</a></li>
                    <li><a href="#">Ticket 3</a></li>
                    <li><a href="#">Ticket 4</a></li>
                    <li><a href="#">Ticket 5</a></li>
                </ul>
            </div>

            <div class="ticket-detail-box">
                <span class="ticket-label">ticket</span>

                <div class="ticket-title-row">
                    <div class="ticket-title">Titre</div>
                    <div class="ticket-status" title="État du ticket">état</div>
                </div>

                <div class="ticket-message">
                    Message
                </div>

                <div class="ticket-response">
                    Réponse
                </div>
            </div>

        </div>
    </main>
</div>

</body>
</html>