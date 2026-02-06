<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../../funcs.php';

// 簡易なAPI: POST lecture_id, status
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$lecture_id = isset($_POST['lecture_id']) ? (int)$_POST['lecture_id'] : 0;
$status = $_POST['status'] ?? '';
$allowed = ['in_progress','completed'];
if ($lecture_id <= 0 || !in_array($status, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid parameters']);
    exit;
}

try {
    $pdo = db_conn();

    // 既存行があるか確認
    $st = $pdo->prepare('SELECT id FROM lms_user_lecture_progress WHERE user_id = ? AND lecture_id = ? LIMIT 1');
    $st->execute([$user_id, $lecture_id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);

    $now = date('Y-m-d H:i:s');
    if ($row) {
        $id = (int)$row['id'];
        $up = $pdo->prepare('UPDATE lms_user_lecture_progress SET status = ?, updated_at = ? WHERE id = ?');
        $up->execute([$status, $now, $id]);
    } else {
        $ins = $pdo->prepare('INSERT INTO lms_user_lecture_progress (user_id, lecture_id, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?)');
        $ins->execute([$user_id, $lecture_id, $status, $now, $now]);
    }

    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
