<?php
// ============================================================
//  api_items.php  –  Found Items CRUD API
//  Called by students.php and admin.php via fetch()
//  Accepts GET (list) and POST (add / edit / delete)
// ============================================================

$portal = $_GET['portal'] ?? $_POST['portal'] ?? '';
if ($portal === 'student') {
    session_name('gnhs_student');
} else {
    // Fallback: check HTTP_REFERER for backwards compatibility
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

$method = $_SERVER['REQUEST_METHOD'];

// ── LIST items (GET) ─────────────────────────────────────────
if ($method === 'GET') {
    $status = $_GET['status'] ?? null;

    if ($status) {
        $stmt = $conn->prepare(
            "SELECT i.*, s.username AS reporter
             FROM items i
             LEFT JOIN students s ON i.reported_by = s.id
             WHERE i.status = ?
             ORDER BY i.created_at DESC"
        );
        $stmt->bind_param('s', $status);
    } else {
        $stmt = $conn->prepare(
            "SELECT i.*, s.username AS reporter
             FROM items i
             LEFT JOIN students s ON i.reported_by = s.id
             ORDER BY i.created_at DESC"
        );
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

// ── POST actions ─────────────────────────────────────────────
$action = $_POST['action'] ?? '';

// Helper: handle uploaded image file
function handleImageUpload($fileKey = 'image') {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file = $_FILES[$fileKey];
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!in_array($file['type'], $allowed)) {
        return null;
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'item_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $filename;
    }
    return null;
}

// ADD item (admin or student reporting)
if ($action === 'add') {
    if (empty($_SESSION['loggedIn'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated.']); exit;
    }
    $name        = trim($_POST['name']        ?? '');
    $category    = trim($_POST['category']    ?? '');
    $location    = trim($_POST['location']    ?? '');
    $found_date  = trim($_POST['found_date']  ?? '');
    $description = trim($_POST['description'] ?? '');
    $reportedBy  = ($_SESSION['userType'] === 'student') ? (int)$_SESSION['userId'] : null;
    $imagePath   = handleImageUpload('image');

    if (!$name || !$category || !$location || !$found_date) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']); exit;
    }

    $status = ($_SESSION['userType'] === 'student') ? 'reported' : 'available';

    $stmt = $conn->prepare(
        "INSERT INTO items (name, category, location, found_date, description, image_path, reported_by, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('ssssssis', $name, $category, $location, $found_date, $description, $imagePath, $reportedBy, $status);
    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        $stmt->close();
        echo json_encode(['success' => true, 'message' => 'Item reported successfully.', 'id' => $newId, 'image_path' => $imagePath]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to save item.']);
    }
    exit;
}

// EDIT item (admin only)
if ($action === 'edit') {
    if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
    }
    $id       = (int)($_POST['id']       ?? 0);
    $name     = trim($_POST['name']     ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $status   = trim($_POST['status']   ?? 'available');
    $imagePath = handleImageUpload('image');

    if (!$id || !$name) {
        echo json_encode(['success' => false, 'message' => 'Missing item data.']); exit;
    }

    if ($imagePath) {
        // Delete old image if exists
        $old = $conn->prepare("SELECT image_path FROM items WHERE id=?");
        $old->bind_param('i', $id);
        $old->execute();
        $oldRow = $old->get_result()->fetch_assoc();
        $old->close();
        if ($oldRow && $oldRow['image_path'] && file_exists(__DIR__ . '/' . $oldRow['image_path'])) {
            unlink(__DIR__ . '/' . $oldRow['image_path']);
        }

        $stmt = $conn->prepare(
            "UPDATE items SET name=?, category=?, location=?, status=?, image_path=? WHERE id=?"
        );
        $stmt->bind_param('sssssi', $name, $category, $location, $status, $imagePath, $id);
    } else {
        $stmt = $conn->prepare(
            "UPDATE items SET name=?, category=?, location=?, status=? WHERE id=?"
        );
        $stmt->bind_param('ssssi', $name, $category, $location, $status, $id);
    }
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Item updated.' : 'Update failed.', 'image_path' => $imagePath]);
    exit;
}

// UPDATE STATUS (admin only - used for approve/reject reports)
if ($action === 'update_status') {
    if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    
    if (!$id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Missing data.']); exit;
    }
    
    $stmt = $conn->prepare("UPDATE items SET status=? WHERE id=?");
    $stmt->bind_param('si', $status, $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Status updated.' : 'Update failed.']);
    exit;
}

// DELETE item (admin only)
if ($action === 'delete') {
    if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { echo json_encode(['success' => false, 'message' => 'Missing item ID.']); exit; }

    // Delete associated image file
    $old = $conn->prepare("SELECT image_path FROM items WHERE id=?");
    $old->bind_param('i', $id);
    $old->execute();
    $oldRow = $old->get_result()->fetch_assoc();
    $old->close();
    if ($oldRow && $oldRow['image_path'] && file_exists(__DIR__ . '/' . $oldRow['image_path'])) {
        unlink(__DIR__ . '/' . $oldRow['image_path']);
    }

    $stmt = $conn->prepare("DELETE FROM items WHERE id=?");
    $stmt->bind_param('i', $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Item deleted.' : 'Delete failed.']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
