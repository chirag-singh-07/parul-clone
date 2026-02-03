<?php
/**
 * Get Activity Logs API
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';

requireAdmin();

header('Content-Type: application/json');

try {
    $pdo = getDBConnection();

    $sql = "SELECT l.*, u.full_name, u.email 
            FROM activity_logs l 
            LEFT JOIN users u ON l.user_id = u.id 
            ORDER BY l.created_at DESC LIMIT 100";

    $stmt = $pdo->query($sql);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'logs' => $logs]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch logs']);
}
