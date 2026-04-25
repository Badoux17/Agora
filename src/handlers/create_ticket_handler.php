<?php
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';

require_auth();

$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$category = $_POST['category'] ?? '';
$priority = $_POST['priority'] ?? '';

$allowed_categories = ['Cours', 'TD', 'TP'];
$allowed_priorities = ['Basse', 'Moyenne', 'Haute'];

if (
    $title === '' ||
    $content === '' ||
    !in_array($category, $allowed_categories, true) ||
    !in_array($priority, $allowed_priorities, true)
) {
    die('Données invalides.');
}

if (create_ticket($title, $content, $category, $priority)) {
    header('Location: ../pages/tickets.php');
    exit();
}

die('Erreur lors de la création de la question.');