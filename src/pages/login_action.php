<?php
require_once __DIR__ . "/../api/auth_api.php";

if (is_logged_in()) {
    header("Location: ticket.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if (login_user($login, $password)) {
        header("Location: ticket.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
}