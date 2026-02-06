<?php
// 課題詳細取得API
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();

header('Content-Type: application/json; charset=utf-8');

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$assignmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($assignmentId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid assignment ID']);
    exit;
}

try {
    // 1. 課題の基本情報を取得
    $stmt = $pdo->prepare("
        SELECT
            a.*,
            aud.due_at,
            aud.available_from
        FROM assignments a
        LEFT JOIN assignment_user_deadlines aud ON aud.assignment_id = a.id AND aud.user_id = :user_id
        WHERE a.id = :assignment_id AND a.is_published = 1
    ");
    $stmt->execute([
        ':assignment_id' => $assignmentId,
        ':user_id' => $userId
    ]);
    $assignment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$assignment) {
        http_response_code(404);
        echo json_encode(['error' => 'Assignment not found']);
        exit;
    }

    // 期限のチェック
    $now = new DateTime();
    $dueAt = $assignment['due_at'] ? new DateTime($assignment['due_at']) : null;
    $daysRemaining = null;
    $isOverdue = false;

    if ($dueAt) {
        $interval = $now->diff($dueAt);
        $daysRemaining = (int)$interval->format('%r%a'); // 符号付きの日数
        $isOverdue = $daysRemaining < 0;
    }

    $assignment['days_remaining'] = $daysRemaining;
    $assignment['is_overdue'] = $isOverdue;
    $assignment['can_submit'] = !$isOverdue || $assignment['allow_late_submission'];

    // 2. 補足資料を取得
    $stmt = $pdo->prepare("
        SELECT * FROM assignment_materials
        WHERE assignment_id = :assignment_id
        ORDER BY display_order ASC, id ASC
    ");
    $stmt->execute([':assignment_id' => $assignmentId]);
    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. 提出前チェックリストを取得
    $stmt = $pdo->prepare("
        SELECT * FROM assignment_checklists
        WHERE assignment_id = :assignment_id
        ORDER BY display_order ASC, id ASC
    ");
    $stmt->execute([':assignment_id' => $assignmentId]);
    $checklists = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. 既存の提出データを取得（最新のもの）
    $stmt = $pdo->prepare("
        SELECT * FROM assignment_submissions
        WHERE assignment_id = :assignment_id AND user_id = :user_id
        ORDER BY submitted_at DESC
        LIMIT 1
    ");
    $stmt->execute([
        ':assignment_id' => $assignmentId,
        ':user_id' => $userId
    ]);
    $submission = $stmt->fetch(PDO::FETCH_ASSOC);

    $submissionData = null;
    if ($submission) {
        // 提出リンクを取得
        $stmt = $pdo->prepare("
            SELECT * FROM assignment_submission_links
            WHERE submission_id = :submission_id
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute([':submission_id' => $submission['id']]);
        $links = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 提出ファイルを取得
        $stmt = $pdo->prepare("
            SELECT * FROM assignment_submission_files
            WHERE submission_id = :submission_id
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute([':submission_id' => $submission['id']]);
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $submissionData = [
            'id' => $submission['id'],
            'submission_title' => $submission['submission_title'],
            'text_body' => $submission['text_body'],
            'comment' => $submission['comment'],
            'status' => $submission['status'],
            'is_late' => (bool)$submission['is_late'],
            'submitted_at' => $submission['submitted_at'],
            'links' => $links,
            'files' => $files
        ];

        // 再提出可能かどうか
        $assignment['can_resubmit'] = (bool)$assignment['allow_resubmission'];
    }

    // レスポンスを構築
    $response = [
        'assignment' => $assignment,
        'materials' => $materials,
        'checklists' => $checklists,
        'submission' => $submissionData
    ];

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
