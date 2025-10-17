<?php
// Include configuration
require_once './config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - My App</title>
    <meta name="description" content="Get in touch with our team">
    
    <!-- CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    
    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore-compat.js"></script>
    
    <!-- Custom JS -->
    <script src="./assets/js/firebase-config.js"></script>
    <script src="./assets/js/app.js"></script>
    <script src="./assets/js/contact.js"></script>
</head>
<body>
    <?php include './components/header.php'; ?>
    
    <main class="main-content">

<section class="py-16">
    <div class="container">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold mb-6">Contact Us</h1>
                <p class="text-xl text-gray-600">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="card">
                    <div class="card__header">
                        <h2 class="card__title">Send us a message</h2>
                        <p class="card__subtitle">Fill out the form below and we'll get back to you</p>
                    </div>
                    
                    <div class="card__body">
                        <form id="contactForm" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="form-group">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" id="firstName" name="firstName" class="form-input" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" id="lastName" name="lastName" class="form-input" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject" class="form-label">Subject</label>
                                <select id="subject" name="subject" class="form-input form-select" required>
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="sales">Sales Question</option>
                                    <option value="partnership">Partnership</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" name="message" class="form-input form-textarea" rows="5" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn--primary w-full">
                                <span class="btn__text">Send Message</span>
                                <span class="btn__loading d-none">Sending...</span>
                            </button>
                        </form>
                        
                        <!-- Success/Error Messages -->
                        <div id="formMessages" class="mt-6"></div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="space-y-8">
                    <div class="card">
                        <div class="card__body">
                            <h3 class="text-lg font-semibold mb-4">Get in Touch</h3>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 text-primary mt-1">
                                        <svg fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Email</div>
                                        <div class="text-gray-600">hello@myapp.com</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 text-primary mt-1">
                                        <svg fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Phone</div>
                                        <div class="text-gray-600">+1 (555) 123-4567</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 text-primary mt-1">
                                        <svg fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Address</div>
                                        <div class="text-gray-600">
                                            123 Main Street<br>
                                            Suite 100<br>
                                            City, State 12345
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card__body">
                            <h3 class="text-lg font-semibold mb-4">Business Hours</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Monday - Friday</span>
                                    <span class="text-gray-600">9:00 AM - 6:00 PM</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Saturday</span>
                                    <span class="text-gray-600">10:00 AM - 4:00 PM</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Sunday</span>
                                    <span class="text-gray-600">Closed</span>
                                </div>
                            </div>
                        </div>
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
