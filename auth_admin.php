<?php
// ============================================================
//  auth_admin.php  –  Admin Login & Signup API
//  Called by admin_login.php via fetch()
//  Returns JSON  { success, message, adminId?, redirect? }
// ============================================================

session_name('gnhs_admin');
session_start();
header('Content-Type: application/json');
require_once 'db.php';

$action = $_POST['action'] ?? '';

// ── LOGIN ────────────────────────────────────────────────────
if ($action === 'login') {
    $adminId  = trim($_POST['admin_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$adminId || !$password) {
        echo json_encode(['success' => false, 'message' => 'Please fill in both fields.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, fullname, password FROM admins WHERE admin_id = ?");
    $stmt->bind_param('s', $adminId);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin  = $result->fetch_assoc();
    $stmt->close();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['loggedIn']  = true;
        $_SESSION['userType']  = 'admin';
        $_SESSION['adminDbId'] = $admin['id'];
        $_SESSION['adminId']   = $adminId;
        $_SESSION['fullname']  = $admin['fullname'];
        echo json_encode(['success' => true, 'message' => 'Login successful.', 'adminId' => $adminId, 'redirect' => 'admin.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid admin ID or password. Please try again.']);
    }
    exit;
}

// ── SIGNUP ───────────────────────────────────────────────────
if ($action === 'signup') {
    $fullname = trim($_POST['fullname'] ?? '');
    $adminId  = trim($_POST['admin_id'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';

    if (!$fullname || !$adminId || !$email || !$password || !$confirm) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
        exit;
    }
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        exit;
    }
    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM admins WHERE admin_id = ? OR email = ?");
    $stmt->bind_param('ss', $adminId, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Admin ID or email already taken. Please choose another.']);
        exit;
    }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO admins (fullname, admin_id, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $fullname, $adminId, $email, $hash);

    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['success' => true, 'message' => 'Admin account created successfully!', 'adminId' => $adminId]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
