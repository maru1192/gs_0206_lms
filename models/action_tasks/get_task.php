<?php
/**
 * タスク詳細取得API
 */

session_start();
require_once __DIR__ . '/../../funcs.php';
sschk();

header('Content-Type: application/json');

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'ログインが必要です']);
    exit;
}

$taskId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$taskId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'タスクIDが必要です']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT
            at.*,
            ms.id as session_id
        FROM lms_action_tasks at
        LEFT JOIN mentoring_sessions ms ON ms.id = at.mentoring_session_id
        WHERE at.id = :id AND at.user_id = :user_id
    ");
    $stmt->execute([':id' => $taskId, ':user_id' => $userId]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'タスクが見つかりません']);
        exit;
    }

    // due_dateをdatetime-local形式に変換
    if ($task['due_date']) {
        $task['due_date'] = date('Y-m-d\TH:i', strtotime($task['due_date']));
    }

    echo json_encode(['success' => true, 'task' => $task]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました']);
}
