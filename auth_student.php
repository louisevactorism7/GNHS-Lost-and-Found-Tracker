<?php
// ============================================================
//  auth_student.php  –  Student Login & Signup API
//  Called by index.php via fetch()
//  Returns JSON  { success, message, username?, redirect? }
// ============================================================

session_name('gnhs_student');
session_start();
header('Content-Type: application/json');
require_once 'db.php';

$action = $_POST['action'] ?? '';

// ── LOGIN ────────────────────────────────────────────────────
if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        echo json_encode(['success' => false, 'message' => 'Please fill in both fields.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, fullname, password FROM students WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    if ($student && password_verify($password, $student['password'])) {
        $_SESSION['loggedIn']  = true;
        $_SESSION['userType']  = 'student';
        $_SESSION['userId']    = $student['id'];
        $_SESSION['username']  = $username;
        $_SESSION['fullname']  = $student['fullname'];
        echo json_encode(['success' => true, 'message' => 'Login successful.', 'username' => $username, 'redirect' => 'students.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password. Please try again.']);
    }
    exit;
}

// ── SIGNUP ───────────────────────────────────────────────────
if ($action === 'signup') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $grade    = trim($_POST['grade']    ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';

    if (!$fullname || !$username || !$email || !$grade || !$password || !$confirm) {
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

    // Check for duplicate username / email
    $stmt = $conn->prepare("SELECT id FROM students WHERE username = ? OR email = ?");
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Username or email already taken. Please choose another.']);
        exit;
    }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO students (fullname, username, email, grade, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $fullname, $username, $email, $grade, $hash);

    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['success' => true, 'message' => 'Account created successfully! You can now login.', 'username' => $username]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
