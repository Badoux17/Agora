<?php
require_once __DIR__ . '/../api/auth_api.php';
require_once __DIR__ . '/../api/ticket_api.php';
require_once __DIR__ . '/../../vendor/autoload.php';

require_auth();

$id = (int)($_GET['id'] ?? 0);
$ticket = get_ticket_by_id($id);

if (!$ticket) {
    die('Question introuvable.');
}

$parsedown = new Parsedown();
$parsedown->setSafeMode(true);

$content_html = $parsedown->text($ticket['content']);
?>

<h1><?= htmlspecialchars($ticket['title']) ?></h1>

<div class="ticket-content">
    <?= $content_html ?>
</div>