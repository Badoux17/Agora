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

    $sql = "SELECT * FROM tickets WHERE visibility = 1";
    $params = [];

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