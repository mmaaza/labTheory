<?php
// Include configuration
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - My App</title>
    <meta name="description" content="Sign in to your account">
    
    <!-- CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    
    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore-compat.js"></script>
    
    <!-- Custom JS -->
    <script src="./assets/js/firebase-config.js"></script>
    <script src="./assets/js/app.js"></script>
    <script src="./assets/js/auth.js"></script>
</head>
<body>
    <?php include './components/header.php'; ?>
    
    <main class="main-content">
        <section class="py-16">
            <div class="container">
                <div class="max-w-md mx-auto">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold mb-4">Welcome Back</h1>
                        <p class="text-gray-600">Sign in to your account</p>
                    </div>
                    
                    <div class="card">
                        <div class="card__body">
                            <form id="signinForm" class="space-y-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-input" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password" class="form-input" required>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <label class="flex items-center">
                                        <input type="checkbox" id="rememberMe" name="rememberMe" class="mr-2">
                                        <span class="text-sm text-gray-600">Remember me</span>
                                    </label>
                                    <a href="#" class="text-sm text-primary">Forgot password?</a>
                                </div>
                                
                                <button type="submit" class="btn btn--primary w-full">
                                    <span class="btn__text">Sign In</span>
                                    <span class="btn__loading d-none">Signing in...</span>
                                </button>
                            </form>
                            
                            <!-- Success/Error Messages -->
                            <div id="formMessages" class="mt-6"></div>
                            
                            <div class="text-center mt-6">
                                <p class="text-gray-600">
                                    Don't have an account? 
                                    <a href="signup.php" class="text-primary">Sign up here</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include './components/footer.php'; ?>
</body>
</html>
