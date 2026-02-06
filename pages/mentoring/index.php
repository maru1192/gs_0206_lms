<?php
require_once __DIR__ . '/../../models/mentoring/mentoring.php';
?>
<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>メンタリング | LMS</title>
    <link rel="stylesheet" href="../../assets/css/reset.css" />
    <link rel="stylesheet" href="../../assets/css/sidebar.css" />
    <link rel="stylesheet" href="./style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>
    <?php require_once __DIR__ . '/../../views/common/sidebar.php'; ?>

    <div class="mentoring-container">
        <div class="mentoring-content">
            <!-- 左側: Week Reviews リスト -->
            <aside class="sessions-list">
                <!-- 担当メンター表示 -->
                <div class="mentor-card">
                    <div class="mentor-icon">
                        <?php if (!empty($mentor['icon_path'])): ?>
                            <img src="<?= h($mentor['icon_path']) ?>" alt="<?= h($mentor['name']) ?>">
                        <?php else: ?>
                            <div class="icon-placeholder"><i class="fas fa-user"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="mentor-info">
                        <div class="mentor-role"><?= h($mentor['title'] ?? '担当メンター') ?></div>
                        <div class="mentor-name"><?= h($mentor['name']) ?></div>
                    </div>
                </div>

                <h2 class="section-title"><i class="fa-slab-press fa-regular fa-calendar"></i> Week Reviews</h2>
                <div class="sessions-scroll">
                    <?php foreach ($sessions as $session):
                        $badge = getStatusBadge($session['status']);
                        $isActive = ((int)$session['id'] === $selectedSessionId);
                        $weekTitle = "第{$session['session_number']}週";
                    ?>
                        <a href="?session_id=<?= (int)$session['id'] ?>" class="session-card <?= $isActive ? 'is-active' : '' ?>">
                            <div class="session-header">
                                <span class="session-title"><?= h($weekTitle) ?></span>
                                <span class="badge <?= $badge['class'] ?>"><?= h($badge['label']) ?></span>
                            </div>
                            <?php if ($session['scheduled_at']): ?>
                                <div class="session-datetime">
                                    <i class="far fa-calendar"></i>
                                    <?= h(formatDateTime($session['scheduled_at'])) ?>
                                </div>
                            <?php endif; ?>
                            <div class="session-duration">
                                <i class="far fa-clock"></i>
                                <?= (int)$session['duration_minutes'] ?>分
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </aside>

            <!-- 右側: セッション詳細 -->
            <main class="session-detail">
                <?php if (!$selectedSession): ?>
                    <div class="empty-state">
                        <p>セッションを選択してください</p>
                    </div>
                <?php else: ?>
                    <!-- セッション情報ヘッダー -->
                    <div class="detail-header">
                        <h1 class="detail-title">第<?= (int)$selectedSession['session_number'] ?>週メンタリング</h1>
                        <?php
                        $sessionBadge = getStatusBadge($selectedSession['status']);
                        ?>
                        <span class="badge <?= $sessionBadge['class'] ?>"><?= h($sessionBadge['label']) ?></span>
                    </div>

                    <?php if ($selectedSession['scheduled_at']): ?>
                        <div class="detail-meta">
                            <i class="far fa-calendar"></i>
                            <?= h(formatDateTime($selectedSession['scheduled_at'])) ?>
                            <span class="divider">|</span>
                            <i class="far fa-clock"></i>
                            <?= (int)$selectedSession['duration_minutes'] ?>分
                        </div>
                    <?php endif; ?>

                    <!-- スケジュール済の場合：ZOOM参加カード表示 -->
                    <?php if ($selectedSession['status'] === 'scheduled'): ?>
                        <section class="detail-section">
                            <div class="zoom-session-card">
                                <div class="zoom-card-header">
                                    <div class="zoom-icon-wrapper">
                                        <i class="fas fa-video"></i>
                                    </div>
                                    <div class="zoom-info">
                                        <h3 class="zoom-title">メンタリングセッション予定</h3>
                                        <p class="zoom-subtitle">開始時刻になりましたら、下のボタンからご参加ください</p>
                                    </div>
                                </div>

                                <div class="zoom-details">
                                    <div class="zoom-detail-item">
                                        <i class="far fa-calendar-alt"></i>
                                        <span class="zoom-detail-label">日時:</span>
                                        <span class="zoom-detail-value"><?= h(formatDateTime($selectedSession['scheduled_at'])) . ' ' .'〜'?></span>
                                    </div>
                                    <div class="zoom-detail-item">
                                        <i class="far fa-clock"></i>
                                        <span class="zoom-detail-label">所要時間:</span>
                                        <span class="zoom-detail-value"><?= (int)$selectedSession['duration_minutes'] ?>分</span>
                                    </div>
                                </div>

                                <?php if (!empty($selectedSession['zoom_url'])): ?>
                                    <a href="<?= h($selectedSession['zoom_url']) ?>" target="_blank" class="btn-zoom-join">
                                        <i class="fas fa-video"></i>
                                        <span>メンタリングに参加する</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <div class="zoom-url-pending">
                                        <i class="fas fa-info-circle"></i>
                                        ZOOMのリンクは開始時刻が近づいたら表示されます
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- 実施済の場合のみ表示 -->
                    <?php if ($selectedSession['status'] === 'completed'): ?>

                        <!-- 2カラムレイアウト: 動画・サマリー -->
                        <section class="detail-section">
                            <h3 class="section-heading">■録画動画はこちら</h3>
                            <?php if ($selectedSession['video_url']): ?>
                                <div class="two-column-grid">
                                    <!-- 動画 -->
                                    <div>
                                        <div class="video-wrapper">
                                            <iframe
                                                src="<?= h($selectedSession['video_url']) ?>"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    </div>

                                    <!-- サマリー -->
                                    <div class="grid-card">
                                        <h3 class="card-heading">サマリー</h3>
                                        <?php if ($selectedSession['ai_summary']): ?>
                                            <div class="card-content"><?= nl2br(h($selectedSession['ai_summary'])) ?></div>
                                        <?php else: ?>
                                            <p class="empty-text">サマリーは準備中です（AI要約機能は今後実装予定）</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="empty-text">録画動画は準備中です</p>
                            <?php endif; ?>

                            <!-- コーチからのコメント（吹き出しUI） -->
                            <div class="coach-comment-section">
                                <?php if ($selectedSession['coach_comment']): ?>
                                    <div class="coach-comment-wrapper">
                                        <div class="coach-profile">
                                            <div class="coach-icon">
                                                <?php if (!empty($mentor['icon_path'])): ?>
                                                    <img src="<?= h($mentor['icon_path']) ?>" alt="<?= h($mentor['name']) ?>">
                                                <?php else: ?>
                                                    <div class="icon-placeholder"><i class="fas fa-user"></i></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="coach-name"><?= h($mentor['name']) ?></div>
                                        </div>
                                        <div class="coach-bubble">
                                            <div class="bubble-content"><?= nl2br(h($selectedSession['coach_comment'])) ?></div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p class="empty-text">コーチからのコメントはまだありません</p>
                                <?php endif; ?>
                            </div>
                        </section>

                        <!-- 次週の目標　/ アクション -->
                        <section class="detail-section">
                            <div class="goal-header-row">
                                <h3 class="section-heading">
                                    ◆次週の目標
                                </h3>
                                <button type="button" class="btn-edit" id="editGoal">
                                    <i class="fas fa-edit"></i> 変更する
                                </button>
                            </div>
                            <div class="goal-container">
                                <div class="goal-display" id="goalDisplay">
                                    <?php if ($selectedSession['next_week_goal']): ?>
                                        <?= nl2br(h($selectedSession['next_week_goal'])) ?>
                                    <?php else: ?>
                                        <span class="empty-text">目標を設定してください</span>
                                    <?php endif; ?>
                                </div>
                                <div class="goal-edit" id="goalEdit" style="display: none;">
                                    <textarea
                                        id="goalInput"
                                        class="goal-input"
                                        placeholder="次週の目標を入力してください"
                                        maxlength="500"><?= h($selectedSession['next_week_goal'] ?? '') ?></textarea>
                                    <div class="goal-actions">
                                        <button type="button" class="btn-save" id="saveGoal">保存</button>
                                        <button type="button" class="btn-cancel" id="cancelGoal">キャンセル</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 次週のアクションタスク -->
                            <div class="nextaction_task">
                                <div class="task-header-row">
                                    <h3 class="section-heading">
                                        ◆次週のアクションタスク
                                    </h3>
                                    <button type="button" class="btn-add-task" id="addTaskBtn">
                                        <i class="fas fa-plus"></i> タスク追加
                                    </button>
                                </div>

                                <div class="tasks-list">
                                    <?php if (count($tasks) > 0): ?>
                                        <?php foreach ($tasks as $task):
                                            $taskBadge = getTaskStatusBadge($task['status']);
                                            $priorityBadge = getPriorityBadge($task['priority']);
                                        ?>
                                            <div class="task-card" data-task-id="<?= (int)$task['id'] ?>"
                                                 data-task-type="<?= h($task['task_type']) ?>"
                                                 data-title="<?= h($task['title']) ?>"
                                                 data-description="<?= h($task['description'] ?? '') ?>"
                                                 data-estimated-minutes="<?= (int)($task['estimated_minutes'] ?? 0) ?>"
                                                 data-priority="<?= h($task['priority']) ?>"
                                                 data-due-date="<?= h($task['due_date'] ?? '') ?>"
                                                 data-target-count="<?= (int)($task['target_count'] ?? 0) ?>"
                                                 data-routine-start="<?= h($task['routine_start_date'] ?? '') ?>"
                                                 data-routine-end="<?= h($task['routine_end_date'] ?? '') ?>"
                                                 data-routine-frequency="<?= h($task['routine_frequency'] ?? '') ?>">

                                                <!-- 表示モード -->
                                                <div class="task-display-mode">
                                                    <div class="task-header">
                                                        <label class="task-checkbox">
                                                            <input
                                                                type="checkbox"
                                                                <?= $task['status'] === 'completed' ? 'checked' : '' ?>
                                                                data-task-id="<?= (int)$task['id'] ?>"
                                                                class="task-complete-checkbox">
                                                            <span class="task-title <?= $task['status'] === 'completed' ? 'completed' : '' ?>">
                                                                <?= h($task['title']) ?>
                                                            </span>
                                                        </label>
                                                        <div class="task-actions">
                                                            <button type="button" class="btn-icon btn-edit-task" data-task-id="<?= (int)$task['id'] ?>">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button type="button" class="btn-icon btn-delete-task" data-task-id="<?= (int)$task['id'] ?>">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                <div class="task-meta">
                                                    <span class="task-badge <?= $taskBadge['class'] ?>"><?= h($taskBadge['label']) ?></span>
                                                    <span class="task-badge <?= $priorityBadge['class'] ?>">優先度: <?= h($priorityBadge['label']) ?></span>
                                                    <span class="task-type-badge"><?= $task['task_type'] === 'routine' ? 'ルーティン' : '単発' ?></span>
                                                </div>

                                                <?php if ($task['task_type'] === 'routine'): ?>
                                                    <div class="task-info">
                                                        期間: <?= h(formatDate($task['routine_start_date'])) ?> 〜 <?= h(formatDate($task['routine_end_date'])) ?>
                                                        (<?= $task['routine_frequency'] === 'daily' ? '毎日' : ($task['routine_frequency'] === 'weekly' ? '毎週' : '毎月') ?>)
                                                    </div>
                                                <?php else: ?>
                                                    <?php if ($task['due_date']): ?>
                                                        <div class="task-info">
                                                            期限: <?= h(formatDateTime($task['due_date'])) ?>
                                                            <?php if ($task['target_count']): ?>
                                                                | 目標数: <?= (int)$task['target_count'] ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if ($task['estimated_minutes']): ?>
                                                    <div class="task-info">
                                                        所要時間: <?= (int)$task['estimated_minutes'] ?>分
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($task['description']): ?>
                                                    <div class="task-description">
                                                        <?= nl2br(h($task['description'])) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($task['detail_page_path']): ?>
                                                    <a href="<?= h($task['detail_page_path']) ?>" class="btn-detail" target="_blank">
                                                        詳細を見る <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                <?php endif; ?>
                                                </div>
                                                <!-- /表示モード -->

                                                <!-- 編集モード -->
                                                <div class="task-edit-mode" style="display: none;">
                                                    <div class="task-edit-form">
                                                        <div class="form-group">
                                                            <label>タイトル <span class="required">*</span></label>
                                                            <input type="text" class="form-input" name="title" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>タスク種類 <span class="required">*</span></label>
                                                            <select class="form-select" name="task_type">
                                                                <option value="one_time">単発</option>
                                                                <option value="routine">ルーティン</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>優先度</label>
                                                            <select class="form-select" name="priority">
                                                                <option value="low">低</option>
                                                                <option value="medium">中</option>
                                                                <option value="high">高</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>説明・目的</label>
                                                            <textarea class="form-textarea" name="description" rows="3"></textarea>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>所要時間（分）</label>
                                                            <input type="number" class="form-input" name="estimated_minutes" min="0">
                                                        </div>

                                                        <!-- 単発タスク用フィールド -->
                                                        <div class="one-time-fields">
                                                            <div class="form-group">
                                                                <label>期限</label>
                                                                <input type="datetime-local" class="form-input" name="due_date">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>目標数</label>
                                                                <input type="number" class="form-input" name="target_count" min="0">
                                                            </div>
                                                        </div>

                                                        <!-- ルーティンタスク用フィールド -->
                                                        <div class="routine-fields" style="display: none;">
                                                            <div class="form-group">
                                                                <label>開始日</label>
                                                                <input type="date" class="form-input" name="routine_start_date">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>終了日</label>
                                                                <input type="date" class="form-input" name="routine_end_date">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>頻度</label>
                                                                <select class="form-select" name="routine_frequency">
                                                                    <option value="daily">毎日</option>
                                                                    <option value="weekly">毎週</option>
                                                                    <option value="monthly">毎月</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-actions">
                                                            <button type="button" class="btn-save-task">
                                                                <i class="fas fa-check"></i> 保存
                                                            </button>
                                                            <button type="button" class="btn-cancel-edit">
                                                                <i class="fas fa-times"></i> キャンセル
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /編集モード -->
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="empty-text">タスクはまだありません</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </section>

                    <?php endif; ?>

                    <!-- 今週の振り返り（常に表示） -->
                    <section class="detail-section">
                        <h3 class="section-heading">今週の振り返り</h3>
                        <?php if ($selectedSession['this_week_review']): ?>
                            <div class="review-text"><?= nl2br(h($selectedSession['this_week_review'])) ?></div>
                        <?php else: ?>
                            <p class="empty-text">振り返りはまだ入力されていません（振り返りフォームを回答すると自動で反映されるようにしたい）</p>
                        <?php endif; ?>
                    </section>

                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- タスク追加モーダル -->
    <div id="addTaskModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">新しいタスクを追加</h3>
                <button type="button" class="modal-close" id="closeAddTaskModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addTaskForm" class="task-edit-form">
                    <div class="form-group">
                        <label>タイトル <span class="required">*</span></label>
                        <input type="text" class="form-input" name="title" required>
                    </div>

                    <div class="form-group">
                        <label>タスク種類 <span class="required">*</span></label>
                        <select class="form-select" name="task_type" id="addTaskType">
                            <option value="one_time">単発</option>
                            <option value="routine">ルーティン</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>優先度</label>
                        <select class="form-select" name="priority">
                            <option value="low">低</option>
                            <option value="medium" selected>中</option>
                            <option value="high">高</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>説明・目的</label>
                        <textarea class="form-textarea" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label>所要時間（分）</label>
                        <input type="number" class="form-input" name="estimated_minutes" min="0">
                    </div>

                    <!-- 単発タスク用フィールド -->
                    <div class="one-time-fields">
                        <div class="form-group">
                            <label>期限</label>
                            <input type="datetime-local" class="form-input" name="due_date">
                        </div>

                        <div class="form-group">
                            <label>目標数</label>
                            <input type="number" class="form-input" name="target_count" min="0">
                        </div>
                    </div>

                    <!-- ルーティンタスク用フィールド -->
                    <div class="routine-fields" style="display: none;">
                        <div class="form-group">
                            <label>開始日</label>
                            <input type="date" class="form-input" name="routine_start_date">
                        </div>

                        <div class="form-group">
                            <label>終了日</label>
                            <input type="date" class="form-input" name="routine_end_date">
                        </div>

                        <div class="form-group">
                            <label>頻度</label>
                            <select class="form-select" name="routine_frequency">
                                <option value="daily">毎日</option>
                                <option value="weekly">毎週</option>
                                <option value="monthly">毎月</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save-task">
                            <i class="fas fa-plus"></i> 追加
                        </button>
                        <button type="button" class="btn-cancel-edit" id="cancelAddTask">
                            <i class="fas fa-times"></i> キャンセル
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="/gs_code/lms0128/assets/js/sidebar.js"></script>
    <script src="./app.js"></script>
    <script>
        // PHPからJavaScriptにデータを渡す
        window.MENTORING_DATA = {
            sessionId: <?= $selectedSessionId ?>,
            userId: <?= $userId ?>
        };
    </script>
</body>

</html>