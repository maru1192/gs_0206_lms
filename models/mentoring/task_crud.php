<?php
// タスクCRUD API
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

$action = $_POST['action'] ?? '';
$taskId = isset($_POST['task_id']) ? (int)$_POST['task_id'] : 0;

if (!$action || $taskId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid parameters']);
    exit;
}

try {
    $pdo = db_conn();

    // タスクのステータス更新
    if ($action === 'update_status') {
        $status = $_POST['status'] ?? '';
        $allowed = ['pending', 'in_progress', 'completed', 'cancelled'];

        if (!in_array($status, $allowed)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid status']);
            exit;
        }

        // タスクが自分のものか確認（mentoring_sessions経由）
        $stmt = $pdo->prepare('
            SELECT t.id
            FROM lms_action_tasks t
            INNER JOIN mentoring_sessions ms ON ms.id = t.mentoring_session_id
            WHERE t.id = ? AND ms.user_id = ?
            LIMIT 1
        ');
        $stmt->execute([$taskId, $userId]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        // ステータス更新
        $completedAt = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
        $stmt = $pdo->prepare('UPDATE lms_action_tasks SET status = ?, completed_at = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$status, $completedAt, $taskId]);

        echo json_encode(['ok' => true]);
        exit;
    }

    // タスク削除
    if ($action === 'delete') {
        // タスクが自分のものか確認（mentoring_sessions経由）
        $stmt = $pdo->prepare('
            SELECT t.id
            FROM lms_action_tasks t
            INNER JOIN mentoring_sessions ms ON ms.id = t.mentoring_session_id
            WHERE t.id = ? AND ms.user_id = ?
            LIMIT 1
        ');
        $stmt->execute([$taskId, $userId]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        // 削除
        $stmt = $pdo->prepare('DELETE FROM lms_action_tasks WHERE id = ?');
        $stmt->execute([$taskId]);

        echo json_encode(['ok' => true]);
        exit;
    }

    // 進捗更新（completed_countのインクリメント/デクリメント/直接設定）
    if ($action === 'update_progress') {
        // タスクが自分のものか確認
        $stmt = $pdo->prepare('
            SELECT t.id, t.completed_count, t.target_count, t.status
            FROM lms_action_tasks t
            INNER JOIN mentoring_sessions ms ON ms.id = t.mentoring_session_id
            WHERE t.id = ? AND ms.user_id = ?
            LIMIT 1
        ');
        $stmt->execute([$taskId, $userId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$task) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        $delta = isset($_POST['delta']) ? (int)$_POST['delta'] : 0;
        $setValue = isset($_POST['set_value']) ? (int)$_POST['set_value'] : null;

        if ($setValue !== null) {
            $newCount = max(0, $setValue);
        } else {
            $newCount = max(0, (int)$task['completed_count'] + $delta);
        }

        $targetCount = (int)$task['target_count'];
        if ($targetCount > 0) {
            $newCount = min($newCount, $targetCount);
        }

        // completed_count更新
        $newStatus = $task['status'];
        $completedAt = null;
        if ($targetCount > 0 && $newCount >= $targetCount) {
            $newStatus = 'completed';
            $completedAt = date('Y-m-d H:i:s');
        } elseif ($task['status'] === 'completed' && $newCount < $targetCount) {
            $newStatus = 'in_progress';
            $completedAt = null;
        }

        $stmt = $pdo->prepare('
            UPDATE lms_action_tasks
            SET completed_count = ?, status = ?, completed_at = ?, updated_at = NOW()
            WHERE id = ?
        ');
        $stmt->execute([$newCount, $newStatus, $completedAt, $taskId]);

        // ログ記録
        $logAction = ($newCount >= $targetCount && $targetCount > 0) ? 'complete' : 'progress';
        $stmt = $pdo->prepare('
            INSERT INTO lms_action_task_logs (task_id, user_id, action, delta_count, note, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ');
        $stmt->execute([$taskId, $userId, $logAction, $delta ?: ($setValue - (int)$task['completed_count']), null]);

        echo json_encode([
            'success' => true,
            'completed_count' => $newCount,
            'target_count' => $targetCount,
            'status' => $newStatus
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['error' => 'Unknown action']);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
