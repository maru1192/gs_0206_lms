/**
 * 課題詳細ページ用JavaScript（jQuery）
 */
$(function () {

    // ============================================
    // 情報タブの切り替え
    // ============================================
    $('.info-tab-btn').on('click', function () {
        var tabName = $(this).data('tab');

        // ボタンのアクティブ状態を切り替え
        $('.info-tab-btn').removeClass('active');
        $(this).addClass('active');

        // コンテンツの表示を切り替え
        $('.info-tab-content').removeClass('active');
        $('.info-tab-content[data-content="' + tabName + '"]').addClass('active');
    });

    // ============================================
    // 提出詳細の表示
    // ============================================
    $('.btn-view-detail').on('click', function () {
        var submissionId = $(this).data('submission-id');
        var $panel = $('#submissionDetail_' + submissionId);

        // 他のパネルを閉じる
        $('.submission-detail-panel').not($panel).slideUp(200);

        // 対象のパネルを開く/閉じる
        if ($panel.is(':visible')) {
            $panel.slideUp(200);
        } else {
            $panel.slideDown(200);

            // パネルまでスクロール
            $('html, body').animate({
                scrollTop: $panel.offset().top - 100
            }, 300);
        }
    });

    // ============================================
    // 提出詳細パネルを閉じる
    // ============================================
    $('.btn-close-panel').on('click', function () {
        var submissionId = $(this).data('submission-id');
        var $panel = $('#submissionDetail_' + submissionId);
        $panel.slideUp(200);
    });

    // ============================================
    // テーブル行クリックで詳細を表示
    // ============================================
    $('.history-table tbody tr').on('click', function (e) {
        // ボタンをクリックした場合は除外
        if ($(e.target).closest('.btn-view-detail').length) {
            return;
        }

        var submissionId = $(this).data('submission-id');
        var $panel = $('#submissionDetail_' + submissionId);

        // 他のパネルを閉じる
        $('.submission-detail-panel').not($panel).slideUp(200);

        // 対象のパネルを開く
        if (!$panel.is(':visible')) {
            $panel.slideDown(200);

            // パネルまでスクロール
            $('html, body').animate({
                scrollTop: $panel.offset().top - 100
            }, 300);
        }
    });

    // テーブル行にホバー時のカーソル変更
    $('.history-table tbody tr').css('cursor', 'pointer');

});
