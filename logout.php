<?php
// Include configuration
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - My App</title>
    <meta name="description" content="Sign out of your account">
    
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
                        <h1 class="text-3xl font-bold mb-4">Sign Out</h1>
                        <p class="text-gray-600">Are you sure you want to sign out?</p>
                    </div>
                    
                    <div class="card">
                        <div class="card__body">
                            <div class="text-center space-y-6">
                                <div class="text-lg">
                                    You are currently signed in.
                                </div>
                                
                                <div class="flex gap-4 justify-center">
                                    <button id="confirmLogout" class="btn btn--primary">
                                        Yes, Sign Out
                                    </button>
                                    <a href="index.php" class="btn btn--secondary">
                                        Cancel
                                    </a>
                                </div>
                                
                                <!-- Loading state -->
                                <div id="logoutLoading" class="d-none">
                                    <div class="text-center">
                                        <div class="text-lg mb-4">Signing out...</div>
                                        <div class="text-sm text-gray-600">Please wait while we sign you out.</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Success/Error Messages -->
                            <div id="formMessages" class="mt-6"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include './components/footer.php'; ?>
    
    <script>
        // Handle logout when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const confirmLogoutBtn = document.getElementById('confirmLogout');
            const logoutLoading = document.getElementById('logoutLoading');
            const messagesContainer = document.getElementById('formMessages');
            
            if (confirmLogoutBtn) {
                confirmLogoutBtn.addEventListener('click', async function() {
                    // Show loading state
                    confirmLogoutBtn.style.display = 'none';
                    document.querySelector('a[href="index.php"]').style.display = 'none';
                    logoutLoading.classList.remove('d-none');
                    
                    try {
                        // Check if Firebase is available
                        if (typeof firebase !== 'undefined' && firebase.auth) {
                            // Sign out using Firebase
                            await firebase.auth().signOut();
                            
                            // Show success message
                            showFormMessage('Signed out successfully! Redirecting...', 'success', messagesContainer);
                            
                            // Redirect to home page after 2 seconds
                            setTimeout(() => {
                                window.location.href = 'index.php';
                            }, 2000);
                            
                        } else {
                            // Fallback for demo purposes
                            showFormMessage('Signed out successfully! (Demo mode)', 'success', messagesContainer);
                            
                            // Redirect to home page after 2 seconds
                            setTimeout(() => {
                                window.location.href = 'index.php';
                            }, 2000);
                        }
                        
                    } catch (error) {
                        console.error('Logout error:', error);
                        showFormMessage('Error signing out. Please try again.', 'error', messagesContainer);
                        
                        // Reset button state
                        confirmLogoutBtn.style.display = 'inline-block';
                        document.querySelector('a[href="index.php"]').style.display = 'inline-block';
                        logoutLoading.classList.add('d-none');
                    }
                });
            }
        });
        
        // Show form message function
        function showFormMessage(message, type, container) {
            const messageEl = document.createElement('div');
            messageEl.className = `alert alert--${type}`;
            messageEl.textContent = message;
            container.appendChild(messageEl);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (messageEl.parentNode) {
                    messageEl.parentNode.removeChild(messageEl);
                }
            }, 5000);
        }
    </script>
</body>
</html>
