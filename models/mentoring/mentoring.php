<?php
// メンタリングページ用データ取得
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    echo('Error: ログインが必要です。SESSION user_id が設定されていません。');
    exit();

    header('Location: /gs_code/lms0128/pages/login/index.php');
}

// 1) 受講生の担当メンター情報を取得
try {
    $stmt = $pdo->prepare("
        SELECT m.id, m.name, m.icon_path, m.title
        FROM mentoring__mentors m
        INNER JOIN mentoring_mentor_assignments uma ON uma.mentor_id = m.id
        WHERE uma.user_id = :user_id
          AND uma.is_active = 1
        LIMIT 1
    ");
    $stmt->execute([':user_id' => $userId]);
    $mentor = $stmt->fetch(PDO::FETCH_ASSOC);

    // メンターが取得できない場合はデフォルト値を設定
    if (!$mentor) {
        $mentor = [
            'id' => 0,
            'name' => 'メンター未割当',
            'icon_path' => '',
            'title' => ''
        ];
    }
} catch (PDOException $e) {
    die("Error: メンター情報の取得に失敗しました。<br>" . $e->getMessage());
}

// if (!$mentor) {
//     exit('担当メンターが設定されていません。');
// }

// 2) メンタリングセッション一覧を取得
try {
    $stmt = $pdo->prepare("
        SELECT
            ms.id,
            ms.session_number,
            ms.session_title,
            ms.scheduled_at,
            ms.duration_minutes,
            ms.status,
            ms.video_url,
            ms.zoom_url,
            ms.ai_summary,
            ms.coach_comment,
            ms.next_week_goal,
            ms.this_week_review,
            ms.sort_order
        FROM mentoring_sessions ms
        WHERE ms.user_id = :user_id
        ORDER BY ms.sort_order ASC, ms.session_number ASC
    ");
    $stmt->execute([':user_id' => $userId]);
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Error: セッション一覧の取得に失敗しました。<br>" . $e->getMessage());
}

// 3) 選択中のセッションID（GETパラメータまたは最初のセッション）
$selectedSessionId = (int)($_GET['session_id'] ?? 0);
if (!$selectedSessionId && count($sessions) > 0) {
    $selectedSessionId = (int)$sessions[0]['id'];
}

// 4) 選択中のセッション詳細を取得
$selectedSession = null;
foreach ($sessions as $s) {
    if ((int)$s['id'] === $selectedSessionId) {
        $selectedSession = $s;
        break;
    }
}

// 5) 選択中のセッションのアクションタスクを取得
$tasks = [];
if ($selectedSessionId) {
    try {
        $stmt = $pdo->prepare("
            SELECT
                id,
                task_type,
                title,
                description,
                estimated_minutes,
                priority,
                status,
                detail_page_path,
                routine_start_date,
                routine_end_date,
                routine_frequency,
                due_date,
                target_count,
                completed_count,
                sort_order,
                created_at,
                completed_at
            FROM lms_action_tasks
            WHERE mentoring_session_id = :session_id
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute([':session_id' => $selectedSessionId]);
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error: タスク一覧の取得に失敗しました。<br>" . $e->getMessage());
    }
}

// 6) ステータス表示用のラベル・色の定義
function getStatusBadge($status) {
    $badges = [
        'completed' => ['label' => '実施済', 'class' => 'badge-completed'],
        'scheduled' => ['label' => 'スケジュール済', 'class' => 'badge-scheduled'],
        'pending' => ['label' => '日程未調整', 'class' => 'badge-pending'],
        'cancelled' => ['label' => 'キャンセル', 'class' => 'badge-cancelled']
    ];
    return $badges[$status] ?? ['label' => '不明', 'class' => 'badge-default'];
}

function getTaskStatusBadge($status) {
    $badges = [
        'completed' => ['label' => '完了', 'class' => 'task-badge-completed'],
        'in_progress' => ['label' => '進行中', 'class' => 'task-badge-in-progress'],
        'pending' => ['label' => '未着手', 'class' => 'task-badge-pending'],
        'cancelled' => ['label' => 'キャンセル', 'class' => 'task-badge-cancelled']
    ];
    return $badges[$status] ?? ['label' => '不明', 'class' => 'task-badge-default'];
}

function getPriorityBadge($priority) {
    $badges = [
        'high' => ['label' => '高', 'class' => 'priority-high'],
        'medium' => ['label' => '中', 'class' => 'priority-medium'],
        'low' => ['label' => '低', 'class' => 'priority-low']
    ];
    return $badges[$priority] ?? ['label' => '中', 'class' => 'priority-medium'];
}

// 7) 日時フォーマット関数
function formatDateTime($datetime) {
    if (!$datetime) return '';
    $timestamp = strtotime($datetime);
    return date('Y/m/d H:i', $timestamp);
}

function formatDate($date) {
    if (!$date) return '';
    $timestamp = strtotime($date);
    return date('Y/m/d', $timestamp);
}
