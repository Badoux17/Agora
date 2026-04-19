<!--Functions for ticket CRUD operations go here-->

<?php
// /api/ticket_api.php
require_once __DIR__ . '/../config/db.php';

function create_ticket($title, $content, $category, $priority) {
    global $pdo;

    if (empty($title) || empty($content)) return false;

    try {
        $sql = "INSERT INTO tickets (author_id, title, content, category, priority) 
                VALUES (:author, :title, :content, :category, :priority)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':author' => $_SESSION['user_id'],
            ':title' => $title,
            ':content' => $content,
            ':category' => $category,
            ':priority' => $priority
        ]);
    } catch (PDOException $e) {
        error_log("Ticket creation failed: " . $e->getMessage());
        return false;
    }
}

function get_tickets() {
    global $pdo;
    $role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];

    try {
        if ($role == 'tuteur') {
            $sql = "SELECT t.*, u.login as author_name 
                    FROM tickets t 
                    JOIN users u ON t.author_id = u.id 
                    ORDER BY t.created_at DESC";
            $stmt = $pdo->prepare($sql);
        } else {
            $sql = "SELECT * FROM tickets WHERE author_id = :userId ORDER BY created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':userId' => $user_id]);
        }

        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function get_ticket_by_id($ticket_id) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = :ticket_id");
        $stmt->execute([':ticket_id' => $ticket_id]);
        $ticket = $stmt->fetch();

        if ($ticket && $_SESSION['user_role'] === 'étudiant' && $ticket['author_id'] != $_SESSION['user_id']) {
            return null;
        }
        return $ticket;
    } catch (PDOException $e) {
        return null;
    }
}

function update_ticket($id, $status, $assign_to = null) {
    global $pdo;
    if ($_SESSION['user_role'] !== 'tuteur') return false;

    try {
        $sql = "UPDATE tickets SET status = :status, assign_to = :assign WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':assign' => $assign_to,
            ':id' => $id
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function update_ticket_content($id, $new_title, $new_content) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT author_id, status FROM tickets WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $ticket = $stmt->fetch();

        if (!$ticket) return false;

        if ($ticket['author_id'] != $_SESSION['user_id'] || $ticket['status'] !== 'Ouvert') {
            return false;
        }

        $sql = "UPDATE tickets SET title = :title, content = :content WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':title' => $new_title,
            ':content' => $new_content,
            ':id' => $id,
        ]);
    } catch (PDOException $e) {
        error_log("Content update failed: " . $e->getMessage());
        return false;
    }
}