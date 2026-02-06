<?php
/**
 * 目標保存API
 * POST: goal_type, title, description, target_year, target_month
 * PUT相当: 上記 + goal_id
 * DELETE相当: action=delete, goal_id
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
$goalId = (int)($_POST['goal_id'] ?? 0);

try {
    if ($action === 'delete' && $goalId) {
        // 削除（自分の目標のみ）
        $stmt = $pdo->prepare("DELETE FROM lms_user_goals WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $goalId, ':user_id' => $userId]);
        echo json_encode(['success' => true, 'message' => '目標を削除しました']);
        exit;
    }

    // バリデーション
    $goalType = $_POST['goal_type'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $targetYear = (int)($_POST['target_year'] ?? date('Y'));
    $targetMonth = !empty($_POST['target_month']) ? (int)$_POST['target_month'] : null;

    if (!in_array($goalType, ['yearly', 'half_year', 'monthly'])) {
        echo json_encode(['success' => false, 'message' => '目標種別が不正です']);
        exit;
    }

    if ($title === '') {
        echo json_encode(['success' => false, 'message' => '目標タイトルを入力してください']);
        exit;
    }

    if ($goalId) {
        // 更新
        $stmt = $pdo->prepare("
            UPDATE lms_user_goals
            SET goal_type = :goal_type,
                title = :title,
                description = :description,
                target_year = :target_year,
                target_month = :target_month
            WHERE id = :id AND user_id = :user_id
        ");
        $stmt->execute([
            ':goal_type' => $goalType,
            ':title' => $title,
            ':description' => $description,
            ':target_year' => $targetYear,
            ':target_month' => $targetMonth,
            ':id' => $goalId,
            ':user_id' => $userId
        ]);
        echo json_encode(['success' => true, 'message' => '目標を更新しました', 'goal_id' => $goalId]);
    } else {
        // 新規作成
        $stmt = $pdo->prepare("
            INSERT INTO lms_user_goals (user_id, goal_type, title, description, target_year, target_month)
            VALUES (:user_id, :goal_type, :title, :description, :target_year, :target_month)
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':goal_type' => $goalType,
            ':title' => $title,
            ':description' => $description,
            ':target_year' => $targetYear,
            ':target_month' => $targetMonth
        ]);
        $newId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'message' => '目標を追加しました', 'goal_id' => $newId]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'エラー: ' . $e->getMessage()]);
}
