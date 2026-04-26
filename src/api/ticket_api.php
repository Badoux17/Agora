<?php
// /api/ticket_api.php
// Functions for ticket CRUD operations go here

require_once __DIR__ . '/../config/db.php';

function create_ticket($title, $content, $category, $priority, $visibility = 1, $assign_to = null) : bool {
    global $pdo;
    $author_id = $_SESSION['user_id'];

    try {
        $sql = "INSERT INTO tickets (author_id, title, content, category, priority, visibility, assign_to) 
                VALUES (:author_id, :title, :content, :category, :priority, :visibility, :assign_to)";

        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':author_id'  => $author_id,
            ':title'      => $title,
            ':content'    => $content,
            ':category'   => $category,
            ':priority'   => $priority,
            ':visibility' => (int)$visibility,
            ':assign_to'  => $assign_to ?: null // Si vide, on met NULL
        ]);
    } catch (PDOException $e) {
        error_log("Erreur SQL create_ticket : " . $e->getMessage());
        return false;
    }
}

function get_tickets() : array {
    global $pdo;
    $role = $_SESSION['user_role'] ?? 'student';
    $user_id = $_SESSION['user_id'];

    try {
        if ($role === 'tutor') {
            $sql = "SELECT t.*, u.login as author_name 
                    FROM tickets t 
                    JOIN users u ON t.author_id = u.id 
                    WHERE (t.assign_to = :userId OR t.assign_to IS NULL)
                    ORDER BY t.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':userId' => $user_id]);
        } else {
            $sql = "SELECT * FROM tickets WHERE author_id = :userId ORDER BY created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':userId' => $user_id]);
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur get_tickets : " . $e->getMessage());
        return [];
    }
}

function get_ticket_by_id($ticket_id) {
    global $pdo;
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['user_role'];

    try {
        $sql = "SELECT t.*, u1.login as author_name, u2.login as assign_name 
                FROM tickets t 
                LEFT JOIN users u1 ON t.author_id = u1.id 
                LEFT JOIN users u2 ON t.assign_to = u2.id 
                WHERE t.id = :ticket_id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':ticket_id' => $ticket_id]);
        $ticket = $stmt->fetch();

        if (!$ticket) return null;

        if ($ticket['visibility'] == 1) {
            return $ticket;
        }

        if ($role === 'student' && $ticket['author_id'] != $user_id) {
            return null;
        }
        if ($role === 'tutor') {
            if ($ticket['assign_to'] !== null && $ticket['assign_to'] != $user_id && $ticket['author_id'] != $user_id) {
                return null;
            }
        }

        return $ticket;
    } catch (PDOException $e) {
        error_log("Erreur get_ticket_by_id : " . $e->getMessage());
        return null;
    }
}

function get_public_tickets() : array {
    global $pdo;
    try {
        $sql = "SELECT t.*, u.login as author_name 
                FROM tickets t 
                JOIN users u ON t.author_id = u.id 
                WHERE t.visibility = 1 
                ORDER BY t.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur get_public_tickets : " . $e->getMessage());
        return [];
    }
}

function update_ticket($id, $status, $assign_to = null) : bool {
    global $pdo;
    if ($_SESSION['user_role'] !== 'tutor') return false;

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

function update_ticket_content($id, $new_title, $new_content) : bool {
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
function get_tutors() : array {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, login FROM users WHERE role = 'tutor' AND is_active = 1 ORDER BY login ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}


// --- FONCTION DE MISE À JOUR DU STATUT  ---
function update_ticket_status($id, $status) : bool {
    global $pdo;
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['user_role'];

    try {
        $stmt = $pdo->prepare("SELECT author_id FROM tickets WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $ticket = $stmt->fetch();

        if (!$ticket) return false;

        if ($role !== 'tutor' && $ticket['author_id'] != $user_id) {
            return false;
        }

        $sql = "UPDATE tickets SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    } catch (PDOException $e) {
        error_log("Update status failed: " . $e->getMessage());
        return false;
    }
}

// --- TRAITEMENT DU FORMULAIRE DE CHANGEMENT DE STATUT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    if (session_status() == PHP_SESSION_NONE) session_start();

    $ticket_id = (int)$_POST['ticket_id'];
    $new_status = $_POST['status'] ?? 'Ouvert';

    if (update_ticket_status($ticket_id, $new_status)) {
        header("Location: ../pages/ticket.php?id=" . $ticket_id . "&success=status_updated");
    } else {
        header("Location: ../pages/ticket.php?id=" . $ticket_id . "&error=status_failed");
    }
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_ticket') {
    if (session_status() == PHP_SESSION_NONE) session_start();

    if ($_SESSION['user_role'] === 'tutor') {
        $_SESSION['flash_error'] = "Action interdite : les tuteurs ne sont pas autorisés à créer des tickets.";
        header("Location: ../pages/ticket.php");
        exit();
    }

    $title      = trim($_POST['title'] ?? '');
    $content    = trim($_POST['content'] ?? '');
    $category   = $_POST['category'] ?? 'CM';
    $priority   = $_POST['priority'] ?? 'Moyenne';
    $visibility = $_POST['visibility'] ?? 1;
    $assign_to  = !empty($_POST['assign_to']) ? (int)$_POST['assign_to'] : null;

    if (empty($title) || empty($content)) {
        $_SESSION['flash_error'] = "Veuillez remplir tous les champs obligatoires.";
        header("Location: ../pages/create.php?error=1");
        exit();
    }

    if (create_ticket($title, $content, $category, $priority, $visibility, $assign_to)) {
        header("Location: ../pages/ticket.php?success=1");
    } else {
        $_SESSION['flash_error'] = "Erreur lors de la création du ticket.";
        header("Location: ../pages/create.php?error=1");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    if (session_status() == PHP_SESSION_NONE) session_start();

    $ticket_id = (int)$_POST['ticket_id'];
    $new_status = $_POST['status'] ?? 'Ouvert';

    if (update_ticket_status($ticket_id, $new_status)) {
        header("Location: ../pages/ticket.php?id=" . $ticket_id . "&success=status_updated");
    } else {
        header("Location: ../pages/ticket.php?id=" . $ticket_id . "&error=status_failed");
    }
    exit();
}