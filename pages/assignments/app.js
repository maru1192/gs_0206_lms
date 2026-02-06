// 課題提出ページ用JavaScript（jQueryのみ使用）
$(function() {
    const assignmentData = window.ASSIGNMENT_DATA;
    let selectedFiles = [];

    // ============================================
    // 初期化
    // ============================================
    // 文字数カウント初期化
    updateCharCount();

    // ============================================
    // タブ切り替え
    // ============================================
    $('.tab-btn').on('click', function() {
        const tab = $(this).data('tab');

        $('.tab-btn').removeClass('active');
        $(this).addClass('active');

        $('.tab-content').removeClass('active').hide();
        $('#' + tab + 'Content').addClass('active').show();
    });

    // ============================================
    // セクションの開閉
    // ============================================
    $('#submissionToggle, #commentToggle').on('click', function() {
        $(this).toggleClass('collapsed');
        const contentId = $(this).attr('id').replace('Toggle', 'Content');
        $('#' + contentId).toggleClass('collapsed');
    });

    // ============================================
    // 文字数カウント
    // ============================================
    $('#textBody').on('input', updateCharCount);

    function updateCharCount() {
        const text = $('#textBody').val();
        const count = text.length;
        const $charCount = $('#charCount');

        if (assignmentData.minTextLength > 0) {
            if (count < assignmentData.minTextLength) {
                $charCount.css('color', '#e74c3c').text(count + '文字（最低' + assignmentData.minTextLength + '文字）');
            } else {
                $charCount.css('color', '#17bf63').text(count + '文字');
            }
        } else {
            $charCount.text(count + '文字');
        }
    }

    // ============================================
    // リンク追加・削除
    // ============================================
    $('#addLinkBtn').on('click', function() {
        const index = $('.link-item').length;
        const linkHtml =
            '<div class="link-item">' +
                '<input type="url" class="form-input link-input" placeholder="https://example.com" data-index="' + index + '">' +
                '<button type="button" class="btn-remove-link" onclick="removeLinkItem(this)">' +
                    '<i class="fas fa-times"></i>' +
                '</button>' +
            '</div>';
        $('#linksList').append(linkHtml);
    });

    window.removeLinkItem = function(button) {
        if ($('.link-item').length > 1) {
            $(button).closest('.link-item').remove();
        } else {
            $(button).closest('.link-item').find('input').val('');
        }
    };

    // ============================================
    // ファイルアップロード
    // ============================================
    $('#fileInput').on('change', function(e) {
        const files = Array.from(e.target.files);
        handleFiles(files);
    });

    // ドラッグ&ドロップ
    const $fileUploadLabel = $('.file-upload-label');

    $fileUploadLabel.on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css('border-color', '#1da1f2');
    });

    $fileUploadLabel.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css('border-color', '#e1e8ed');
    });

    $fileUploadLabel.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css('border-color', '#e1e8ed');

        const files = Array.from(e.originalEvent.dataTransfer.files);
        handleFiles(files);
    });

    function handleFiles(files) {
        selectedFiles = selectedFiles.concat(files);
        renderFiles();
    }

    function renderFiles() {
        let filesHtml = '';
        for (let i = 0; i < selectedFiles.length; i++) {
            const file = selectedFiles[i];
            filesHtml +=
                '<div class="file-item" data-index="' + i + '">' +
                    '<i class="fas fa-file"></i>' +
                    '<div class="file-info">' +
                        '<div class="file-name">' + escapeHtml(file.name) + '</div>' +
                        '<div class="file-size">' + formatFileSize(file.size) + '</div>' +
                    '</div>' +
                    '<button type="button" class="btn-remove-file" onclick="removeFile(' + i + ')">' +
                        '<i class="fas fa-times"></i>' +
                    '</button>' +
                '</div>';
        }
        $('#filesList').html(filesHtml);
    }

    window.removeFile = function(index) {
        selectedFiles.splice(index, 1);
        renderFiles();
        $('#fileInput').val('');
    };

    // ============================================
    // チェックリストのバリデーション
    // ============================================
    $(document).on('change', '.checklist-checkbox', function() {
        const $checkboxes = $('.checklist-checkbox');
        const total = $checkboxes.length;
        const checked = $checkboxes.filter(':checked').length;
        $('#confirmSubmit').prop('disabled', checked < total);
    });

    // ============================================
    // 提出ボタン
    // ============================================
    $('#submitBtn').on('click', function() {
        // バリデーション
        const validation = validateSubmission();
        if (!validation.valid) {
            alert(validation.message);
            return;
        }

        // チェックリストがある場合はモーダルを表示
        if (assignmentData.hasChecklists) {
            $('#submitModal').fadeIn(300);
        } else {
            // チェックリストがない場合は直接提出
            submitAssignment();
        }
    });

    // モーダルを閉じる
    $('#closeSubmitModal, #cancelSubmit').on('click', function() {
        $('#submitModal').fadeOut(300);
        $('.checklist-checkbox').prop('checked', false);
        $('#confirmSubmit').prop('disabled', true);
    });

    // モーダルの外側をクリックしたら閉じる
    $('#submitModal').on('click', function(e) {
        if ($(e.target).is('#submitModal')) {
            $(this).fadeOut(300);
        }
    });

    // 提出確定
    $('#confirmSubmit').on('click', function() {
        submitAssignment();
    });

    // ============================================
    // バリデーション
    // ============================================
    function validateSubmission() {
        // タイトルチェック
        if (assignmentData.titleEnabled && assignmentData.titleRequired) {
            const title = $('#submissionTitle').val().trim();
            if (!title) {
                return { valid: false, message: 'タイトルを入力してください' };
            }
        }

        // テキストチェック
        const textBody = $('#textBody').val().trim();
        if (assignmentData.minTextLength > 0 && textBody.length < assignmentData.minTextLength) {
            return {
                valid: false,
                message: 'テキストは最低' + assignmentData.minTextLength + '文字必要です（現在' + textBody.length + '文字）'
            };
        }

        // リンクチェック
        const links = [];
        $('.link-input').each(function() {
            const url = $(this).val().trim();
            if (url) {
                links.push(url);
            }
        });

        if (links.length > assignmentData.maxLinkCount) {
            return {
                valid: false,
                message: 'リンクは最大' + assignmentData.maxLinkCount + '件までです'
            };
        }

        // ファイルチェック
        if (selectedFiles.length > assignmentData.maxFileCount) {
            return {
                valid: false,
                message: 'ファイルは最大' + assignmentData.maxFileCount + '件までです'
            };
        }

        // ファイルサイズと拡張子チェック
        const allowedExtensions = assignmentData.allowedExtensions.split(',');
        for (let i = 0; i < selectedFiles.length; i++) {
            const file = selectedFiles[i];

            // サイズチェック
            if (file.size > assignmentData.maxFileSize) {
                const maxSizeMB = (assignmentData.maxFileSize / 1048576).toFixed(2);
                return {
                    valid: false,
                    message: 'ファイル「' + file.name + '」のサイズが大きすぎます（最大' + maxSizeMB + 'MB）'
                };
            }

            // 拡張子チェック
            const extension = file.name.split('.').pop().toLowerCase();
            if (allowedExtensions.indexOf(extension) === -1) {
                return {
                    valid: false,
                    message: 'ファイル「' + file.name + '」の拡張子は許可されていません'
                };
            }
        }

        // 少なくとも1つの提出物が必要
        const hasContent = textBody || links.length > 0 || selectedFiles.length > 0;
        if (!hasContent) {
            return { valid: false, message: '提出内容を入力してください' };
        }

        return { valid: true };
    }

    // ============================================
    // 提出処理
    // ============================================
    function submitAssignment() {
        $('#submitModal').fadeOut(300);
        $('#submitBtn').prop('disabled', true).text('提出中...');

        const formData = new FormData();
        formData.append('assignment_id', assignmentData.id);
        formData.append('submission_title', $('#submissionTitle').val().trim());
        formData.append('text_body', $('#textBody').val().trim());
        formData.append('comment', $('#comment').val().trim());

        // リンク
        const links = [];
        $('.link-input').each(function() {
            const url = $(this).val().trim();
            if (url) {
                links.push(url);
            }
        });
        formData.append('links', JSON.stringify(links));

        // ファイル
        for (let i = 0; i < selectedFiles.length; i++) {
            formData.append('files[]', selectedFiles[i]);
        }

        $.ajax({
            url: '/gs_code/lms0128/models/assignments/submit_assignment.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function(res) {
            if (res.success) {
                window.location.href = '/gs_code/lms0128/pages/assignments/detail.php?id=' + assignmentData.id + '&submitted=1';
            } else {
                alert('提出に失敗しました: ' + (res.message || '不明なエラー'));
                $('#submitBtn').prop('disabled', false).text('課題を提出する');
            }
        }).fail(function() {
            alert('提出に失敗しました。もう一度お試しください。');
            $('#submitBtn').prop('disabled', false).text('課題を提出する');
        });
    }

    // ============================================
    // ユーティリティ関数
    // ============================================
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) {
            return map[m];
        });
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
});
