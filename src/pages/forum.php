<?php
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';
require_once __DIR__ . '/../api/comment_api.php';
require_once __DIR__ . '/../api/filter_api.php';
require_once __DIR__ . '/../../lib/Parsedown.php';
require_once __DIR__ . '/../api/profil_api.php';
require_once __DIR__ . '/../api/lang_api.php';


require_auth();

global $pdo,$lang;
$parsedown = new Parsedown();
$parsedown->setSafeMode(true);

$page_en_cours = 'forum';
$user_id = $_SESSION['user_id'];
$user_login = $_SESSION['user_login'] ?? 'Utilisateur';
$user_initials = strtoupper(substr($user_login, 0, 2));

$f_priority = $_GET['priority'] ?? null;
$f_status = $_GET['status'] ?? null;
$f_category = $_GET['category'] ?? null;

$tickets = get_filtered_public_tickets($f_priority, $f_status, $f_category);

$active_ticket_id = isset($_GET['id']) ? (int)$_GET['id'] : (!empty($tickets) ? $tickets[0]['id'] : null);
$active_ticket = null;
$comments = [];

$stmt = $pdo->prepare("SELECT picture, color_banner FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$userData = $stmt->fetch();
$newLogin = trim($_POST['display_name'] ?? '');
$avatarId = (int)$userData['picture'];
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
    <title>Agora - Forum</title>
    <link rel="stylesheet" href="Style/forum.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="main-container">
    <header class="navbar" style="background-color: <?= ($bannerColor) ?>;">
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
            <a href="ticket.php"><i class="fa-solid fa-ticket"></i></a>
            <a href="forum.php" class="active"><i class="fa-solid fa-comments"></i></a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i></a>
        </nav>
        <a href="profil.php" class="user-link"><?= getAvatarSvg($avatarId) ?></i></a>
    </header>

    <main class="content-area">
        <div class="ticket-layout">

            <div class="ticket-list-panel" style="border-color: <?= htmlspecialchars($bannerColor) ?>;">
                <div class="panel-header">
                    <h2 class="panel-title"><?= $lang['forum_public_title'] ?></h2>
                </div>

                <form method="GET" action="forum.php" class="filter-bar" style="border-color: <?= ($bannerColor) ?>;">
                    <div class="filter-group">
                        <label class="filter-label"><?= $lang['filter_priority'] ?></label>
                        <select name="priority" class="filter-select" style="border-color: <?= ($bannerColor) ?>;">
                            <option value=""><?= $lang['all_f'] ?></option>
                            <option value="Basse" <?php echo $f_priority == 'Basse' ? 'selected' : ''; ?>><?= $lang['prio_low'] ?></option>
                            <option value="Moyenne" <?php echo $f_priority == 'Moyenne' ? 'selected' : ''; ?>><?= $lang['prio_medium'] ?></option>
                            <option value="Haute" <?php echo $f_priority == 'Haute' ? 'selected' : ''; ?>><?= $lang['prio_high'] ?></option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label"><?= $lang['filter_status'] ?></label>
                        <select name="status" class="filter-select" style="border-color: <?= ($bannerColor) ?>;">
                            <option value=""><?= $lang['all_m'] ?></option>
                            <option value="Ouvert" <?php echo $f_status == 'Ouvert' ? 'selected' : ''; ?>><?= $lang['status_open'] ?></option>
                            <option value="En cours" <?php echo $f_status == 'En cours' ? 'selected' : ''; ?>><?= $lang['status_inprogress'] ?></option>
                            <option value="Résolu" <?php echo $f_status == 'Résolu' ? 'selected' : ''; ?>><?= $lang['status_resolved'] ?></option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label"><?= $lang['ticket_category'] ?></label>
                        <select name="category" class="filter-select" style="border-color: <?= ($bannerColor) ?>;">
                            <option value=""><?= $lang['all_f'] ?></option>
                            <option value="CM" <?php echo $f_category == 'CM' ? 'selected' : ''; ?>>CM</option>
                            <option value="TD" <?php echo $f_category == 'TD' ? 'selected' : ''; ?>>TD</option>
                            <option value="TP" <?php echo $f_category == 'TP' ? 'selected' : ''; ?>>TP</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter" title="Filtrer" style="background-color: <?= ($bannerColor) ?>;">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                        <a href="forum.php" class="btn-reset" title="Réinitialiser">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    </div>
                </form>

                <div class="ticket-cards-container">
                    <?php if (empty($tickets)): ?>
                        <p class="empty-state"><?= $lang['profile_avatar'] ?>Aucun ticket public pour le moment.</p>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                            <?php
                            $is_active = ($t['id'] == $active_ticket_id) ? 'active-card' : '';
                            $status = $t['status'] ?? 'En attente';
                            $badge_class = (stripos($status, 'solu') !== false) ? 'badge-resolu' : 'badge-attente';
                            $date = isset($t['created_at']) ? date('d/m/Y H:i', strtotime($t['created_at'])) : '';
                            $author = htmlspecialchars($t['author_name'] ?? $user_login);
                            ?>
                            <a href="forum.php?id=<?= $t['id'] ?>" class="ticket-card <?= $is_active ?>">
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
                    $active_badge = (stripos($active_status, 'solu') !== false) ? 'badge-resolu' : 'badge-attente';
                    ?>

                    <div class="chat-header">
                        <h3><strong><?= $lang['forum_subject'] ?>:</strong> <?= htmlspecialchars($active_ticket['title']) ?></h3>
                        <div class="ticket-meta">
                            <?php if (!empty($active_ticket['assign_name'])): ?>
                                <span class="t-badge badge-tutor" title="Tuteur assigné"><i class="fa-solid fa-user-tie"></i> <?= htmlspecialchars($active_ticket['assign_name']) ?></span>
                            <?php elseif (!empty($active_ticket['assign_to'])): ?>
                                <span class="t-badge badge-tutor" title="Tuteur assigné"><i class="fa-solid fa-user-tie"></i> ID: <?= htmlspecialchars($active_ticket['assign_to']) ?></span>
                            <?php else: ?>
                                <span class="t-badge badge-unassigned" title="Aucun tuteur assigné"><i class="fa-solid fa-user-xmark"></i> Non assigné</span>
                            <?php endif; ?>

                            <span class="t-badge badge-visibility" title="Public"><i class="fa-solid fa-lock-open"></i> Public</span>
                            <span class="t-badge <?= $active_badge ?>"><?= htmlspecialchars($active_status) ?></span>
                        </div>
                    </div>



                        <div class="chat-history">
                            <div class="chat-message <?= ($active_ticket['author_id'] == $user_id) ? 'outgoing' : 'incoming' ?> description-message">
                                <?php if ($active_ticket['author_id'] != $user_id): ?>
                                    <?php
                                    $stmt->execute([':id' => $active_ticket['author_id']]);
                                    $userData = $stmt->fetch();
                                    $avatarMess = (int)($userData['picture'] ?? 0);
                                    $bannerColorMess = $userData['color_banner'];
                                    ?>
                                    <div class="chat-avatar green-avatar" style="background-color: <?= ($bannerColorMess) ?>;"><?= getAvatarSvg($avatarMess) ?></div>
                                <?php endif; ?>

                                <div class="chat-bubble">
                                    <div class="markdown-content"><?= $parsedown->text($active_ticket['content']) ?></div>
                                    <span class="msg-time"><?= date('H:i', strtotime($active_ticket['created_at'])) ?></span>
                                </div>

                                <?php if ($active_ticket['author_id'] == $user_id): ?>
                                    <div class="chat-avatar image-avatar" style="background-color: <?= ($bannerColor) ?>;" ><?= getAvatarSvg($avatarId) ?></div>
                                <?php endif; ?>
                            </div>
                            <?php foreach ($comments as $comment): ?>
                                <?php if (strpos($comment['content'], '[FORUM]') !== 0): ?>
                                    <?php $is_mine = ($comment['author_id'] == $user_id);
                                    $stmt->execute([':id' => $comment['author_id']]);
                                    $userData = $stmt->fetch();
                                    $avatarMess = (int)($userData['picture'] ?? 0);
                                    $bannerColorMess = $userData['color_banner'];?>
                                    <div class="chat-message <?= $is_mine ? 'outgoing' : 'incoming' ?>">
                                        <?php if (!$is_mine): ?>
                                            <div class="chat-avatar green-avatar" style="background-color: <?= ($bannerColorMess) ?>;"><?= getAvatarSvg($avatarMess) ?></div>
                                        <?php endif; ?>
                                        <div class="chat-bubble">
                                            <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                                            <span class="msg-time"><?= date('H:i', strtotime($comment['created_at'])) ?></span>
                                        </div>
                                        <?php if ($is_mine): ?>
                                            <div class="chat-avatar image-avatar" style="background-color: <?= ($bannerColor) ?>;"><?= getAvatarSvg($avatarId) ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <?php if (stripos($active_status, 'solu') === false): ?>
                                <div class="forum-reply-container forum-blue-theme">
                                    <form action="../api/comment_api.php" method="POST" class="chat-reply-form">
                                        <input type="hidden" name="action" value="add_comment">
                                        <input type="hidden" name="ticket_id" value="<?= $active_ticket['id'] ?>">
                                        <input type="hidden" name="source" value="forum">

                                        <div class="chat-avatar image-avatar" style="background-color: <?= ($bannerColor) ?>;"><?= getAvatarSvg($avatarId) ?></div>
                                        <input type="text" name="content" placeholder="Ajouter un commentaire public..." required class="chat-input">
                                        <button type="submit" class="chat-submit-btn forum-blue-btn" title="Publier">
                                            <i class="fa-solid fa-paper-plane"></i>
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
                                            <div class="chat-avatar forum-avatar"style="background-color: <?= ($bannerColorMess) ?>;"><?= getAvatarSvg($avatarMess) ?></div>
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
                        <h3><?= $lang['profile_avatar'] ?>Sélectionnez un sujet pour afficher la discussion.</h3>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
</body>
</html>