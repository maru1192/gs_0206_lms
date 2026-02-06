<?php
// タスク追加API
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
$sessionId = (int)($_POST['session_id'] ?? 0);
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$taskType = $_POST['task_type'] ?? 'one_time';
$estimatedMinutes = $_POST['estimated_minutes'] ? (int)$_POST['estimated_minutes'] : null;
$priority = $_POST['priority'] ?? 'medium';
$dueDate = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
$targetCount = $_POST['target_count'] ? (int)$_POST['target_count'] : null;
$routineStartDate = !empty($_POST['routine_start_date']) ? $_POST['routine_start_date'] : null;
$routineEndDate = !empty($_POST['routine_end_date']) ? $_POST['routine_end_date'] : null;
$routineFrequency = !empty($_POST['routine_frequency']) ? $_POST['routine_frequency'] : null;

// バリデーション
if (!$sessionId || !$title) {
    echo json_encode(['success' => false, 'message' => 'セッションIDとタイトルは必須です']);
    exit;
}

try {
    // セッションが自分のものか確認
    $stmt = $pdo->prepare("
        SELECT id FROM mentoring_sessions
        WHERE id = :session_id AND user_id = :user_id
    ");
    $stmt->execute([
        ':session_id' => $sessionId,
        ':user_id' => $userId
    ]);

    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '権限がありません']);
        exit;
    }

    // タスクを追加
    $stmt = $pdo->prepare("
        INSERT INTO lms_action_tasks (
            user_id,
            mentoring_session_id,
            title,
            description,
            task_type,
            estimated_minutes,
            priority,
            status,
            due_date,
            target_count,
            routine_start_date,
            routine_end_date,
            routine_frequency,
            created_at,
            updated_at
        ) VALUES (
            :user_id,
            :session_id,
            :title,
            :description,
            :task_type,
            :estimated_minutes,
            :priority,
            'pending',
            :due_date,
            :target_count,
            :routine_start_date,
            :routine_end_date,
            :routine_frequency,
            NOW(),
            NOW()
        )
    ");

    $result = $stmt->execute([
        ':user_id' => $userId,
        ':session_id' => $sessionId,
        ':title' => $title,
        ':description' => $description,
        ':task_type' => $taskType,
        ':estimated_minutes' => $estimatedMinutes,
        ':priority' => $priority,
        ':due_date' => $dueDate,
        ':target_count' => $targetCount,
        ':routine_start_date' => $routineStartDate,
        ':routine_end_date' => $routineEndDate,
        ':routine_frequency' => $routineFrequency
    ]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'タスクを追加しました']);
    } else {
        echo json_encode(['success' => false, 'message' => '追加に失敗しました']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました: ' . $e->getMessage()]);
}
