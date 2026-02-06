<?php
// タスク更新API
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();

header('Content-Type: application/json; charset=utf-8');

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'ログインが必要です']);
    exit;
}

// POSTデータを取得
$taskId = (int)($_POST['task_id'] ?? 0);
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$taskType = $_POST['task_type'] ?? 'one_time';
$estimatedMinutes = $_POST['estimated_minutes'] ? (int)$_POST['estimated_minutes'] : null;
$priority = $_POST['priority'] ?? 'medium';
// 日付フィールドは空文字列の場合はNULLに変換
$dueDate = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
$targetCount = $_POST['target_count'] ? (int)$_POST['target_count'] : null;
$routineStartDate = !empty($_POST['routine_start_date']) ? $_POST['routine_start_date'] : null;
$routineEndDate = !empty($_POST['routine_end_date']) ? $_POST['routine_end_date'] : null;
$routineFrequency = !empty($_POST['routine_frequency']) ? $_POST['routine_frequency'] : null;

// バリデーション
if (!$taskId || !$title) {
    echo json_encode(['success' => false, 'message' => 'タスクIDとタイトルは必須です']);
    exit;
}

try {
    // タスクの所有者確認（メンタリングセッション経由）
    $stmt = $pdo->prepare("
        SELECT t.id, t.mentoring_session_id, ms.user_id
        FROM lms_action_tasks t
        INNER JOIN mentoring_sessions ms ON ms.id = t.mentoring_session_id
        WHERE t.id = :task_id
    ");
    $stmt->execute([':task_id' => $taskId]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        echo json_encode(['success' => false, 'message' => 'タスクが見つかりません']);
        exit;
    }

    // メンタリングセッションの受講生IDと一致するかチェック
    if ((int)$task['user_id'] !== $userId) {
        echo json_encode(['success' => false, 'message' => '権限がありません（セッションID: ' . $task['mentoring_session_id'] . ', ユーザーID: ' . $task['user_id'] . ' vs ' . $userId . '）']);
        exit;
    }

    // タスクを更新
    $stmt = $pdo->prepare("
        UPDATE lms_action_tasks
        SET
            title = :title,
            description = :description,
            task_type = :task_type,
            estimated_minutes = :estimated_minutes,
            priority = :priority,
            due_date = :due_date,
            target_count = :target_count,
            routine_start_date = :routine_start_date,
            routine_end_date = :routine_end_date,
            routine_frequency = :routine_frequency,
            updated_at = NOW()
        WHERE id = :task_id
    ");

    $result = $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':task_type' => $taskType,
        ':estimated_minutes' => $estimatedMinutes,
        ':priority' => $priority,
        ':due_date' => $dueDate,
        ':target_count' => $targetCount,
        ':routine_start_date' => $routineStartDate,
        ':routine_end_date' => $routineEndDate,
        ':routine_frequency' => $routineFrequency,
        ':task_id' => $taskId
    ]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'タスクを更新しました']);
    } else {
        echo json_encode(['success' => false, 'message' => '更新に失敗しました']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました: ' . $e->getMessage()]);
}
