<?php
// 次週の目標更新API
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);
if (!$userId) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$sessionId = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;
$goal = isset($_POST['goal']) ? trim($_POST['goal']) : '';

if ($sessionId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid session_id']);
    exit;
}

try {
    $pdo = db_conn();

    // セッションが自分のものか確認
    $stmt = $pdo->prepare('SELECT id FROM mentoring_sessions WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$sessionId, $userId]);
    if (!$stmt->fetch()) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // 目標を更新
    $stmt = $pdo->prepare('UPDATE mentoring_sessions SET next_week_goal = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([$goal, $sessionId]);

    echo json_encode([
        'ok' => true,
        'goal' => $goal
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
