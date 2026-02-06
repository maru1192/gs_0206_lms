// メンタリングページ用JavaScript（jQuery使用）
$(function() {
    const sessionId = window.MENTORING_DATA?.sessionId;
    const userId = window.MENTORING_DATA?.userId;

    // ============================================
    // 次週の目標編集機能
    // ============================================
    const $goalDisplay = $('#goalDisplay');
    const $goalEdit = $('#goalEdit');
    const $editGoalBtn = $('#editGoal');
    const $saveGoalBtn = $('#saveGoal');
    const $cancelGoalBtn = $('#cancelGoal');
    const $goalInput = $('#goalInput');

    let originalGoal = '';

    // 編集モードに切り替え
    $editGoalBtn.on('click', function() {
        originalGoal = $goalInput.val();
        $goalDisplay.hide();
        $editGoalBtn.hide();
        $goalEdit.show();
        $goalInput.focus();
    });

    // 保存
    $saveGoalBtn.on('click', function() {
        const newGoal = $goalInput.val().trim();
        
        // Ajax通信で保存
        $.ajax({
            url: '/gs_code/lms0128/models/mentoring/update_goal.php',
            type: 'POST',
            data: {
                session_id: sessionId,
                goal: newGoal
            },
            dataType: 'json'
        }).done(function(res) {
            if (res.ok) {
                // 表示を更新してモード切り替え
                if (newGoal) {
                    $goalDisplay.html(escapeHtml(newGoal).replace(/\n/g, '<br>'));
                } else {
                    $goalDisplay.html('<span class="empty-text">目標を設定してください</span>');
                }
                $goalEdit.hide();
                $goalDisplay.show();
                $editGoalBtn.show();
            } else {
                alert('保存に失敗しました: ' + (res.error || '不明なエラー'));
            }
        }).fail(function() {
            alert('保存に失敗しました。もう一度お試しください。');
        });
    });

    // キャンセル
    $cancelGoalBtn.on('click', function() {
        $goalInput.val(originalGoal);
        $goalEdit.hide();
        $goalDisplay.show();
        $editGoalBtn.show();
    });

    // Enterキーで保存、Escキーでキャンセル
    $goalInput.on('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            $saveGoalBtn.click();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            $cancelGoalBtn.click();
        }
    });

    // ============================================
    // タスク完了チェックボックス
    // ============================================
    $('.task-complete-checkbox').on('change', function() {
        const $checkbox = $(this);
        const taskId = $checkbox.data('task-id');
        const isCompleted = $checkbox.prop('checked');
        
        $.ajax({
            url: '/gs_code/lms0128/models/mentoring/task_crud.php',
            type: 'POST',
            data: {
                action: 'update_status',
                task_id: taskId,
                status: isCompleted ? 'completed' : 'pending'
            },
            dataType: 'json'
        }).done(function(res) {
            if (res.ok) {
                // タイトルのスタイルを切り替え
                const $title = $checkbox.siblings('.task-title');
                if (isCompleted) {
                    $title.addClass('completed');
                } else {
                    $title.removeClass('completed');
                }
            } else {
                alert('更新に失敗しました');
                $checkbox.prop('checked', !isCompleted);
            }
        }).fail(function() {
            alert('更新に失敗しました');
            $checkbox.prop('checked', !isCompleted);
        });
    });

    // ============================================
    // タスク削除
    // ============================================
    $('.btn-delete-task').on('click', function() {
        const taskId = $(this).data('task-id');
        
        if (!confirm('このタスクを削除してもよろしいですか？')) {
            return;
        }
        
        $.ajax({
            url: '/gs_code/lms0128/models/mentoring/task_crud.php',
            type: 'POST',
            data: {
                action: 'delete',
                task_id: taskId
            },
            dataType: 'json'
        }).done(function(res) {
            if (res.ok) {
                // ページリロード（PHPベースなので）
                location.reload();
            } else {
                alert('削除に失敗しました');
            }
        }).fail(function() {
            alert('削除に失敗しました');
        });
    });

    // ============================================
    // タスク追加機能
    // ============================================
    // タスク追加ボタンクリック
    $('#addTaskBtn').on('click', function() {
        // フォームをリセット
        $('#addTaskForm')[0].reset();
        // 単発タスクのフィールドを表示
        $('#addTaskForm .one-time-fields').show();
        $('#addTaskForm .routine-fields').hide();
        // モーダルを表示
        $('#addTaskModal').fadeIn(300);
    });

    // モーダルを閉じる
    $('#closeAddTaskModal, #cancelAddTask').on('click', function() {
        $('#addTaskModal').fadeOut(300);
    });

    // モーダルの外側をクリックしたら閉じる
    $('#addTaskModal').on('click', function(e) {
        if ($(e.target).is('#addTaskModal')) {
            $('#addTaskModal').fadeOut(300);
        }
    });

    // タスク種類切り替え（モーダル内）
    $('#addTaskType').on('change', function() {
        const taskType = $(this).val();
        const $oneTimeFields = $('#addTaskForm .one-time-fields');
        const $routineFields = $('#addTaskForm .routine-fields');

        if (taskType === 'routine') {
            $oneTimeFields.hide();
            $routineFields.show();
        } else {
            $oneTimeFields.show();
            $routineFields.hide();
        }
    });

    // タスク追加フォーム送信
    $('#addTaskForm').on('submit', function(e) {
        e.preventDefault();

        const formData = {
            session_id: sessionId,
            title: $(this).find('[name="title"]').val(),
            task_type: $(this).find('[name="task_type"]').val(),
            description: $(this).find('[name="description"]').val(),
            estimated_minutes: $(this).find('[name="estimated_minutes"]').val(),
            priority: $(this).find('[name="priority"]').val(),
            due_date: $(this).find('[name="due_date"]').val(),
            target_count: $(this).find('[name="target_count"]').val(),
            routine_start_date: $(this).find('[name="routine_start_date"]').val(),
            routine_end_date: $(this).find('[name="routine_end_date"]').val(),
            routine_frequency: $(this).find('[name="routine_frequency"]').val()
        };

        // バリデーション
        if (!formData.title.trim()) {
            alert('タイトルを入力してください');
            return;
        }

        // Ajax通信で追加
        $.ajax({
            url: '/gs_code/lms0128/models/mentoring/create_task.php',
            type: 'POST',
            data: formData,
            dataType: 'json'
        }).done(function(res) {
            if (res.success) {
                alert('タスクを追加しました');
                location.reload();
            } else {
                alert('追加に失敗しました: ' + (res.message || '不明なエラー'));
            }
        }).fail(function() {
            alert('追加に失敗しました。もう一度お試しください。');
        });
    });

    // ============================================
    // タスク編集機能
    // ============================================
    $('.btn-edit-task').on('click', function() {
        const taskId = $(this).data('task-id');
        const $taskCard = $(this).closest('.task-card');
        const $displayMode = $taskCard.find('.task-display-mode');
        const $editMode = $taskCard.find('.task-edit-mode');

        // データ属性から値を取得
        const taskType = $taskCard.data('task-type');
        const title = $taskCard.data('title');
        const description = $taskCard.data('description');
        const estimatedMinutes = $taskCard.data('estimated-minutes');
        const priority = $taskCard.data('priority');
        const dueDate = $taskCard.data('due-date');
        const targetCount = $taskCard.data('target-count');
        const routineStart = $taskCard.data('routine-start');
        const routineEnd = $taskCard.data('routine-end');
        const routineFrequency = $taskCard.data('routine-frequency');

        // フォームに値を設定
        $editMode.find('[name="title"]').val(title);
        $editMode.find('[name="task_type"]').val(taskType);
        $editMode.find('[name="description"]').val(description);
        $editMode.find('[name="estimated_minutes"]').val(estimatedMinutes || '');
        $editMode.find('[name="priority"]').val(priority);
        $editMode.find('[name="due_date"]').val(dueDate || '');
        $editMode.find('[name="target_count"]').val(targetCount || '');
        $editMode.find('[name="routine_start_date"]').val(routineStart || '');
        $editMode.find('[name="routine_end_date"]').val(routineEnd || '');
        $editMode.find('[name="routine_frequency"]').val(routineFrequency || 'daily');

        // タスク種類に応じてフィールドの表示/非表示を切り替え
        toggleTaskFields($editMode, taskType);

        // 表示モードを非表示、編集モードを表示
        $displayMode.hide();
        $editMode.show();
    });

    // タスク種類切り替え時のフィールド表示制御
    $(document).on('change', '.task-edit-mode [name="task_type"]', function() {
        const $editMode = $(this).closest('.task-edit-mode');
        const taskType = $(this).val();
        toggleTaskFields($editMode, taskType);
    });

    // タスク保存
    $(document).on('click', '.btn-save-task', function() {
        const $editMode = $(this).closest('.task-edit-mode');
        const $taskCard = $(this).closest('.task-card');
        const taskId = $taskCard.data('task-id');

        // フォームデータを取得
        const formData = {
            task_id: taskId,
            title: $editMode.find('[name="title"]').val(),
            task_type: $editMode.find('[name="task_type"]').val(),
            description: $editMode.find('[name="description"]').val(),
            estimated_minutes: $editMode.find('[name="estimated_minutes"]').val(),
            priority: $editMode.find('[name="priority"]').val(),
            due_date: $editMode.find('[name="due_date"]').val(),
            target_count: $editMode.find('[name="target_count"]').val(),
            routine_start_date: $editMode.find('[name="routine_start_date"]').val(),
            routine_end_date: $editMode.find('[name="routine_end_date"]').val(),
            routine_frequency: $editMode.find('[name="routine_frequency"]').val()
        };

        // バリデーション
        if (!formData.title.trim()) {
            alert('タイトルを入力してください');
            return;
        }

        // Ajax通信で保存
        $.ajax({
            url: '/gs_code/lms0128/models/mentoring/update_task.php',
            type: 'POST',
            data: formData,
            dataType: 'json'
        }).done(function(res) {
            if (res.success) {
                // 保存成功：ページをリロードして最新の状態を反映
                alert('タスクを更新しました');
                location.reload();
            } else {
                alert('保存に失敗しました: ' + (res.message || '不明なエラー'));
            }
        }).fail(function() {
            alert('保存に失敗しました。もう一度お試しください。');
        });
    });

    // タスク編集キャンセル
    $(document).on('click', '.btn-cancel-edit', function() {
        const $editMode = $(this).closest('.task-edit-mode');
        const $taskCard = $(this).closest('.task-card');
        const $displayMode = $taskCard.find('.task-display-mode');

        // 編集モードを非表示、表示モードを表示
        $editMode.hide();
        $displayMode.show();
    });

    // タスク種類に応じてフィールドを表示/非表示
    function toggleTaskFields($editMode, taskType) {
        const $oneTimeFields = $editMode.find('.one-time-fields');
        const $routineFields = $editMode.find('.routine-fields');

        if (taskType === 'routine') {
            $oneTimeFields.hide();
            $routineFields.show();
        } else {
            $oneTimeFields.show();
            $routineFields.hide();
        }
    }

    // ============================================
    // ユーティリティ関数
    // ============================================
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
