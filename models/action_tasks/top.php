<?php
/**
 * アクションタスクTOPページ モデル
 *
 * ユーザーの全アクションタスク、統計情報、目標、ロードマップを取得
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

function getTaskStatusLabel($status) {
    $labels = [
        'completed' => '完了',
        'in_progress' => '進行中',
        'pending' => '未着手',
        'cancelled' => 'キャンセル'
    ];
    return $labels[$status] ?? $status;
}

function getTaskStatusClass($status) {
    $classes = [
        'completed' => 'task-status-completed',
        'in_progress' => 'task-status-in-progress',
        'pending' => 'task-status-pending',
        'cancelled' => 'task-status-cancelled'
    ];
    return $classes[$status] ?? '';
}

function getTaskPriorityLabel($priority) {
    $labels = [
        'high' => '高',
        'medium' => '中',
        'low' => '低'
    ];
    return $labels[$priority] ?? $priority;
}

function getTaskPriorityClass($priority) {
    $classes = [
        'high' => 'priority-high',
        'medium' => 'priority-medium',
        'low' => 'priority-low'
    ];
    return $classes[$priority] ?? '';
}

function getTaskTypeLabel($type) {
    $labels = [
        'routine' => 'ルーティン',
        'one_time' => '単発'
    ];
    return $labels[$type] ?? $type;
}

function getTaskTypeClass($type) {
    $classes = [
        'routine' => 'type-routine',
        'one_time' => 'type-one-time'
    ];
    return $classes[$type] ?? '';
}

// ============================================
// データ取得
// ============================================

try {
    // 1. 全アクションタスクを取得（セッション横断）
    $stmt = $pdo->prepare("
        SELECT
            at.*,
            ms.session_number,
            ms.session_title
        FROM lms_action_tasks at
        LEFT JOIN mentoring_sessions ms ON ms.id = at.mentoring_session_id
        WHERE at.user_id = :user_id
        ORDER BY at.sort_order ASC, at.id DESC
    ");
    $stmt->execute([':user_id' => $userId]);
    $allTasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. 今週の範囲を計算（月曜始まり）
    $now = new DateTime();
    $weekStart = (clone $now)->modify('monday this week')->setTime(0, 0, 0);
    $weekEnd = (clone $weekStart)->modify('+6 days')->setTime(23, 59, 59);
    $weekStartStr = $weekStart->format('Y-m-d');
    $weekEndStr = $weekEnd->format('Y-m-d');

    // 今日
    $todayStart = (clone $now)->setTime(0, 0, 0);
    $todayEnd = (clone $now)->setTime(23, 59, 59);

    // 3. タスクを整形・分類
    $tasks = [];
    $thisWeekTasks = [];
    $taskNumber = 1;

    // 統計用カウンター
    $stats = [
        'total' => 0,
        'completed' => 0,
        'in_progress' => 0,
        'pending' => 0,
        'cancelled' => 0,
        'routine_total' => 0,
        'routine_completed' => 0,
        'one_time_total' => 0,
        'one_time_completed' => 0,
        'overdue' => 0,
    ];

    foreach ($allTasks as $raw) {
        $dueDate = $raw['due_date'] ? new DateTime($raw['due_date']) : null;
        $daysUntilDue = null;
        $isOverdue = false;
        $isThisWeek = false;
        $isToday = false;

        // 期限計算
        if ($dueDate) {
            $diff = $now->diff($dueDate);
            $daysUntilDue = (int)$diff->format('%r%a');
            $isOverdue = $daysUntilDue < 0 && $raw['status'] !== 'completed' && $raw['status'] !== 'cancelled';

            // 今週判定
            if ($dueDate >= $weekStart && $dueDate <= $weekEnd) {
                $isThisWeek = true;
            }
            // 今日判定
            if ($dueDate >= $todayStart && $dueDate <= $todayEnd) {
                $isToday = true;
            }
        }

        // ルーティンタスクの今週判定
        if ($raw['task_type'] === 'routine') {
            $routineStart = $raw['routine_start_date'] ? new DateTime($raw['routine_start_date']) : null;
            $routineEnd = $raw['routine_end_date'] ? new DateTime($raw['routine_end_date']) : null;
            if ($routineStart && $routineEnd) {
                if ($routineStart <= $weekEnd && $routineEnd >= $weekStart) {
                    $isThisWeek = true;
                }
            }
        }

        $task = [
            'id' => $raw['id'],
            'number' => $taskNumber,
            'mentoring_session_id' => $raw['mentoring_session_id'],
            'session_number' => $raw['session_number'],
            'session_title' => $raw['session_title'],
            'task_type' => $raw['task_type'],
            'title' => $raw['title'],
            'description' => $raw['description'],
            'estimated_minutes' => $raw['estimated_minutes'],
            'priority' => $raw['priority'],
            'status' => $raw['status'],
            'detail_page_path' => $raw['detail_page_path'],
            'routine_start_date' => $raw['routine_start_date'],
            'routine_end_date' => $raw['routine_end_date'],
            'routine_frequency' => $raw['routine_frequency'],
            'due_date' => $raw['due_date'],
            'target_count' => $raw['target_count'],
            'completed_count' => $raw['completed_count'],
            'sort_order' => $raw['sort_order'],
            'created_at' => $raw['created_at'],
            'completed_at' => $raw['completed_at'],
            'days_until_due' => $daysUntilDue,
            'is_overdue' => $isOverdue,
            'is_this_week' => $isThisWeek,
            'is_today' => $isToday,
        ];

        $tasks[] = $task;

        if ($isThisWeek) {
            $thisWeekTasks[] = $task;
        }

        // 統計集計
        $stats['total']++;
        if (isset($stats[$raw['status']])) {
            $stats[$raw['status']]++;
        }
        if ($isOverdue) {
            $stats['overdue']++;
        }

        if ($raw['task_type'] === 'routine') {
            $stats['routine_total']++;
            if ($raw['status'] === 'completed') {
                $stats['routine_completed']++;
            }
        } else {
            $stats['one_time_total']++;
            if ($raw['status'] === 'completed') {
                $stats['one_time_completed']++;
            }
        }

        $taskNumber++;
    }

    // タスクを期限の緊急度順にソート
    // 優先順: 期限超過(超過日数大→小) → 期限が近い順 → 期限なし → 完了済み
    usort($tasks, function ($a, $b) {
        // 完了・キャンセルは最後
        $aFinished = in_array($a['status'], ['completed', 'cancelled']);
        $bFinished = in_array($b['status'], ['completed', 'cancelled']);
        if ($aFinished !== $bFinished) {
            return $aFinished ? 1 : -1;
        }

        // 期限超過を先頭
        if ($a['is_overdue'] !== $b['is_overdue']) {
            return $a['is_overdue'] ? -1 : 1;
        }

        // 有効な期限日を取得（単発=due_date, ルーティン=routine_end_date）
        $aDate = $a['due_date'] ?: $a['routine_end_date'];
        $bDate = $b['due_date'] ?: $b['routine_end_date'];

        // 期限あり同士 → 日付が近い順
        if ($aDate && $bDate) {
            return strcmp($aDate, $bDate);
        }
        // 期限ありを優先
        if ($aDate !== $bDate) {
            return $aDate ? -1 : 1;
        }

        return 0;
    });

    // ソート後に番号を振り直す
    foreach ($tasks as $i => &$t) {
        $t['number'] = $i + 1;
    }
    unset($t);

    // 完了率の計算
    $stats['routine_rate'] = $stats['routine_total'] > 0
        ? round(($stats['routine_completed'] / $stats['routine_total']) * 100)
        : 0;
    $stats['one_time_rate'] = $stats['one_time_total'] > 0
        ? round(($stats['one_time_completed'] / $stats['one_time_total']) * 100)
        : 0;

    // 4. 完了率推移データ（過去8週間）
    $weeklyData = [];
    $stmt = $pdo->prepare("
        SELECT
            YEARWEEK(created_at, 1) as yw,
            MIN(DATE(created_at)) as week_start,
            SUM(CASE WHEN action = 'complete' THEN 1 ELSE 0 END) as completed,
            COUNT(*) as total_actions
        FROM lms_action_task_logs
        WHERE user_id = :user_id
          AND created_at >= DATE_SUB(CURDATE(), INTERVAL 8 WEEK)
        GROUP BY YEARWEEK(created_at, 1)
        ORDER BY yw ASC
    ");
    $stmt->execute([':user_id' => $userId]);
    $weeklyLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 過去8週間のラベルとデータを生成
    $chartLabels = [];
    $chartData = [];
    for ($i = 7; $i >= 0; $i--) {
        $weekDate = (clone $now)->modify("-{$i} weeks")->modify('monday this week');
        $yw = $weekDate->format('oW');
        $label = $weekDate->format('n/j') . '週';
        $chartLabels[] = $label;

        $found = false;
        foreach ($weeklyLogs as $log) {
            if ($log['yw'] == $yw) {
                $rate = $log['total_actions'] > 0
                    ? round(($log['completed'] / $log['total_actions']) * 100)
                    : 0;
                $chartData[] = $rate;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $chartData[] = 0;
        }
    }

    // 5. ユーザー目標を取得
    $currentYear = (int)$now->format('Y');
    $currentMonth = (int)$now->format('n');

    $stmt = $pdo->prepare("
        SELECT *
        FROM lms_user_goals
        WHERE user_id = :user_id
          AND is_active = 1
        ORDER BY FIELD(goal_type, 'yearly', 'half_year', 'monthly')
    ");
    $stmt->execute([':user_id' => $userId]);
    $goals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $yearlyGoal = null;
    $halfYearGoal = null;
    $monthlyGoal = null;
    foreach ($goals as $g) {
        switch ($g['goal_type']) {
            case 'yearly':
                if (!$yearlyGoal) $yearlyGoal = $g;
                break;
            case 'half_year':
                if (!$halfYearGoal) $halfYearGoal = $g;
                break;
            case 'monthly':
                if (!$monthlyGoal) $monthlyGoal = $g;
                break;
        }
    }

    // 6. 受講情報と月次マイルストーンを取得
    $enrollment = null;
    $milestones = [];
    $totalMonths = 0;
    $currentMonthNumber = 0;

    $stmt = $pdo->prepare("
        SELECT
            ce.id as enrollment_id,
            ce.started_at,
            ce.created_at as enrolled_at,
            c.title as course_title,
            c.service_period
        FROM lms_course_enrollments ce
        JOIN lms_courses c ON c.id = ce.course_id
        WHERE ce.user_id = :user_id AND ce.status = 'active'
        ORDER BY ce.created_at DESC
        LIMIT 1
    ");
    $stmt->execute([':user_id' => $userId]);
    $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($enrollment) {
        // 総月数を計算（受講期間日数 ÷ 30日、切り上げ）
        $totalMonths = (int)ceil($enrollment['service_period'] / 30);

        // 受講開始日から現在が何ヶ月目かを計算
        $startDate = new DateTime($enrollment['started_at'] ?: $enrollment['enrolled_at']);
        $diffDays = $startDate->diff($now)->days;
        $currentMonthNumber = min($totalMonths, (int)floor($diffDays / 30) + 1);

        // 月次マイルストーンを取得
        $stmt = $pdo->prepare("
            SELECT *
            FROM lms_monthly_milestones
            WHERE enrollment_id = :enrollment_id
            ORDER BY month_number ASC
        ");
        $stmt->execute([':enrollment_id' => $enrollment['enrollment_id']]);
        $milestones = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // マイルストーンがない場合は空のスロットを生成
        if (empty($milestones)) {
            for ($m = 1; $m <= $totalMonths; $m++) {
                $milestones[] = [
                    'id' => null,
                    'enrollment_id' => $enrollment['enrollment_id'],
                    'month_number' => $m,
                    'title' => null,
                    'description' => null,
                    'is_completed' => 0
                ];
            }
        }

        // 各マイルストーンに目標日を追加
        foreach ($milestones as &$ms) {
            $targetDate = (clone $startDate)->modify('+' . ($ms['month_number'] * 30 - 1) . ' days');
            $ms['target_date'] = $targetDate->format('Y-m-d');
            $ms['is_current'] = ($ms['month_number'] === $currentMonthNumber);
        }
        unset($ms);
    }

    // 7. ユーザービジョン（将来像）を取得
    $stmt = $pdo->prepare("
        SELECT vision_type, title, description
        FROM lms_user_visions
        WHERE user_id = :user_id
    ");
    $stmt->execute([':user_id' => $userId]);
    $visionRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ビジョンを種別ごとにマッピング
    $visions = [
        'career_after' => ['title' => null, 'description' => null],
        'three_year' => ['title' => null, 'description' => null],
        'one_year' => ['title' => null, 'description' => null]
    ];
    foreach ($visionRows as $v) {
        $visions[$v['vision_type']] = [
            'title' => $v['title'],
            'description' => $v['description']
        ];
    }

    // 8. メンタリングセッション一覧（タスク追加用）
    $stmt = $pdo->prepare("
        SELECT id, session_number, session_title
        FROM mentoring_sessions
        WHERE user_id = :user_id
        ORDER BY sort_order ASC, session_number ASC
    ");
    $stmt->execute([':user_id' => $userId]);
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 9. ロードマップステップ（後方互換用）
    $roadmapSteps = [];

} catch (Exception $e) {
    die('エラーが発生しました: ' . h($e->getMessage()));
}
