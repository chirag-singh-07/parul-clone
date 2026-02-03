<?php
/**
 * Activity Logger Helper
 */

function logActivity($userId, $action, $details = null)
{
    try {
        global $pdo;
        if (!isset($pdo))
            $pdo = getDBConnection();

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $details, $ip]);
    } catch (Exception $e) {
        // Silently fail if table doesn't exist or DB error, to avoid breaking main flow
        error_log("Logger Error: " . $e->getMessage());
    }
}
