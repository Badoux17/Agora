<?php
// /api/comment_api.php
require_once __DIR__ . '/../config/db.php';

function add_comment($ticket_id, $content) : bool {
    global $pdo;

    if (empty($content)) return false;

    try {
        $sql = "INSERT INTO comments (ticket_id, author_id, content) VALUES (:t_id, :a_id, :content)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
                ':t_id'    => $ticket_id,
                ':a_id'    => $_SESSION['user_id'],
                ':content' => $content
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function get_comments_by_ticket_id($ticket_id) : array {
    global $pdo;

    try {
        $sql = "SELECT c.*, u.login as author_name 
                FROM comments c 
                JOIN users u ON c.author_id = u.id 
                WHERE c.ticket_id = :t_id 
                ORDER BY c.created_at ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':t_id' => $ticket_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// --- TRAITEMENT DE L'ENVOI D'UN COMMENTAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_comment') {
    if (session_status() == PHP_SESSION_NONE) session_start();

    $ticket_id = (int)$_POST['ticket_id'];
    $content   = trim($_POST['content'] ?? '');

    $source = $_POST['source'] ?? 'ticket';

    if (!empty($content)) {
        require_once __DIR__ . '/ticket_api.php';
        $ticket = get_ticket_by_id($ticket_id);

        if ($ticket && stripos($ticket['status'], 'solu') !== false) {
            $redirect = ($source === 'forum') ? 'forum.php' : 'ticket.php';
            header("Location: ../pages/" . $redirect . "?id=" . $ticket_id . "&error=ticket_closed");
            exit();
        }

        if ($source === 'forum') {
            $content = '[FORUM]' . $content;
        }

        if (add_comment($ticket_id, $content)) {
            if ($_SESSION['user_role'] === 'tutor' && $ticket['status'] === 'Ouvert') {
                update_ticket_status($ticket_id, 'En cours');
            }
            $redirect = ($source === 'forum') ? 'forum.php' : 'ticket.php';
            header("Location: ../pages/" . $redirect . "?id=" . $ticket_id . "&success=msg");
        } else {
            $redirect = ($source === 'forum') ? 'forum.php' : 'ticket.php';
            header("Location: ../pages/" . $redirect . "?id=" . $ticket_id . "&error=msg_failed");
        }
    } else {
        $redirect = ($source === 'forum') ? 'forum.php' : 'ticket.php';
        header("Location: ../pages/" . $redirect . "?id=" . $ticket_id);
    }
    exit();
}