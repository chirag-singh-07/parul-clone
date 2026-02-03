<?php
/**
 * Register API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/security.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed', 405);
    }

    // Get JSON input
    $data = json_decode(file_get_contents('php://input'), true);

    // If not JSON, try $_POST
    if (!$data) {
        $data = $_POST;
    }

    $fullName = sanitizeInput($data['fullName'] ?? '');
    $email = sanitizeInput($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirmPassword'] ?? '';

    // Validation
    $errors = [];

    if (empty($fullName))
        $errors[] = "Full name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Valid email is required";
    if (empty($password))
        $errors[] = "Password is required";
    if ($password !== $confirmPassword)
        $errors[] = "Passwords do not match";

    // Password strength check
    $passwordCheck = validatePassword($password);
    if (!$passwordCheck['valid']) {
        $errors[] = $passwordCheck['message'];
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        exit;
    }

    // Check if email already exists
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit;
    }

    // Create new user
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'student')");
    $stmt->execute([$fullName, $email, $passwordHash]);

    echo json_encode(['success' => true, 'message' => 'Registration successful! You can now login.']);

} catch (Exception $e) {
    if ($e->getCode() === 405)
        http_response_code(405);
    error_log("Registration Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
}
