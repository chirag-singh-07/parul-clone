<?php
/**
 * Get Users API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';

requireAdmin();

header('Content-Type: application/json');

try {
    $pdo = getDBConnection();

    // Fetch all students
    $sql = "SELECT id, full_name, email, is_active, created_at, last_login 
            FROM users 
            WHERE role = 'student' 
            ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'users' => $users]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch users']);
}
