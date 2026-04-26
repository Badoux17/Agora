<?php
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';

require_auth();

if ($_SESSION['user_role'] === 'tutor') {
    header("Location: ticket.php");
    exit();
}

$page_en_cours = 'none';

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
    <header class="navbar">
        <div class="logo">AGORA</div>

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
            <i class="fa-solid fa-user"></i>
        </a>
    </header>

    <main class="content-area">
        <div class="ticket-layout">

            <div class="form-container">

                <div class="form-header">
                    <h3><i class="fa-solid fa-pen-to-square"></i> Créer un nouveau ticket</h3>
                </div>

                <form action="../api/ticket_api.php" method="POST" class="create-form">
                    <input type="hidden" name="action" value="create_ticket">

                    <div class="form-group">
                        <label>Titre du ticket</label>
                        <input type="text" name="title" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Catégorie</label>
                            <select name="category">
                                <option value="CM">CM</option>
                                <option value="TD">TD</option>
                                <option value="TP">TP</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Priorité</label>
                            <select name="priority">
                                <option value="Basse">Basse</option>
                                <option value="Moyenne" selected>Moyenne</option>
                                <option value="Haute">Haute</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Visibilité</label>
                            <select name="visibility">
                                <option value="1">Public (Visible par tous)</option>
                                <option value="0">Privé (Seulement tuteurs)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Assigner à un tuteur (Optionnel)</label>
                            <input type="text" id="tutor_search" list="tutors-list" placeholder="Tapez le nom d'un tuteur...">
                            <input type="hidden" name="assign_to" id="tutor_id">

                            <datalist id="tutors-list">
                                <?php foreach ($tutors as $tutor): ?>
                                    <option value="<?= htmlspecialchars($tutor['login']) ?>" data-id="<?= $tutor['id'] ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="content" id="markdown-editor"></textarea>
                    </div>

                    <div class="form-actions">
                        <a href="ticket.php" class="cancel-btn">Annuler</a>
                        <button type="submit" class="submit-btn">Envoyer le ticket</button>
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
        placeholder: "Décrivez votre problème ici...",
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