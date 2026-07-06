<?php
// ── Session guard ─────────────────────────────────────────────
session_name('gnhs_admin');
session_start();
if (!empty($_SESSION['loggedIn']) && $_SESSION['userType'] === 'admin') {
    header('Location: admin.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GNHS Lost &amp; Found - Admin Login</title>
    <meta name="description" content="Administrator login portal for GNHS Lost & Found Tracker.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body { display: flex; min-height: 100vh; background-color: #f8f9fa; }

        .container { display: flex; width: 100%; height: 100vh; }

        /* Left – Form panel */
        .login-container {
            width: 40%;
            min-width: 400px;
            background-color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 5px 0 15px rgba(0,0,0,0.05);
            z-index: 2;
        }

        /* Right – background */
        .background-container {
            flex: 1;
            background-image: url('image.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Admin uses a darker navy overlay */
        .background-overlay {
            position: absolute;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.88);
            z-index: 1;
        }

        .background-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
            max-width: 600px;
            padding: 30px;
        }

        /* Logo */
        .logo { display: flex; align-items: center; margin-bottom: 40px; }
        .logo-img { height: 50px; width: auto; margin-right: 15px; object-fit: contain; }
        .logo-text { font-size: 24px; font-weight: 700; color: #1565c0; }

        /* Admin role badge – amber/gold accent */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(180, 83, 9, 0.08);
            color: #b45309;
            border: 1px solid rgba(180, 83, 9, 0.25);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            width: fit-content;
        }

        /* Header */
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 28px; color: #333; margin-bottom: 8px; }
        .header p { color: #666; font-size: 15px; }

        /* Error alert */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 10px;
        }
        .alert-error { background: rgba(239,68,68,0.08); color: #dc2626; border: 1px solid rgba(239,68,68,0.2); }
        .alert-success { background: rgba(16,185,129,0.08); color: #059669; border: 1px solid rgba(16,185,129,0.2); }
        .alert.show { display: flex; }

        /* Form */
        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-weight: 500; font-size: 15px; }

        .input-with-icon { position: relative; }
        .input-with-icon .prefix-icon {
            position: absolute; left: 15px; top: 50%;
            transform: translateY(-50%); color: #777; z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 14px 45px 14px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            background-color: white;
        }
        .form-control:focus { outline: none; border-color: #1565c0; box-shadow: 0 0 0 2px rgba(21,101,192,0.1); }

        .password-toggle {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; color: #777; cursor: pointer;
            padding: 5px; z-index: 2;
            display: flex; align-items: center; justify-content: center;
            width: 30px; height: 30px; border-radius: 4px; transition: background-color 0.2s;
        }
        .password-toggle:hover { background-color: rgba(0,0,0,0.05); }

        /* Options row */
        .options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; font-size: 14px; }
        .remember-me { display: flex; align-items: center; }
        .remember-me input { margin-right: 8px; cursor: pointer; accent-color: #1565c0; }
        .remember-me label { cursor: pointer; }
        .forgot-password { color: #1565c0; text-decoration: none; transition: color 0.2s; }
        .forgot-password:hover { text-decoration: underline; color: #0d47a1; }

        /* Login button */
        .btn-login {
            width: 100%; padding: 15px;
            background-color: #1e293b;
            color: white; border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-login:hover { background-color: #0f172a; }
        .btn-login:active { transform: scale(0.99); }

        /* Divider */
        .divider { display: flex; align-items: center; gap: 12px; margin: 24px 0; color: #aaa; font-size: 13px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e0e0e0; }

        /* Switch-role button */
        .switch-role-btn {
            width: 100%; padding: 13px;
            background: white; color: #555; border: 1px solid #ddd;
            border-radius: 8px; font-size: 15px; font-weight: 500;
            cursor: pointer; transition: all 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            text-decoration: none;
        }
        .switch-role-btn:hover { background: #f5f5f5; border-color: #bbb; color: #333; }

        /* Signup */
        .signup-link { text-align: center; margin-top: 24px; color: #666; font-size: 15px; }
        .signup-link a { color: #1565c0; text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .signup-link a:hover { text-decoration: underline; color: #0d47a1; }

        /* Right panel content */
        .background-content h2 { font-size: 32px; margin-bottom: 20px; font-weight: 700; }
        .background-content p { font-size: 18px; line-height: 1.6; margin-bottom: 30px; }

        .admin-features { list-style: none; text-align: left; margin-top: 30px; }
        .admin-features li { display: flex; align-items: center; gap: 12px; font-size: 16px; margin-bottom: 16px; opacity: 0.95; }
        .admin-features li i {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.12);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }

        .security-note {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px; padding: 12px 16px;
            font-size: 13px; opacity: 0.85;
            margin-top: 30px;
        }

        /* Loading overlay */
        .loading-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,255,255,0.9); z-index: 1000;
            justify-content: center; align-items: center; flex-direction: column;
        }
        .spinner {
            width: 50px; height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #1e293b;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        .loading-overlay p { color: #555; font-size: 16px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Responsive */
        @media (max-width: 900px) {
            .container { flex-direction: column; }
            .login-container { width: 100%; min-width: auto; padding: 40px 30px; min-height: 100vh; }
            .background-container { display: none; }
        }
        @media (max-width: 600px) {
            .login-container { padding: 30px 20px; }
            .header h1 { font-size: 24px; }
            .logo-text { font-size: 22px; }
            .logo-img { height: 45px; }
        }
        @media (max-width: 480px) {
            .login-container { padding: 20px 15px; }
            .logo-text { font-size: 20px; }
            .logo-img { height: 40px; margin-right: 12px; }
            .header h1 { font-size: 22px; }
            .header p { font-size: 14px; }
            .form-control { padding: 12px 40px 12px 40px; font-size: 16px; }
            .btn-login { padding: 14px; font-size: 16px; }
            .password-toggle { right: 10px; }
        }
        @media (max-width: 350px) {
            .login-container { padding: 15px 10px; }
            .logo { flex-direction: column; align-items: flex-start; }
            .logo-img { margin-bottom: 10px; }
            .options { flex-direction: column; align-items: flex-start; gap: 12px; }
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <p>Redirecting to dashboard...</p>
    </div>

    <div class="container">
        <!-- Left side - Admin Login Form -->
        <div class="login-container">
            <div class="logo">
                <img src="logo.png" alt="GNHS Logo" class="logo-img" id="logoImg">
                <div class="logo-text">GNHS Lost &amp; Found</div>
            </div>

            <div class="role-badge">
                <i class="fas fa-user-shield"></i>
                Administrator Portal
            </div>

            <!-- Login Header -->
            <div class="header" id="loginHeader">
                <h1>Admin Access</h1>
                <p>Sign in with your administrator credentials</p>
            </div>

            <!-- Signup Header (hidden) -->
            <div class="header" id="signupHeader" style="display:none;">
                <h1>Create Admin Account</h1>
                <p>Register a new administrator account</p>
            </div>

            <!-- Alerts -->
            <div class="alert alert-error" id="errorAlert" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="errorMessage">Invalid credentials. Please try again.</span>
            </div>
            <div class="alert alert-success" id="successAlert" role="alert">
                <i class="fas fa-check-circle"></i>
                <span id="successMessage">Account created successfully!</span>
            </div>

            <!-- Admin Login Form -->
            <form id="admin-login-form" novalidate>
                <div class="form-group">
                    <label for="admin-id">Admin ID</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user-shield prefix-icon"></i>
                        <input type="text" id="admin-id" class="form-control" placeholder="Enter your admin ID" autocomplete="username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="admin-password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock prefix-icon"></i>
                        <input type="password" id="admin-password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember-admin">
                        <label for="remember-admin">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password" id="forgotPassword">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Login as Admin
                </button>
            </form>

            <!-- Admin Signup Form (hidden) -->
            <form id="admin-signup-form" style="display:none;" novalidate>
                <div class="form-group">
                    <label for="signup-fullname">Full Name</label>
                    <div class="input-with-icon">
                        <i class="fas fa-id-card prefix-icon"></i>
                        <input type="text" id="signup-fullname" class="form-control" placeholder="Enter your full name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="signup-adminid">Admin ID</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user-shield prefix-icon"></i>
                        <input type="text" id="signup-adminid" class="form-control" placeholder="Choose an admin ID" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="signup-email">Email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope prefix-icon"></i>
                        <input type="email" id="signup-email" class="form-control" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="signup-password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock prefix-icon"></i>
                        <input type="password" id="signup-password" class="form-control" placeholder="Create a password" required>
                        <button type="button" class="password-toggle" id="signup-show-password" aria-label="Toggle password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="signup-confirm">Confirm Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock prefix-icon"></i>
                        <input type="password" id="signup-confirm" class="form-control" placeholder="Confirm your password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </form>

            <div class="signup-link" id="signupLinkContainer">
                Don't have an account? <a href="#" id="signupLink">Sign Up</a>
            </div>
            <div class="signup-link" id="loginLinkContainer" style="display:none;">
                Already have an account? <a href="#" id="loginLink">Login</a>
            </div>
        </div>

        <!-- Right side - Admin branded panel -->
        <div class="background-container" role="complementary">
            <div class="background-overlay"></div>
            <div class="background-content">
                <h2>GNHS LOST AND FOUND<br>ADMIN PORTAL</h2>
                <p>Manage found items, review student claims, and keep the school community informed.</p>

                <ul class="admin-features">
                    <li>
                        <i class="fas fa-chart-pie"></i>
                        Full dashboard analytics & reports
                    </li>
                    <li>
                        <i class="fas fa-list"></i>
                        Manage all listed found items
                    </li>
                    <li>
                        <i class="fas fa-file-alt"></i>
                        Review and approve student claims
                    </li>
                    <li>
                        <i class="fas fa-users"></i>
                        Oversee user accounts & activity
                    </li>
                </ul>

                <div class="security-note">
                    <i class="fas fa-lock"></i>
                    This portal is restricted to authorized school administrators only.
                </div>
            </div>
        </div>
    </div>

    <script>
        // ── DB-connected version: credentials validated server-side ──
        const loadingOverlay = document.getElementById('loadingOverlay');
        const errorAlert     = document.getElementById('errorAlert');
        const errorMessage   = document.getElementById('errorMessage');
        const successAlert   = document.getElementById('successAlert');
        const successMessage = document.getElementById('successMessage');

        function showError(msg) { errorMessage.textContent = msg; errorAlert.classList.add('show'); }
        function hideError()    { errorAlert.classList.remove('show'); }
        function showSuccess(msg) { successMessage.textContent = msg; successAlert.classList.add('show'); }
        function hideSuccess()    { successAlert.classList.remove('show'); }
        function hideAlerts()     { hideError(); hideSuccess(); }

        // Toggle views
        function showLoginView() {
            hideAlerts();
            document.getElementById('admin-login-form').style.display = 'block';
            document.getElementById('admin-signup-form').style.display = 'none';
            document.getElementById('loginHeader').style.display = 'block';
            document.getElementById('signupHeader').style.display = 'none';
            document.getElementById('signupLinkContainer').style.display = 'block';
            document.getElementById('loginLinkContainer').style.display = 'none';
        }
        function showSignupView() {
            hideAlerts();
            document.getElementById('admin-login-form').style.display = 'none';
            document.getElementById('admin-signup-form').style.display = 'block';
            document.getElementById('loginHeader').style.display = 'none';
            document.getElementById('signupHeader').style.display = 'block';
            document.getElementById('signupLinkContainer').style.display = 'none';
            document.getElementById('loginLinkContainer').style.display = 'block';
        }

        document.getElementById('signupLink').addEventListener('click', (e) => { e.preventDefault(); showSignupView(); });
        document.getElementById('loginLink').addEventListener('click', (e) => { e.preventDefault(); showLoginView(); });

        // Password toggles
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('admin-password');
            const icon  = this.querySelector('i');
            const isPwd = input.type === 'password';
            input.type     = isPwd ? 'text' : 'password';
            icon.className = isPwd ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
        document.getElementById('signup-show-password').addEventListener('click', function () {
            const input = document.getElementById('signup-password');
            const icon  = this.querySelector('i');
            const isPwd = input.type === 'password';
            input.type     = isPwd ? 'text' : 'password';
            icon.className = isPwd ? 'fas fa-eye-slash' : 'fas fa-eye';
        });

        // Auto-fill & logo fallback
        window.addEventListener('DOMContentLoaded', () => {
            const remembered = localStorage.getItem('admin_id');
            if (remembered) {
                document.getElementById('admin-id').value = remembered;
                document.getElementById('remember-admin').checked = true;
            }
            const logoImg = document.getElementById('logoImg');
            logoImg.addEventListener('error', () => {
                logoImg.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiByeD0iMTIiIGZpbGw9IiMxNTY1QzAiLz4KPHRleHQgeD0iNTAiIHk9IjU1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMzgiIGZvbnQtd2VpZ2h0PSJib2xkIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSI+R05IUzwvdGV4dD4KPC9zdmc+';
            });
        });

        // ── LOGIN  (POST to auth_admin.php) ──────────────────────────
        document.getElementById('admin-login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlerts();
            const adminId    = document.getElementById('admin-id').value.trim();
            const password   = document.getElementById('admin-password').value;
            const rememberMe = document.getElementById('remember-admin').checked;

            if (!adminId || !password) { showError('Please fill in both fields.'); return; }

            const fd = new FormData();
            fd.append('action',   'login');
            fd.append('admin_id', adminId);
            fd.append('password', password);

            try {
                const res  = await fetch('auth_admin.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    loadingOverlay.style.display = 'flex';
                    rememberMe ? localStorage.setItem('admin_id', adminId) : localStorage.removeItem('admin_id');
                    setTimeout(() => { window.location.href = data.redirect || 'admin.php'; }, 1500);
                } else {
                    showError(data.message || 'Invalid admin ID or password. Please try again.');
                }
            } catch (err) {
                showError('Connection error. Please try again.');
            }
        });

        // ── SIGNUP  (POST to auth_admin.php) ─────────────────────────
        document.getElementById('admin-signup-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlerts();
            const fullname = document.getElementById('signup-fullname').value.trim();
            const adminId  = document.getElementById('signup-adminid').value.trim();
            const email    = document.getElementById('signup-email').value.trim();
            const password = document.getElementById('signup-password').value;
            const confirm  = document.getElementById('signup-confirm').value;

            if (!fullname || !adminId || !email || !password || !confirm) {
                showError('Please fill in all fields.'); return;
            }
            if (password.length < 6) {
                showError('Password must be at least 6 characters.'); return;
            }
            if (password !== confirm) {
                showError('Passwords do not match.'); return;
            }

            const fd = new FormData();
            fd.append('action',   'signup');
            fd.append('fullname', fullname);
            fd.append('admin_id', adminId);
            fd.append('email',    email);
            fd.append('password', password);
            fd.append('confirm',  confirm);

            try {
                const res  = await fetch('auth_admin.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    showSuccess('Admin account created successfully!');
                    document.getElementById('admin-signup-form').reset();
                    setTimeout(() => {
                        showLoginView();
                        document.getElementById('admin-id').value = data.adminId || adminId;
                        showSuccess('Account created! Please login with your new credentials.');
                    }, 1500);
                } else {
                    showError(data.message || 'Registration failed. Please try again.');
                }
            } catch (err) {
                showError('Connection error. Please try again.');
            }
        });

        // Forgot password
        document.getElementById('forgotPassword').addEventListener('click', (e) => {
            e.preventDefault();
            alert('Please contact your system administrator to reset your password.');
        });
    </script>
</body>
</html>
