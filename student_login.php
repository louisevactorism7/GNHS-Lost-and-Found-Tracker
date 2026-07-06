<?php
// ── Session guard: redirect already-logged-in students ──────────
session_name('gnhs_student');
session_start();
if (!empty($_SESSION['loggedIn']) && $_SESSION['userType'] === 'student') {
    header('Location: students.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GNHS Lost &amp; Found - Student Login</title>
    <meta name="description" content="Student login portal for GNHS Lost &amp; Found Tracker.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        
        .container {
            display: flex;
            width: 100%;
            height: 100vh;
        }
        
        /* Left side - Login Form */
        .login-container {
            width: 40%;
            min-width: 400px;
            background-color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.05);
            z-index: 2;
        }
        
        /* Right side - Background Image */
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
        
        .background-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(21, 101, 192, 0.85);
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
        
        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .logo-img {
            height: 50px;
            width: auto;
            margin-right: 15px;
            object-fit: contain;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: #1565c0;
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 8px;
        }
        
        .header p {
            color: #666;
            font-size: 15px;
        }
        
        /* Student role badge */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(21, 101, 192, 0.08);
            color: #1565c0;
            border: 1px solid rgba(21, 101, 192, 0.2);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            width: fit-content;
        }

        /* Inline error alert */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 10px;
        }
        .alert-error {
            background: rgba(239,68,68,0.08);
            color: #dc2626;
            border: 1px solid rgba(239,68,68,0.2);
        }
        .alert-success {
            background: rgba(16,185,129,0.08);
            color: #059669;
            border: 1px solid rgba(16,185,129,0.2);
        }
        .alert.show { display: flex; }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            color: #aaa;
            font-size: 13px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }

        /* Switch-role button */
        .switch-role-btn {
            width: 100%;
            padding: 13px;
            background: white;
            color: #555;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        .switch-role-btn:hover {
            background: #f5f5f5;
            border-color: #bbb;
            color: #333;
        }
        
        .login-form {
            display: block;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 15px;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon .prefix-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
            z-index: 2;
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
        
        .form-control:focus {
            outline: none;
            border-color: #1565c0;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.1);
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #777;
            cursor: pointer;
            padding: 5px;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        
        .password-toggle:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
        
        .password-toggle:active {
            background-color: rgba(0, 0, 0, 0.1);
        }
        
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
        }
        
        .remember-me input {
            margin-right: 8px;
            cursor: pointer;
            accent-color: #1565c0;
        }
        
        .remember-me label {
            cursor: pointer;
        }
        
        .forgot-password {
            color: #1565c0;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
            color: #0d47a1;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background-color: #1565c0;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-login:hover { background-color: #0d47a1; }
        .btn-login:active { transform: scale(0.99); }
        
        .signup-link {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 15px;
        }
        
        .signup-link a {
            color: #1565c0;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
            color: #0d47a1;
        }
        
        .background-content h2 {
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .background-content p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* Loading overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #1565c0;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
            }
            
            .login-container {
                width: 100%;
                min-width: auto;
                padding: 40px 30px;
                min-height: 100vh;
            }
            
            .background-container {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .login-container {
                padding: 30px 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .logo-text {
                font-size: 22px;
            }
            
            .logo-img {
                height: 45px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 20px 15px;
            }
            
            .logo-text {
                font-size: 20px;
            }
            
            .logo-img {
                height: 40px;
                margin-right: 12px;
            }
            
            .header h1 {
                font-size: 22px;
            }
            
            .header p {
                font-size: 14px;
            }
            
            .form-control {
                padding: 12px 40px 12px 40px;
                font-size: 16px; /* Prevent zoom on iOS */
            }
            
            .btn-login {
                padding: 14px;
                font-size: 16px;
            }
            
            .password-toggle {
                right: 10px;
            }
        }

        @media (max-width: 350px) {
            .login-container {
                padding: 15px 10px;
            }
            
            .logo {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .logo-img {
                margin-bottom: 10px;
            }
            
            .options {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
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
        <!-- Left side - Login Form -->
        <div class="login-container">
            <div class="logo">
                <img src="logo.png" alt="GNHS Logo" class="logo-img" id="logoImg">
                <div class="logo-text">GNHS Lost &amp; Found</div>
            </div>

            <div class="role-badge">
                <i class="fas fa-user-graduate"></i>
                Student Portal
            </div>

            <!-- Login Header -->
            <div class="header" id="loginHeader">
                <h1>Welcome, Student!</h1>
                <p>Sign in to your student account to continue</p>
            </div>

            <!-- Signup Header (hidden) -->
            <div class="header" id="signupHeader" style="display:none;">
                <h1>Create Account</h1>
                <p>Register a new student account</p>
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

            <!-- Student Login Form -->
            <form id="student-login-form" novalidate>
                <div class="form-group">
                    <label for="student-username">Username</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user prefix-icon"></i>
                        <input type="text" id="student-username" class="form-control" placeholder="Enter your username" autocomplete="username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="student-password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock prefix-icon"></i>
                        <input type="password" id="student-password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" id="student-show-password" aria-label="Toggle password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember-student">
                        <label for="remember-student">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password" id="forgotPassword">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Login as Student
                </button>
            </form>

            <!-- Student Signup Form (hidden) -->
            <form id="student-signup-form" style="display:none;" novalidate>
                <div class="form-group">
                    <label for="signup-fullname">Full Name</label>
                    <div class="input-with-icon">
                        <i class="fas fa-id-card prefix-icon"></i>
                        <input type="text" id="signup-fullname" class="form-control" placeholder="Enter your full name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="signup-username">Username</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user prefix-icon"></i>
                        <input type="text" id="signup-username" class="form-control" placeholder="Choose a username" required>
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
                    <label for="signup-grade">Grade & Section</label>
                    <div class="input-with-icon">
                        <i class="fas fa-layer-group prefix-icon"></i>
                        <input type="text" id="signup-grade" class="form-control" placeholder="e.g. Grade 10 - Einstein" required>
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
        
        <!-- Right side - Background with content -->
        <div class="background-container">
            <div class="background-overlay"></div>
            <div class="background-content">
                <h2>GNHS LOST AND FOUND TRACKER</h2>
                <p>Easily report lost items and help others find their belongings. Join our community to make our school a better place for everyone.</p>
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

        // Toggle between login and signup views
        function showLoginView() {
            hideAlerts();
            document.getElementById('student-login-form').style.display = 'block';
            document.getElementById('student-signup-form').style.display = 'none';
            document.getElementById('loginHeader').style.display = 'block';
            document.getElementById('signupHeader').style.display = 'none';
            document.getElementById('signupLinkContainer').style.display = 'block';
            document.getElementById('loginLinkContainer').style.display = 'none';
        }
        function showSignupView() {
            hideAlerts();
            document.getElementById('student-login-form').style.display = 'none';
            document.getElementById('student-signup-form').style.display = 'block';
            document.getElementById('loginHeader').style.display = 'none';
            document.getElementById('signupHeader').style.display = 'block';
            document.getElementById('signupLinkContainer').style.display = 'none';
            document.getElementById('loginLinkContainer').style.display = 'block';
        }

        document.getElementById('signupLink').addEventListener('click', (e) => { e.preventDefault(); showSignupView(); });
        document.getElementById('loginLink').addEventListener('click', (e) => { e.preventDefault(); showLoginView(); });

        // Password toggles
        document.getElementById('student-show-password').addEventListener('click', function () {
            const input = document.getElementById('student-password');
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
            const remembered = localStorage.getItem('student_username');
            if (remembered) {
                document.getElementById('student-username').value = remembered;
                document.getElementById('remember-student').checked = true;
            }
            const logoImg = document.getElementById('logoImg');
            logoImg.addEventListener('error', () => {
                logoImg.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiByeD0iMTIiIGZpbGw9IiMxNTY1QzAiLz4KPHRleHQgeD0iNTAiIHk9IjU1IiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMzgiIGZvbnQtd2VpZ2h0PSJib2xkIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSI+R05IUzwvdGV4dD4KPC9zdmc+';
            });
        });

        // ── LOGIN  (POST to auth_student.php) ────────────────────────
        document.getElementById('student-login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlerts();
            const username   = document.getElementById('student-username').value.trim();
            const password   = document.getElementById('student-password').value;
            const rememberMe = document.getElementById('remember-student').checked;

            if (!username || !password) { showError('Please fill in both fields.'); return; }

            const fd = new FormData();
            fd.append('action',   'login');
            fd.append('username', username);
            fd.append('password', password);

            try {
                const res  = await fetch('auth_student.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    loadingOverlay.style.display = 'flex';
                    rememberMe ? localStorage.setItem('student_username', username) : localStorage.removeItem('student_username');
                    setTimeout(() => { window.location.href = data.redirect || 'students.php'; }, 1500);
                } else {
                    showError(data.message || 'Invalid username or password. Please try again.');
                }
            } catch (err) {
                showError('Connection error. Please try again.');
            }
        });

        // ── SIGNUP  (POST to auth_student.php) ───────────────────────
        document.getElementById('student-signup-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlerts();
            const fullname = document.getElementById('signup-fullname').value.trim();
            const username = document.getElementById('signup-username').value.trim();
            const email    = document.getElementById('signup-email').value.trim();
            const grade    = document.getElementById('signup-grade').value.trim();
            const password = document.getElementById('signup-password').value;
            const confirm  = document.getElementById('signup-confirm').value;

            if (!fullname || !username || !email || !grade || !password || !confirm) {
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
            fd.append('username', username);
            fd.append('email',    email);
            fd.append('grade',    grade);
            fd.append('password', password);
            fd.append('confirm',  confirm);

            try {
                const res  = await fetch('auth_student.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    showSuccess('Account created successfully! You can now login.');
                    document.getElementById('student-signup-form').reset();
                    setTimeout(() => {
                        showLoginView();
                        document.getElementById('student-username').value = data.username || username;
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
            alert('A password reset link will be sent to your registered email.');
        });
    </script>
</body>
</html>
