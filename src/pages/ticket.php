<?php
// 1. Démarrage de la session et inclusion des API
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';
require_once __DIR__ . '/../api/comment_api.php';
require_once __DIR__ . '/../api/filter_api.php';
require_once __DIR__ . '/../../lib/Parsedown.php';
require_once __DIR__ . '/../api/profil_api.php';
require_once __DIR__ . '/../api/lang_api.php';
global $pdo,$lang;

require_auth();
$parsedown = new Parsedown();
$parsedown->setSafeMode(true);
$page_en_cours = 'ticket';

$user_id = $_SESSION['user_id'];
$user_login = $_SESSION['user_login'] ?? 'Utilisateur';
$user_initials = strtoupper(substr($user_login, 0, 2));

$f_priority = $_GET['priority'] ?? null;
$f_status = $_GET['status'] ?? null;
$f_category = $_GET['category'] ?? null;

if($_SESSION['user_role'] === 'tutor') {
    $tickets = get_filtered_tickets_tutor($user_id, $f_priority, $f_status, $f_category);
}
else $tickets = get_filtered_tickets($user_id, $f_priority, $f_status, $f_category);

$stmt = $pdo->prepare("SELECT picture, color_banner FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$userData = $stmt->fetch();
$avatarId = (int)($userData['picture'] ?? 0);

$active_ticket_id = isset($_GET['id']) ? (int)$_GET['id'] : (!empty($tickets) ? $tickets[0]['id'] : null);
$active_ticket = null;
$comments = [];
$bannerColor = $userData['color_banner'];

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
    <header class="navbar" style="background-color: <?= htmlspecialchars($bannerColor) ?>;">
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

            <div class="ticket-list-panel" style="border-color: <?= htmlspecialchars($bannerColor) ?>;">
                <div class="panel-header">
                    <h2 class="panel-title"><?= $lang['my_tickets'] ?></h2>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'tutor'): ?>
                        <a href="create.php" style="background-color: <?= htmlspecialchars($bannerColor) ?>;" class="create-ticket-btn" title="Créer un ticket" >
                            <i class="fa-solid fa-plus"></i> <?= $lang['btn_new'] ?>
                        </a>
                    <?php endif; ?>
                </div>

                <form method="GET" action="ticket.php" style="border-color: <?= htmlspecialchars($bannerColor) ?>;" class="filter-bar">
                    <div class="filter-group" >
                        <label class="filter-label"><?= $lang['filter_priority'] ?></label>
                        <select name="priority" class="filter-select" style="border-color: <?= htmlspecialchars($bannerColor) ?>;">
                            <option value=""><?= $lang['all_m'] ?></option>
                            <option value="Basse" <?php echo $f_priority == 'Basse' ? 'selected' : ''; ?>><?= $lang['prio_low'] ?></option>
                            <option value="Moyenne" <?php echo $f_priority == 'Moyenne' ? 'selected' : ''; ?>><?= $lang['prio_medium'] ?></option>
                            <option value="Haute" <?php echo $f_priority == 'Haute' ? 'selected' : ''; ?>><?= $lang['prio_high'] ?></option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label"><?= $lang['filter_status'] ?></label>
                        <select name="status" class="filter-select" style="border-color: <?= htmlspecialchars($bannerColor) ?>;">
                            <option value=""><?= $lang['all_f'] ?></option>
                            <option value="Ouvert" <?php echo $f_status == 'Ouvert' ? 'selected' : ''; ?>><?= $lang['status_open'] ?></option>
                            <option value="En cours" <?php echo $f_status == 'En cours' ? 'selected' : ''; ?>><?= $lang['status_inprogress'] ?></option>
                            <option value="Résolu" <?php echo $f_status == 'Résolu' ? 'selected' : ''; ?>><?= $lang['status_resolved'] ?></option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label"><?= $lang['filter_category'] ?></label>
                        <select name="category" class="filter-select" style="border-color: <?= htmlspecialchars($bannerColor) ?>;">
                            <option value=""><?= $lang['all_m'] ?></option>
                            <option value="CM" <?php echo $f_category == 'CM' ? 'selected' : ''; ?>>CM</option>
                            <option value="TD" <?php echo $f_category == 'TD' ? 'selected' : ''; ?>>TD</option>
                            <option value="TP" <?php echo $f_category == 'TP' ? 'selected' : ''; ?>>TP</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter" title="Filtrer" style="background-color: <?= htmlspecialchars($bannerColor) ?>;">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                        <a href="ticket.php" class="btn-reset" title="Réinitialiser">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    </div>
                </form>

                <div class="ticket-cards-container">
                    <?php if (empty($tickets)): ?>
                        <p class="empty-state"><?= $lang[''] ?>Vous n'avez aucun ticket correspondant.</p>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                            <?php
                            $is_active = ($t['id'] == $active_ticket_id) ? 'active-card' : '';
                            $status = $t['status'] ?? 'En attente';
                            $badge_class = (stripos($status, 'solu') !== false || strtolower($status) == 'fermé') ? 'badge-resolu' : 'badge-attente';
                            $date = isset($t['created_at']) ? date('d/m/Y H:i', strtotime($t['created_at'])) : '';
                            $author = htmlspecialchars($t['author_name'] ?? $user_login);
                            ?>

                            <a href="ticket.php?id=<?= $t['id'] ?><?= $f_priority ? '&priority='.$f_priority : '' ?><?= $f_status ? '&status='.$f_status : '' ?><?= $f_category ? '&category='.$f_category : '' ?>" class="ticket-card <?= $is_active ?>">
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

            <div class="ticket-chat-panel" style="border-color: <?= htmlspecialchars($bannerColor) ?>;">
                <?php if ($active_ticket): ?>
                    <?php
                    $active_status = $active_ticket['status'] ?? 'En attente';
                    $active_badge = (stripos($active_status, 'solu') !== false || strtolower($active_status) == 'fermé') ? 'badge-resolu' : 'badge-attente';

                    // Logique de visibilité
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
                        <?php $is_my_ticket = ($active_ticket['author_id'] == $user_id);
                        $stmt->execute([':id' => $active_ticket['author_id']]);
                        $userData = $stmt->fetch();
                        $avatarMess = (int)($userData['picture'] ?? 0);
                        $bannerColorMess = $userData['color_banner'];?>
                        <div class="chat-message  <?= $is_my_ticket ? 'outgoing' : 'incoming' ?> description-message">
                            <?php if (!$is_my_ticket): ?>
                                <div class="chat-avatar green-avatar" style="background-color: <?= htmlspecialchars($bannerColorMess) ?>;"> <?= getAvatarSvg($avatarMess) ?></div>
                            <?php endif; ?>

                            <div class="chat-bubble">
                                <div class="ticket-description">
                                    <h2 class="ticket-desc-title">
                                        <?= htmlspecialchars($active_ticket['title']) ?>
                                    </h2>
                                    <div class="markdown-content">
                                        <?= $parsedown->text($active_ticket['content']) ?>
                                    </div>
                                </div>
                                <span class="msg-time"><?= date('H:i', strtotime($active_ticket['created_at'])) ?></span>
                            </div>

                            <?php if ($is_my_ticket): ?>
                                <div class="chat-avatar image-avatar" style="background-color: <?= htmlspecialchars($bannerColorMess) ?>;"> <?= getAvatarSvg($avatarId) ?></div>
                            <?php endif; ?>
                        </div>

                        <?php foreach ($comments as $comment): ?>
                            <?php if (strpos($comment['content'], '[FORUM]') !== 0): ?>
                                <?php
                                $is_my_comment = ($comment['author_id'] == $user_id);
                                $c_msg_class = $is_my_comment ? 'outgoing' : 'incoming';
                                $stmt->execute([':id' => $comment['author_id']]);
                                $userData = $stmt->fetch();
                                $avatarMess = (int)($userData['picture'] ?? 0);
                                $bannerColorMess = $userData['color_banner'];
                                ?>
                                <div class="chat-message <?= $c_msg_class ?>">
                                    <?php if (!$is_my_comment): ?>
                                        <div class="chat-avatar green-avatar" style="background-color: <?= htmlspecialchars($bannerColorMess) ?>;"> <?= getAvatarSvg($avatarMess) ?></div>
                                    <?php endif; ?>
                                    <div class="chat-bubble">
                                        <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                                        <span class="msg-time"><?= date('H:i', strtotime($comment['created_at'])) ?></span>
                                    </div>
                                    <?php if ($is_my_comment): ?>
                                        <div class="chat-avatar image-avatar" style="background-color: <?= htmlspecialchars($bannerColorMess) ?>;"><?= getAvatarSvg($avatarMess) ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <?php if (stripos($active_status, 'solu') === false && strtolower($active_status) != 'fermé'): ?>
                        <div class="chat-reply-container" style="border-top: 1px solid #555; padding-top: 15px; margin-top: 20px;">
                            <form action="../api/comment_api.php" method="POST" class="chat-reply-form" style="border-top: none; padding-top: 0; margin-top: 0;">
                                <input type="hidden" name="action" value="add_comment">
                                <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                                <input type="hidden" name="source" value="ticket">

                                <div class="chat-avatar image-avatar" style="background-color: <?= htmlspecialchars($bannerColor) ?>;"> <?= getAvatarSvg($avatarId) ?></div>
                                <input type="text" name="content" placeholder="Réponse privée..." required class="chat-input">
                                <button type="submit" class="chat-submit-btn">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </button>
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
                                <?php
                                $stmt->execute([':id' => $comment['author_id']]);
                                $userData = $stmt->fetch();
                                $avatarMess = (int)($userData['picture'] ?? 0);
                                $bannerColorMess = $userData['color_banner'];
                                ?>
                                <div class="forum-post reply-post">
                                    <div class="chat-avatar forum-avatar"style="background-color: <?= htmlspecialchars($bannerColorMess) ?>;"> <?= getAvatarSvg($avatarMess) ?></div>
                                    <div class="forum-bubble forum-bubble-style">
                                        <div class="post-header"><strong><?= htmlspecialchars($comment['author_name']) ?></strong> a répondu via le forum :</div>
                                        <p><?= nl2br(htmlspecialchars(substr($comment['content'], 7))) ?></p>
                                        <span class="msg-time"><?= date('d/m/Y à H:i', strtotime($comment['created_at'])) ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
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