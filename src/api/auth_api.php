<!--Login logic, session validation, password hashing go here-->

<?php
// /api/auth_api.php

require_once __DIR__ . "/../config/db.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function register_user($login, $email, $password, $role = "étudiant") {
    global $pdo;

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (login, email, pass_hash, role) VALUES (:login, :email, :hash, :role)";
        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ":login" => $login,
            ":email" => $email,
            ":hash" => $hash,
            ":role" => $role
        ]);
    } catch (PDOException $e) {
        error_log("Registration failed: " . $e->getMessage());
        return false;
    }
}

function login_user($login, $password) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT id, login, pass_hash, role FROM users WHERE login = :login");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['pass_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_role'] = $user['role'];

            session_regenerate_id(true);
            return true;
        }
    } catch (PDOException $e) {
        error_log("Login failed: " . $e->getMessage());
    }
    return false;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_auth() {
    if (!is_logged_in()) {
        header("Location: ../pages/login.php");
        exit();
    }
}

function require_role($role) {
    require_auth();
    if ($_SESSION['user_role'] !== $role) {
        die("You are not authorized to access this page.");
    }
}

function logout_user() {
    $_SESSION = [];
    session_destroy();
    header("Location: ../pages/login.php");
    exit();
}