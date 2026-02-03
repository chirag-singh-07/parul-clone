<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();
$currentUser = getCurrentUser();

if (!isset($_GET['id'])) {
    redirect('index.php', 'No book specified', 'error');
}

$bookId = (int) $_GET['id'];
$pdo = getDBConnection();

// Fetch book details
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$bookId]);
$book = $stmt->fetch();

if (!$book) {
    redirect('index.php', 'Book not found', 'error');
}

// Update view count
$pdo->prepare("UPDATE books SET views_count = views_count + 1 WHERE id = ?")->execute([$bookId]);

// Record history
$userId = $_SESSION['user_id'];
$checkHistory = $pdo->prepare("SELECT id FROM reading_history WHERE user_id = ? AND book_id = ?");
$checkHistory->execute([$userId, $bookId]);

if ($checkHistory->fetch()) {
    $pdo->prepare("UPDATE reading_history SET last_read_at = NOW() WHERE user_id = ? AND book_id = ?")->execute([$userId, $bookId]);
} else {
    $pdo->prepare("INSERT INTO reading_history (user_id, book_id) VALUES (?, ?)")->execute([$userId, $bookId]);
}

$fileUrl = $book['file_type'] === 'pdf' ? BASE_URL . 'uploads/books/' . $book['file_path'] : $book['external_link'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>
        <?php echo h($book['title']); ?> - Preview
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #333;
        }

        .viewer-header {
            background: #1e1e1e;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .viewer-content {
            flex: 1;
            position: relative;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .btn-back {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .btn-back:hover {
            color: #aaa;
        }
    </style>
</head>

<body>
    <div class="viewer-header">
        <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Library</a>
        <div class="text-truncate mx-3 fw-bold" style="max-width: 500px;">
            <?php echo h($book['title']); ?>
        </div>
        <div>
            <?php if ($book['is_downloadable']): ?>
                <a href="<?php echo $fileUrl; ?>" download class="btn btn-primary btn-sm rounded-pill"><i
                        class="fas fa-download me-1"></i> Download</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="viewer-content">
        <?php if ($book['file_type'] === 'pdf'): ?>
            <iframe src="<?php echo $fileUrl; ?>#toolbar=0" title="PDF Preview"></iframe>
        <?php else: ?>
            <div class="d-flex align-items-center justify-content-center h-100 text-white flex-column">
                <i class="fas fa-external-link-alt fa-3x mb-3 text-muted"></i>
                <h3>External Resource</h3>
                <p class="text-white-50">This resource is hosted externally.</p>
                <a href="<?php echo $fileUrl; ?>" target="_blank" class="btn btn-lg btn-outline-light mt-2">Open
                    Resource</a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>