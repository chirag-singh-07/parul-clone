<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();
$currentUser = getCurrentUser();

$pdo = getDBConnection();

// Fetch Reading History
$historySql = "SELECT h.*, b.title, b.cover_image, b.file_type 
               FROM reading_history h 
               JOIN books b ON h.book_id = b.id 
               WHERE h.user_id = ? 
               ORDER BY h.last_read_at DESC LIMIT 10";
$history = fetchAll($historySql, [$currentUser['id']]);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Profile - Parul Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .profile-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            padding-top: 60px;
            padding-bottom: 80px;
            color: white;
            margin-bottom: -50px;
        }

        .profile-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 5px solid white;
            border-radius: 50%;
            margin-top: -60px;
            background: #fff;
        }

        .history-item {
            transition: background 0.2s;
            border-bottom: 1px solid #f1f5f9;
        }

        .history-item:hover {
            background: #f8fafc;
        }

        .history-item:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #1e3a8a;">
        <div class="container">
            <a class="navbar-brand" href="index.php">Parul Library</a>
            <button onclick="logout()" class="btn btn-outline-light btn-sm">Logout</button>
        </div>
    </nav>

    <div class="profile-header text-center">
        <h2>My Profile</h2>
        <p class="opacity-75">Manage your account and view reading history</p>
    </div>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <img src="<?php echo $currentUser['profile_picture'] ? 'uploads/profiles/' . $currentUser['profile_picture'] : 'https://ui-avatars.com/api/?name=' . urlencode($currentUser['full_name']) . '&size=200'; ?>"
                        class="profile-img shadow-sm mb-3">
                </div>
                <div class="card profile-card h-100">
                    <div class="card-body text-center pt-5">
                        <h4 class="fw-bold">
                            <?php echo h($currentUser['full_name']); ?>
                        </h4>
                        <p class="text-muted mb-4">
                            <?php echo h($currentUser['email']); ?>
                        </p>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary">Edit Profile</button>
                            <button class="btn btn-outline-danger">Change Password</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8 mb-4">
                <div class="card profile-card">
                    <div class="card-header bg-white border-0 py-3">
                        <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" id="history-tab" data-bs-toggle="tab"
                                    data-bs-target="#history" type="button">Reading History</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="favorites-tab" data-bs-toggle="tab"
                                    data-bs-target="#favorites" type="button">My Favorites</button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-0">
                        <div class="tab-content">
                            <!-- History Tab -->
                            <div class="tab-pane fade show active" id="history">
                                <?php if (empty($history)): ?>
                                    <div class="text-center py-5 text-muted">
                                        <i class="fas fa-history fa-3x mb-3 opacity-25"></i>
                                        <p>No reading history yet.</p>
                                        <a href="index.php" class="btn btn-sm btn-primary">Start Reading</a>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($history as $item): ?>
                                        <div class="history-item p-3 d-flex align-items-center">
                                            <img src="<?php echo !empty($item['cover_image']) ? h($item['cover_image']) : 'https://via.placeholder.com/50'; ?>"
                                                class="rounded me-3" width="50" height="70" style="object-fit: cover;"
                                                onerror="this.src='https://via.placeholder.com/50'">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 fw-bold"><?php echo h($item['title']); ?></h6>
                                                <small class="text-muted">Last read:
                                                    <?php echo formatDate($item['last_read_at']); ?></small>
                                            </div>
                                            <?php if ($item['file_type'] === 'pdf'): ?>
                                                <a href="book-preview.php?id=<?php echo $item['book_id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">Continue</a>
                                            <?php else: ?>
                                                <a href="book-preview.php?id=<?php echo $item['book_id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">Open</a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <!-- Favorites Tab -->
                            <div class="tab-pane fade" id="favorites">
                                <?php
                                $favSql = "SELECT b.*, c.name as category_name 
                                           FROM favorites f 
                                           JOIN books b ON f.book_id = b.id 
                                           LEFT JOIN categories c ON b.category_id = c.id
                                           WHERE f.user_id = ?
                                           ORDER BY f.created_at DESC";
                                $favorites = fetchAll($favSql, [$currentUser['id']]);
                                ?>
                                <?php if (empty($favorites)): ?>
                                    <div class="text-center py-5 text-muted">
                                        <i class="fas fa-heart fa-3x mb-3 opacity-25"></i>
                                        <p>No favorites yet.</p>
                                        <a href="index.php" class="btn btn-sm btn-primary">Browse Books</a>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($favorites as $item): ?>
                                        <div class="history-item p-3 d-flex align-items-center">
                                            <img src="<?php echo !empty($item['cover_image']) ? h($item['cover_image']) : 'https://via.placeholder.com/50'; ?>"
                                                class="rounded me-3" width="50" height="70" style="object-fit: cover;"
                                                onerror="this.src='https://via.placeholder.com/50'">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 fw-bold"><?php echo h($item['title']); ?></h6>
                                                <small class="text-muted"><?php echo h($item['author_name']); ?> •
                                                    <?php echo h($item['category_name']); ?></small>
                                            </div>
                                            <a href="book-preview.php?id=<?php echo $item['id']; ?>"
                                                class="btn btn-sm btn-primary">View</a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </div>
    </div>

    <script>
        function logout() {
            fetch('api/auth/logout.php').then(() => window.location.href = 'login.php');
        }
    </script>
</body>

</html>