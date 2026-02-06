<?php
require_once __DIR__ . '/../../models/action_tasks/top.php';
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アクションタスク | LMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/sidebar.css">
    <link rel="stylesheet" href="top.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../../views/common/sidebar.php'; ?>

    <div class="top-container">
        <div class="top-content">

            <!-- ページヘッダー -->
            <div class="page-header">
                <div class="breadcrumb">
                    <a href="/gs_code/lms0128/pages/home/index.php">
                        <i class="fas fa-home"></i> ホーム
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>アクションタスク</span>
                </div>
                <h1 class="page-title">アクションタスク</h1>
            </div>

            <!-- ============================================ -->
            <!-- A. 統計エリア -->
            <!-- ============================================ -->
            <section class="stats-section">
                <div class="stats-grid">
                    <!-- ルーティン完了率ゲージ -->
                    <div class="gauge-card">
                        <div class="gauge-wrapper">
                            <svg class="gauge-svg" viewBox="0 0 120 120">
                                <circle class="gauge-bg" cx="60" cy="60" r="50" />
                                <circle class="gauge-fill gauge-fill-routine" cx="60" cy="60" r="50"
                                    stroke-dasharray="314.16"
                                    stroke-dashoffset="<?= 314.16 * (1 - $stats['routine_rate'] / 100) ?>" />
                            </svg>
                            <div class="gauge-value"><?= $stats['routine_rate'] ?><span class="gauge-unit">%</span></div>
                        </div>
                        <div class="gauge-label">今週の<br>ルーティン完了率</div>
                    </div>

                    <!-- 単発タスク完了率ゲージ -->
                    <div class="gauge-card">
                        <div class="gauge-wrapper">
                            <svg class="gauge-svg" viewBox="0 0 120 120">
                                <circle class="gauge-bg" cx="60" cy="60" r="50" />
                                <circle class="gauge-fill gauge-fill-onetime" cx="60" cy="60" r="50"
                                    stroke-dasharray="314.16"
                                    stroke-dashoffset="<?= 314.16 * (1 - $stats['one_time_rate'] / 100) ?>" />
                            </svg>
                            <div class="gauge-value"><?= $stats['one_time_rate'] ?><span class="gauge-unit">%</span></div>
                        </div>
                        <div class="gauge-label">単発タスク<br>完了率</div>
                    </div>

                    <!-- タスク完了率の推移グラフ -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <span class="chart-title">タスク完了率の推移</span>
                        </div>
                        <div class="chart-body">
                            <canvas id="completionChart"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============================================ -->
            <!-- B. 目標達成のためのロードマップ -->
            <!-- ============================================ -->
            <section class="roadmap-section">
                <div class="section-header">
                    <h2 class="section-title">目標達成のためのロードマップ</h2>
                </div>

                <!-- ビジョン（将来像）カード -->
                <div class="vision-cards">
                    <div class="vision-card vision-career" data-vision-type="career_after">
                        <div class="vision-icon"><i class="fas fa-graduation-cap"></i></div>
                        <div class="vision-content">
                            <span class="vision-label">卒業後の進路</span>
                            <?php if ($visions['career_after']['title']): ?>
                                <div class="vision-title"><?= h($visions['career_after']['title']) ?></div>
                            <?php else: ?>
                                <div class="vision-title vision-empty">クリックして設定</div>
                            <?php endif; ?>
                        </div>
                        <div class="vision-edit-hint"><i class="fas fa-pen"></i></div>
                    </div>
                    <div class="vision-card vision-3year" data-vision-type="three_year">
                        <div class="vision-icon"><i class="fas fa-rocket"></i></div>
                        <div class="vision-content">
                            <span class="vision-label">3年後の理想像</span>
                            <?php if ($visions['three_year']['title']): ?>
                                <div class="vision-title"><?= h($visions['three_year']['title']) ?></div>
                            <?php else: ?>
                                <div class="vision-title vision-empty">クリックして設定</div>
                            <?php endif; ?>
                        </div>
                        <div class="vision-edit-hint"><i class="fas fa-pen"></i></div>
                    </div>
                    <div class="vision-card vision-1year" data-vision-type="one_year">
                        <div class="vision-icon"><i class="fas fa-star"></i></div>
                        <div class="vision-content">
                            <span class="vision-label">1年後の理想像</span>
                            <?php if ($visions['one_year']['title']): ?>
                                <div class="vision-title"><?= h($visions['one_year']['title']) ?></div>
                            <?php else: ?>
                                <div class="vision-title vision-empty">クリックして設定</div>
                            <?php endif; ?>
                        </div>
                        <div class="vision-edit-hint"><i class="fas fa-pen"></i></div>
                    </div>
                </div>

                <!-- 月次マイルストーン -->
                <?php if ($enrollment && !empty($milestones)): ?>
                    <div class="course-info">
                        <span class="course-name"><?= h($enrollment['course_title']) ?></span>
                        <span class="course-period">（受講期間: <?= $totalMonths ?>ヶ月）</span>
                        <span class="current-month-badge">現在 <?= $currentMonthNumber ?>ヶ月目</span>
                    </div>
                    <div class="milestones-grid">
                        <?php foreach ($milestones as $ms): ?>
                            <div class="milestone-wrapper <?= $ms['is_completed'] ? 'milestone-completed' : '' ?> <?= $ms['is_current'] ? 'milestone-current' : '' ?>"
                                data-milestone-id="<?= $ms['id'] ?>"
                                data-enrollment-id="<?= $ms['enrollment_id'] ?>"
                                data-month="<?= $ms['month_number'] ?>">
                                <div class="milestone-marker">
                                    <span class="milestone-month-num"><?= $ms['month_number'] ?></span>
                                    <?php if ($ms['is_completed']): ?>
                                        <i class="fas fa-check milestone-marker-check"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="milestone-connector"></div>
                                <div class="milestone-card">
                                    <div class="milestone-card-header">
                                        <span class="milestone-month-label"><?= $ms['month_number'] ?>ヶ月目</span>
                                    </div>
                                    <div class="milestone-card-body">
                                        <?php if ($ms['title']): ?>
                                            <div class="milestone-title"><?= h($ms['title']) ?></div>
                                        <?php else: ?>
                                            <div class="milestone-title milestone-empty">クリックして目標を設定</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="milestone-card-footer">
                                        <span class="milestone-date"><?= date('Y/m/d', strtotime($ms['target_date'])) ?>まで</span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-roadmap">
                        <p>受講中のコースがありません</p>
                    </div>
                <?php endif; ?>
                </div>
            </section>

            <!-- ============================================ -->
            <!-- C. 今週のタスク -->
            <!-- ============================================ -->
            <section class="week-tasks-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-calendar-week"></i> 今週のタスク
                        <span class="section-count"><?= count($thisWeekTasks) ?>件 今週のアクションプラン</span>
                    </h2>
                    <button type="button" class="btn btn-add-task" id="btnAddTask">
                        <i class="fas fa-plus"></i> タスクを追加する
                    </button>
                </div>

                <?php if (!empty($thisWeekTasks)): ?>
                    <div class="week-task-cards">
                        <?php foreach (array_slice($thisWeekTasks, 0, 6) as $wt): ?>
                            <div class="week-task-card">
                                <div class="week-task-top">
                                    <span class="task-type-badge <?= getTaskTypeClass($wt['task_type']) ?>">
                                        <?= getTaskTypeLabel($wt['task_type']) ?>
                                    </span>
                                    <span class="task-status-badge <?= getTaskStatusClass($wt['status']) ?>">
                                        <?= getTaskStatusLabel($wt['status']) ?>
                                    </span>
                                </div>
                                <h3 class="week-task-title"><?= h($wt['title']) ?></h3>
                                <div class="week-task-meta">
                                    <?php if ($wt['description']): ?>
                                        <span class="week-task-desc"><?= h(mb_strimwidth($wt['description'], 0, 40, '...')) ?></span>
                                    <?php endif; ?>
                                    <?php if ($wt['target_count']): ?>
                                        <?php $pct = min(100, round(($wt['completed_count'] / $wt['target_count']) * 100)); ?>
                                        <div class="week-task-progress">
                                            <div class="progress-header">
                                                <span class="progress-label"><?= $wt['completed_count'] ?>/<?= $wt['target_count'] ?>件</span>
                                                <span class="progress-pct"><?= $pct ?>%</span>
                                            </div>
                                            <div class="progress-bar-bg">
                                                <div class="progress-bar-fill" style="width: <?= $pct ?>%"></div>
                                            </div>
                                            <div class="week-task-actions">
                                                <button type="button" class="btn-icon btn-sm btn-decrement" data-task-id="<?= $wt['id'] ?>" <?= $wt['completed_count'] <= 0 ? 'disabled' : '' ?>>
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <span class="progress-counter progress-counter-sm"
                                                    data-task-id="<?= $wt['id'] ?>"
                                                    data-completed="<?= $wt['completed_count'] ?>"
                                                    data-target="<?= $wt['target_count'] ?>"
                                                    data-title="<?= h($wt['title']) ?>">
                                                    <?= $wt['completed_count'] ?>/<?= $wt['target_count'] ?>
                                                </span>
                                                <button type="button" class="btn-icon btn-sm btn-increment" data-task-id="<?= $wt['id'] ?>" <?= $wt['completed_count'] >= $wt['target_count'] ? 'disabled' : '' ?>>
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-week-tasks">
                        <p>今週のタスクはありません</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- ============================================ -->
            <!-- D. タスク一覧（ルーティンタスクも作成したい） -->
            <!-- ============================================ -->
            <section class="task-list-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i> タスク一覧
                    </h2>
                    <button type="button" class="btn btn-add-filter" id="btnAddFilter">
                        <i class="fas fa-plus"></i> スタイルフィルタ追加
                    </button>
                </div>

                <!-- フィルタータブ -->
                <div class="filter-tabs">
                    <button type="button" class="filter-tab" data-filter="one_time">
                        単発 <span class="count"><?= $stats['one_time_total'] ?></span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="routine">
                        ルーティン <span class="count"><?= $stats['routine_total'] ?></span>
                    </button>
                </div>

                <!-- ステータスフィルター -->
                <div class="status-filters">
                    <button type="button" class="status-filter-btn active" data-status="all">すべて</button>
                    <button type="button" class="status-filter-btn" data-status="in_progress">進行中</button>
                    <button type="button" class="status-filter-btn" data-status="completed">完了</button>
                    <button type="button" class="status-filter-btn" data-status="overdue">期限切れ</button>
                </div>

                <!-- テーブル -->
                <div class="table-wrapper">
                    <table class="task-table">
                        <thead>
                            <tr>
                                <th class="col-no">No.</th>
                                <th class="col-task">タスク</th>
                                <th class="col-status">ステータス</th>
                                <th class="col-priority">優先度</th>
                                <th class="col-due">期限</th>
                                <th class="col-action">アクション</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $t): ?>
                                <tr class="task-row"
                                    data-status="<?= h($t['status']) ?>"
                                    data-type="<?= h($t['task_type']) ?>"
                                    data-overdue="<?= $t['is_overdue'] ? '1' : '0' ?>"
                                    data-this-week="<?= $t['is_this_week'] ? '1' : '0' ?>"
                                    data-today="<?= $t['is_today'] ? '1' : '0' ?>"
                                    data-task-id="<?= $t['id'] ?>">
                                    <td class="col-no"><?= $t['number'] ?></td>
                                    <td class="col-task">
                                        <div class="task-cell">
                                            <div class="task-name-row">
                                                <span class="task-type-dot <?= getTaskTypeClass($t['task_type']) ?>"></span>
                                                <span class="task-name"><?= h($t['title']) ?></span>
                                            </div>
                                            <?php if ($t['description']): ?>
                                                <span class="task-desc"><?= h(mb_strimwidth($t['description'], 0, 60, '...')) ?></span>
                                            <?php endif; ?>
                                            <?php if ($t['target_count']): ?>
                                                <span class="task-target">目標: <?= $t['completed_count'] ?>/<?= $t['target_count'] ?>件</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="col-status">
                                        <span class="task-status-badge <?= getTaskStatusClass($t['status']) ?>">
                                            <?= getTaskStatusLabel($t['status']) ?>
                                        </span>
                                    </td>
                                    <td class="col-priority">
                                        <span class="task-priority-badge <?= getTaskPriorityClass($t['priority']) ?>">
                                            <?= getTaskPriorityLabel($t['priority']) ?>
                                        </span>
                                    </td>
                                    <td class="col-due">
                                        <?php if ($t['task_type'] === 'routine'): ?>
                                            <div class="due-cell">
                                                <?php if ($t['routine_frequency']): ?>
                                                    <span class="routine-freq">
                                                        <?php
                                                        $freqLabels = ['daily' => '毎日', 'weekly' => '毎週', 'monthly' => '毎月'];
                                                        echo $freqLabels[$t['routine_frequency']] ?? '';
                                                        ?>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if ($t['routine_end_date']): ?>
                                                    <span class="due-date"><?= date('n/j', strtotime($t['routine_end_date'])) ?>まで</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php elseif ($t['due_date']): ?>
                                            <div class="due-cell">
                                                <span class="due-date"><?= date('n/j', strtotime($t['due_date'])) ?></span>
                                                <?php if ($t['is_overdue']): ?>
                                                    <span class="due-alert overdue"><?= abs($t['days_until_due']) ?>日超過</span>
                                                <?php elseif ($t['days_until_due'] !== null && $t['days_until_due'] <= 3 && $t['days_until_due'] >= 0): ?>
                                                    <span class="due-alert soon"><?= $t['days_until_due'] ?>日後</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="no-due">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="col-action">
                                        <div class="action-buttons">
                                            <button type="button" class="btn-icon btn-edit" title="編集" data-task-id="<?= $t['id'] ?>">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button type="button" class="btn-icon btn-delete" title="削除" data-task-id="<?= $t['id'] ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($tasks)): ?>
                    <div class="empty-table">
                        <p>アクションタスクがありません</p>
                    </div>
                <?php endif; ?>
            </section>

        </div>
    </div>

    <!-- ============================================ -->
    <!-- タスク追加/編集モーダル -->
    <!-- ============================================ -->
    <div class="modal-overlay" id="taskModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="taskModalTitle">タスクを追加</h3>
                <button type="button" class="modal-close" id="taskModalClose">&times;</button>
            </div>
            <form id="taskForm">
                <input type="hidden" name="task_id" id="taskFormId" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>セッション <span class="required">*</span></label>
                        <select name="session_id" id="taskSessionId" required>
                            <option value="">選択してください</option>
                            <?php foreach ($sessions as $s): ?>
                                <option value="<?= $s['id'] ?>">第<?= $s['session_number'] ?>回 <?= h($s['session_title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>タスク名 <span class="required">*</span></label>
                        <input type="text" name="title" id="taskTitle" required placeholder="タスク名を入力">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>タスク種別</label>
                            <select name="task_type" id="taskType">
                                <option value="one_time">単発</option>
                                <option value="routine">ルーティン</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>優先度</label>
                            <select name="priority" id="taskPriority">
                                <option value="high">高</option>
                                <option value="medium" selected>中</option>
                                <option value="low">低</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>説明・メモ</label>
                        <textarea name="description" id="taskDescription" rows="3" placeholder="目的やメモを入力"></textarea>
                    </div>
                    <div id="oneTimeFields">
                        <div class="form-group">
                            <label>期限</label>
                            <input type="datetime-local" name="due_date" id="taskDueDate">
                        </div>
                    </div>
                    <div id="routineFields" style="display:none;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>開始日</label>
                                <input type="date" name="routine_start_date" id="taskRoutineStart">
                            </div>
                            <div class="form-group">
                                <label>終了日</label>
                                <input type="date" name="routine_end_date" id="taskRoutineEnd">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>頻度</label>
                            <select name="routine_frequency" id="taskRoutineFreq">
                                <option value="daily">毎日</option>
                                <option value="weekly">毎週</option>
                                <option value="monthly">毎月</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label id="taskTargetLabel">目標件数</label>
                            <input type="number" name="target_count" id="taskTargetCount" min="1" placeholder="例: 5">
                        </div>
                        <div class="form-group">
                            <label>見積時間（分）</label>
                            <input type="number" name="estimated_minutes" id="taskEstMinutes" min="0" placeholder="例: 60">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="taskModalCancel">キャンセル</button>
                    <button type="submit" class="btn btn-primary" id="taskModalSubmit">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- 目標編集モーダル -->
    <!-- ============================================ -->
    <div class="modal-overlay" id="goalModal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h3 class="modal-title" id="goalModalTitle">目標を編集</h3>
                <button type="button" class="modal-close" id="goalModalClose">&times;</button>
            </div>
            <form id="goalForm">
                <input type="hidden" name="goal_id" id="goalFormId" value="">
                <input type="hidden" name="goal_type" id="goalFormType" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>目標タイトル <span class="required">*</span></label>
                        <input type="text" name="title" id="goalTitle" required placeholder="目標を入力">
                    </div>
                    <div class="form-group">
                        <label>詳細説明</label>
                        <textarea name="description" id="goalDescription" rows="3" placeholder="詳細を入力"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="goalModalCancel">キャンセル</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- ロードマップ追加モーダル -->
    <!-- ============================================ -->
    <div class="modal-overlay" id="roadmapModal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h3 class="modal-title">ロードマップステップを追加</h3>
                <button type="button" class="modal-close" id="roadmapModalClose">&times;</button>
            </div>
            <form id="roadmapForm">
                <input type="hidden" name="step_id" id="roadmapFormId" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>ステップタイトル <span class="required">*</span></label>
                        <input type="text" name="title" id="roadmapTitle" required placeholder="ステップ名を入力">
                    </div>
                    <div class="form-group">
                        <label>説明</label>
                        <textarea name="description" id="roadmapDescription" rows="2" placeholder="詳細を入力"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>目標日</label>
                            <input type="date" name="target_date" id="roadmapTargetDate">
                        </div>
                        <div class="form-group">
                            <label>ステップ番号</label>
                            <input type="number" name="step_number" id="roadmapStepNumber" min="1" value="<?= count($roadmapSteps) + 1 ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="roadmapModalCancel">キャンセル</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- ビジョン（将来像）編集モーダル -->
    <!-- ============================================ -->
    <div class="modal-overlay" id="visionModal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h3 class="modal-title" id="visionModalTitle">ビジョンを編集</h3>
                <button type="button" class="modal-close" id="visionModalClose">&times;</button>
            </div>
            <form id="visionForm">
                <input type="hidden" name="vision_type" id="visionFormType" value="">
                <div class="modal-body">
                    <div class="vision-type-display" id="visionTypeDisplay">卒業後の進路</div>
                    <div class="form-group">
                        <label>あなたの理想像・目標</label>
                        <input type="text" name="title" id="visionTitle" placeholder="例: Webエンジニアとして独立する">
                    </div>
                    <div class="form-group">
                        <label>詳細（具体的なイメージ）</label>
                        <textarea name="description" id="visionDescription" rows="4" placeholder="例: フリーランスとして月収50万円を達成し、好きな場所で働けるようになる"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="visionModalCancel">キャンセル</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- 月次マイルストーン編集モーダル -->
    <!-- ============================================ -->
    <div class="modal-overlay" id="milestoneModal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h3 class="modal-title" id="milestoneModalTitle">月次目標を編集</h3>
                <button type="button" class="modal-close" id="milestoneModalClose">&times;</button>
            </div>
            <form id="milestoneForm">
                <input type="hidden" name="milestone_id" id="milestoneFormId" value="">
                <input type="hidden" name="enrollment_id" id="milestoneEnrollmentId" value="">
                <input type="hidden" name="month_number" id="milestoneMonthNumber" value="">
                <div class="modal-body">
                    <div class="milestone-month-display" id="milestoneMonthDisplay">1ヶ月目の目標</div>
                    <div class="form-group">
                        <label>目標タイトル</label>
                        <input type="text" name="title" id="milestoneTitle" placeholder="例: 基礎スキルを習得する">
                    </div>
                    <div class="form-group">
                        <label>詳細説明</label>
                        <textarea name="description" id="milestoneDescription" rows="3" placeholder="具体的な達成イメージを入力"></textarea>
                    </div>
                    <div class="form-group milestone-complete-toggle">
                        <label class="toggle-label">
                            <input type="checkbox" name="is_completed" id="milestoneCompleted" value="1">
                            <span class="toggle-text">達成済みとしてマーク</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="milestoneModalCancel">キャンセル</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- 進捗入力モーダル -->
    <!-- ============================================ -->
    <div class="modal-overlay" id="progressModal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h3 class="modal-title" id="progressModalTitle">進捗を入力</h3>
                <button type="button" class="modal-close" id="progressModalClose">&times;</button>
            </div>
            <form id="progressForm">
                <input type="hidden" name="task_id" id="progressTaskId" value="">
                <div class="modal-body">
                    <div class="progress-modal-display">
                        <span class="progress-modal-task-name" id="progressTaskName"></span>
                        <div class="progress-modal-bar-wrapper">
                            <div class="progress-bar-bg progress-bar-bg-lg">
                                <div class="progress-bar-fill" id="progressModalBar" style="width: 0%"></div>
                            </div>
                            <span class="progress-modal-pct" id="progressModalPct">0%</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>達成件数</label>
                        <div class="progress-input-row">
                            <button type="button" class="btn-icon btn-modal-dec" id="progressDec">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="set_value" id="progressValue" min="0" class="progress-number-input">
                            <span class="progress-slash">/</span>
                            <span class="progress-target-display" id="progressTargetDisplay">0</span>
                            <span class="progress-unit">件</span>
                            <button type="button" class="btn-icon btn-modal-inc" id="progressInc">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" id="progressModalCancel">キャンセル</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Chart.jsデータ -->
    <script>
        var chartLabels = <?= json_encode($chartLabels) ?>;
        var chartData = <?= json_encode($chartData) ?>;
    </script>

    <script src="../../assets/js/sidebar.js"></script>
    <script src="top.js"></script>
</body>

</html>