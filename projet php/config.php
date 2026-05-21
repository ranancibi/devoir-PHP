<?php
$conn = new PDO(
    "mysql:host=localhost;dbname=covoiturage;charset=utf8",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

session_start();

function isLogged() {
    return isset($_SESSION['user']);
}

function requireLogin() {
    if (!isLogged()) {
        header("Location: login.php");
        exit;
    }
}

function userName() {
    return isLogged() ? htmlspecialchars($_SESSION['user']['name']) : '';
}
?>
