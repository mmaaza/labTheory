<?php
// Include configuration
require_once './config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - My App</title>
    <meta name="description" content="Learn more about our company and mission">
    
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

<section class="py-16">
    <div class="container">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold mb-6">About Us</h1>
                <p class="text-xl text-gray-600">Building the future of web development with modern tools and practices</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h2 class="text-2xl font-bold mb-4">Our Mission</h2>
                    <p class="text-gray-600 mb-4">
                        We believe in creating powerful, scalable web applications using modern development practices. 
                        Our component-based approach with PHP includes allows developers to build maintainable and 
                        reusable code while leveraging the power of Firebase for backend services.
                    </p>
                    <p class="text-gray-600">
                        By combining the simplicity of PHP includes with modern CSS and JavaScript, we provide 
                        a development experience that's both powerful and accessible.
                    </p>
                </div>
                
                <div class="bg-gray-100 rounded-lg p-8">
                    <div class="grid grid-cols-2 gap-6 text-center">
                        <div>
                            <div class="text-3xl font-bold text-primary mb-2">1000+</div>
                            <div class="text-gray-600">Projects Built</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-primary mb-2">50+</div>
                            <div class="text-gray-600">Happy Clients</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-primary mb-2">5+</div>
                            <div class="text-gray-600">Years Experience</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-primary mb-2">24/7</div>
                            <div class="text-gray-600">Support</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-16">
                <h2 class="text-2xl font-bold mb-8 text-center">Our Technology Stack</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="card text-center">
                        <div class="card__body">
                            <div class="text-2xl font-bold text-primary mb-2">PHP</div>
                            <p class="text-sm text-gray-600">Server-side includes</p>
                        </div>
                    </div>
                    
                    <div class="card text-center">
                        <div class="card__body">
                            <div class="text-2xl font-bold text-primary mb-2">Firebase</div>
                            <p class="text-sm text-gray-600">Backend services</p>
                        </div>
                    </div>
                    
                    <div class="card text-center">
                        <div class="card__body">
                            <div class="text-2xl font-bold text-primary mb-2">CSS3</div>
                            <p class="text-sm text-gray-600">Modern styling</p>
                        </div>
                    </div>
                    
                    <div class="card text-center">
                        <div class="card__body">
                            <div class="text-2xl font-bold text-primary mb-2">JavaScript</div>
                            <p class="text-sm text-gray-600">Interactive features</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <h2 class="text-2xl font-bold mb-6">Ready to Get Started?</h2>
                <p class="text-gray-600 mb-8">Join our community of developers building amazing applications</p>
                <div class="flex gap-4 justify-center">
                    <a href="<?php echo getBaseUrl(); ?>pages/contact.php" class="btn btn--primary">Contact Us</a>
                    <a href="<?php echo getBaseUrl(); ?>index.php" class="btn btn--secondary">View Home</a>
                </div>
            </div>
        </div>
    </div>
</section>
    </main>
    
    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
