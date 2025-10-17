<?php
// Include configuration
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - My App</title>
    <meta name="description" content="Welcome to our website">
    
    <!-- CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    
    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore-compat.js"></script>
    
    <!-- Custom JS -->
    <script src="./assets/js/firebase-config.js"></script>
    <script src="./assets/js/app.js"></script>
</head>
<body>
    <?php include './components/header.php'; ?>
    
    <main class="main-content">
<section class="hero">
    <div class="container">
        <h1 class="hero__title">Welcome to Our App</h1>
        <p class="hero__subtitle">Build amazing things with our modern PHP component system</p>
        <div class="hero__actions">
            <a href="about.php" class="btn btn--primary">Learn More</a>
            <a href="contact.php" class="btn btn--secondary">Get Started</a>
        </div>
    </div>
</section>
    
    <?php include './components/footer.php'; ?>
</body>
</html>
