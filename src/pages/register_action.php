<?php
require_once __DIR__ . "/../../api/auth_api.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = $_POST['login'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!empty($login) && !empty($email) && !empty($password)) {
        if (register_user($login, $email, $password, $role)) {
            header("Location: ../views/login.php?register_success=1");
            exit();
        } else {
            header("Location: ../views/register.php?error=1");
            exit();
        }
    } else {
        header("Location: ../views/register.php?error=empty");
        exit();
    }
}