<?php
// ============================================================
//  api_students.php  –  Student Management API (admin only)
//  Called by admin.php via fetch()
// ============================================================

session_name('gnhs_admin');
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    session_write_close();
}
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
require_once 'db.php';

if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// ── LIST students (GET) ──────────────────────────────────────
if ($method === 'GET') {
    $stmt = $conn->prepare(
        "SELECT s.id, s.fullname, s.username, s.email, s.grade, s.created_at,
                COUNT(c.id) AS claims_count
         FROM students s
         LEFT JOIN claims c ON c.student_id = s.id
         GROUP BY s.id
         ORDER BY s.created_at DESC"
    );
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

$action = $_POST['action'] ?? '';

// ADD student (admin adding manually)
if ($action === 'add') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');   // used as student "ID" displayed
    $grade    = trim($_POST['grade']    ?? '');
    $email    = trim($_POST['email']    ?? '');

    if (!$fullname || !$username || !$grade || !$email) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']); exit;
    }

    // Check duplicate
    $chk = $conn->prepare("SELECT id FROM students WHERE username=? OR email=?");
    $chk->bind_param('ss', $username, $email);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows > 0) {
        $chk->close();
        echo json_encode(['success' => false, 'message' => 'Username or email already exists.']); exit;
    }
    $chk->close();

    // Default password = "changeme" (student must reset)
    $hash = password_hash('changeme', PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO students (fullname, username, email, grade, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $fullname, $username, $email, $grade, $hash);
    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        $stmt->close();
        echo json_encode(['success' => true, 'message' => "Student \"$fullname\" added. Default password: changeme", 'id' => $newId]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to add student.']);
    }
    exit;
}

// EDIT student
if ($action === 'edit') {
    $id       = (int)($_POST['id']       ?? 0);
    $fullname = trim($_POST['fullname'] ?? '');
    $grade    = trim($_POST['grade']    ?? '');
    $email    = trim($_POST['email']    ?? '');

    if (!$id || !$fullname || !$email) {
        echo json_encode(['success' => false, 'message' => 'Missing data.']); exit;
    }

    $stmt = $conn->prepare("UPDATE students SET fullname=?, grade=?, email=? WHERE id=?");
    $stmt->bind_param('sssi', $fullname, $grade, $email, $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Student updated.' : 'Update failed.']);
    exit;
}

// DELETE student
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { echo json_encode(['success' => false, 'message' => 'Missing student ID.']); exit; }

    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param('i', $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Student deleted.' : 'Delete failed.']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
