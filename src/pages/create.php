<?php
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';
require_once __DIR__ . '/../api/profil_api.php';
require_once __DIR__ . '/../api/lang_api.php';

require_auth();
global $pdo,$lang;
$user_id = $_SESSION['user_id'];

if ($_SESSION['user_role'] === 'tutor') {
    header("Location: ticket.php");
    exit();
}
$stmt = $pdo->prepare("SELECT picture, color_banner FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$userData = $stmt->fetch();
$avatarId = (int)($userData['picture'] ?? 0);
$page_en_cours = 'create';
$bannerColor = $userData['color_banner'];
$tutors = get_tutors();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agora - Nouveau Ticket</title>
    <link rel="stylesheet" href="Style/create.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
    <script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>
</head>
<body class="dark-page">

<?php if (isset($_GET['error'])): ?>
    <?php
    $error_message = $_SESSION['flash_error'] ?? "Une erreur inattendue est survenue.";
    unset($_SESSION['flash_error']);
    ?>
    <div id="errorPopup" class="popup-overlay">
        <div class="popup-content">
            <i class="fa-solid fa-circle-exclamation"></i>
            <h3>Oups !</h3>
            <p><?= htmlspecialchars($error_message) ?></p>
            <button onclick="closePopup()">Fermer</button>
        </div>
    </div>

    <script>
        function closePopup() {
            document.getElementById('errorPopup').style.display = 'none';
            window.history.replaceState(null, null, window.location.pathname);
        }
    </script>
<?php endif; ?>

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
            <a href="ticket.php" <?php if($page_en_cours == 'ticket') echo 'class="active"'; ?> title="Tickets">
                <i class="fa-solid fa-ticket"></i>
            </a>
            <a href="forum.php" <?php if($page_en_cours == 'forum') echo 'class="active"'; ?> title="Forum">
                <i class="fa-solid fa-comments"></i>
            </a>
            <a href="logout.php" title="Logout">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </nav>

        <a href="profil.php" class="user-link" title="Mon Profil">
            <?= getAvatarSvg($avatarId) ?>
        </a>
    </header>

    <main class="content-area">
        <div class="ticket-layout">

            <div class="form-container">

                <div class="form-header">
                    <h3><i class="fa-solid fa-pen-to-square"></i> <?= $lang['ticket_create_title'] ?></h3>
                </div>

                <form action="../api/ticket_api.php" method="POST" class="create-form">
                    <input type="hidden" name="action" value="create_ticket">

                    <div class="form-group">
                        <label><?= $lang['ticket_title_label'] ?></label>
                        <input type="text" name="title" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= $lang['ticket_category'] ?>$</label>
                            <select name="category">
                                <option value="CM">CM</option>
                                <option value="TD">TD</option>
                                <option value="TP">TP</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><?= $lang['ticket_priority'] ?></label>
                            <select name="priority">
                                <option value="Basse"><?= $lang['prio_low'] ?></option>
                                <option value="Moyenne" selected><?= $lang['prio_medium'] ?></option>
                                <option value="Haute"><?= $lang['prio_high'] ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= $lang['ticket_visibility'] ?>Visibilité</label>
                            <select name="visibility">
                                <option value="1"><?= $lang['ticket_vis_public'] ?></option>
                                <option value="0"><?= $lang['profile_avatar'] ?></option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><?= $lang['ticket_assign_tutor'] ?></label>
                            <input type="text" id="tutor_search" list="tutors-list" placeholder=<?= $lang['ticket_submit'] ?>>
                            <input type="hidden" name="assign_to" id="tutor_id">

                            <datalist id="tutors-list">
                                <?php foreach ($tutors as $tutor): ?>
                                    <option value="<?= htmlspecialchars($tutor['login']) ?>" data-id="<?= $tutor['id'] ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><?= $lang['ticket_description'] ?></label>
                        <textarea name="content" id="markdown-editor"></textarea>
                    </div>

                    <div class="form-actions">
                        <a href="ticket.php" class="cancel-btn"><?= $lang['ticket_cancel'] ?></a>
                        <button type="submit" class="submit-btn" style="background-color:  <?= htmlspecialchars($bannerColor) ?>;"><?= $lang['ticket_submit'] ?></button>
                    </div>
                </form>

            </div>
        </div>
    </main>
</div>

<script>
    const easyMDE = new EasyMDE({
        element: document.getElementById('markdown-editor'),
        spellChecker: false,
        autosave: {
            enabled: true,
            uniqueId: "ticket_creation",
        },
        placeholder: "<?= $lang['ticket_desc_placeholder'] ?>",
        renderingConfig: {
            singleLineBreaks: false,
            codeSyntaxHighlighting: true,
        },
        toolbar: [
            "bold", "italic", "heading", "|",
            "quote", "unordered-list", "ordered-list", "|",
            "code", "link", "|",
            "preview", "side-by-side", "fullscreen", "|",
            "guide"
        ],
    });

    document.querySelector('.create-form').addEventListener('submit', function(e) {
        if (easyMDE.value().trim() === "") {
            e.preventDefault();
            alert("Veuillez remplir le champ « Description » du ticket.");
            easyMDE.codemirror.focus();
        }
    });

    const tutorSearch = document.getElementById('tutor_search');
    const tutorIdInput = document.getElementById('tutor_id');
    const tutorsList = document.getElementById('tutors-list');

    if(tutorSearch && tutorsList) {
        tutorSearch.addEventListener('input', function() {
            const options = tutorsList.options;
            tutorIdInput.value = "";
            for (let i = 0; i < options.length; i++) {
                if (options[i].value === tutorSearch.value) {
                    tutorIdInput.value = options[i].getAttribute('data-id');
                    break;
                }
            }
        });
    }
</script>

</body>
</html>