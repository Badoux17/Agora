<?php
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';
require_once __DIR__ . '/../api/comment_api.php';
require_once __DIR__ . '/../../lib/Parsedown.php';

require_auth();
$parsedown = new Parsedown();
$parsedown->setSafeMode(true);

$page_en_cours = 'ticket';
$user_id = $_SESSION['user_id'];
$user_login = $_SESSION['user_login'] ?? 'Utilisateur';
$user_initials = strtoupper(substr($user_login, 0, 2));

$tickets = get_tickets();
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
    <title>Agora - Tickets</title>
    <link rel="stylesheet" href="Style/ticket.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="main-container">
    <header class="navbar">
        <div class="logo">AGORA</div>
        <nav class="nav-oval">
            <a href="ticket.php" class="active"><i class="fa-solid fa-ticket"></i></a>
            <a href="forum.php"><i class="fa-solid fa-comments"></i></a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i></a>
        </nav>
        <a href="profil.php" class="user-link"><i class="fa-solid fa-user"></i></a>
    </header>

    <main class="content-area">
        <div class="ticket-layout">

            <div class="ticket-list-panel">
                <div class="panel-header">
                    <h2 class="panel-title">Mes tickets</h2>
                    <?php if ($_SESSION['user_role'] !== 'tutor'): ?>
                        <a href="create.php" class="create-ticket-btn"><i class="fa-solid fa-plus"></i> Nouveau</a>
                    <?php endif; ?>
                </div>

                <div class="ticket-cards-container">
                    <?php if (empty($tickets)): ?>
                        <p class="empty-state">Aucun ticket pour le moment.</p>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                            <?php
                            $is_active = ($t['id'] == $active_ticket_id) ? 'active-card' : '';
                            $status = $t['status'] ?? 'En attente';
                            $badge_class = (stripos($status, 'solu') !== false) ? 'badge-resolu' : 'badge-attente';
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
                    $active_badge = (stripos($active_status, 'solu') !== false) ? 'badge-resolu' : 'badge-attente';

                    $vis_icon = 'fa-lock-open';
                    $vis_title = 'Public';
                    if (isset($active_ticket['visibility']) && $active_ticket['visibility'] == 0) {
                        $vis_icon = 'fa-lock';
                        $vis_title = 'Privé';
                    }
                    ?>

                    <div class="chat-header">
                        <h3><strong>Aperçu :</strong> <?= htmlspecialchars($active_ticket['title']) ?></h3>
                        <div class="ticket-meta">
                            <?php if (!empty($active_ticket['assign_name'])): ?>
                                <span class="t-badge badge-tutor" title="Tuteur assigné"><i class="fa-solid fa-user-tie"></i> <?= htmlspecialchars($active_ticket['assign_name']) ?></span>
                            <?php elseif (!empty($active_ticket['assign_to'])): ?>
                                <span class="t-badge badge-tutor" title="Tuteur assigné"><i class="fa-solid fa-user-tie"></i> ID: <?= htmlspecialchars($active_ticket['assign_to']) ?></span>
                            <?php else: ?>
                                <span class="t-badge badge-unassigned" title="Aucun tuteur assigné"><i class="fa-solid fa-user-xmark"></i> Non assigné</span>
                            <?php endif; ?>

                            <span class="t-badge badge-visibility" title="<?= $vis_title ?>"><i class="fa-solid <?= $vis_icon ?>"></i></span>
                            <span class="t-badge <?= $active_badge ?>"><?= htmlspecialchars($active_status) ?></span>
                        </div>
                    </div>

                    <div class="chat-history">
                        <div class="chat-message <?= ($active_ticket['author_id'] == $user_id) ? 'outgoing' : 'incoming' ?> description-message">
                            <?php if ($active_ticket['author_id'] != $user_id): ?>
                                <div class="chat-avatar green-avatar"><?= strtoupper(substr($active_ticket['author_name'] ?? '??', 0, 2)) ?></div>
                            <?php endif; ?>

                            <div class="chat-bubble">
                                <div class="markdown-content"><?= $parsedown->text($active_ticket['content']) ?></div>
                                <span class="msg-time"><?= date('H:i', strtotime($active_ticket['created_at'])) ?></span>
                            </div>

                            <?php if ($active_ticket['author_id'] == $user_id): ?>
                                <div class="chat-avatar image-avatar"><?= $user_initials ?></div>
                            <?php endif; ?>
                        </div>

                        <?php foreach ($comments as $comment): ?>
                            <?php if (strpos($comment['content'], '[FORUM]') !== 0): ?>
                                <?php $is_mine = ($comment['author_id'] == $user_id); ?>
                                <div class="chat-message <?= $is_mine ? 'outgoing' : 'incoming' ?>">
                                    <?php if (!$is_mine): ?>
                                        <div class="chat-avatar green-avatar"><?= strtoupper(substr($comment['author_name'] ?? 'TU', 0, 2)) ?></div>
                                    <?php endif; ?>
                                    <div class="chat-bubble">
                                        <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                                        <span class="msg-time"><?= date('H:i', strtotime($comment['created_at'])) ?></span>
                                    </div>
                                    <?php if ($is_mine): ?>
                                        <div class="chat-avatar image-avatar"><?= $user_initials ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if (stripos($active_status, 'solu') === false): ?>
                            <div class="chat-reply-container">
                                <form action="../api/comment_api.php" method="POST" class="chat-reply-form">
                                    <input type="hidden" name="action" value="add_comment">
                                    <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                                    <input type="hidden" name="source" value="ticket">

                                    <div class="chat-avatar image-avatar"><?= $user_initials ?></div>
                                    <input type="text" name="content" placeholder="Réponse privée..." required class="chat-input">
                                    <button type="submit" class="chat-submit-btn"><i class="fa-solid fa-paper-plane"></i></button>
                                </form>

                                <form action="../api/ticket_api.php" method="POST" class="resolve-form">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                                    <input type="hidden" name="status" value="Résolu">
                                    <button type="submit" class="resolve-btn t-badge badge-resolu">
                                        <i class="fa-solid fa-check"></i> Marquer comme résolu
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <div class="comments-list">
                            <?php foreach ($comments as $comment): ?>
                                <?php if (strpos($comment['content'], '[FORUM]') === 0): ?>
                                    <div class="forum-post reply-post">
                                        <div class="chat-avatar forum-avatar"><?= strtoupper(substr($comment['author_name'] ?? 'TU', 0, 2)) ?></div>
                                        <div class="forum-bubble forum-bubble-style">
                                            <div class="post-header"><strong><?= htmlspecialchars($comment['author_name']) ?></strong> a répondu :</div>
                                            <p><?= nl2br(htmlspecialchars(substr($comment['content'], 7))) ?></p>
                                            <span class="msg-time"><?= date('d/m/Y à H:i', strtotime($comment['created_at'])) ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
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