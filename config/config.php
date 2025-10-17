<?php
/**
 * Application Configuration
 * 
 * This file contains all the configuration settings for the application.
 * Update these values according to your project requirements.
 */

// Application Settings
define('APP_NAME', 'My App');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // development, staging, production
define('APP_DEBUG', true);

// Site Settings
define('SITE_URL', 'http://localhost/labTask');
define('SITE_NAME', 'My Amazing App');
define('SITE_DESCRIPTION', 'A modern PHP application with component-based architecture');
define('SITE_KEYWORDS', 'php, firebase, components, modern web development');

// Paths
define('ROOT_PATH', dirname(dirname(__FILE__)));
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('COMPONENTS_PATH', ROOT_PATH . '/components');
define('LAYOUTS_PATH', ROOT_PATH . '/layouts');
define('PAGES_PATH', ROOT_PATH . '/pages');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Database Settings (if needed for any server-side operations)
define('DB_HOST', 'localhost');
define('DB_NAME', 'myapp_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Firebase Settings (for server-side operations if needed)
define('FIREBASE_PROJECT_ID', 'your-project-id');
define('FIREBASE_PRIVATE_KEY', '');
define('FIREBASE_CLIENT_EMAIL', '');

// Security Settings
define('SECRET_KEY', 'your-secret-key-here');
define('ENCRYPTION_METHOD', 'AES-256-CBC');

// Email Settings
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('FROM_EMAIL', 'noreply@myapp.com');
define('FROM_NAME', 'My App');

// File Upload Settings
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Cache Settings
define('CACHE_ENABLED', true);
define('CACHE_PATH', ROOT_PATH . '/cache');
define('CACHE_LIFETIME', 3600); // 1 hour

// Error Reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('UTC');

// Session Settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));

// Helper Functions
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

function isProduction() {
    return APP_ENV === 'production';
}

function isDevelopment() {
    return APP_ENV === 'development';
}

function asset($path) {
    return SITE_URL . '/assets/' . ltrim($path, '/');
}

function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Autoloader for classes (if you add any PHP classes)
spl_autoload_register(function ($class) {
    $file = ROOT_PATH . '/classes/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
?>
