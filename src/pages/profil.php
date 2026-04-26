<?php
require_once __DIR__ . "/../api/auth_api.php";
require_once __DIR__ . "/../api/profil_api.php";
require_once __DIR__ . "/../api/lang_api.php";
require_once __DIR__ . "/../api/stat_api.php";

require_auth();
global $pdo, $lang,$userLang;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_avatar'])) {
    $userId = $_SESSION['user_id'];
    $newAvatar = (int)$_POST['selected_avatar'];
    $newColor = $_POST['banner_color'];

    try {
        $sql = "UPDATE users SET picture = :picture, color_banner = :color WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
                ':picture' => $newAvatar,
                ':color' => $newColor,
                ':id' => $userId
        ]);

        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    } catch (PDOException $e) {
        error_log("Update failed: " . $e->getMessage());
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_language'])) {
    $newLang = $_POST['selected_language'];
    $userId = $_SESSION['user_id'];

    $allowedLangs = ['fr', 'en', 'es'];

    if (in_array($newLang, $allowedLangs)) {
        try {
            $sql = "UPDATE users SET language = :lang WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                    ':lang' => $newLang,
                    ':id' => $userId
            ]);

            $_SESSION['user_lang'] = $newLang;

            header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
            exit();
        } catch (PDOException $e) {
            error_log("Language update failed: " . $e->getMessage());
        }
    }
}

$page_en_cours = 'profil';
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT picture, color_banner FROM users WHERE id = :id");
$stmt->execute([':id' => $userId]);
$userData = $stmt->fetch();
$newLogin = trim($_POST['display_name'] ?? '');
$avatarId = (int)$userData['picture'];
$bannerColor = $userData['color_banner'];
$ticketCount = get_user_ticket_count($userId);
$avgWaitTime = get_user_avg_response_time($userId);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Agora - Profil</title>
    <link rel="stylesheet" href="Style/profil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@jaames/iro@5"></script>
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

    <div class="app-layout">

        <aside class="sidebar-container">

            <div class="profile-card">
                <div class="profile-banner" style="background-color: <?= getBannerColor($bannerColor) ?? '#407516' ?>;"></div>

                <div class="profile-avatar">
                    <?= getAvatarSvg($avatarId) ?? '<svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="16" fill="#8cc63f"/></svg>' ?>
                </div>

                <h2 class="profile-name"><?= htmlspecialchars($_SESSION['user_login'] ?? 'Ugo HONG') ?></h2>

                <a href="logout.php" class="profile-logout"><?= $lang['logout'] ?></a>
            </div>

            <div class="menu-card">
                <p class="menu-title"><?= $lang['user_settings'] ?></p>
                <ul class="sidebar-menu">
                    <li class="menu-item active" data-target="panel-account">
                        <?= $lang['menu_account'] ?>
                    </li>
                    <li class="menu-item" data-target="panel-shortcuts">
                        <?= $lang['menu_shortcuts'] ?>
                    </li>
                    <li class="menu-item" data-target="panel-language">
                        <?= $lang['menu_language'] ?>
                    </li>
                    <li class="menu-item" data-target="panel-stats">
                        <?= $lang['menu_stats'] ?>
                    </li>
                </ul>
            </div>

        </aside>


        <main id="panel-account" class="settings-main-panel active">

            <form class="settings-form" method="POST" action="">
                <div class="form-group">
                    <label><?= $lang['profile_display_name'] ?></label>
                    <input type="text" id="display_name" value="<?php echo htmlspecialchars($_SESSION['user_login']); ?>">
                </div>

                <div class="form-group">
                    <label><?= $lang['profile_avatar'] ?></label>
                    <div class="avatar-grid">
                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="1" checked style="--couleur-dynamique: <?= htmlspecialchars($bannerColor) ?>;">
                            <div class="avatar-circle" >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#a8c82b" fill-rule="evenodd" d="M0.997,21.997v-6h2v-4h2  l1-1l-1-1v-4h2v-2h18v2h2v4l-1,1l1,1h2v4h2v6h-2v-2h-26v2H0.997z" clip-rule="evenodd"/><path fill="#f9c292" fill-rule="evenodd" d="M24.997,13.997v2h2v8h-2   v2h-4v2h-10v-2h-4v-2h-2v-8h2v-2l1-1h16L24.997,13.997z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M10.997,19.997v-2h-2v-2    h2v-3h4v3h2v-3h4v3h2v2h-2v2h-4v-2h-2v2H10.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M12.996,15.999v1.999  h2.001v-1.999H12.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M16.996,15.999v1.999   h2.001v-1.999H16.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M12.996,23.999v1.999   h6.001v-1.999H12.996z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M6.997,13.997v-2h-2v-2 h2v-2h18v2h2v2h-2v2H6.997z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="2">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#064678" fill-rule="evenodd" d="M24.997,6.997h4v4l-2,2   l-4-4L24.997,6.997z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M14.997,24.997h-2v2h-4   v2h-6v-2h2v-2h2v-4h2v-2h-8v-2h2v-2h2v-2h2v-2h2v-4h-2v-2h-2v-2h16v2h2v2h2v2h2v2h2v6l-3,4h-7L14.997,24.997z" clip-rule="evenodd"/><path fill="#f9c292" fill-rule="evenodd" d="M24.997,22.997v2h-2v2  h-6v-2h-2v-2h-2v-2h2v-2l1-1h3v2h9L24.997,22.997z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M14.997,18.997v-4h2v-4  h4v2h2v6h2l1-1l-1-1v-2h2v2h2v4l-2,1l-2-1h-8v-2H14.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M18.996,14.999v3.999  h2.001v-3.999H18.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M24.996,16.999v1.999   h2.001v-1.999H24.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M24.997,20.999v1.999   h3.999v-1.999H24.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M16.997,22.999v1.999   h3.999v-1.999H16.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M14.996,20.999v1.999   h2.001v-1.999H14.996z" clip-rule="evenodd"/><path fill="#f9c292" fill-rule="evenodd" d="M12.997,8.997v-4h4v2h-2    v2H12.997z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="3">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#6787b2" fill-rule="evenodd" d="M2.997,28v-2h-2v-6h30v6  h-2v2H2.997z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M25.997,22h3v4h-4l-1-1  L25.997,22z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M5.997,22h-3v4h4l1-1 L5.997,22z" clip-rule="evenodd"/><path fill="#589bd4" fill-rule="evenodd" d="M20.997,30h-10v-2h-2v-2   h-2v-2h-2v-4l1-1v-4h2v-3l1-1h14l1,1v3h2v4l1,1v4h-2v2h-2v2h-2V30z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M10.997,22v-2h-2v-2h2   v-2h4v2h2v-2h4v2h2v2h-2v2H10.997z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M7.997,15l1,1h2v-2l-1-1    h-2V15z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M9.997,11v3.001h4.999    V11H9.997z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M23.997,15l-1,1h-2v-2 l1-1h2V15z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M21.997,11v3.001h-4.999   V11H21.997z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M4.997,20v-6h2v-4h2V6h2  V2h2V0h6v2h2v4h2v4h2v4h2v6h-2v-4h-2v-2h-2v-2h-10v2h-2v2h-2v4H4.997z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M12.996,8.001V10h6.001   V8.001H12.996z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M10.996,6v1.999h2.001V6   H10.996z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M18.996,6v1.999h2.001V6 H18.996z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M12.997,20v-2h2v3   L12.997,20z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M18.997,20v-2h-2v3   L18.997,20z" clip-rule="evenodd"/><path fill="#6787b2" fill-rule="evenodd" d="M12.996,20.001V24h6.001  v-3.999H12.996z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M10.996,24.001V26h2.001  v-1.999H10.996z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M12.997,26v2.001h5.999   V26H12.997z" clip-rule="evenodd"/><path fill="#26659f" fill-rule="evenodd" d="M18.996,24.001V26h2.001  v-1.999H18.996z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="4">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#91c14b" fill-rule="evenodd" d="M20.003,30.003v-2h2v-2    h2v-2h2v-2h2v-6h-2v-6h2v-2h2v-4h-2v2h-2v2h-2v-2h-2v-2h-2v-2h-8v2h-2v2h-2v2h-2v-2h-2v-2h-2v4h2v2h2v6h-2v6h2v2h2v2h2v2h2v2H20.003    z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M10.003,14.003h-2v-4   l1-1h4l1,1v2L10.003,14.003z" clip-rule="evenodd"/><path fill="#8c1539" fill-rule="evenodd" d="M8.001,8.004v1.999   h6.001V8.004H8.001z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M12.001,12.004   l-0.999,0.999l0.999,1h2.001v-1.999H12.001z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M10.001,12.004v1.999  h2.001v-1.999H10.001z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M10.001,20.004v1.999   h2.001v-1.999H10.001z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M12.001,22.003v2.001   h8.001v-2.001H12.001z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M20.001,20.004v1.999   h2.001v-1.999H20.001z" clip-rule="evenodd"/><path fill="#bdd94e" fill-rule="evenodd" d="M14.003,26.003v2.001   h3.999v-2.001H14.003z" clip-rule="evenodd"/><path fill="#bdd94e" fill-rule="evenodd" d="M12.003,18.003v-2h2v-2 h4v2h2v2H12.003z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M22.003,14.003h2v-4 l-1-1h-4l-1,1v2L22.003,14.003z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M20.001,12.004    L21,13.003l-0.999,1H18v-1.999H20.001z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M22.001,12.004v1.999H20    v-1.999H22.001z" clip-rule="evenodd"/><path fill="#8c1539" fill-rule="evenodd" d="M18.001,8.004v1.999  h6.001V8.004H18.001z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="5">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#91c14b" fill-rule="evenodd" d="M8.003,14.003h-3v2h-2v4  h2v2h2v2h4v2h2v2h6v-2h2v-2h4v-2h2v-2h2v-4h-2v-2h-3l-1-1h-14L8.003,14.003z" clip-rule="evenodd"/><path fill="#91c14b" fill-rule="evenodd" d="M12.003,11.003l-3-3v-2 h2v-2h10v2h2v2l-3,3H12.003z" clip-rule="evenodd"/><path fill="#e41e2f" fill-rule="evenodd" d="M21.003,16.003h4v-6h-2   l-3,3v2L21.003,16.003z" clip-rule="evenodd"/><path fill="#e41e2f" fill-rule="evenodd" d="M9.003,10.003v-2h4v2h6    v-2h4v2l-3,3h-8L9.003,10.003z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M19.001,10.003v3.999   h4.001v-3.999H19.001z" clip-rule="evenodd"/><path fill="#e41e2f" fill-rule="evenodd" d="M11.003,16.003h-4v-6h2 l3,3v2L11.003,16.003z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M9.001,10.004v3.999    h4.001v-3.999H9.001z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M13.001,20.004v1.999    h10.001v-1.999H13.001z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M11.003,14.003v-2h2l1,1   l-2,2L11.003,14.003z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M19.003,12.003h2v2l-1,1 l-2-2L19.003,12.003z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M13.001,12.004v1.999    h6.001v-1.999H13.001z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M11.001,14.003v2.001   h2.001v-2.001H11.001z" clip-rule="evenodd"/><path fill="#00953f" fill-rule="evenodd" d="M19.003,14.003v2.001   h1.999v-2.001H19.003z" clip-rule="evenodd"/><path fill="#e41e2f" fill-rule="evenodd" d="M25.003,4.003h2v4h2v2  h-4V4.003z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="6">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#f9c292" fill-rule="evenodd" d="M12.997,28.997v-2h-4v-2  h-2v-4h-2v-16h4v-2h14v2h4v16h-2v4h-2v2h-4v2h-2l-1-1l-1,1H12.997z M12.997,14.999v-2.001H8.996v2.001H12.997z M22.997,14.999  v-2.001h-4.001v2.001H22.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M8.996,8.999v1.999  h4.001V8.999H8.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M18.997,8.999v1.999  h3.999V8.999H18.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M12.997,10.997v2.001    h1.999v-2.001H12.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M16.996,10.997v2.001   h2.001v-2.001H16.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M8.996,18.999v1.999    h2.001v-1.999H8.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M14.996,18.999v1.999    h2.001v-1.999H14.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M20.996,18.999v1.999   h2.001v-1.999H20.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M10.996,20.997v2.001   h4.001v-2.001H10.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M16.996,20.997v2.001   h4.001v-2.001H16.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M14.996,24.999v3.999   h2.001v-3.999H14.996z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="7">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#b6b5b5" fill-rule="evenodd" d="M11.001,23.003v3.001 h10.001v-3.001H11.001z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M9.003,24.003v-8l-1-5 l2-2h12l2,2l-1,5v8h-6l-1-1l-1,1H9.003z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M9.003,8.003v-2h2v-2h2    l1-1h4l1,1h2v2h2v2l-4,2h-2l-1-1l-1,1h-2L9.003,8.003z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M13.001,2.004v1.999 h6.001V2.004H13.001z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M9.001,8.004v1.999  h4.001V8.004H9.001z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M19.001,8.004v1.999  h4.001V8.004H19.001z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M15.003,10.003v-2l1-1   l1,1v2H15.003z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M15.001,6.004v1.999   h2.001V6.004H15.001z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M13,12.004v1.999h6.004  v-1.999H13z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M15.001,16.004v3.999 h2.001v-3.999H15.001z" clip-rule="evenodd"/><path fill="#085295" fill-rule="evenodd" d="M15.001,22.004v1.999   h2.001v-1.999H15.001z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M5.003,16.003l2-1v8    l-2-1V16.003z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M5.001,10.004v5.999    h4.001v-5.999H5.001z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M5.003,26.003v-4h2v5    L5.003,26.003z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M5.003,26.003v4.001   h3.999v-4.001H5.003z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M27,16.001l-2-1v8l2-1   V16.001z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M27.001,10.003v5.999H23 v-5.999H27.001z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M27,26.001v-4h-2v5   L27,26.001z" clip-rule="evenodd"/><path fill="#b6b5b5" fill-rule="evenodd" d="M27,26.001v4.001h-3.999  v-4.001H27z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>

                        <label class="avatar-item">
                            <input type="radio" name="selected_avatar" value="8">
                            <div class="avatar-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill-rule="evenodd" clip-rule="evenodd" baseProfile="basic"><path fill="#fcc201" fill-rule="evenodd" d="M27.997,16.997v4h-2v2    h-2v2h-2v2h-2v2h-8v-2h-2v-2h-2v-2h-2v-2h-2v-4h3v-7h18v7H27.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M9.997,20.997h12v4h-4v2  h-4v-2h-4V20.997z" clip-rule="evenodd"/><path fill="#ffec8e" fill-rule="evenodd" d="M13.997,18.997h4l2-1v5 h-2v2h-4v-2h-2v-5L13.997,18.997z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M13.997,11.997v3l-3,1   l-2-2v-2H13.997z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M11.997,18.997h-2v-4h4  v2L11.997,18.997z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M11.996,16.999v1.999   h2.001v-1.999H11.996z" clip-rule="evenodd"/><path fill="#706d67" fill-rule="evenodd" d="M17.997,11.997v3l3,1   l2-2v-2H17.997z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M19.997,18.997h2v-4h-4   v2L19.997,18.997z" clip-rule="evenodd"/><path fill="#064678" fill-rule="evenodd" d="M19.999,16.999v1.999   h-2.001v-1.999H19.999z" clip-rule="evenodd"/><path fill="#e41e2f" fill-rule="evenodd" d="M3.997,12.997v-2h2v-4h2   v-2h4v-2h8v2h4v2h2v4h2v2l-1,1h-4v-2h-14v2h-4L3.997,12.997z" clip-rule="evenodd"/><path fill="#e6e5e5" fill-rule="evenodd" d="M13.996,4.999v4.999   h4.001V4.999H13.996z" clip-rule="evenodd"/><path fill="#8c1539" fill-rule="evenodd" d="M23.996,13.999v4.999    h2.001v-4.999H23.996z" clip-rule="evenodd"/><path fill="#8c1539" fill-rule="evenodd" d="M5.996,13.999v4.999    h2.001v-4.999H5.996z" clip-rule="evenodd"/><path fill="#ed75a9" fill-rule="evenodd" d="M3.997,12.997h4v-2h2v-2 h12v2h2v2h4v2h-6v-2h-12v2h-6V12.997z" clip-rule="evenodd"/></svg>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="custom-color-picker">
                    <label class="picker-label"><?= $lang['profile_banner_color'] ?></label>

                    <div class="picker-panel">
                        <div id="iro-picker"></div>

                        <div class="color-result" id="color-result-box">
                            <span class="hex-value">#3C6F06</span>
                            <input type="hidden" id="hidden_color_input" name="banner_color" value="#3C6F06">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" style="background-color: <?= ($bannerColor) ?>;" class="btn-save"><?= $lang['profile_save_btn'] ?></button>
                </div>

            </form>

            <div class="settings-preview">
                <div class="preview-card-horizontal">
                    <div class="preview-banner-h"></div>
                    <div class="preview-content-h">
                        <div class="preview-avatar-h"></div>
                        <div class="preview-info-h">
                            <h2><?php echo htmlspecialchars($_SESSION['user_login']); ?></h2>
                            <p><?php echo htmlspecialchars($_SESSION['user_role']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

        </main>

        <main id="panel-shortcuts" class="settings-main-panel">
            <div style="width: 100%;">
                <h2 style="color: white; margin-top: 0; margin-bottom: 5px;"><?= $lang['shortcuts_title'] ?></h2>
                <p style="color: #b3b3b3; margin-bottom: 25px;"><?= $lang['shortcuts_desc'] ?></p>

                <div class="table-responsive">
                    <table class="shortcuts-table">
                        <thead>
                        <tr>
                            <th><?= $lang['action'] ?></th>
                            <th>Windows / Linux</th>
                            <th>macOS</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><?= $lang['bold'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>B</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>B</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['italic'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>I</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>I</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['link'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>K</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>K</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['image'] ?>/td>
                            <td><kbd>Ctrl</kbd> + <kbd>Alt</kbd> + <kbd>I</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>Alt</kbd> + <kbd>I</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['blockquote'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>'</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>'</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['code_block'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>Alt</kbd> + <kbd>C</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>Alt</kbd> + <kbd>C</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['bullet_list'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>L</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>L</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['numbered_list'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>Alt</kbd> + <kbd>L</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>Alt</kbd> + <kbd>L</kbd></td>
                        </tr>
                        <tr>
                            <td><?= $lang['toggle_preview'] ?></td>
                            <td><kbd>Ctrl</kbd> + <kbd>P</kbd></td>
                            <td><kbd>Cmd</kbd> + <kbd>P</kbd></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <main id="panel-language" class="settings-main-panel">
            <form method="POST" action="" class="language-form">
                <h2><?= $lang['select_language'] ?></h2>

                <div class="language-options">

                    <label class="lang-row">
                        <input type="radio" name="selected_language" value="fr" <?= $userLang === 'fr' ? 'checked' : '' ?>>
                        <div class="lang-checkbox" style="--couleur-dynamique: <?= htmlspecialchars($bannerColor) ?>;">
                            <svg viewBox="0 0 24 24" class="check-icon" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M8 12l3 3 5-5"></path>
                            </svg>
                        </div>
                        <div class="lang-label-box">
                            <span class="flag">🇫🇷</span>
                            <span><?= $lang['lang_french'] ?></span>
                        </div>
                    </label>

                    <label class="lang-row">
                        <input type="radio" name="selected_language" value="en" <?= $userLang === 'en' ? 'checked' : '' ?>>
                        <div class="lang-checkbox" style="--couleur-dynamique: <?= htmlspecialchars($bannerColor) ?>;">
                            <svg viewBox="0 0 24 24" class="check-icon" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M8 12l3 3 5-5"></path>
                            </svg>
                        </div>
                        <div class="lang-label-box">
                            <span class="flag">🇬🇧</span>
                            <span><?= $lang['lang_english'] ?></span>
                        </div>
                    </label>

                    <label class="lang-row" >
                        <input type="radio" name="selected_language" value="es"  <?= $userLang === 'es' ? 'checked' : '' ?>>
                        <div class="lang-checkbox" style="--couleur-dynamique: <?= htmlspecialchars($bannerColor) ?>;" >
                            <svg viewBox="0 0 24 24" class="check-icon" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M8 12l3 3 5-5"></path>
                            </svg>
                        </div>
                        <div class="lang-label-box">
                            <span class="flag">🇪🇸</span>
                            <span><?= $lang['lang_spanish'] ?></span>
                        </div>
                    </label>

                </div>

                <div class="form-actions" style="margin-top: 40px;">
                    <button type="submit" id="display_name" class="btn-save" style="background-color: <?= htmlspecialchars($bannerColor) ?>;" ><?= $lang['save'] ?></button>
                </div>
            </form>
        </main>

        <main id="panel-stats" class="settings-main-panel">
            <div class="stats-wrapper">
                <h2 class="panel-heading"><?= $lang['my_stats'] ?? 'Mes statistiques' ?></h2>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label"><?= $lang['pending_tickets'] ?? 'Ticket en attente' ?></div>
                        <div class="stat-value"><?= htmlspecialchars($ticketCount) ?></div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-label"><?= $lang['avg_wait_time'] ?? "Temps d'attente moyen" ?></div>
                        <div class="stat-value"><?= htmlspecialchars($avgWaitTime) ?></div>
                    </div>
                </div>
            </div>
        </main>

    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. On récupère les éléments de ton color picker personnalisé
        const colorInput = document.getElementById('hidden_color_input'); // L'input caché cliquable
        const slMap = document.querySelector('.sl-map');                  // Le grand carré à gauche
        const colorResult = document.querySelector('.color-result');      // Le bloc résultat à droite
        const hexText = document.querySelector('.hex-value');             // Le texte du code couleur

        // 2. On écoute chaque modification en temps réel
        colorInput.addEventListener('input', (e) => {
            // On récupère la couleur choisie (au format hexa, ex: "#ff0000")
            const selectedColor = e.target.value;

            // Étape A : Mettre à jour le grand carré de gauche
            slMap.style.backgroundColor = selectedColor;

            // Étape B : Mettre à jour le bloc de droite
            colorResult.style.backgroundColor = selectedColor;

            // Étape C : Mettre à jour le texte (et on le met en majuscules pour faire propre)
            hexText.textContent = selectedColor.toUpperCase();
        });
    });
    document.addEventListener('DOMContentLoaded', () => {

        const inputName = document.querySelector('input[type="text"]');
        const radioAvatars = document.querySelectorAll('input[name="selected_avatar"]');
        const colorInput = document.getElementById('hidden_color_input');

        const slMap = document.querySelector('.sl-map');
        const colorResult = document.querySelector('.color-result');
        const hexText = document.querySelector('.hex-value');

        // ==========================================
        // 2. SÉLECTION DES ÉLÉMENTS DE DROITE (Prévisualisation)
        // ==========================================
        const liveName = document.querySelector('.preview-info-h h2');
        const liveBanner = document.querySelector('.preview-banner-h');
        const liveAvatar = document.querySelector('.preview-avatar-h');

        // ==========================================
        // 3. LA MAGIE DU DIRECT (Les écouteurs d'événements)
        // ==========================================

        // A. Changement du nom en direct
        if(inputName && liveName) {
            inputName.addEventListener('input', (e) => {
                // Si le champ est vide, on met un texte par défaut
                liveName.textContent = e.target.value || 'Nom inconnu';
            });
        }

        // B. Changement de l'avatar en direct
        radioAvatars.forEach(radio => {
            radio.addEventListener('change', (e) => {
                if(e.target.checked) {
                    // On va chercher le SVG qui est stocké juste après le bouton radio
                    const svgContent = e.target.nextElementSibling.innerHTML;
                    // On l'injecte dans le cercle de prévisualisation à droite
                    liveAvatar.innerHTML = svgContent;
                }
            });
        });

        // C. Changement de la couleur en direct
        if(colorInput && liveBanner) {
            colorInput.addEventListener('input', (e) => {
                const selectedColor = e.target.value;

                // Met à jour la bannière de droite
                liveBanner.style.backgroundColor = selectedColor;

                // Met à jour ton color picker personnalisé à gauche
                if(slMap) slMap.style.backgroundColor = selectedColor;
                if(colorResult) colorResult.style.backgroundColor = selectedColor;
                if(hexText) hexText.textContent = selectedColor.toUpperCase();
            });
        }

        // ==========================================
        // 4. INITIALISATION AU CHARGEMENT DE LA PAGE
        // ==========================================
        // Pour que le 1er avatar apparaisse à droite dès qu'on arrive sur la page
        const checkedAvatar = document.querySelector('input[name="selected_avatar"]:checked');
        if(checkedAvatar && liveAvatar) {
            liveAvatar.innerHTML = checkedAvatar.nextElementSibling.innerHTML;
        }
        const menuItems = document.querySelectorAll('.menu-item');
        const panels = document.querySelectorAll('.settings-main-panel');

        menuItems.forEach(item => {
            item.addEventListener('click', () => {

                const targetId = item.getAttribute('data-target');

                menuItems.forEach(m => m.classList.remove('active'));
                item.classList.add('active');

                panels.forEach(p => p.classList.remove('active'));
                document.getElementById(targetId).classList.add('active');

            });
        });
    });
    document.addEventListener('DOMContentLoaded', () => {

        const nameInput = document.getElementById('display_name');
        const previewNames = document.querySelectorAll('.profile-name');

        if (nameInput) {
            nameInput.addEventListener('input', (event) => {

                const newText = event.target.value.trim() !== '' ? event.target.value : '...';

                previewNames.forEach(element => {
                    element.textContent = newText;
                });

            });
        }

    });

    document.addEventListener('DOMContentLoaded', () => {
        const hiddenInput = document.getElementById('hidden_color_input');
        const hexText = document.querySelector('.hex-value');
        const resultBox = document.getElementById('color-result-box');
        const liveBanner = document.querySelector('.preview-banner-h'); // Твоя превью-бреннер справа

        // Инициализация iro.js
        const colorPicker = new iro.ColorPicker("#iro-picker", {
            width: 250,
            color: "<?= $bannerColor ?>", // Берем начальный цвет из PHP
            layout: [
                {
                    component: iro.ui.Box, // Квадрат выбора насыщености
                },
                {
                    component: iro.ui.Slider,
                    options: { sliderType: 'hue' } // Слайдер оттенка
                }
            ]
        });

        // Когда пользователь меняет цвет в палитре
        colorPicker.on('color:change', function(color) {
            const hex = color.hexString.toUpperCase();

            // 1. Обновляем скрытый инпут для PHP
            hiddenInput.value = hex;

            // 2. Обновляем текст и фон в блоке результата
            hexText.textContent = hex;
            resultBox.style.backgroundColor = hex;

            // 3. Обновляем ЖИВОЕ ПРЕВЬЮ (банер справа)
            if (liveBanner) {
                liveBanner.style.backgroundColor = hex;
            }
        });
    });
</script>
</body>
</html>
