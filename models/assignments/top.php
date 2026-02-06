<?php
/**
 * 課題TOPページ モデル
 *
 * ユーザーの課題一覧、進捗状況、統計情報を取得
 */

session_start();
require_once __DIR__ . '/../../funcs.php';
sschk();

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    header('Location: /gs_code/lms0128/models/login/login.php');
    exit;
}

// ============================================
// ヘルパー関数
// ============================================

/**
 * ステータスの日本語ラベルを取得
 */
function getStatusLabel($status) {
    $labels = [
        'draft' => '下書き',
        'submitted' => '提出済み',
        'reviewing' => '確認中',
        'passed' => '合格',
        'rework' => '差し戻し',
        'rejected' => '不合格',
        'not_submitted' => '未提出',
        'locked' => '未解禁'
    ];
    return $labels[$status] ?? $status;
}

/**
 * ステータスのCSSクラスを取得
 */
function getStatusClass($status) {
    $classes = [
        'draft' => 'status-draft',
        'submitted' => 'status-submitted',
        'reviewing' => 'status-reviewing',
        'passed' => 'status-passed',
        'rework' => 'status-rework',
        'rejected' => 'status-rejected',
        'not_submitted' => 'status-not-submitted',
        'locked' => 'status-locked'
    ];
    return $classes[$status] ?? '';
}

/**
 * 提出形式のアイコンを取得
 */
function getSubmissionTypeIcons($assignment) {
    $icons = [];
    if ($assignment['allow_text_submission']) {
        $icons[] = ['icon' => 'fa-file-lines', 'label' => 'テキスト'];
    }
    if ($assignment['allow_link_submission']) {
        $icons[] = ['icon' => 'fa-link', 'label' => 'リンク'];
    }
    if ($assignment['allow_file_submission']) {
        $icons[] = ['icon' => 'fa-file-arrow-up', 'label' => 'ファイル'];
    }
    return $icons;
}

// ============================================
// データ取得
// ============================================

try {
    // 1. ユーザーが参加しているコース情報を取得
    $stmt = $pdo->prepare("
        SELECT
            c.*,
            ce.started_at,
            ce.status as enrollment_status
        FROM lms_courses c
        INNER JOIN lms_course_enrollments ce ON ce.course_id = c.id
        WHERE ce.user_id = :user_id
          AND ce.status = 'active'
        LIMIT 1
    ");
    $stmt->execute([':user_id' => $userId]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        // コース未登録の場合
        $course = null;
        $assignments = [];
        $stats = [
            'total' => 0,
            'passed' => 0,
            'not_submitted' => 0,
            'waiting' => 0,
            'rework' => 0,
            'locked' => 0,
            'progress_rate' => 0
        ];
        $remainingDays = 0;
        $urgentAssignments = [];
        $reworkAssignments = [];
        $inProgressAssignments = [];
    } else {
        // 2. 在籍日数を計算
        $startedAt = new DateTime($course['started_at']);
        $servicePeriod = (int)$course['service_period'];
        $now = new DateTime();
        $daysPassed = (int)$now->diff($startedAt)->days;
        $remainingDays = max(0, $servicePeriod - $daysPassed);

        // 3. コースに紐づく全課題を取得
        $stmt = $pdo->prepare("
            SELECT
                a.*,
                l.id AS lecture_id,
                l.title AS lecture_title,
                ch.id AS chapter_id,
                ch.title AS chapter_title,
                ch.sort_order AS chapter_order,
                l.sort_order AS lecture_order,
                aud.due_at,
                COALESCE(ulp.status, 'not_started') AS lecture_status
            FROM assignments a
            INNER JOIN lms_lectures l ON l.assignment_id = a.id
            INNER JOIN lms_chapters ch ON ch.id = l.chapter_id
            INNER JOIN lms_courses c ON c.id = ch.course_id
            LEFT JOIN assignment_user_deadlines aud ON aud.assignment_id = a.id AND aud.user_id = :user_id
            LEFT JOIN lms_user_lecture_progress ulp ON ulp.lecture_id = l.id AND ulp.user_id = :user_id2
            WHERE c.id = :course_id
              AND a.is_published = 1
              AND l.is_published = 1
              AND ch.is_published = 1
            ORDER BY ch.sort_order ASC, l.sort_order ASC
        ");
        $stmt->execute([
            ':course_id' => $course['id'],
            ':user_id' => $userId,
            ':user_id2' => $userId
        ]);
        $rawAssignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. 各課題の提出状況を取得
        $assignmentIds = array_column($rawAssignments, 'id');
        $submissions = [];

        if (!empty($assignmentIds)) {
            $placeholders = implode(',', array_fill(0, count($assignmentIds), '?'));
            $stmt = $pdo->prepare("
                SELECT
                    assignment_id,
                    status,
                    submitted_at,
                    is_late
                FROM assignment_submissions
                WHERE assignment_id IN ($placeholders)
                  AND user_id = ?
                ORDER BY submitted_at DESC
            ");
            $params = array_merge($assignmentIds, [$userId]);
            $stmt->execute($params);
            $allSubmissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 課題ごとの最新提出をマップ
            foreach ($allSubmissions as $sub) {
                if (!isset($submissions[$sub['assignment_id']])) {
                    $submissions[$sub['assignment_id']] = $sub;
                }
            }
        }

        // 5. コース全体の講義順序を取得（解禁判定に使用）
        $stmt = $pdo->prepare("
            SELECT l.id
            FROM lms_lectures l
            INNER JOIN lms_chapters ch ON ch.id = l.chapter_id
            WHERE ch.course_id = :course_id
              AND l.is_published = 1
              AND ch.is_published = 1
            ORDER BY ch.sort_order ASC, l.sort_order ASC, l.id ASC
        ");
        $stmt->execute([':course_id' => $course['id']]);
        $allLectureIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

        // 6. ユーザーの完了済み講義を取得
        $completedLectureIds = [];
        if (!empty($allLectureIds)) {
            $placeholders = implode(',', array_fill(0, count($allLectureIds), '?'));
            $stmt = $pdo->prepare("
                SELECT lecture_id
                FROM lms_user_lecture_progress
                WHERE lecture_id IN ($placeholders)
                  AND user_id = ?
                  AND status = 'completed'
            ");
            $params = array_merge($allLectureIds, [$userId]);
            $stmt->execute($params);
            $completedLectureIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
        }
        $completedSet = array_flip($completedLectureIds);

        // 7. 到達可能な講義IDを計算（連続完了＋次の1本が解禁）
        $allowedLectureIds = [];
        if (!empty($allLectureIds)) {
            $maxAllowedIdx = 0; // 最初の1本は必ず解禁

            for ($i = 0; $i < count($allLectureIds); $i++) {
                $lid = $allLectureIds[$i];
                if (isset($completedSet[$lid])) {
                    // 完了している講義の次も解禁
                    $maxAllowedIdx = min($i + 1, count($allLectureIds) - 1);
                } else {
                    // 未完了が出たら停止（飛び級禁止）
                    break;
                }
            }

            $allowedLectureIds = array_slice($allLectureIds, 0, $maxAllowedIdx + 1);
        }
        $allowedSet = array_flip($allowedLectureIds);

        // ユーザーの現在の進捗位置（到達可能な最後の講義）
        $currentLectureId = !empty($allowedLectureIds) ? end($allowedLectureIds) : ($allLectureIds[0] ?? 0);

        // 8. 課題データを整形
        $assignments = [];
        $assignmentNumber = 1;

        foreach ($rawAssignments as $raw) {
            $assignmentId = $raw['id'];
            $lectureId = (int)$raw['lecture_id'];

            // 解禁判定（講義に到達可能かどうか）
            $isUnlocked = isset($allowedSet[$lectureId]);

            // 提出状況
            $submission = $submissions[$assignmentId] ?? null;

            // 表示用ステータスを決定
            if (!$isUnlocked) {
                $displayStatus = 'locked';
            } elseif (!$submission) {
                $displayStatus = 'not_submitted';
            } else {
                $displayStatus = $submission['status'];
            }

            // 期限計算
            $dueAt = $raw['due_at'] ? new DateTime($raw['due_at']) : null;
            $daysUntilDue = null;
            $isOverdue = false;

            if ($dueAt) {
                $diff = $now->diff($dueAt);
                $daysUntilDue = (int)$diff->format('%r%a');
                $isOverdue = $daysUntilDue < 0;
            }

            $assignments[] = [
                'id' => $assignmentId,
                'number' => $assignmentNumber,
                'title' => $raw['title'],
                'description' => $raw['description'],
                'lecture_id' => $lectureId,
                'lecture_title' => $raw['lecture_title'],
                'chapter_id' => $raw['chapter_id'],
                'chapter_title' => $raw['chapter_title'],
                'due_at' => $raw['due_at'],
                'days_until_due' => $daysUntilDue,
                'is_overdue' => $isOverdue,
                'is_unlocked' => $isUnlocked,
                'display_status' => $displayStatus,
                'submission_status' => $submission['status'] ?? null,
                'submitted_at' => $submission['submitted_at'] ?? null,
                'is_late' => $submission['is_late'] ?? false,
                'allow_text_submission' => $raw['allow_text_submission'],
                'allow_link_submission' => $raw['allow_link_submission'],
                'allow_file_submission' => $raw['allow_file_submission'],
            ];

            $assignmentNumber++;
        }

        // 7. 統計情報を計算
        $stats = [
            'total' => count($assignments),
            'passed' => 0,
            'not_submitted' => 0,
            'waiting' => 0,
            'rework' => 0,
            'locked' => 0
        ];

        foreach ($assignments as $a) {
            switch ($a['display_status']) {
                case 'passed':
                    $stats['passed']++;
                    break;
                case 'not_submitted':
                    $stats['not_submitted']++;
                    break;
                case 'submitted':
                case 'reviewing':
                    $stats['waiting']++;
                    break;
                case 'rework':
                    $stats['rework']++;
                    break;
                case 'locked':
                    $stats['locked']++;
                    break;
            }
        }

        // 進捗率
        $stats['progress_rate'] = $stats['total'] > 0
            ? round(($stats['passed'] / $stats['total']) * 100)
            : 0;

        // 8. 今週締切の課題（7日以内）
        $urgentAssignments = array_filter($assignments, function($a) {
            return $a['is_unlocked']
                && $a['days_until_due'] !== null
                && $a['days_until_due'] >= 0
                && $a['days_until_due'] <= 7
                && !in_array($a['display_status'], ['passed', 'rejected']);
        });
        usort($urgentAssignments, function($a, $b) {
            return $a['days_until_due'] - $b['days_until_due'];
        });

        // 9. 再提出が必要な課題
        $reworkAssignments = array_filter($assignments, function($a) {
            return $a['display_status'] === 'rework';
        });

        // 10. 提出期限切れの未提出課題
        $overdueAssignments = array_filter($assignments, function($a) {
            return $a['is_unlocked']
                && $a['is_overdue']
                && $a['display_status'] === 'not_submitted';
        });

        // 10. 現在取り組み中の課題
        $inProgressAssignments = array_filter($assignments, function($a) {
            return $a['is_unlocked']
                && in_array($a['display_status'], ['not_submitted', 'submitted', 'reviewing', 'rework']);
        });

        // 期限超過を先に、その後期限が近い順
        usort($inProgressAssignments, function($a, $b) {
            // 期限超過を優先
            if ($a['is_overdue'] && !$b['is_overdue']) return -1;
            if (!$a['is_overdue'] && $b['is_overdue']) return 1;

            // 期限がある方を優先
            if ($a['days_until_due'] !== null && $b['days_until_due'] === null) return -1;
            if ($a['days_until_due'] === null && $b['days_until_due'] !== null) return 1;

            // 期限が近い順
            if ($a['days_until_due'] !== null && $b['days_until_due'] !== null) {
                return $a['days_until_due'] - $b['days_until_due'];
            }

            return 0;
        });

        // 最大6件表示
        $inProgressAssignments = array_slice(array_values($inProgressAssignments), 0, 6);
    }

} catch (Exception $e) {
    die('エラーが発生しました: ' . h($e->getMessage()));
}
