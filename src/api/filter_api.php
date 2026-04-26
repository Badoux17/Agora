<?php
require_once __DIR__ . "/../config/db.php";

function get_filtered_tickets($user_id, $priority = null, $status = null, $category = null) {
    global $pdo;

    $sql = "SELECT * FROM tickets WHERE author_id = :user_id";
    $params = [':user_id' => $user_id];

    if ($priority) {
        $sql .= " AND priority = :priority";
        $params[':priority'] = $priority;
    }

    if ($status) {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }

    if ($category) {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function get_filtered_public_tickets($priority = null, $status = null, $category = null) {
    global $pdo;

    $sql = "SELECT t.*, u.login AS author_name 
            FROM tickets t
            LEFT JOIN users u ON t.author_id = u.id 
            WHERE t.visibility = 1";

    $params = [];

    if ($priority) {
        $sql .= " AND t.priority = :priority";
        $params[':priority'] = $priority;
    }

    if ($status) {
        $sql .= " AND t.status = :status";
        $params[':status'] = $status;
    }

    if ($category) {
        $sql .= " AND t.category = :category";
        $params[':category'] = $category;
    }

    $sql .= " ORDER BY t.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}