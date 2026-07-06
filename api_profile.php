<?php
// ============================================================
//  api_profile.php  –  Current user profile (GET = fetch, POST = update)
//  Works for both students and admins
// ============================================================

$portal = $_GET['portal'] ?? $_POST['portal'] ?? '';
if ($portal === 'student') {
    session_name('gnhs_student');
} else {
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    if (strpos($ref, 'students.php') !== false || strpos($ref, 'index.php') !== false) {
        session_name('gnhs_student');
    } else {
        session_name('gnhs_admin');
    }
}
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    session_write_close();
}
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
require_once 'db.php';

if (empty($_SESSION['loggedIn'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']); exit;
}

$isAdmin = $_SESSION['userType'] === 'admin';

// ── GET: return current user data ────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($isAdmin) {
        $stmt = $conn->prepare("SELECT fullname, admin_id, email FROM admins WHERE id = ?");
        $stmt->bind_param('i', $_SESSION['adminDbId']);
    } else {
        $stmt = $conn->prepare("SELECT fullname, username, email, grade FROM students WHERE id = ?");
        $stmt->bind_param('i', $_SESSION['userId']);
    }
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    echo json_encode(['success' => true, 'user' => $user]);
    exit;
}

// ── POST: update profile ─────────────────────────────────────
$action   = $_POST['action'] ?? '';
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';

if ($action !== 'update') {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']); exit;
}

if ($isAdmin) {
    $id = (int)$_SESSION['adminDbId'];
    if ($password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE admins SET fullname=?, email=?, password=? WHERE id=?");
        $stmt->bind_param('sssi', $fullname, $email, $hash, $id);
    } else {
        $stmt = $conn->prepare("UPDATE admins SET fullname=?, email=? WHERE id=?");
        $stmt->bind_param('ssi', $fullname, $email, $id);
    }
} else {
    $id    = (int)$_SESSION['userId'];
    $grade = trim($_POST['grade'] ?? '');
    if ($password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE students SET fullname=?, email=?, grade=?, password=? WHERE id=?");
        $stmt->bind_param('ssssi', $fullname, $email, $grade, $hash, $id);
    } else {
        $stmt = $conn->prepare("UPDATE students SET fullname=?, email=?, grade=? WHERE id=?");
        $stmt->bind_param('sssi', $fullname, $email, $grade, $id);
    }
}

if ($stmt->execute()) {
    // Update session fullname
    $_SESSION['fullname'] = $fullname;
    $stmt->close();
    echo json_encode(['success' => true, 'message' => 'Profile saved successfully!']);
} else {
    $stmt->close();
    echo json_encode(['success' => false, 'message' => 'Save failed. Email may already be in use.']);
}
