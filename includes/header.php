<?php
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "Sapphire Cleaning & Fumigation Services";
$scriptPath = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$basePath = (strpos($scriptPath, "/customer/") !== false || strpos($scriptPath, "/admin/") !== false) ? "../" : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Professional cleaning and fumigation services in Port Harcourt. Residential, commercial, deep cleaning and pest control solutions.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
    <script defer src="<?= $basePath ?>assets/js/main.js"></script>
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= $basePath ?>index.php">
            <img src="<?= $basePath ?>assets/images/sapphire-logo.svg"
                 alt="Sapphire Cleaning and Fumigation Services"
                 height="85">
        </a>
        <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a href="<?= $basePath ?>index.php">Home</a>
            <a href="<?= $basePath ?>services.php">Services</a>
            <a href="<?= $basePath ?>gallery.php">Our Work</a>
            <a href="<?= $basePath ?>about.php">About</a>
            <a href="<?= $basePath ?>contact.php">Contact</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= $basePath ?>customer/dashboard.php">My Account</a>
            <?php else: ?>
                <a href="<?= $basePath ?>login.php">Login</a>
            <?php endif; ?>
            <a class="button button-small" href="<?= $basePath ?>book-service.php">Book a Service</a>
        </nav>
    </div>
</header>
<main>
