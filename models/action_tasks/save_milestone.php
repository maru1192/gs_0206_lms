<?php
/**
 * 月次マイルストーン保存API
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

$action = $_POST['action'] ?? 'save';
$milestoneId = isset($_POST['milestone_id']) ? (int)$_POST['milestone_id'] : 0;
$enrollmentId = isset($_POST['enrollment_id']) ? (int)$_POST['enrollment_id'] : 0;
$monthNumber = isset($_POST['month_number']) ? (int)$_POST['month_number'] : 0;
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$isCompleted = isset($_POST['is_completed']) ? 1 : 0;

try {
    // 受講情報の所有者確認
    if ($enrollmentId > 0) {
        $stmt = $pdo->prepare("
            SELECT id FROM lms_course_enrollments
            WHERE id = :enrollment_id AND user_id = :user_id
        ");
        $stmt->execute([':enrollment_id' => $enrollmentId, ':user_id' => $userId]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '権限がありません']);
            exit;
        }
    }

    // 完了トグル
    if ($action === 'toggle_complete' && $milestoneId > 0) {
        $stmt = $pdo->prepare("
            SELECT mm.id, mm.is_completed
            FROM lms_monthly_milestones mm
            JOIN lms_course_enrollments ce ON ce.id = mm.enrollment_id
            WHERE mm.id = :id AND ce.user_id = :user_id
        ");
        $stmt->execute([':id' => $milestoneId, ':user_id' => $userId]);
        $ms = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$ms) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '権限がありません']);
            exit;
        }

        $newStatus = $ms['is_completed'] ? 0 : 1;
        $stmt = $pdo->prepare("UPDATE lms_monthly_milestones SET is_completed = ? WHERE id = ?");
        $stmt->execute([$newStatus, $milestoneId]);

        echo json_encode(['success' => true, 'is_completed' => $newStatus]);
        exit;
    }

    // 保存（新規 or 更新）
    if ($milestoneId > 0) {
        // 更新
        $stmt = $pdo->prepare("
            SELECT mm.id
            FROM lms_monthly_milestones mm
            JOIN lms_course_enrollments ce ON ce.id = mm.enrollment_id
            WHERE mm.id = :id AND ce.user_id = :user_id
        ");
        $stmt->execute([':id' => $milestoneId, ':user_id' => $userId]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '権限がありません']);
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE lms_monthly_milestones
            SET title = :title, description = :description, is_completed = :is_completed
            WHERE id = :id
        ");
        $stmt->execute([
            ':title' => $title ?: null,
            ':description' => $description ?: null,
            ':is_completed' => $isCompleted,
            ':id' => $milestoneId
        ]);
    } else {
        // 新規作成
        if (!$enrollmentId || !$monthNumber) {
            echo json_encode(['success' => false, 'message' => '必須項目が不足しています']);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO lms_monthly_milestones (enrollment_id, month_number, title, description, is_completed)
            VALUES (:enrollment_id, :month_number, :title, :description, :is_completed)
        ");
        $stmt->execute([
            ':enrollment_id' => $enrollmentId,
            ':month_number' => $monthNumber,
            ':title' => $title ?: null,
            ':description' => $description ?: null,
            ':is_completed' => $isCompleted
        ]);
        $milestoneId = $pdo->lastInsertId();
    }

    echo json_encode(['success' => true, 'milestone_id' => $milestoneId]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました: ' . $e->getMessage()]);
}
