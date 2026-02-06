/**
 * 課題TOPページ JavaScript（jQuery）
 */
$(function() {

    // ============================================
    // フィルタータブ機能
    // ============================================
    $('.filter-tab').on('click', function() {
        var filter = $(this).data('filter');

        // アクティブ状態を切り替え
        $('.filter-tab').removeClass('active');
        $(this).addClass('active');

        // 行の表示/非表示を切り替え
        $('.assignment-row').each(function() {
            var status = $(this).data('status');
            var shouldShow = false;

            if (filter === 'all') {
                shouldShow = true;
            } else if (filter === 'not_submitted') {
                shouldShow = (status === 'not_submitted');
            } else if (filter === 'passed') {
                shouldShow = (status === 'passed');
            } else if (filter === 'rework') {
                shouldShow = (status === 'rework');
            } else if (filter === 'locked') {
                shouldShow = (status === 'locked');
            }

            if (shouldShow) {
                $(this).removeClass('hidden');
            } else {
                $(this).addClass('hidden');
            }
        });

        // 空状態のチェック
        var visibleRows = $('.assignment-row:not(.hidden)').length;
        if (visibleRows === 0) {
            if ($('.empty-filter-message').length === 0) {
                $('.assignment-table tbody').append(
                    '<tr class="empty-filter-message">' +
                    '<td colspan="6" style="text-align: center; padding: 40px; color: #657786;">' +
                    '該当する課題がありません' +
                    '</td>' +
                    '</tr>'
                );
            }
        } else {
            $('.empty-filter-message').remove();
        }
    });

    // ============================================
    // 円グラフのアニメーション（オプション）
    // ============================================
    // ページ読み込み時に円グラフをアニメーション
    setTimeout(function() {
        $('.pie-chart').addClass('animated');
    }, 100);

    // ============================================
    // 円グラフホバー時のツールチップ表示
    // ============================================
    var $pieChart = $('.pie-chart');
    var $tooltip = $('.pie-tooltip');

    if ($pieChart.length && $tooltip.length) {
        var segments = $pieChart.data('segments') || [];

        $pieChart.on('mousemove', function(e) {
            if (segments.length === 0) return;

            // 円グラフの中心座標を取得
            var rect = this.getBoundingClientRect();
            var centerX = rect.width / 2;
            var centerY = rect.height / 2;

            // マウス位置から角度を計算（12時方向を0度として時計回り）
            var mouseX = e.clientX - rect.left - centerX;
            var mouseY = e.clientY - rect.top - centerY;

            // 中心からの距離を計算（ドーナツの穴の部分を除外）
            var distance = Math.sqrt(mouseX * mouseX + mouseY * mouseY);
            var outerRadius = rect.width / 2;
            var innerRadius = 45; // pie-centerの半径

            if (distance < innerRadius || distance > outerRadius) {
                $tooltip.removeClass('show');
                return;
            }

            // 角度を計算（-90度オフセットで12時方向を0度に）
            var angle = Math.atan2(mouseY, mouseX) * (180 / Math.PI);
            angle = (angle + 90 + 360) % 360; // 12時方向を0度に調整

            // 角度をパーセンテージに変換
            var pct = (angle / 360) * 100;

            // 該当するセグメントを探す
            var segment = null;
            for (var i = 0; i < segments.length; i++) {
                if (pct >= segments[i].start && pct < segments[i].end) {
                    segment = segments[i];
                    break;
                }
            }

            if (segment) {
                // ツールチップの内容を設定
                $tooltip.html(
                    '<div class="pie-tooltip-label">' +
                    '<span class="pie-tooltip-dot" style="background: ' + segment.color + '"></span>' +
                    segment.label +
                    '</div>' +
                    '<div class="pie-tooltip-value">' + segment.count + '件 (' + segment.pct + '%)</div>'
                );

                // ツールチップの位置を設定（マウスの近くに表示）
                var wrapperRect = $('.pie-chart-wrapper')[0].getBoundingClientRect();
                var tooltipX = e.clientX - wrapperRect.left + 15;
                var tooltipY = e.clientY - wrapperRect.top - 10;

                $tooltip.css({
                    left: tooltipX + 'px',
                    top: tooltipY + 'px'
                }).addClass('show');
            } else {
                $tooltip.removeClass('show');
            }
        });

        $pieChart.on('mouseleave', function() {
            $tooltip.removeClass('show');
        });
    }

});
