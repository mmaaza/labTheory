<?php
// Include configuration
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - My App</title>
    <meta name="description" content="Create your account">
    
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
                        <h1 class="text-3xl font-bold mb-4">Create Account</h1>
                        <p class="text-gray-600">Sign up to get started with our app</p>
                    </div>
                    
                    <div class="card">
                        <div class="card__body">
                            <form id="signupForm" class="space-y-6">
                                <div class="form-group">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" id="firstName" name="firstName" class="form-input" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" id="lastName" name="lastName" class="form-input" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-input" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password" class="form-input" required minlength="6">
                                </div>
                                
                                <div class="form-group">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" required>
                                </div>
                                
                                <button type="submit" class="btn btn--primary w-full">
                                    <span class="btn__text">Create Account</span>
                                    <span class="btn__loading d-none">Creating...</span>
                                </button>
                            </form>
                            
                            <!-- Success/Error Messages -->
                            <div id="formMessages" class="mt-6"></div>
                            
                            <div class="text-center mt-6">
                                <p class="text-gray-600">
                                    Already have an account? 
                                    <a href="signin.php" class="text-primary">Sign in here</a>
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
