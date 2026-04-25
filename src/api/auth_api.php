<?php
// Login logic, session validation, password hashing go here
// /api/auth_api.php

require_once __DIR__ . "/../config/db.php";

$timeout = 7200;
session_set_cookie_params([
    'lifetime' => $timeout,
    'path' => '/',
    'domain' => '',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function register_user($login, $email, $password, $role = "student") : bool {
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

function login_user($login, $password) : bool {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT id, login, pass_hash, role FROM users WHERE login = :login AND is_active = 1");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['pass_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['last_activity'] = time();
            
            return true;
        }
    } catch (PDOException $e) {
        error_log("Login failed: " . $e->getMessage());
    }
    return false;
}

function deactivate_user($user_id) : bool {
    global $pdo;
    if (!isset($_SESSION['user_id'])) {return false;}

    $current_user_id = $_SESSION['user_id'];
    $current_user_role = $_SESSION['user_role'];

    if ($current_user_id != $user_id && $current_user_role != "tutor") {
        error_log("Unauthorized deactivation attempt $current_user_id");
        return false;
    }

    try {
        $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = :id");
        $status = $stmt->execute([':id' => $user_id]);
        if ($status && $current_user_id == $user_id) logout_user();
        return $status;
    } catch (PDOException $e) {
        error_log("Deactivation failed: " . $e->getMessage());
        return false;
    }

}

function is_logged_in() : bool {
    return isset($_SESSION['user_id']);
}

function require_auth() : void{
    if (!is_logged_in()) {
        header("Location: ../pages/login.php");
        exit();
    }

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 7200)) {
        logout_user();
    }

    $_SESSION['last_activity'] = time();
}

function require_role($role) : void {
    require_auth();
    if ($_SESSION['user_role'] !== $role) {
        die("You are not authorized to access this page.");
    }
}

function logout_user() :void {
    $_SESSION = [];
    session_destroy();
    //header("Location: ../pages/logout.php");
    //exit();
}