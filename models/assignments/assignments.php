<?php
session_start();
require_once __DIR__ . '/../../funcs.php';
sschk();

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

// 課題IDを取得
$assignmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 再提出フラグ（過去の回答をプリフィルしない）
$isResubmit = isset($_GET['resubmit']) && $_GET['resubmit'] == '1';

if ($assignmentId <= 0) {
    header('Location: /gs_code/lms0128/pages/home/index.php');
    exit;
}

// ============================================
// 課題データを取得
// ============================================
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
        header('Location: /gs_code/lms0128/pages/home/index.php');
        exit;
    }

    // 期限のチェック
    $daysRemaining = null;
    $isOverdue = false;
    $deadlineBadgeClass = 'normal';
    $deadlineBadgeText = '';

    if ($assignment['due_at']) {
        $now = new DateTime();
        $dueAt = new DateTime($assignment['due_at']);
        $interval = $now->diff($dueAt);
        $daysRemaining = (int)$interval->format('%r%a');
        $isOverdue = $daysRemaining < 0;

        if ($daysRemaining < 0) {
            $deadlineBadgeClass = 'overdue';
            $deadlineBadgeText = '締切超過';
        } elseif ($daysRemaining === 0) {
            $deadlineBadgeClass = 'today';
            $deadlineBadgeText = '本日締切';
        } elseif ($daysRemaining <= 3) {
            $deadlineBadgeClass = 'urgent';
            $deadlineBadgeText = "あと{$daysRemaining}日";
        } else {
            $deadlineBadgeClass = 'normal';
            $deadlineBadgeText = "あと{$daysRemaining}日";
        }
    }

    $canSubmit = !$isOverdue || $assignment['allow_late_submission'];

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

    // 4. 既存の提出データを取得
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

    $submissionLinks = [];
    $submissionFiles = [];

    // 再提出の場合は過去の回答をプリフィルしない
    if ($isResubmit) {
        $submission = null;
    }

    if ($submission) {
        // 提出リンクを取得
        $stmt = $pdo->prepare("
            SELECT * FROM assignment_submission_links
            WHERE submission_id = :submission_id
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute([':submission_id' => $submission['id']]);
        $submissionLinks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 提出ファイルを取得
        $stmt = $pdo->prepare("
            SELECT * FROM assignment_submission_files
            WHERE submission_id = :submission_id
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute([':submission_id' => $submission['id']]);
        $submissionFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (Exception $e) {
    die('エラーが発生しました: ' . h($e->getMessage()));
}

// ファイルサイズをフォーマットする関数
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}
?>