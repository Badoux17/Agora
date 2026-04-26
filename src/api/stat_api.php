<?php
require_once __DIR__ . "/../config/db.php";

function get_user_ticket_count($user_id) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE author_id = :id AND status = 'Ouvert'");
    $stmt->execute([':id' => $user_id]);

    return $stmt->fetchColumn();
}

function get_user_avg_response_time($user_id) {
    global $pdo;

    $sql = "SELECT AVG(TIMESTAMPDIFF(MINUTE, t.created_at, c.first_comment_time)) 
            FROM tickets t
            JOIN (
                SELECT ticket_id, MIN(created_at) as first_comment_time 
                FROM comments 
                WHERE author_id != :id 
                GROUP BY ticket_id
            ) c ON t.id = c.ticket_id
            WHERE t.author_id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $user_id]);

    $avg_minutes = $stmt->fetchColumn();

    if ($avg_minutes === null) {
        return "N/A";
    }

    $hours = floor($avg_minutes / 60);
    $minutes = round($avg_minutes % 60);

    if ($hours > 0) {
        return $hours . "h " . $minutes . "m";
    }
    return $minutes . " min";
}
