<?php
// ============================================================
//  api_claims.php  –  Claims CRUD API
//  Called by students.php and admin.php via fetch()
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

$method = $_SERVER['REQUEST_METHOD'];

// ── LIST claims (GET) ────────────────────────────────────────
if ($method === 'GET') {
    if (empty($_SESSION['loggedIn'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated.']); exit;
    }

    if ($_SESSION['userType'] === 'admin') {
        // Admin sees all claims
        $stmt = $conn->prepare(
            "SELECT c.*, i.name AS item_name, s.username AS student_name
             FROM claims c
             JOIN items    i ON c.item_id    = i.id
             JOIN students s ON c.student_id = s.id
             ORDER BY c.created_at DESC"
        );
    } else {
        // Student sees only their own claims
        $sid = (int)$_SESSION['userId'];
        $stmt = $conn->prepare(
            "SELECT c.*, i.name AS item_name
             FROM claims c
             JOIN items i ON c.item_id = i.id
             WHERE c.student_id = ?
             ORDER BY c.created_at DESC"
        );
        $stmt->bind_param('i', $sid);
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

// ── POST actions ─────────────────────────────────────────────
$action = $_POST['action'] ?? '';

// SUBMIT claim (student)
if ($action === 'submit') {
    if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'student') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
    }
    $itemId    = (int)($_POST['item_id']   ?? 0);
    $reason    = trim($_POST['reason']     ?? '');
    $lossDate  = trim($_POST['loss_date']  ?? '');
    $studentId = (int)$_SESSION['userId'];

    if (!$itemId || !$reason || !$lossDate) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']); exit;
    }

    // Check duplicate claim
    $chk = $conn->prepare("SELECT id FROM claims WHERE item_id=? AND student_id=? AND status != 'denied'");
    $chk->bind_param('ii', $itemId, $studentId);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows > 0) {
        $chk->close();
        echo json_encode(['success' => false, 'message' => 'You already have an active claim for this item.']); exit;
    }
    $chk->close();

    $stmt = $conn->prepare(
        "INSERT INTO claims (item_id, student_id, reason, loss_date) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param('iiss', $itemId, $studentId, $reason, $lossDate);
    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        // Mark item as pending
        $upd = $conn->prepare("UPDATE items SET status='pending' WHERE id=? AND status='available'");
        $upd->bind_param('i', $itemId);
        $upd->execute();
        $upd->close();
        $stmt->close();
        echo json_encode(['success' => true, 'message' => 'Claim submitted successfully.', 'claim_id' => $newId]);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to submit claim.']);
    }
    exit;
}

// APPROVE claim (admin)
if ($action === 'approve') {
    if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
    }
    $claimId = (int)($_POST['claim_id'] ?? 0);
    if (!$claimId) { echo json_encode(['success' => false, 'message' => 'Missing claim ID.']); exit; }

    $stmt = $conn->prepare("UPDATE claims SET status='approved' WHERE id=?");
    $stmt->bind_param('i', $claimId);
    $stmt->execute();
    $stmt->close();

    // Mark the item as claimed
    $upd = $conn->prepare(
        "UPDATE items SET status='claimed' WHERE id=(SELECT item_id FROM claims WHERE id=?)"
    );
    $upd->bind_param('i', $claimId);
    $upd->execute();
    $upd->close();

    echo json_encode(['success' => true, 'message' => 'Claim approved.']);
    exit;
}

// DENY claim (admin)
if ($action === 'deny') {
    if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
    }
    $claimId = (int)($_POST['claim_id'] ?? 0);
    if (!$claimId) { echo json_encode(['success' => false, 'message' => 'Missing claim ID.']); exit; }

    $stmt = $conn->prepare("UPDATE claims SET status='denied' WHERE id=?");
    $stmt->bind_param('i', $claimId);
    $stmt->execute();
    $stmt->close();

    // Revert item back to available if no more active claims
    $chk = $conn->prepare(
        "SELECT COUNT(*) AS cnt FROM claims
         WHERE item_id=(SELECT item_id FROM claims WHERE id=?) AND status='pending'"
    );
    $chk->bind_param('i', $claimId);
    $chk->execute();
    $row = $chk->get_result()->fetch_assoc();
    $chk->close();
    if ($row['cnt'] == 0) {
        $upd = $conn->prepare(
            "UPDATE items SET status='available' WHERE id=(SELECT item_id FROM claims WHERE id=?) AND status='pending'"
        );
        $upd->bind_param('i', $claimId);
        $upd->execute();
        $upd->close();
    }

    echo json_encode(['success' => true, 'message' => 'Claim denied.']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
