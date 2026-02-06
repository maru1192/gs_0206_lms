/**
 * アクションタスクTOPページ JavaScript
 */
$(function () {

    var BASE = '/gs_code/lms0128';

    // ============================================
    // Chart.js - タスク完了率の推移
    // ============================================
    var ctx = document.getElementById('completionChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: '完了率 (%)',
                    data: chartData,
                    borderColor: '#1da1f2',
                    backgroundColor: 'rgba(29, 161, 242, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1da1f2',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.parsed.y + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function (v) { return v + '%'; },
                            font: { size: 11 },
                            color: '#657786'
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        ticks: {
                            font: { size: 11 },
                            color: '#657786'
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // ============================================
    // フィルタータブ（タイプフィルター）
    // ============================================
    var currentTypeFilter = 'all';
    var currentStatusFilter = 'all';

    function applyFilters() {
        $('.task-row').each(function () {
            var $row = $(this);
            var status = $row.data('status');
            var type = $row.data('type');
            var isOverdue = $row.data('overdue') === 1 || $row.data('overdue') === '1';

            var showType = false;
            var showStatus = false;

            // タイプフィルター
            switch (currentTypeFilter) {
                case 'all': showType = true; break;
                case 'routine': showType = (type === 'routine'); break;
                case 'one_time': showType = (type === 'one_time'); break;
            }

            // ステータスフィルター
            switch (currentStatusFilter) {
                case 'all': showStatus = true; break;
                case 'overdue': showStatus = isOverdue; break;
                default: showStatus = (status === currentStatusFilter); break;
            }

            if (showType && showStatus) {
                $row.removeClass('hidden');
            } else {
                $row.addClass('hidden');
            }
        });

        // 空メッセージ
        var visible = $('.task-row:not(.hidden)').length;
        $('.empty-filter-message').remove();
        if (visible === 0 && $('.task-row').length > 0) {
            $('.task-table tbody').append(
                '<tr class="empty-filter-message">' +
                '<td colspan="6" style="text-align:center;padding:40px;color:#657786;">' +
                '該当するタスクがありません</td></tr>'
            );
        }
    }

    $('.filter-tab').on('click', function () {
        if ($(this).hasClass('active')) {
            // アクティブなタブを再クリック → 全表示に戻す
            currentTypeFilter = 'all';
            $(this).removeClass('active');
        } else {
            currentTypeFilter = $(this).data('filter');
            $('.filter-tab').removeClass('active');
            $(this).addClass('active');
        }
        applyFilters();
    });

    $('.status-filter-btn').on('click', function () {
        currentStatusFilter = $(this).data('status');
        $('.status-filter-btn').removeClass('active');
        $(this).addClass('active');
        applyFilters();
    });

    // ============================================
    // タスク操作: 完了/再開/削除
    // ============================================
    $(document).on('click', '.btn-complete', function () {
        var taskId = $(this).data('task-id');
        updateTaskStatus(taskId, 'completed');
    });

    $(document).on('click', '.btn-reopen', function () {
        var taskId = $(this).data('task-id');
        updateTaskStatus(taskId, 'in_progress');
    });

    $(document).on('click', '.btn-delete', function () {
        var taskId = $(this).data('task-id');
        if (confirm('このタスクを削除しますか？')) {
            $.post(BASE + '/models/mentoring/task_crud.php', {
                action: 'delete',
                task_id: taskId
            }, function (res) {
                if (res.success || res.ok) {
                    location.reload();
                } else {
                    alert(res.error || res.message || 'エラーが発生しました');
                }
            }, 'json');
        }
    });

    function updateTaskStatus(taskId, status) {
        $.post(BASE + '/models/mentoring/task_crud.php', {
            action: 'update_status',
            task_id: taskId,
            status: status
        }, function (res) {
            if (res.success || res.ok) {
                location.reload();
            } else {
                alert(res.error || res.message || 'エラーが発生しました');
            }
        }, 'json');
    }

    // ============================================
    // 進捗インクリメント / デクリメント（行内ボタン）
    // ============================================
    $(document).on('click', '.btn-increment', function () {
        var taskId = $(this).data('task-id');
        updateProgress(taskId, { delta: 1 });
    });

    $(document).on('click', '.btn-decrement', function () {
        var taskId = $(this).data('task-id');
        updateProgress(taskId, { delta: -1 });
    });

    function updateProgress(taskId, params) {
        var data = { action: 'update_progress', task_id: taskId };
        $.extend(data, params);

        $.post(BASE + '/models/mentoring/task_crud.php', data, function (res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.error || 'エラーが発生しました');
            }
        }, 'json');
    }

    // ============================================
    // 進捗入力モーダル（件数クリックで開く）
    // ============================================
    var $progressModal = $('#progressModal');
    var progressTarget = 0;

    $(document).on('click', '.progress-counter', function () {
        var taskId = $(this).data('task-id');
        var completed = parseInt($(this).data('completed')) || 0;
        var target = parseInt($(this).data('target')) || 0;
        var title = $(this).data('title') || '';

        progressTarget = target;
        $('#progressTaskId').val(taskId);
        $('#progressTaskName').text(title);
        $('#progressValue').val(completed).attr('max', target);
        $('#progressTargetDisplay').text(target);
        updateProgressModalBar(completed, target);
        $progressModal.addClass('show');
    });

    function updateProgressModalBar(completed, target) {
        var pct = target > 0 ? Math.min(100, Math.round((completed / target) * 100)) : 0;
        $('#progressModalBar').css('width', pct + '%');
        $('#progressModalPct').text(pct + '%');
    }

    // モーダル内の +/- ボタン
    $('#progressInc').on('click', function () {
        var $input = $('#progressValue');
        var val = Math.min(progressTarget, parseInt($input.val() || 0) + 1);
        $input.val(val);
        updateProgressModalBar(val, progressTarget);
    });

    $('#progressDec').on('click', function () {
        var $input = $('#progressValue');
        var val = Math.max(0, parseInt($input.val() || 0) - 1);
        $input.val(val);
        updateProgressModalBar(val, progressTarget);
    });

    // 数値直接入力時
    $('#progressValue').on('input', function () {
        var val = Math.max(0, Math.min(progressTarget, parseInt($(this).val() || 0)));
        updateProgressModalBar(val, progressTarget);
    });

    // モーダル閉じる
    $('#progressModalClose, #progressModalCancel').on('click', function () {
        $progressModal.removeClass('show');
    });
    $progressModal.on('click', function (e) {
        if (e.target === this) $progressModal.removeClass('show');
    });

    // 進捗保存
    $('#progressForm').on('submit', function (e) {
        e.preventDefault();
        var taskId = $('#progressTaskId').val();
        var setValue = parseInt($('#progressValue').val()) || 0;
        updateProgress(taskId, { set_value: setValue });
    });

    // ============================================
    // タスクモーダル
    // ============================================
    var $taskModal = $('#taskModal');

    // タスク種別切替
    var targetLabelMap = {
        'daily': '日次目標件数',
        'weekly': '週間目標件数',
        'monthly': '月間目標件数'
    };

    function updateTargetLabel() {
        if ($('#taskType').val() === 'routine') {
            var freq = $('#taskRoutineFreq').val() || 'weekly';
            $('#taskTargetLabel').text(targetLabelMap[freq] || '目標件数');
        } else {
            $('#taskTargetLabel').text('目標件数');
        }
    }

    $('#taskType').on('change', function () {
        if ($(this).val() === 'routine') {
            $('#routineFields').show();
            $('#oneTimeFields').hide();
        } else {
            $('#routineFields').hide();
            $('#oneTimeFields').show();
        }
        updateTargetLabel();
    });

    $('#taskRoutineFreq').on('change', function () {
        updateTargetLabel();
    });

    // 新規追加
    $('#btnAddTask').on('click', function () {
        $('#taskModalTitle').text('タスクを追加');
        $('#taskForm')[0].reset();
        $('#taskFormId').val('');
        $('#routineFields').hide();
        $('#oneTimeFields').show();
        updateTargetLabel();
        $taskModal.addClass('show');
    });

    // 編集
    $(document).on('click', '.btn-edit', function () {
        var taskId = $(this).data('task-id');

        // サーバーからタスクデータを取得
        $.get(BASE + '/models/action_tasks/get_task.php', { id: taskId }, function (res) {
            if (!res.success) {
                alert(res.message || 'タスクの取得に失敗しました');
                return;
            }

            var task = res.task;

            // モーダルタイトルを変更
            $('#taskModalTitle').text('タスクを編集');
            $('#taskFormId').val(taskId);

            // フォームにデータを反映
            $('#taskSessionId').val(task.mentoring_session_id || '');
            $('#taskTitle').val(task.title || '');
            $('#taskType').val(task.task_type || 'one_time');
            $('#taskPriority').val(task.priority || 'medium');
            $('#taskDescription').val(task.description || '');
            $('#taskDueDate').val(task.due_date || '');
            $('#taskRoutineStart').val(task.routine_start_date || '');
            $('#taskRoutineEnd').val(task.routine_end_date || '');
            $('#taskRoutineFreq').val(task.routine_frequency || 'daily');
            $('#taskTargetCount').val(task.target_count || '');
            $('#taskEstMinutes').val(task.estimated_minutes || '');

            // タスク種別に応じてフィールドを表示/非表示
            if (task.task_type === 'routine') {
                $('#oneTimeFields').hide();
                $('#routineFields').show();
                $('#taskTargetLabel').text('目標回数');
            } else {
                $('#oneTimeFields').show();
                $('#routineFields').hide();
                $('#taskTargetLabel').text('目標件数');
            }

            $taskModal.addClass('show');
        }, 'json').fail(function () {
            alert('タスクの取得に失敗しました');
        });
    });

    // モーダル閉じる
    $('#taskModalClose, #taskModalCancel').on('click', function () {
        $taskModal.removeClass('show');
    });

    $taskModal.on('click', function (e) {
        if (e.target === this) $taskModal.removeClass('show');
    });

    // タスク保存
    $('#taskForm').on('submit', function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var taskId = $('#taskFormId').val();
        var url = taskId
            ? BASE + '/models/mentoring/update_task.php'
            : BASE + '/models/mentoring/create_task.php';

        $.post(url, formData, function (res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || 'エラーが発生しました');
            }
        }, 'json');
    });

    // ============================================
    // 目標モーダル
    // ============================================
    var $goalModal = $('#goalModal');

    $('.goal-item').on('click', function () {
        var goalType = $(this).data('goal-type');
        var $text = $(this).find('.goal-text');
        var goalId = $text.data('goal-id') || '';
        var goalTitle = $text.text().trim();

        var typeLabels = {
            'yearly': '今年の目標（長期）',
            'half_year': '半年後の目標（中期）',
            'monthly': '今月の目標（短期）'
        };

        $('#goalModalTitle').text(typeLabels[goalType] || '目標を編集');
        $('#goalFormId').val(goalId);
        $('#goalFormType').val(goalType);
        $('#goalTitle').val(goalTitle === '未設定' ? '' : goalTitle);
        $('#goalDescription').val('');
        $goalModal.addClass('show');
    });

    $('#goalModalClose, #goalModalCancel').on('click', function () {
        $goalModal.removeClass('show');
    });

    $goalModal.on('click', function (e) {
        if (e.target === this) $goalModal.removeClass('show');
    });

    $('#goalForm').on('submit', function (e) {
        e.preventDefault();
        var formData = $(this).serialize() + '&target_year=' + new Date().getFullYear();

        $.post(BASE + '/models/action_tasks/save_goal.php', formData, function (res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || 'エラーが発生しました');
            }
        }, 'json');
    });

    // ============================================
    // ロードマップモーダル
    // ============================================
    var $roadmapModal = $('#roadmapModal');

    $('#btnAddRoadmap').on('click', function () {
        $('#roadmapForm')[0].reset();
        $('#roadmapFormId').val('');
        $roadmapModal.addClass('show');
    });

    $('#roadmapModalClose, #roadmapModalCancel').on('click', function () {
        $roadmapModal.removeClass('show');
    });

    $roadmapModal.on('click', function (e) {
        if (e.target === this) $roadmapModal.removeClass('show');
    });

    $('#roadmapForm').on('submit', function (e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.post(BASE + '/models/action_tasks/save_roadmap.php', formData, function (res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || 'エラーが発生しました');
            }
        }, 'json');
    });

    // ============================================
    // ロードマップステップ完了切替
    // ============================================
    $(document).on('click', '.step-item', function () {
        var stepId = $(this).data('step-id');
        if (!stepId) return;

        $.post(BASE + '/models/action_tasks/save_roadmap.php', {
            action: 'toggle_complete',
            step_id: stepId
        }, function (res) {
            if (res.success) {
                location.reload();
            }
        }, 'json');
    });

    // ============================================
    // 月次マイルストーンモーダル
    // ============================================
    var $milestoneModal = $('#milestoneModal');

    $(document).on('click', '.milestone-wrapper', function () {
        var milestoneId = $(this).data('milestone-id') || '';
        var enrollmentId = $(this).data('enrollment-id') || '';
        var monthNumber = $(this).data('month') || 1;
        var $titleEl = $(this).find('.milestone-title');
        var title = $titleEl.hasClass('milestone-empty') ? '' : $titleEl.text().trim();
        var isCompleted = $(this).hasClass('milestone-completed');

        $('#milestoneFormId').val(milestoneId);
        $('#milestoneEnrollmentId').val(enrollmentId);
        $('#milestoneMonthNumber').val(monthNumber);
        $('#milestoneMonthDisplay').text(monthNumber + 'ヶ月目の目標');
        $('#milestoneTitle').val(title);
        $('#milestoneDescription').val('');
        $('#milestoneCompleted').prop('checked', isCompleted);
        $milestoneModal.addClass('show');
    });

    $('#milestoneModalClose, #milestoneModalCancel').on('click', function () {
        $milestoneModal.removeClass('show');
    });

    $milestoneModal.on('click', function (e) {
        if (e.target === this) $milestoneModal.removeClass('show');
    });

    // マイルストーン保存
    $('#milestoneForm').on('submit', function (e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.post(BASE + '/models/action_tasks/save_milestone.php', formData, function (res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || 'エラーが発生しました');
            }
        }, 'json');
    });

    // 達成トグル（チェックボックス変更時に即反映はせず、保存時にまとめて送信）

    // ============================================
    // ビジョン（将来像）モーダル
    // ============================================
    var $visionModal = $('#visionModal');
    var visionTypeLabels = {
        'career_after': '卒業後の進路',
        'three_year': '3年後の理想像',
        'one_year': '1年後の理想像'
    };

    $(document).on('click', '.vision-card', function () {
        var visionType = $(this).data('vision-type');
        var $titleEl = $(this).find('.vision-title');
        var title = $titleEl.hasClass('vision-empty') ? '' : $titleEl.text().trim();

        $('#visionFormType').val(visionType);
        $('#visionTypeDisplay').text(visionTypeLabels[visionType] || 'ビジョン');
        $('#visionModalTitle').text(visionTypeLabels[visionType] + 'を編集');
        $('#visionTitle').val(title);
        $('#visionDescription').val('');
        $visionModal.addClass('show');
    });

    $('#visionModalClose, #visionModalCancel').on('click', function () {
        $visionModal.removeClass('show');
    });

    $visionModal.on('click', function (e) {
        if (e.target === this) $visionModal.removeClass('show');
    });

    // ビジョン保存
    $('#visionForm').on('submit', function (e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.post(BASE + '/models/action_tasks/save_vision.php', formData, function (res) {
            if (res.success) {
                location.reload();
            } else {
                alert(res.message || 'エラーが発生しました');
            }
        }, 'json');
    });

});
