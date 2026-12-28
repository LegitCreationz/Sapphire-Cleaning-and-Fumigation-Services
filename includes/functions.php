<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function is_logged_in() {
    return isset($_SESSION["customer_id"]);
}

function is_admin() {
    return !empty($_SESSION["is_admin"]);
}

function require_customer() {
    if (!is_logged_in()) {
        header("Location: ../login.php");
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header("Location: login.php");
        exit;
    }
}
