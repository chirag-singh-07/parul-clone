<?php
/**
 * General Helper Functions
 */

/**
 * Format date to readable format
 * @param string $date
 * @return string
 */
function formatDate($date)
{
    return date('M d, Y', strtotime($date));
}

/**
 * Generate a random filename
 * @param string $extension
 * @return string
 */
function generateFilename($extension)
{
    return uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

/**
 * Get current user data
 * @return array|false
 */
function getCurrentUser()
{
    if (!isLoggedIn())
        return false;

    $db = getDBConnection();
    $stmt = $db->prepare("SELECT id, full_name, email, role, profile_picture FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * File upload helper
 * @param array $file $_FILES['input_name']
 * @param string $destination Directory path
 * @param array $allowedExtensions Array of allowed extensions WITHOUT dot
 * @return array ['success' => bool, 'message' => string, 'filename' => string]
 */
function uploadFile($file, $destination, $allowedExtensions)
{
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'message' => 'Invalid parameters.'];
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return ['success' => false, 'message' => 'No file sent.'];
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['success' => false, 'message' => 'Exceeded filesize limit.'];
        default:
            return ['success' => false, 'message' => 'Unknown errors.'];
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'Exceeded filesize limit.'];
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (!in_array(strtolower($ext), $allowedExtensions)) {
        return ['success' => false, 'message' => 'Invalid file format.'];
    }

    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    $filename = generateFilename($ext);
    if (!move_uploaded_file($file['tmp_name'], $destination . $filename)) {
        return ['success' => false, 'message' => 'Failed to move uploaded file.'];
    }

    return ['success' => true, 'message' => 'File uploaded successfully.', 'filename' => $filename];
}

/**
 * Redirect with flash message
 * @param string $url
 * @param string $message
 * @param string $type success|error|warning|info
 */
function redirect($url, $message = '', $type = 'success')
{
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit;
}

/**
 * Display flash message if exists
 */
function displayFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'success';
        $message = $_SESSION['flash_message'];

        // Bootstrap alert classes
        $alertClass = match ($type) {
            'error' => 'danger',
            'warning' => 'warning',
            'info' => 'info',
            default => 'success'
        };

        echo "<div class='alert alert-{$alertClass} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";

        unset($_SESSION['flash_type']);
    }
}

/**
 * HTML Special Chars Shortcut
 * @param string $string
 * @return string
 */
function h($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
