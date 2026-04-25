<?php
require_once __DIR__ . '/../api/auth_api.php';
require_auth();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une question</title>

    <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
    <script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .ticket-form {
            width: 100%;
            max-width: 850px;
            background: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .ticket-form h1 {
            margin-top: 0;
            text-align: center;
        }

        .ticket-form input,
        .ticket-form select {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        .submit-button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<form class="ticket-form" action="../handlers/create_ticket_handler.php" method="POST">
    <h1>Créer une question</h1>

    <input type="text" name="title" placeholder="Titre de la question" required>

    <select name="category" required>
        <option value="">Choisir une catégorie</option>
        <option value="Cours">Cours</option>
        <option value="TD">TD</option>
        <option value="TP">TP</option>
    </select>

    <select name="priority" required>
        <option value="">Choisir une priorité</option>
        <option value="Basse">Basse</option>
        <option value="Moyenne">Moyenne</option>
        <option value="Haute">Haute</option>
    </select>

    <textarea name="content" id="markdown-editor"></textarea>

    <button class="submit-button" type="submit">Publier la question</button>
</form>

<script>
    const easyMDE = new EasyMDE({
        element: document.getElementById('markdown-editor'),
        spellChecker: false,
        autosave: {
            enabled: true,
            uniqueId: "question_creation",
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
</script>

</body>
</html>