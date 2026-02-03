<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

$bookId = (int) ($_GET['id'] ?? 0);
if ($bookId <= 0) {
    redirect('index.php', 'Invalid book ID', 'error');
}

$pdo = getDBConnection();
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Fetch book details
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.id = ?");
$stmt->execute([$bookId]);
$book = $stmt->fetch();

if (!$book) {
    redirect('index.php', 'Book not found', 'error');
}

// Update view count
$pdo->prepare("UPDATE books SET views_count = views_count + 1 WHERE id = ?")->execute([$bookId]);

// Check if favorite
$isFavorite = false;
if ($userId > 0) {
    $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$userId, $bookId]);
    $isFavorite = (bool) $stmt->fetch();
}

// Fetch Reviews
$stmt = $pdo->prepare("SELECT r.*, u.full_name, u.profile_picture FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.book_id = ? ORDER BY r.created_at DESC");
$stmt->execute([$bookId]);
$reviews = $stmt->fetchAll();

// Calculate Rating
$avgRating = 0;
if (count($reviews) > 0) {
    $totalRating = array_reduce($reviews, function ($acc, $curr) {
        return $acc + $curr['rating'];
    }, 0);
    $avgRating = round($totalRating / count($reviews), 1);
}

$fileUrl = $book['file_type'] === 'pdf' ? BASE_URL . 'uploads/books/' . $book['file_path'] : $book['external_link'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>
        <?php echo h($book['title']); ?> - Parul Digital Library
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .navbar-main {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 10px 0;
        }

        .brand-logo {
            height: 45px;
            object-fit: contain;
        }

        .book-details-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .book-cover-large {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 10px;
        }

        .rating-stars {
            color: #ffc107;
            font-size: 1.2rem;
        }

        .review-card {
            border-radius: 10px;
            background: #f8f9fa;
        }

        .favorite-btn.active {
            color: #dc3545 !important;
        }
    </style>
</head>

<body>
    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="https://www.knimbus.com/static-content/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8_logo.jpg"
                    class="brand-logo me-2" alt="Logo">
                <span class="fw-bold text-primary d-none d-md-block">Parul University</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i> Back to Library
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                            data-bs-toggle="dropdown">
                            <span
                                class="fw-medium text-dark"><?php echo isLoggedIn() ? h(getCurrentUser()['full_name']) : 'Guest'; ?></span>
                            <?php $user = isLoggedIn() ? getCurrentUser() : null; ?>
                            <img src="<?php echo ($user && $user['profile_picture']) ? 'uploads/profiles/' . $user['profile_picture'] : 'https://ui-avatars.com/api/?name=' . urlencode($user ? $user['full_name'] : 'Guest'); ?>"
                                class="rounded-circle" width="35" height="35" alt="Profile">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <?php if (isLoggedIn()): ?>
                                <?php $currentUser = getCurrentUser(); ?>
                                <li>
                                    <h6 class="dropdown-header">Signed in as
                                        <br><strong><?php echo h($currentUser['email']); ?></strong>
                                    </h6>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2 text-muted"></i>
                                        My Profile</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><a class="dropdown-item" href="admin.php"><i
                                                class="fas fa-shield-alt me-2 text-muted"></i> Admin Dashboard</a></li>
                                <?php endif; ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><button class="dropdown-item text-danger" onclick="logout()"><i
                                            class="fas fa-sign-out-alt me-2"></i> Logout</button></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="login.php"><i
                                            class="fas fa-sign-in-alt me-2 text-muted"></i> Login</a></li>
                                <li><a class="dropdown-item" href="register.php"><i
                                            class="fas fa-user-plus me-2 text-muted"></i> Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Library</a></li>
                <li class="breadcrumb-item active">
                    <?php echo h($book['category_name']); ?>
                </li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Book Cover -->
            <div class="col-lg-4">
                <img src="<?php echo !empty($book['cover_image']) ? h($book['cover_image']) : 'https://via.placeholder.com/300x450?text=No+Cover'; ?>"
                    class="book-cover-large shadow-lg mb-4" alt="<?php echo h($book['title']); ?>"
                    onerror="this.src='https://via.placeholder.com/300x450?text=No+Cover'">

                <div class="d-grid gap-2">
                    <?php if (isLoggedIn()): ?>
                        <a href="book-preview.php?id=<?php echo $book['id']; ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-book-open me-2"></i> Read Now
                        </a>
                        <?php if ($book['is_downloadable']): ?>
                            <a href="<?php echo $fileUrl; ?>" download class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-download me-2"></i> Download PDF
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info py-2">
                            <i class="fas fa-info-circle me-2"></i> Please <a href="login.php">login</a> to read or
                            download.
                        </div>
                        <a href="login.php" class="btn btn-primary btn-lg">Login to Access</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Book Info -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-primary mb-2">
                            <?php echo h($book['category_name']); ?>
                        </span>
                        <h1 class="display-5 fw-bold">
                            <?php echo h($book['title']); ?>
                        </h1>
                        <h4 class="text-muted">By
                            <?php echo h($book['author_name']); ?>
                        </h4>
                    </div>
                    <?php if (isLoggedIn()): ?>
                        <button onclick="toggleFavorite(<?php echo $book['id']; ?>)" id="favBtn"
                            class="btn btn-outline-danger btn-lg rounded-circle <?php echo $isFavorite ? 'active' : ''; ?>">
                            <i class="fa<?php echo $isFavorite ? 's' : 'r'; ?> fa-heart"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="rating-stars me-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo ($i <= floor($avgRating)) ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="fw-bold fs-5 me-2">
                        <?php echo $avgRating; ?>
                    </span>
                    <span class="text-muted">(
                        <?php echo count($reviews); ?> Reviews)
                    </span>
                    <span class="mx-3 text-muted">|</span>
                    <span class="text-muted"><i class="fas fa-eye me-1"></i>
                        <?php echo $book['views_count']; ?> Views
                    </span>
                </div>

                <div class="mb-5">
                    <h5 class="fw-bold">Description</h5>
                    <p class="text-muted fs-5 leading-relaxed">
                        <?php echo nl2br(h($book['description'] ?: 'No description available for this resource.')); ?>
                    </p>
                </div>

                <!-- Review Section -->
                <div class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">Reviews</h4>
                        <?php if (isLoggedIn()): ?>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                Write a Review
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if (count($reviews) === 0): ?>
                        <div class="text-center py-4 bg-light rounded-3 mb-4">
                            <p class="text-muted mb-0">No reviews yet. Be the first to review!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="card review-card mb-3 border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="fw-bold">
                                            <?php echo h($review['full_name']); ?>
                                        </div>
                                        <div class="text-warning small">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?php echo ($i <= $review['rating']) ? 'fas' : 'far'; ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="mb-1 small text-muted">
                                        <?php echo h($review['comment']); ?>
                                    </p>
                                    <div class="text-end" style="font-size: 0.75rem;">
                                        <span class="text-muted">
                                            <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    <?php if (isLoggedIn()): ?>
        <div class="modal fade" id="reviewModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Write a Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="reviewForm">
                            <input type="hidden" name="bookId" value="<?php echo $book['id']; ?>">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Rating</label>
                                <div class="rating-input h2 text-warning mb-0">
                                    <i class="far fa-star cursor-pointer" data-rating="1"></i>
                                    <i class="far fa-star cursor-pointer" data-rating="2"></i>
                                    <i class="far fa-star cursor-pointer" data-rating="3"></i>
                                    <i class="far fa-star cursor-pointer" data-rating="4"></i>
                                    <i class="far fa-star cursor-pointer" data-rating="5"></i>
                                    <input type="hidden" name="rating" id="ratingValue" value="5">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Comment</label>
                                <textarea name="comment" class="form-control" rows="3"
                                    placeholder="Share your thoughts..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        async function toggleFavorite(bookId) {
            try {
                const res = await fetch('api/books/toggle_favorite.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ bookId })
                });
                const data = await res.json();
                if (data.success) {
                    const btn = document.getElementById('favBtn');
                    const icon = btn.querySelector('i');
                    if (data.is_favorite) {
                        btn.classList.add('active');
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        btn.classList.remove('active');
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                } else alert(data.message);
            } catch (e) { alert('Error toggling favorite'); }
        }

        <?php if (isLoggedIn()): ?>
            // Rating Stars Logic
            const stars = document.querySelectorAll('.rating-input i');
            const ratingVal = document.getElementById('ratingValue');

            stars.forEach(star => {
                star.addEventListener('click', () => {
                    const r = star.dataset.rating;
                    ratingVal.value = r;
                    updateStars(r);
                });
                star.style.cursor = 'pointer';
            });

            function updateStars(rating) {
                stars.forEach(s => {
                    if (s.dataset.rating <= rating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            }
            updateStars(5); // Default

            document.getElementById('reviewForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                try {
                    const res = await fetch('api/books/add_review.php', { method: 'POST', body: formData });
                    const data = await res.json();
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else alert(data.message);
                } catch (e) { alert('Error submitting review'); }
            });
        <?php endif; ?>

        function logout() {
            fetch('api/auth/logout.php').then(() => window.location.href = 'login.php');
        }
    </script>
</body>

</html>