<?php
session_start();
require_once __DIR__ . '/../../funcs.php';
sschk();

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

// 課題IDを取得
$assignmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($assignmentId <= 0) {
    header('Location: /gs_code/lms0128/pages/home/index.php');
    exit;
}

// ============================================
// ヘルパー関数
// ============================================

/**
 * スコアから総合評価を計算
 */
function calculateGrade($score) {
    if ($score === null) return null;
    if ($score >= 90) return 'A';
    if ($score >= 80) return 'B';
    if ($score >= 70) return 'C';
    if ($score >= 60) return 'D';
    return 'E';
}

/**
 * 評価のラベルを取得
 */
function getGradeLabel($grade) {
    $labels = [
        'A' => '合格',
        'B' => '合格',
        'C' => '合格',
        'D' => '条件付き合格',
        'E' => '要改善'
    ];
    return $labels[$grade] ?? '';
}

/**
 * ステータスの日本語表示を取得
 */
function getStatusLabel($status) {
    $labels = [
        'draft' => '下書き',
        'submitted' => '提出済',
        'reviewing' => '確認中',
        'passed' => '合格',
        'rework' => '差し戻し',
        'rejected' => '不合格'
    ];
    return $labels[$status] ?? $status;
}

/**
 * ステータスのサブラベルを取得
 */
function getStatusSubLabel($status) {
    $labels = [
        'submitted' => '確認待ち',
        'reviewing' => '講師確認中',
        'rework' => '再提出依頼'
    ];
    return $labels[$status] ?? '';
}

/**
 * コメントタイプのバッジを取得
 */
function getCommentTypeBadge($type) {
    $badges = [
        'review' => null,
        'rework' => ['label' => '再提出', 'class' => 'badge-rework'],
        'passed' => ['label' => '合格', 'class' => 'badge-passed'],
        'rejected' => ['label' => '不合格', 'class' => 'badge-rejected']
    ];
    return $badges[$type] ?? null;
}

/**
 * ファイルサイズをフォーマット
 */
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

// ============================================
// データ取得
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

    // 2. 補足資料を取得
    $stmt = $pdo->prepare("
        SELECT * FROM assignment_materials
        WHERE assignment_id = :assignment_id
        ORDER BY display_order ASC, id ASC
    ");
    $stmt->execute([':assignment_id' => $assignmentId]);
    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. 全ての提出履歴を取得（古い順でバージョン番号を付与）
    $stmt = $pdo->prepare("
        SELECT
            s.*,
            CONCAT(u.name_sei, ' ', u.name_mei) as reviewer_name
        FROM assignment_submissions s
        LEFT JOIN user_table u ON u.id = s.reviewer_id
        WHERE s.assignment_id = :assignment_id AND s.user_id = :user_id
        ORDER BY s.submitted_at ASC
    ");
    $stmt->execute([
        ':assignment_id' => $assignmentId,
        ':user_id' => $userId
    ]);
    $allSubmissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // バージョン番号を付与
    $submissions = [];
    foreach ($allSubmissions as $index => $sub) {
        $sub['version'] = $index;
        $sub['version_label'] = 'v' . $index;
        $submissions[] = $sub;
    }

    // 最新の提出を取得
    $latestSubmission = !empty($submissions) ? $submissions[count($submissions) - 1] : null;

    // 4. 各提出に紐づくリンク・ファイルを取得
    $submissionDetails = [];
    foreach ($submissions as $sub) {
        $subId = $sub['id'];

        // リンク取得
        $stmt = $pdo->prepare("
            SELECT * FROM assignment_submission_links
            WHERE submission_id = :submission_id
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute([':submission_id' => $subId]);
        $links = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ファイル取得
        $stmt = $pdo->prepare("
            SELECT * FROM assignment_submission_files
            WHERE submission_id = :submission_id
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute([':submission_id' => $subId]);
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $submissionDetails[$subId] = [
            'links' => $links,
            'files' => $files
        ];
    }

    // 5. 講師コメント履歴を取得（新しい順）
    $reviewComments = [];
    if (!empty($submissions)) {
        $submissionIds = array_column($submissions, 'id');
        $placeholders = implode(',', array_fill(0, count($submissionIds), '?'));

        $stmt = $pdo->prepare("
            SELECT
                rc.*,
                m.name as reviewer_name,
                m.icon_path as reviewer_icon
            FROM assignment_review_comments rc
            LEFT JOIN mentoring__mentors m ON m.id = rc.reviewer_id
            WHERE rc.submission_id IN ($placeholders)
            ORDER BY rc.created_at DESC
        ");
        $stmt->execute($submissionIds);
        $reviewComments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5-2. コメントをsubmission_idでグループ化
    $commentsBySubmission = [];
    foreach ($reviewComments as $comment) {
        $subId = $comment['submission_id'];
        if (!isset($commentsBySubmission[$subId])) {
            $commentsBySubmission[$subId] = [];
        }
        $commentsBySubmission[$subId][] = $comment;
    }

    // 6. 次にやることの判定
    $nextAction = [
        'message' => '',
        'button' => null,
        'class' => ''
    ];

    if (empty($submissions)) {
        // 未提出
        $nextAction = [
            'message' => 'この課題は未提出です。',
            'button' => [
                'label' => '課題を提出する',
                'url' => '/gs_code/lms0128/pages/assignments/index.php?id=' . $assignmentId
            ],
            'class' => 'status-not-submitted'
        ];
    } else {
        $status = $latestSubmission['status'];
        switch ($status) {
            case 'submitted':
                $nextAction = [
                    'message' => '講師の確認待ちです。',
                    'button' => null,
                    'class' => 'status-waiting'
                ];
                break;
            case 'reviewing':
                $nextAction = [
                    'message' => '講師が確認中です。',
                    'button' => null,
                    'class' => 'status-reviewing'
                ];
                break;
            case 'passed':
                $nextAction = [
                    'message' => '',
                    'button' => null,
                    'class' => 'status-passed'
                ];
                break;
            case 'rework':
                $nextAction = [
                    'message' => '再提出依頼が来ています。',
                    'button' => [
                        'label' => '修正して再提出',
                        'url' => '/gs_code/lms0128/pages/assignments/index.php?id=' . $assignmentId . '&resubmit=1'
                    ],
                    'class' => 'status-rework'
                ];
                break;
            case 'rejected':
                $nextAction = [
                    'message' => 'この課題は不合格となりました。',
                    'button' => null,
                    'class' => 'status-rejected'
                ];
                break;
        }
    }

    // 7. 総合評価の計算
    $grade = null;
    $gradeLabel = null;
    if ($latestSubmission && $latestSubmission['score'] !== null) {
        $grade = calculateGrade($latestSubmission['score']);
        $gradeLabel = getGradeLabel($grade);
    }

    // 表示用に提出履歴を新しい順に並び替え
    $submissionsDesc = array_reverse($submissions);

} catch (Exception $e) {
    die('エラーが発生しました: ' . h($e->getMessage()));
}
