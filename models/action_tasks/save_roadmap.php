<?php
/**
 * ロードマップ保存API
 * POST: step_number, title, description, target_date, goal_id
 * PUT相当: 上記 + step_id
 * DELETE相当: action=delete, step_id
 * 完了切替: action=toggle_complete, step_id
 */

session_start();
require_once __DIR__ . '/../../funcs.php';
sschk();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '不正なリクエストです']);
    exit;
}

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'ログインが必要です']);
    exit;
}

$action = $_POST['action'] ?? 'save';
$stepId = (int)($_POST['step_id'] ?? 0);

try {
    if ($action === 'delete' && $stepId) {
        $stmt = $pdo->prepare("DELETE FROM lms_user_roadmap_steps WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $stepId, ':user_id' => $userId]);
        echo json_encode(['success' => true, 'message' => 'ステップを削除しました']);
        exit;
    }

    if ($action === 'toggle_complete' && $stepId) {
        $stmt = $pdo->prepare("
            UPDATE lms_user_roadmap_steps
            SET is_completed = NOT is_completed
            WHERE id = :id AND user_id = :user_id
        ");
        $stmt->execute([':id' => $stepId, ':user_id' => $userId]);
        echo json_encode(['success' => true, 'message' => 'ステータスを更新しました']);
        exit;
    }

    // バリデーション
    $stepNumber = (int)($_POST['step_number'] ?? 1);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $targetDate = $_POST['target_date'] ?? null;
    $goalId = !empty($_POST['goal_id']) ? (int)$_POST['goal_id'] : null;
    $sortOrder = (int)($_POST['sort_order'] ?? 0);

    if ($title === '') {
        echo json_encode(['success' => false, 'message' => 'ステップタイトルを入力してください']);
        exit;
    }

    if ($stepId) {
        // 更新
        $stmt = $pdo->prepare("
            UPDATE lms_user_roadmap_steps
            SET goal_id = :goal_id,
                step_number = :step_number,
                title = :title,
                description = :description,
                target_date = :target_date,
                sort_order = :sort_order
            WHERE id = :id AND user_id = :user_id
        ");
        $stmt->execute([
            ':goal_id' => $goalId,
            ':step_number' => $stepNumber,
            ':title' => $title,
            ':description' => $description,
            ':target_date' => $targetDate ?: null,
            ':sort_order' => $sortOrder,
            ':id' => $stepId,
            ':user_id' => $userId
        ]);
        echo json_encode(['success' => true, 'message' => 'ステップを更新しました', 'step_id' => $stepId]);
    } else {
        // 新規作成
        $stmt = $pdo->prepare("
            INSERT INTO lms_user_roadmap_steps (user_id, goal_id, step_number, title, description, target_date, sort_order)
            VALUES (:user_id, :goal_id, :step_number, :title, :description, :target_date, :sort_order)
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':goal_id' => $goalId,
            ':step_number' => $stepNumber,
            ':title' => $title,
            ':description' => $description,
            ':target_date' => $targetDate ?: null,
            ':sort_order' => $sortOrder
        ]);
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'ステップを追加しました', 'step_id' => $newId]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'エラー: ' . $e->getMessage()]);
}
