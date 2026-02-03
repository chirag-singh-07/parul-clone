<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

// Allow guests to browse
$currentUser = isLoggedIn() ? getCurrentUser() : null;
?>
<!DOCTYPE html>
<html lang="en">
<!-- ... (Previous Head Content) ... -->

<head>
    <meta charset="utf-8">
    <link rel="icon"
        href="https://www.knimbus.com/static-content/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8_logo.jpg">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#1e3a8a">
    <meta name="description"
        content="Parul University Digital Library Platform for Personalized Learning and Research.">
    <title>Home - Parul University Digital Library</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Dependencies -->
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

        .search-bar {
            max-width: 600px;
            width: 100%;
        }

        .search-input {
            border-radius: 50px 0 0 50px;
            border: 1px solid #e2e8f0;
            padding-left: 20px;
            background: #f1f5f9;
        }

        .search-btn {
            border-radius: 0 50px 50px 0;
            padding-right: 20px;
            background: #1e3a8a;
            color: white;
            border: 1px solid #1e3a8a;
        }

        .secondary-nav {
            background-color: #1e3a8a;
            color: white;
            padding: 0;
            overflow-x: auto;
            white-space: nowrap;
        }

        .secondary-nav a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 12px 20px;
            display: inline-block;
            font-size: 0.9rem;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
        }

        .secondary-nav a:hover,
        .secondary-nav a.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            border-bottom-color: #3b82f6;
        }

        .category-pill {
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid #e2e8f0;
        }

        .category-pill:hover,
        .category-pill.active {
            background-color: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        .book-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            height: 100%;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .book-cover {
            height: 220px;
            object-fit: cover;
            width: 100%;
            background: #f1f5f9;
        }

        .hero-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 40px 0;
            text-align: center;
            border-radius: 0 0 50px 50px;
            margin-bottom: 40px;
        }

        .btn-fav {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            border: none;
            transition: all 0.2s;
            z-index: 10;
            cursor: pointer;
        }

        .btn-fav.active {
            color: #ef4444;
        }

        .btn-fav:hover {
            transform: scale(1.1);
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
                <div class="mx-auto search-bar my-2 my-lg-0">
                    <div class="input-group">
                        <select class="form-select" id="searchType"
                            style="max-width: 120px; background-color: #f8fafc;">
                            <option value="all">All</option>
                            <option value="title">Title</option>
                            <option value="author">Author</option>
                        </select>
                        <input type="text" class="form-control search-input" id="searchInput"
                            placeholder="Search for books, journals, papers...">
                        <button class="btn search-btn" type="button" onclick="searchBooks()">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                            data-bs-toggle="dropdown">
                            <span
                                class="fw-medium text-dark"><?php echo $currentUser ? h($currentUser['full_name']) : 'Guest'; ?></span>
                            <img src="<?php echo ($currentUser && $currentUser['profile_picture']) ? 'uploads/profiles/' . $currentUser['profile_picture'] : 'https://ui-avatars.com/api/?name=' . urlencode($currentUser ? $currentUser['full_name'] : 'Guest'); ?>"
                                class="rounded-circle" width="35" height="35" alt="Profile">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <?php if ($currentUser): ?>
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

    <!-- Secondary Nav -->
    <div class="secondary-nav shadow-sm">
        <div class="container-fluid d-flex justify-content-center">
            <a href="index.php" class="active"><i class="fas fa-home me-1"></i> Home</a>
            <a href="#" onclick="filterByCategory('Educational Book')">Books</a>
            <a href="#" onclick="filterByCategory('E-Journal')">eJournals</a>
            <a href="#" onclick="filterByCategory('Research Paper')">Research</a>
            <a href="#" onclick="filterByCategory('Sample Paper')">Papers</a>
            <a href="#">Off-Campus Access</a>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Explore Digital Resources</h1>
            <p class="lead mb-4 opacity-75">Access thousands of educational resources, research papers, and more.</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- Categories -->
        <div class="d-flex gap-2 overflow-auto mb-5 pb-2 categories-container" id="categoryFilters">
            <button class="btn category-pill rounded-pill px-4 active" data-cat="">All</button>
            <button class="btn category-pill rounded-pill px-4 bg-white" data-cat="Educational Book">Textbooks</button>
            <button class="btn category-pill rounded-pill px-4 bg-white" data-cat="Sample Paper">Sample Papers</button>
            <button class="btn category-pill rounded-pill px-4 bg-white" data-cat="Research Paper">Research</button>
        </div>

        <!-- Books Grid -->
        <div class="row g-4" id="booksGrid">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>

        <!-- Load More -->
        <div class="text-center mt-5 d-none" id="loadMoreContainer">
            <button class="btn btn-outline-primary rounded-pill px-4" onclick="loadMore()">
                Load More <i class="fas fa-chevron-down ms-1"></i>
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3 mt-auto">
        <div class="container">
            <div class="text-center small text-white-50">
                &copy; <?php echo date('Y'); ?> Parul Institute Digital Library. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentCategory = '';
        let currentSearch = '';
        let currentPage = 1;
        let totalPages = 1;

        document.addEventListener('DOMContentLoaded', () => {
            fetchBooks();
            document.querySelectorAll('.category-pill').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    document.querySelectorAll('.category-pill').forEach(b => {
                        b.classList.remove('active');
                        b.classList.add('bg-white');
                    });
                    e.target.classList.add('active');
                    e.target.classList.remove('bg-white');
                    filterByCategory(e.target.dataset.cat);
                });
            });
            document.getElementById('searchInput').addEventListener('keyup', (e) => {
                if (e.key === 'Enter') searchBooks();
            });
        });

        function logout() { fetch('api/auth/logout.php').then(() => window.location.href = 'login.php'); }
        function filterByCategory(category) { currentCategory = category; fetchBooks(); }
        function searchBooks() { currentSearch = document.getElementById('searchInput').value; fetchBooks(); }
        function loadMore() { currentPage++; fetchBooks(true); }

        async function fetchBooks(append = false) {
            const grid = document.getElementById('booksGrid');
            const loadMoreBtn = document.getElementById('loadMoreContainer');

            if (!append) {
                currentPage = 1;
                grid.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary" role="status"></div></div>';
                loadMoreBtn.classList.add('d-none');
            } else {
                loadMoreBtn.querySelector('button').disabled = true;
                loadMoreBtn.querySelector('button').innerHTML = '<span class="spinner-border spinner-border-sm"></span> Loading...';
            }

            try {
                let url = `api/books/get_books.php?page=${currentPage}&limit=12&search=${encodeURIComponent(currentSearch)}&category=${encodeURIComponent(currentCategory)}`;
                const response = await fetch(url);
                const data = await response.json();

                if (data.success) {
                    totalPages = data.pagination.total_pages;
                    renderBooks(data.books, append);

                    if (currentPage < totalPages) {
                        loadMoreBtn.classList.remove('d-none');
                        loadMoreBtn.querySelector('button').disabled = false;
                        loadMoreBtn.querySelector('button').innerHTML = 'Load More <i class="fas fa-chevron-down ms-1"></i>';
                    } else {
                        loadMoreBtn.classList.add('d-none');
                    }
                } else {
                    if (!append) grid.innerHTML = `<div class="col-12 text-center text-danger"><p>${data.message}</p></div>`;
                }
            } catch (error) {
                console.error('Fetch Error:', error);
                if (!append) grid.innerHTML = '<div class="col-12 text-center text-danger"><p>Failed to load resources.</p></div>';
            }
        }

        function renderBooks(books, append) {
            const grid = document.getElementById('booksGrid');

            if (!append && books.length === 0) {
                grid.innerHTML = `<div class="col-12 text-center py-5">
                    <div class="text-muted mb-3"><i class="fas fa-book-open fa-3x opacity-25"></i></div>
                    <h5 class="text-muted">No books available</h5>
                    <p class="text-muted small">Check back later or try a different search.</p>
                </div>`;
                return;
            }

            const html = books.map(book => `
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="book-card shadow-sm h-100 position-relative">
                        <button class="btn-fav ${book.is_favorite ? 'active' : ''}" onclick="event.preventDefault(); toggleFavorite(this, ${book.id})">
                            <i class="${book.is_favorite ? 'fas' : 'far'} fa-heart"></i>
                        </button>
                        <a href="book.php?id=${book.id}" class="text-decoration-none">
                            <img src="${book.cover_image || 'https://via.placeholder.com/300x400?text=No+Cover'}" 
                                class="book-cover"
                                onerror="this.src='https://via.placeholder.com/300x400?text=No+Cover'">
                        </a>
                        <div class="card-body p-3 d-flex flex-column">
                            <span class="badge bg-primary-subtle text-primary align-self-start mb-2 rounded-pill px-3" style="font-size: 0.75rem;">${book.category_name}</span>
                            <h6 class="card-title fw-bold text-truncate mb-1" title="${book.title}">
                                <a href="book.php?id=${book.id}" class="text-dark text-decoration-none">${book.title}</a>
                            </h6>
                            <p class="text-muted small mb-3 text-truncate">${book.author_name}</p>
                            <div class="mt-auto d-flex gap-2">
                                <a href="book.php?id=${book.id}" class="btn btn-outline-primary btn-sm flex-grow-1"><i class="fas fa-info-circle me-1"></i> Details</a>
                                ${book.file_type === 'pdf'
                    ? `<a href="book-preview.php?id=${book.id}" class="btn btn-primary btn-sm flex-grow-1"><i class="fas fa-eye me-1"></i> Read</a>`
                    : `<a href="${book.external_link}" target="_blank" class="btn btn-primary btn-sm flex-grow-1"><i class="fas fa-external-link-alt me-1"></i> Open</a>`
                }
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');

            if (append) grid.insertAdjacentHTML('beforeend', html);
            else grid.innerHTML = html;
        }

        async function toggleFavorite(btn, bookId) {
            try {
                const res = await fetch('api/books/toggle_favorite.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ bookId: bookId })
                });
                if (res.status === 401) {
                    alert('Please login to favorite books');
                    window.location.href = 'login.php';
                    return;
                }
                const data = await res.json();
                if (data.success) {
                    const icon = btn.querySelector('i');
                    if (data.is_favorite) {
                        btn.classList.add('active');
                        icon.classList.remove('far'); icon.classList.add('fas');
                    } else {
                        btn.classList.remove('active');
                        icon.classList.remove('fas'); icon.classList.add('far');
                    }
                }
            } catch (e) { console.error('Favorite Error:', e); }
        }
    </script>
</body>

</html>