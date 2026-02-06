<?php
/**
 * ユーザービジョン保存API
 */
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'ログインが必要です']);
    exit;
}

$visionType = $_POST['vision_type'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

// バリデーション
$allowedTypes = ['career_after', 'three_year', 'one_year'];
if (!in_array($visionType, $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '無効なビジョン種別です']);
    exit;
}

try {
    // 既存レコードがあるか確認
    $stmt = $pdo->prepare("
        SELECT id FROM lms_user_visions
        WHERE user_id = :user_id AND vision_type = :vision_type
    ");
    $stmt->execute([':user_id' => $userId, ':vision_type' => $visionType]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        // 更新
        $stmt = $pdo->prepare("
            UPDATE lms_user_visions
            SET title = :title, description = :description
            WHERE id = :id
        ");
        $stmt->execute([
            ':title' => $title ?: null,
            ':description' => $description ?: null,
            ':id' => $existing['id']
        ]);
    } else {
        // 新規作成
        $stmt = $pdo->prepare("
            INSERT INTO lms_user_visions (user_id, vision_type, title, description)
            VALUES (:user_id, :vision_type, :title, :description)
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':vision_type' => $visionType,
            ':title' => $title ?: null,
            ':description' => $description ?: null
        ]);
    }

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました: ' . $e->getMessage()]);
}
