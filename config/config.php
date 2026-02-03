<?php
/**
 * Application Configuration
 */

// Base URL configuration
define('BASE_URL', 'http://localhost/parul-clone/');
define('APP_NAME', 'Parul Institute Digital Library');

// Upload directories
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('BOOK_UPLOAD_DIR', UPLOAD_DIR . 'books/');
define('COVER_UPLOAD_DIR', UPLOAD_DIR . 'covers/');
define('PROFILE_UPLOAD_DIR', UPLOAD_DIR . 'profiles/');

// File limits
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_EXTENSIONS', ['pdf']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Error reporting (Enable for development, disable for production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Timezone
date_default_timezone_set('Asia/Kolkata');
