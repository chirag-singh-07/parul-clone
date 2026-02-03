<?php
require_once 'config/config.php';
require_once 'includes/session.php';

// If already logged in, redirect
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
    <title>Login - Parul Digital Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .login-card h2 {
            font-weight: 800;
            color: #1e3a8a;
            margin-bottom: 10px;
            text-align: center;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            border-color: #3b82f6;
        }

        .btn-primary {
            background: linear-gradient(to right, #1e3a8a, #2563eb);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #1e293b, #1e3a8a);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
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
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="https://www.knimbus.com/static-content/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8/org_b275eb76-bcb7-4023-a652-ad678c5fc6a8_logo.jpg"
                    alt="Logo">
                <h2>Welcome Back</h2>
                <p class="text-muted">Sign in to access digital resources</p>
            </div>

            <div id="alertMessage" class="alert d-none"></div>

            <form id="loginForm">
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold small text-uppercase text-muted">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fas fa-envelope text-muted"></i></span>
                        <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" required
                            placeholder="name@paruluniversity.ac.in">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-bold small text-uppercase text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="password" name="password"
                            required placeholder="Enter your password">
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="small text-decoration-none fw-bold">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3" id="loginBtn">
                    <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                    Sign In
                </button>
                <div class="text-center">
                    <span class="small">Don't have an account? <a href="register.php"
                            class="text-decoration-none fw-bold">Create Account</a></span>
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
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn = document.getElementById('loginBtn');
            const spinner = btn.querySelector('.spinner-border');
            const alertMsg = document.getElementById('alertMessage');

            // UI Loading State
            btn.disabled = true;
            spinner.classList.remove('d-none');
            alertMsg.classList.add('d-none');

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('api/auth/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alertMsg.className = 'alert alert-success';
                    alertMsg.textContent = 'Login successful! Redirecting...';
                    alertMsg.classList.remove('d-none');

                    setTimeout(() => {
                        window.location.href = result.redirect;
                    }, 1000);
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