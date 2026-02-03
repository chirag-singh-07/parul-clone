<?php
/**
 * Security Functions
 * Handles XSS prevention, CSRF protection, and input sanitization
 */

/**
 * Generate CSRF Token
 * @return string The generated token
 */
function generateCSRFToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 * @param string $token Token to verify
 * @return bool True if valid, false otherwise
 */
function verifyCSRFToken($token)
{
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}


/**
 * Sanitize Input
 * @param string $data Input data
 * @return string Sanitized input
 */
function sanitizeInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate Password Strength
 * @param string $password
 * @return array ['valid' => bool, 'message' => string]
 */
function validatePassword($password)
{
    if (strlen($password) < 8) {
        return ['valid' => false, 'message' => 'Password must be at least 8 characters long'];
    }
    // Add more complexity checks if needed
    return ['valid' => true, 'message' => 'Valid password'];
}
