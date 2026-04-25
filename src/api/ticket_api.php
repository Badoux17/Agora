<?php
// /api/ticket_api.php
// Functions for ticket CRUD operations go here

require_once __DIR__ . '/../config/db.php';

function create_ticket($title, $content, $category, $priority) : bool {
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

function get_tickets() : array {
    global $pdo;
    $role = $_SESSION['user_role'];
    $user_id = $_SESSION['user_id'];

    try {
        if ($role == 'tutor') {
            $sql = "SELECT t.*, u.login as author_name 
                    FROM tickets t 
                    JOIN users u ON t.author_id = u.id 
                    ORDER BY t.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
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

        if ($ticket && $_SESSION['user_role'] === 'student' && $ticket['author_id'] != $_SESSION['user_id']) {
            return null;
        }
        return $ticket;
    } catch (PDOException $e) {
        return null;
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_ticket') {

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $title    = trim($_POST['title'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? 'Cours';
    $priority = $_POST['priority'] ?? 'Moyenne';

    // 1. Vérification des champs vides
    if (empty($title) || empty($content)) {
        $_SESSION['flash_error'] = "Le titre et la description sont obligatoires. Veuillez remplir tous les champs.";
        header("Location: ../pages/create.php?error=1");
        exit();
    }

    // 2. Vérification de la longueur du titre (exemple de sécurité supplémentaire)
    if (strlen($title) > 255) {
        $_SESSION['flash_error'] = "Le titre est trop long (maximum 255 caractères).";
        header("Location: ../pages/create.php?error=1");
        exit();
    }

    // 3. Tentative de création dans la base de données
    if (create_ticket($title, $content, $category, $priority)) {
        header("Location: ../pages/ticket.php?success=1");
        exit();
    } else {
        // Si la fonction create_ticket() renvoie false (ex: problème SQL)
        $_SESSION['flash_error'] = "Impossible de sauvegarder le ticket dans la base de données. Réessayez plus tard.";
        header("Location: ../pages/create.php?error=1");
        exit();
    }
}