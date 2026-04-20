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