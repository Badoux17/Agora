<?php
// 1. Démarrage de la session et inclusion des API
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';
require_once __DIR__ . '/../api/comment_api.php';
require_once __DIR__ . '/../../lib/Parsedown.php';
require_once __DIR__ . "/../api/profil_api.php";

// 2. Vérifier que l'utilisateur est connecté
require_auth();

global $pdo;
$parsedown = new Parsedown();
$parsedown->setSafeMode(true);

// On indique qu'on est sur la page ticket pour la barre de navigation
$page_en_cours = 'ticket';

$user_id = $_SESSION['user_id'];
$user_login = $_SESSION['user_login'] ?? 'Utilisateur';

$stmt = $pdo->prepare("SELECT picture, color_banner FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$userData = $stmt->fetch();
$avatarId = (int)$userData['picture'];
$bannerColor = $userData['color_banner'];

// 3. Récupération des tickets
$tickets = get_tickets();

// 4. Déterminer quel ticket afficher (celui de l'URL ou le 1er par défaut)
$active_ticket_id = isset($_GET['id']) ? (int)$_GET['id'] : (!empty($tickets) ? $tickets[0]['id'] : null);
$active_ticket = null;
$comments = [];

if ($active_ticket_id) {
    $active_ticket = get_ticket_by_id($active_ticket_id);
    $comments = get_comments_by_ticket_id($active_ticket_id);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agora - Tickets</title>
    <link rel="stylesheet" href="Style/ticket.css">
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

        <a href="profil.php" class="user-link <?php if($page_en_cours == 'profil') { echo 'active'; } ?>" title="Mon Profil">
            <?= getAvatarSvg($avatarId) ?>
        </a>
    </header>

    <main class="content-area">
        <div class="ticket-layout">

            <div class="ticket-list-panel">
                <div class="panel-header">
                    <h2 class="panel-title">Mes tickets</h2>
                    <a href="create.php" class="create-ticket-btn" title="Créer un ticket">
                        <i class="fa-solid fa-plus"></i> Nouveau
                    </a>
                </div>

                <div class="ticket-cards-container">
                    <?php if (empty($tickets)): ?>
                        <p class="empty-state">Vous n'avez aucun ticket pour le moment.</p>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                            <?php
                            $is_active = ($t['id'] == $active_ticket_id) ? 'active-card' : '';
                            $status = $t['status'] ?? 'En attente';
                            $badge_class = (strtolower($status) == 'résolu' || strtolower($status) == 'fermé') ? 'badge-resolu' : 'badge-attente';
                            $date = isset($t['created_at']) ? date('d/m/Y H:i', strtotime($t['created_at'])) : '';
                            $author = htmlspecialchars($t['author_name'] ?? $user_login);
                            ?>
                            <a href="ticket.php?id=<?= $t['id'] ?>" class="ticket-card <?= $is_active ?>">
                                <span class="t-title"><?= htmlspecialchars($t['title']) ?></span>
                                <span class="t-sep">|</span>
                                <span class="t-date"><?= $date ?></span>
                                <span class="t-sep">|</span>
                                <span class="t-author"><?= $author ?></span>
                                <span class="t-badge <?= $badge_class ?>"><?= htmlspecialchars($status) ?></span>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="ticket-chat-panel">

                <?php if ($active_ticket): ?>
                    <?php
                    $active_status = $active_ticket['status'] ?? 'En attente';
                    $active_badge = (strtolower($active_status) == 'résolu' || strtolower($active_status) == 'fermé') ? 'badge-resolu' : 'badge-attente';
                    ?>
                    <div class="chat-header">
                        <h3><strong>Aperçu :</strong> <?= htmlspecialchars($active_ticket['title']) ?></h3>
                        <span class="t-badge <?= $active_badge ?>"><?= htmlspecialchars($active_status) ?></span>
                    </div>

                    <div class="chat-history">
                        <?php
                        $is_my_ticket = ($active_ticket['author_id'] == $user_id);
                        $msg_class = $is_my_ticket ? 'outgoing' : 'incoming';
                        ?>
                        <div class="chat-message <?= $msg_class ?> description-message">
                            <?php if (!$is_my_ticket): ?><div class="chat-avatar green-avatar">T</div><?php endif; ?>
                            <div class="chat-bubble">
                                <div class="ticket-description">
                                    <h2 style="font-size: 1.2rem; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px;">
                                        <?= htmlspecialchars($active_ticket['title']) ?>
                                    </h2>
                                    <div class="markdown-content">
                                        <?= $parsedown->text($active_ticket['content']) ?>
                                    </div>
                                </div>
                                <span class="msg-time"><?= date('H:i', strtotime($active_ticket['created_at'])) ?></span>
                            </div>
                            <?php if ($is_my_ticket): ?><div class="chat-avatar image-avatar"><i class="fa-solid fa-user"></i></div><?php endif; ?>
                        </div>

                        <?php foreach ($comments as $comment): ?>
                            <?php
                            $is_my_comment = ($comment['author_id'] == $user_id);
                            $c_msg_class = $is_my_comment ? 'outgoing' : 'incoming';
                            $initials = strtoupper(substr($comment['author_name'] ?? 'TU', 0, 2));
                            ?>
                            <div class="chat-message <?= $c_msg_class ?>">
                                <?php if (!$is_my_comment): ?><div class="chat-avatar green-avatar"><?= $initials ?></div><?php endif; ?>
                                <div class="chat-bubble">
                                    <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                                    <span class="msg-time"><?= date('H:i', strtotime($comment['created_at'])) ?></span>
                                </div>
                                <?php if ($is_my_comment): ?><div class="chat-avatar image-avatar"><i class="fa-solid fa-user"></i></div><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (strtolower($active_status) != 'résolu' && strtolower($active_status) != 'fermé'): ?>
                        <form action="api/comment_api.php" method="POST" class="chat-reply-form">
                            <input type="hidden" name="action" value="add_comment">
                            <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                            <input type="text" name="content" placeholder="Écrire une réponse..." required class="chat-input">
                            <button type="submit" class="chat-submit-btn">
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </form>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="chat-header empty-chat-header">
                        <h3>Sélectionnez un ticket pour afficher la discussion.</h3>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>
</div>

</body>
</html>