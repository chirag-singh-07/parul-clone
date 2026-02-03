<?php
// Simulate api/auth/register.php includes
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    echo "Loading config...\n";
    require_once '../../config/config.php';
    echo "Loading database...\n";
    require_once '../../config/database.php';
    echo "Loading functions...\n";
    require_once '../../includes/functions.php';
    echo "Loading security...\n";
    require_once '../../includes/security.php';

    echo "All includes loaded successfully.\n";

    if (function_exists('h')) {
        echo "Function h() exists.\n";
    } else {
        echo "Function h() MISSING.\n";
    }

} catch (Throwable $t) {
    echo "FATAL ERROR: " . $t->getMessage() . "\n";
    echo "File: " . $t->getFile() . " Line: " . $t->getLine() . "\n";
}
