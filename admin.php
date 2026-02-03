<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireAdmin();
$currentUser = getCurrentUser();

$pdo = getDBConnection();

// Fetch Statistics
$stats = [
    'total_books' => fetchOne("SELECT COUNT(*) as c FROM books")['c'],
    'total_users' => fetchOne("SELECT COUNT(*) as c FROM users WHERE role = 'student'")['c'],
    'total_cats' => fetchOne("SELECT COUNT(*) as c FROM categories")['c'],
    'active_users' => fetchOne("SELECT COUNT(*) as c FROM users WHERE last_login > DATE_SUB(NOW(), INTERVAL 7 DAY)")['c']
];

$categories = fetchAll("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Dashboard - Parul Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
        }

        .stat-card {
            transition: all 0.2s;
            border: none;
            border-radius: 12px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .nav-pills .nav-link.active {
            background-color: #1e3a8a;
        }

        .nav-pills .nav-link {
            color: #555;
            font-weight: 500;
        }

        .table img {
            object-fit: cover;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="admin.php"><i class="fas fa-shield-alt me-2"></i>Admin Panel</a>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 d-none d-md-block text-white-50">Welcome,
                    <?php echo h($currentUser['full_name']); ?></span>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-external-link-alt"></i>
                    View Site</a>
                <button onclick="logout()" class="btn btn-sm btn-danger"><i class="fas fa-sign-out-alt"></i></button>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Actions Row -->
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="api/admin/export_data.php?type=books" class="btn btn-sm btn-success shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50 me-1"></i> Generate Books Report</a>
            <a href="api/admin/export_data.php?type=users" class="btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50 me-1"></i> Generate Users Report</a>
        </div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card text-white bg-primary h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50 text-uppercase fw-bold">Total Resources</div>
                            <div class="h2 mb-0 fw-bold"><?php echo $stats['total_books']; ?></div>
                        </div>
                        <i class="fas fa-book fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card text-white bg-success h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50 text-uppercase fw-bold">Students</div>
                            <div class="h2 mb-0 fw-bold"><?php echo $stats['total_users']; ?></div>
                        </div>
                        <i class="fas fa-users fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card text-white bg-warning h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50 text-uppercase fw-bold">Categories</div>
                            <div class="h2 mb-0 fw-bold"><?php echo $stats['total_cats']; ?></div>
                        </div>
                        <i class="fas fa-tags fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card text-white bg-info h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50 text-uppercase fw-bold">Active Users</div>
                            <div class="h2 mb-0 fw-bold"><?php echo $stats['active_users']; ?></div>
                        </div>
                        <i class="fas fa-signal fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- content tab -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <ul class="nav nav-pills card-header-pills" id="adminTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="books-tab" data-bs-toggle="tab"
                                    data-bs-target="#books" type="button" role="tab">Manage Books</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users"
                                    type="button" role="tab" onclick="loadUsers()">Manage Users</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="cats-tab" data-bs-toggle="tab" data-bs-target="#cats"
                                    type="button" role="tab">Categories</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="logs-tab" data-bs-toggle="tab" data-bs-target="#logs"
                                    type="button" role="tab" onclick="loadLogs()">Activity Logs</button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="adminTabsContent">

                            <!-- Books Tab -->
                            <div class="tab-pane fade show active" id="books" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-4 mb-4">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h6 class="fw-bold mb-3"><i class="fas fa-plus-circle me-2"></i>Add New
                                                    Resource</h6>
                                                <div id="uploadAlert" class="alert d-none"></div>
                                                <form id="addBookForm">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Title</label>
                                                        <input type="text" name="title" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Author</label>
                                                        <input type="text" name="author" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Category</label>
                                                        <select name="category" class="form-select" required>
                                                            <?php foreach ($categories as $cat): ?>
                                                                <option value="<?php echo $cat['id']; ?>">
                                                                    <?php echo h($cat['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Type</label>
                                                        <select class="form-select" name="type" id="resourceType"
                                                            onchange="toggleType()">
                                                            <option value="link">External Link</option>
                                                            <option value="file">PDF File</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3" id="linkGroup">
                                                        <label class="form-label small fw-bold">Link URL</label>
                                                        <div class="input-group">
                                                            <input type="url" name="link" id="linkInput"
                                                                class="form-control" placeholder="https://...">
                                                            <button class="btn btn-outline-secondary" type="button"
                                                                id="fetchLinkCoverBtn"
                                                                title="Auto-extract cover from PDF link">
                                                                <i class="fas fa-sync-alt"></i> Fetch Cover
                                                            </button>
                                                        </div>
                                                        <small class="text-muted" style="font-size: 0.7rem;">Only works
                                                            for direct PDF links with CORS allowed.</small>
                                                    </div>
                                                    <div class="mb-3 d-none" id="fileGroup">
                                                        <label class="form-label small fw-bold">PDF File</label>
                                                        <input type="file" name="file" id="fileInput"
                                                            class="form-control" accept=".pdf">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Cover Image</label>
                                                        <div id="coverPreviewContainer" class="mb-2 d-none">
                                                            <div class="position-relative d-inline-block">
                                                                <img id="coverPreview" src=""
                                                                    class="rounded border shadow-sm"
                                                                    style="max-height: 150px; width: auto;">
                                                                <button type="button" id="removeExtractedCover"
                                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-1"
                                                                    style="line-height: 1;">&times;</button>
                                                            </div>
                                                            <div class="small text-success mt-1"><i
                                                                    class="fas fa-check-circle"></i> Cover extracted
                                                                from PDF</div>
                                                        </div>
                                                        <input type="url" name="cover_url" id="coverUrlInput"
                                                            class="form-control"
                                                            placeholder="Manual Cover URL (https://...)">
                                                    </div>
                                                    <div class="mb-3 form-check">
                                                        <input type="checkbox" name="is_downloadable"
                                                            class="form-check-input" id="addDownloadable" checked>
                                                        <label class="form-check-label small"
                                                            for="addDownloadable">Allow Downloads</label>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                                                        <span
                                                            class="spinner-border spinner-border-sm d-none me-1"></span>
                                                        Add Resource
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Resource</th>
                                                        <th>Category</th>
                                                        <th>Type</th>
                                                        <th>Views</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="resourceTable"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Users Tab -->
                            <div class="tab-pane fade" id="users" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Joined</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="usersTable">
                                            <tr>
                                                <td colspan="5" class="text-center py-4">Loading...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Categories Tab -->
                            <div class="tab-pane fade" id="cats" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h6 class="fw-bold mb-3">Add Category</h6>
                                                <form id="addCatForm">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Name</label>
                                                        <input type="text" name="name" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Description</label>
                                                        <textarea name="description" class="form-control"
                                                            rows="2"></textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary w-100">Add
                                                        Category</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($categories as $cat): ?>
                                                    <tr>
                                                        <td class="fw-bold"><?php echo h($cat['name']); ?></td>
                                                        <td class="text-muted small"><?php echo h($cat['description']); ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Logs Tab -->
                            <div class="tab-pane fade" id="logs" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Time</th>
                                                <th>User</th>
                                                <th>Action</th>
                                                <th>Details</th>
                                                <th>IP</th>
                                            </tr>
                                        </thead>
                                        <tbody id="logsTable">
                                            <tr>
                                                <td colspan="5" class="text-center py-4">Loading...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal (Simplified) -->
    <div class="modal fade" id="editBookModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Resource</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editBookForm">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" name="author" id="editAuthor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" id="editCategory" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo h($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_downloadable" class="form-check-input"
                                id="editDownloadable">
                            <label class="form-check-label" for="editDownloadable">Allow Downloads</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    </script>
    <script>
        // --- Book Management ---
        function toggleType() {
            const type = document.getElementById('resourceType').value;
            document.getElementById('linkGroup').classList.toggle('d-none', type === 'file');
            document.getElementById('fileGroup').classList.toggle('d-none', type === 'link');
        }

        async function loadResources() {
            const tbody = document.getElementById('resourceTable');
            try {
                const res = await fetch('api/books/get_books.php?limit=100');
                const data = await res.json();

                if (data.success) {
                    tbody.innerHTML = data.books.map(b => `
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="${b.cover_image || 'https://via.placeholder.com/40'}" 
                                        class="rounded me-2" width="40" height="50"
                                        onerror="this.src='https://via.placeholder.com/40'">
                                    <div>
                                        <div class="fw-bold text-truncate" style="max-width: 200px;">${b.title}</div>
                                        <small class="text-muted">${b.author_name}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">${b.category_name}</span></td>
                            <td>${b.file_type === 'pdf' ? '<i class="fas fa-file-pdf text-danger"></i> PDF' : '<i class="fas fa-link text-primary"></i> Link'}</td>
                            <td>${b.views_count}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button onclick='openEditModal(${JSON.stringify(b)})' class="btn btn-outline-primary"><i class="fas fa-edit"></i></button>
                                    <button onclick="deleteResource(${b.id})" class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (e) { console.error(e); }
        }

        let extractedCoverBlob = null;

        // Extract cover from file
        document.getElementById('fileInput').addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file || file.type !== 'application/pdf') return;

            try {
                const arrayBuffer = await file.arrayBuffer();
                const coverBlob = await extractFirstPageAsBlob(arrayBuffer);
                if (coverBlob) {
                    setExtractedCover(coverBlob);
                }
            } catch (err) {
                console.error('PDF Extraction Error:', err);
            }
        });

        // Fetch cover from link
        document.getElementById('fetchLinkCoverBtn').addEventListener('click', async function () {
            const url = document.getElementById('linkInput').value;
            if (!url) return alert('Please enter a link first');

            const btn = this;
            const originalContent = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Fetching...';

            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error('Could not fetch PDF');
                const arrayBuffer = await response.arrayBuffer();
                const coverBlob = await extractFirstPageAsBlob(arrayBuffer);
                if (coverBlob) {
                    setExtractedCover(coverBlob);
                }
            } catch (err) {
                console.error('PDF Link Extraction Error:', err);
                alert('Could not auto-fetch cover. This is likely due to CORS security on the link provider. Please provide a manual cover URL.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalContent;
            }
        });

        async function extractFirstPageAsBlob(data) {
            try {
                const pdf = await pdfjsLib.getDocument(data).promise;
                const page = await pdf.getPage(1);
                const viewport = page.getViewport({ scale: 1 });

                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                await page.render({ canvasContext: context, viewport: viewport }).promise;

                return new Promise(resolve => {
                    canvas.toBlob(resolve, 'image/jpeg', 0.85);
                });
            } catch (err) {
                console.error('Extraction Core Error:', err);
                return null;
            }
        }

        function setExtractedCover(blob) {
            extractedCoverBlob = blob;
            const preview = document.getElementById('coverPreview');
            const container = document.getElementById('coverPreviewContainer');
            const urlInput = document.getElementById('coverUrlInput');

            preview.src = URL.createObjectURL(blob);
            container.classList.remove('d-none');
            urlInput.placeholder = "Auto-extracted cover will be used";
            urlInput.value = "";
        }

        document.getElementById('removeExtractedCover').addEventListener('click', function () {
            extractedCoverBlob = null;
            document.getElementById('coverPreviewContainer').classList.add('d-none');
            document.getElementById('coverUrlInput').placeholder = "Manual Cover URL (https://...)";
        });

        document.getElementById('addBookForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const alertBox = document.getElementById('uploadAlert');
            const spinner = btn.querySelector('.spinner-border');

            btn.disabled = true; spinner.classList.remove('d-none'); alertBox.classList.add('d-none');

            try {
                const formData = new FormData(this);
                if (extractedCoverBlob) {
                    formData.append('cover', extractedCoverBlob, 'extracted_cover.jpg');
                }

                const res = await fetch('api/books/add_book.php', { method: 'POST', body: formData });
                const data = await res.json();

                if (data.success) {
                    this.reset();
                    extractedCoverBlob = null;
                    document.getElementById('coverPreviewContainer').classList.add('d-none');
                    loadResources();
                    alertBox.className = 'alert alert-success'; alertBox.textContent = data.message;
                } else {
                    alertBox.className = 'alert alert-danger'; alertBox.textContent = data.message;
                }
                alertBox.classList.remove('d-none');
            } catch (e) { alert('Network error'); console.error(e); }
            finally { btn.disabled = false; spinner.classList.add('d-none'); }
        });

        // --- Edit Logic ---
        const editModal = new bootstrap.Modal(document.getElementById('editBookModal'));
        function openEditModal(book) {
            document.getElementById('editId').value = book.id;
            document.getElementById('editTitle').value = book.title;
            document.getElementById('editAuthor').value = book.author_name;
            document.getElementById('editCategory').value = book.category_id;
            document.getElementById('editDownloadable').checked = book.is_downloadable == 1;
            editModal.show();
        }

        document.getElementById('editBookForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            try {
                const res = await fetch('api/books/edit_book.php', { method: 'POST', body: new FormData(this) });
                const data = await res.json();
                if (data.success) {
                    editModal.hide();
                    loadResources();
                    alert(data.message);
                } else alert(data.message);
            } catch (e) { alert('Error updating'); }
        });

        async function deleteResource(id) {
            if (!confirm('Are you sure?')) return;
            try {
                const res = await fetch('api/books/delete_book.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const data = await res.json();
                if (data.success) loadResources();
                else alert(data.message);
            } catch (e) { alert('Error deleting'); }
        }

        // --- User Management ---
        async function loadUsers() {
            const tbody = document.getElementById('usersTable');
            try {
                const res = await fetch('api/admin/get_users.php');
                const data = await res.json();

                if (data.success) {
                    tbody.innerHTML = data.users.map(u => `
                        <tr>
                            <td>
                                <div class="fw-bold">${u.full_name}</div>
                            </td>
                            <td>${u.email}</td>
                            <td>${new Date(u.created_at).toLocaleDateString()}</td>
                            <td>
                                <span class="badge ${u.is_active ? 'bg-success' : 'bg-danger'}">
                                    ${u.is_active ? 'Active' : 'Blocked'}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button onclick="manageUser(${u.id}, 'toggle_status')" class="btn btn-outline-warning" title="Block/Unblock">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    <button onclick="manageUser(${u.id}, 'delete')" class="btn btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (e) { console.error(e); }
        }

        async function manageUser(id, action) {
            if (!confirm('Are you sure you want to perform this action?')) return;
            try {
                const res = await fetch('api/admin/manage_users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, action })
                });
                const data = await res.json();
                if (data.success) loadUsers();
                else alert(data.message);
            } catch (e) { alert('Error'); }
        }

        // --- Category Management ---
        document.getElementById('addCatForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            try {
                const res = await fetch('api/admin/add_category.php', { method: 'POST', body: new FormData(this) });
                const data = await res.json();
                if (data.success) {
                    alert(data.message);
                    location.reload(); // Reload to refresh dropdowns
                } else alert(data.message);
            } catch (e) { alert('Error'); }
        });

        async function loadLogs() {
            const tbody = document.getElementById('logsTable');
            try {
                const res = await fetch('api/admin/get_logs.php');
                const data = await res.json();

                if (data.success) {
                    tbody.innerHTML = data.logs.map(l => `
                        <tr>
                            <td class="small text-muted">${new Date(l.created_at).toLocaleString()}</td>
                            <td>${l.full_name || 'System'}<br><small class="text-muted">${l.email || ''}</small></td>
                            <td><span class="badge bg-secondary">${l.action}</span></td>
                            <td class="small text-muted">${l.details || '-'}</td>
                            <td class="small text-muted">${l.ip_address}</td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center">No logs found or table not setup.</td></tr>';
                }
            } catch (e) { console.error(e); }
        }

        function logout() { fetch('api/auth/logout.php').then(() => window.location.href = 'login.php'); }

        // Init
        loadResources();
    </script>
</body>

</html>