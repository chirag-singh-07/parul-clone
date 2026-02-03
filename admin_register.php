<?php
require_once 'config/config.php';
require_once 'includes/session.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin.php' : 'index.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link rel="icon"
        href="https://www.knimbus.com/static-content/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8_logo.jpg">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Register - Parul Digital Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 100%);
            /* Red theme for Admin */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            border-top: 5px solid #b91c1c;
        }

        .register-card h2 {
            font-weight: 800;
            color: #7f1d1d;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            background-color: #f8fafc;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.2);
            border-color: #b91c1c;
        }

        .btn-primary {
            background: linear-gradient(to right, #991b1b, #dc2626);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #7f1d1d, #991b1b);
            transform: translateY(-1px);
        }

        .password-strength {
            height: 4px;
            border-radius: 2px;
            background: #e2e8f0;
            margin-top: 8px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            background: #ef4444;
            transition: width 0.3s ease, background 0.3s ease;
        }

        .footer {
            background: transparent;
            color: rgba(255, 255, 255, 0.8);
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container-wrapper">
        <div class="register-card">
            <h2>Create Admin Account</h2>
            <p class="text-center text-muted mb-4">Restricted Access only</p>

            <div id="alertMessage" class="alert d-none"></div>

            <form id="registerForm">
                <div class="mb-3">
                    <label for="fullName" class="form-label fw-bold small text-muted">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fas fa-user text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="fullName" name="fullName"
                            required placeholder="System Administrator">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold small text-muted">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fas fa-envelope text-muted"></i></span>
                        <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" required
                            placeholder="admin@paruluniversity.ac.in">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="secretKey" class="form-label fw-bold small text-muted">Secret Key</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fas fa-key text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="secretKey" name="secretKey"
                            required placeholder="Enter Secret Key (default: parul_admin_2024)">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold small text-muted">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required
                            placeholder="Create password">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrength"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="confirmPassword" class="form-label fw-bold small text-muted">Confirm</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required
                            placeholder="Repeat password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3" id="registerBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                    Create Admin
                </button>
                <div class="text-center">
                    <span class="small">Return to <a href="login.php" class="text-decoration-none fw-bold"
                            style="color: #b91c1c;">Login</a></span>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer mt-auto">
        <div class="container">
            <span class="small">&copy;
                <?php echo date('Y'); ?> Parul Institute Digital Library. All rights reserved.
            </span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function (e) {
            const password = e.target.value;
            const bar = document.getElementById('passwordStrength');
            let strength = 0;

            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
            if (password.match(/\d/)) strength += 25;
            if (password.match(/[^a-zA-Z\d]/)) strength += 25;

            bar.style.width = strength + '%';

            if (strength <= 25) bar.style.backgroundColor = '#ef4444';
            else if (strength <= 50) bar.style.backgroundColor = '#f59e0b';
            else if (strength <= 75) bar.style.backgroundColor = '#3b82f6';
            else bar.style.backgroundColor = '#10b981';
        });

        document.getElementById('registerForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn = document.getElementById('registerBtn');
            const spinner = btn.querySelector('.spinner-border');
            const alertMsg = document.getElementById('alertMessage');

            // UI Loading State
            btn.disabled = true;
            spinner.classList.remove('d-none');
            alertMsg.classList.add('d-none');

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('api/auth/register_admin.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alertMsg.className = 'alert alert-success';
                    alertMsg.textContent = result.message;
                    alertMsg.classList.remove('d-none');

                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                alertMsg.className = 'alert alert-danger';
                alertMsg.textContent = error.message;
                alertMsg.classList.remove('d-none');
                btn.disabled = false;
                spinner.classList.add('d-none');
            }
        });
    </script>
</body>

</html>