<?php
require_once __DIR__ . '/../../models/assignments/top.php';
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>課題一覧 | LMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/sidebar.css">
    <link rel="stylesheet" href="top.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                    <span>課題一覧</span>
                </div>
                <h1 class="page-title">課題一覧</h1>
            </div>

            <?php if (!$course): ?>
                <!-- コース未登録 -->
                <div class="empty-state">
                    <i class="fas fa-graduation-cap"></i>
                    <p>登録中のコースがありません</p>
                </div>
            <?php else: ?>

                <!-- A. 今週締切の課題 -->
                <section>
                    <?php if (!empty($urgentAssignments)): ?>
                        <div class="urgent-section">
                            <?php foreach ($urgentAssignments as $ua): ?>
                                <div class="alert-card alert-urgent">
                                    <div class="alert-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="alert-content">
                                        <span class="rework-message_a">提出期限が迫っています</span>
                                        <div class="alert-title"><?= h($ua['title']) ?></div>
                                        <div class="alert-meta">
                                            <span>提出期限: <?= date('Y/m/d H:i', strtotime($ua['due_at'])) ?></span>
                                            <span class="deadline-badge urgent">あと<?= $ua['days_until_due'] ?>日</span>
                                        </div>
                                    </div>
                                    <a href="index.php?id=<?= $ua['id'] ?>" class="btn btn-primary">提出する</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- B. 再提出が必要な課題 -->
                    <?php if (!empty($reworkAssignments)): ?>
                        <div class="rework-section">
                            <?php foreach ($reworkAssignments as $ra): ?>
                                <div class="alert-card alert-rework">
                                    <div class="alert-icon">
                                        <i class="fas fa-redo"></i>
                                    </div>
                                    <div class="alert-content">
                                        <div class="alert-meta">
                                            <span class="rework-message">再提出の課題があります</span>
                                        </div>
                                        <div class="alert-title"><?= h($ra['title']) ?></div>
                                    </div>
                                    <a href="detail.php?id=<?= $ra['id'] ?>" class="btn btn-rework">詳細を見る</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- C. 提出期限切れの課題 -->
                    <?php if (!empty($overdueAssignments)): ?>
                        <div class="overdue-section">
                            <?php foreach ($overdueAssignments as $oa): ?>
                                <div class="alert-card alert-overdue">
                                    <div class="alert-icon alert-icon-overdue">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="alert-content">
                                        <span class="overdue-message">提出期限が切れています</span>
                                        <div class="alert-title"><?= h($oa['title']) ?></div>
                                        <div class="alert-meta">
                                            <span>提出期限: <?= date('Y/m/d', strtotime($oa['due_at'])) ?></span>
                                            <span class="deadline-badge overdue"><?= abs($oa['days_until_due']) ?>日超過</span>
                                        </div>
                                    </div>
                                    <a href="index.php?id=<?= $oa['id'] ?>" class="btn btn-overdue">提出する</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                </section>
            <?php endif; ?>


            <!-- D. 課題進捗サマリー -->
            <section class="summary-section">
                <div class="summary-grid">
                    <!-- 進捗率カード -->
                    <div class="summary-card progress-card">
                        <div class="card-header">
                            <span class="card-label">課題進捗率</span>
                            <span class="card-sub"><?= h($course['title']) ?></span>
                        </div>
                        <div class="progress-display">
                            <div class="progress-rate"><?= $stats['progress_rate'] ?>%</div>
                            <div class="progress-bar-container">
                                <div class="progress-bar" style="width: <?= $stats['progress_rate'] ?>%"></div>
                            </div>
                            <div class="progress-text"><?= $stats['passed'] ?>件 / <?= $stats['total'] ?>件 完了</div>
                        </div>
                    </div>

                    <!-- ステータス別カード -->
                    <div class="summary-card stats-card">
                        <div class="card-header">
                            <span class="card-label">提出状況</span>
                        </div>
                        <div class="stats-display">
                            <div class="stats-list stats-list-left">
                                <div class="stat-item">
                                    <span class="stat-dot passed"></span>
                                    <span class="stat-label">合格</span>
                                    <span class="stat-value"><?= $stats['passed'] ?>件</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-dot waiting"></span>
                                    <span class="stat-label">確認待ち</span>
                                    <span class="stat-value"><?= $stats['waiting'] ?>件</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-dot rework"></span>
                                    <span class="stat-label">再提出</span>
                                    <span class="stat-value"><?= $stats['rework'] ?>件</span>
                                </div>
                            </div>
                            <div class="stats-list stats-list-center">
                                <div class="stat-item">
                                    <span class="stat-dot not-submitted"></span>
                                    <span class="stat-label">未提出</span>
                                    <span class="stat-value"><?= $stats['not_submitted'] ?>件</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-dot locked"></span>
                                    <span class="stat-label">未解禁</span>
                                    <span class="stat-value"><?= $stats['locked'] ?>件</span>
                                </div>
                            </div>
                            <div class="chart-container">
                                <?php
                                $total = $stats['total'] ?: 1;
                                $passedPct = ($stats['passed'] / $total) * 100;
                                $notSubmittedPct = ($stats['not_submitted'] / $total) * 100;
                                $waitingPct = ($stats['waiting'] / $total) * 100;
                                $reworkPct = ($stats['rework'] / $total) * 100;
                                $lockedPct = ($stats['locked'] / $total) * 100;

                                $gradient = "conic-gradient(";
                                $currentPct = 0;

                                // セグメントデータを構築（順序: 合格→確認待ち→再提出→未提出→未解禁）
                                $segments = [];
                                if ($passedPct > 0) {
                                    $segments[] = ['label' => '合格', 'count' => $stats['passed'], 'pct' => round($passedPct, 1), 'start' => $currentPct, 'end' => $currentPct + $passedPct, 'color' => '#28a745'];
                                    $gradient .= "#28a745 {$currentPct}% " . ($currentPct + $passedPct) . "%, ";
                                    $currentPct += $passedPct;
                                }
                                if ($waitingPct > 0) {
                                    $segments[] = ['label' => '確認待ち', 'count' => $stats['waiting'], 'pct' => round($waitingPct, 1), 'start' => $currentPct, 'end' => $currentPct + $waitingPct, 'color' => '#1da1f2'];
                                    $gradient .= "#1da1f2 {$currentPct}% " . ($currentPct + $waitingPct) . "%, ";
                                    $currentPct += $waitingPct;
                                }
                                if ($reworkPct > 0) {
                                    $segments[] = ['label' => '再提出', 'count' => $stats['rework'], 'pct' => round($reworkPct, 1), 'start' => $currentPct, 'end' => $currentPct + $reworkPct, 'color' => '#dc3545'];
                                    $gradient .= "#dc3545 {$currentPct}% " . ($currentPct + $reworkPct) . "%, ";
                                    $currentPct += $reworkPct;
                                }
                                if ($notSubmittedPct > 0) {
                                    $segments[] = ['label' => '未提出', 'count' => $stats['not_submitted'], 'pct' => round($notSubmittedPct, 1), 'start' => $currentPct, 'end' => $currentPct + $notSubmittedPct, 'color' => '#6c757d'];
                                    $gradient .= "#6c757d {$currentPct}% " . ($currentPct + $notSubmittedPct) . "%, ";
                                    $currentPct += $notSubmittedPct;
                                }
                                if ($lockedPct > 0) {
                                    $segments[] = ['label' => '未解禁', 'count' => $stats['locked'], 'pct' => round($lockedPct, 1), 'start' => $currentPct, 'end' => $currentPct + $lockedPct, 'color' => '#adb5bd'];
                                    $gradient .= "#adb5bd {$currentPct}% " . ($currentPct + $lockedPct) . "%, ";
                                    $currentPct += $lockedPct;
                                }

                                $gradient = rtrim($gradient, ", ") . ")";
                                if ($stats['total'] == 0) {
                                    $gradient = "conic-gradient(#e9ecef 0% 100%)";
                                }
                                ?>
                                <div class="pie-chart-wrapper">
                                    <div class="pie-chart"
                                         style="background: <?= $gradient ?>"
                                         data-segments='<?= json_encode($segments) ?>'>
                                        <div class="pie-center">
                                            <span class="remaining-days"><?= $remainingDays ?></span>
                                            <span class="remaining-label">残り日数</span>
                                        </div>
                                    </div>
                                    <div class="pie-tooltip"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- D. 現在取り組み中の課題 -->
            <?php if (!empty($inProgressAssignments)): ?>
                <section class="in-progress-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-tasks"></i> 現在取り組み中の課題
                        </h2>
                    </div>
                    <div class="assignment-cards">
                        <?php foreach ($inProgressAssignments as $ipa): ?>
                            <div class="assignment-card">
                                <div class="card-top">
                                    <h3 class="card-title"><?= h($ipa['title']) ?></h3>
                                    <span class="status-badge <?= getStatusClass($ipa['display_status']) ?>">
                                        <?= getStatusLabel($ipa['display_status']) ?>
                                    </span>
                                </div>
                                <div class="card-info">
                                    <div class="info-row">
                                        <span class="info-label_a">提出形式</span>
                                        <span class="info-value">
                                            <?php foreach (getSubmissionTypeIcons($ipa) as $icon): ?>
                                                <span class="type-icon" title="<?= h($icon['label']) ?>">
                                                    <i class="fas <?= h($icon['icon']) ?>"></i>
                                                </span>
                                            <?php endforeach; ?>
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label_b">提出期日</span>
                                        <span class="info-value">
                                            <?php if ($ipa['due_at']): ?>
                                                <?= date('Y/m/d', strtotime($ipa['due_at'])) ?>
                                                <?php if ($ipa['display_status'] !== 'rework'): ?>
                                                    <?php if ($ipa['is_overdue']): ?>
                                                        <span class="overdue-badge"><?= abs($ipa['days_until_due']) ?>日超過</span>
                                                    <?php elseif ($ipa['days_until_due'] <= 7): ?>
                                                        <span class="due-soon-badge">あと<?= $ipa['days_until_due'] ?>日</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                期限なし
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-action">
                                    <a href="detail.php?id=<?= $ipa['id'] ?>" class="btn btn-outline">詳細を見る</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- E. 課題一覧テーブル -->
            <section class="list-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i> 課題一覧
                    </h2>
                </div>

                <!-- フィルターボタン -->
                <div class="filter-tabs">
                    <button type="button" class="filter-tab active" data-filter="all">
                        すべて <span class="count"><?= $stats['total'] ?></span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="not_submitted">
                        未提出 <span class="count"><?= $stats['not_submitted'] ?></span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="passed">
                        合格済 <span class="count"><?= $stats['passed'] ?></span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="rework">
                        再提出 <span class="count"><?= $stats['rework'] ?></span>
                    </button>
                    <button type="button" class="filter-tab" data-filter="locked">
                        未解禁 <span class="count"><?= $stats['locked'] ?></span>
                    </button>
                </div>

                <!-- テーブル -->
                <div class="table-wrapper">
                    <table class="assignment-table">
                        <thead>
                            <tr>
                                <th class="col-no">No.</th>
                                <th class="col-title">課題名</th>
                                <th class="col-status">提出状況</th>
                                <th class="col-deadline">提出期限</th>
                                <th class="col-submitted">提出日</th>
                                <th class="col-action">操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($assignments as $a): ?>
                                <tr class="assignment-row" data-status="<?= h($a['display_status']) ?>">
                                    <td class="col-no"><?= $a['number'] ?></td>
                                    <td class="col-title">
                                        <div class="title-cell">
                                            <span class="assignment-name"><?= h($a['title']) ?></span>
                                            <span class="chapter-name"><?= h($a['chapter_title']) ?></span>
                                        </div>
                                    </td>
                                    <td class="col-status">
                                        <span class="status-badge <?= getStatusClass($a['display_status']) ?>">
                                            <?= getStatusLabel($a['display_status']) ?>
                                        </span>
                                    </td>
                                    <td class="col-deadline">
                                        <?php if ($a['due_at']): ?>
                                            <div class="deadline-cell">
                                                <span class="deadline-date"><?= date('Y/m/d', strtotime($a['due_at'])) ?></span>
                                                <?php if ($a['display_status'] !== 'rework'): ?>
                                                    <?php if ($a['is_overdue']): ?>
                                                        <span class="deadline-alert overdue">
                                                            <i class="fas fa-exclamation-circle"></i> <?= abs($a['days_until_due']) ?>日超過
                                                        </span>
                                                    <?php elseif ($a['days_until_due'] !== null && $a['days_until_due'] <= 7 && $a['days_until_due'] >= 0): ?>
                                                        <span class="deadline-alert soon">（あと<?= $a['days_until_due'] ?>日）</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="no-deadline">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="col-submitted">
                                        <?php if ($a['submitted_at']): ?>
                                            <?= date('Y/m/d', strtotime($a['submitted_at'])) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="col-action">
                                        <?php if ($a['display_status'] === 'locked'): ?>
                                            <a href="/gs_code/lms0128/pages/curriculum/index.php?course_id=<?= $course['id'] ?>&lecture_id=<?= $currentLectureId ?>" class="btn btn-small btn-locked">
                                                <i class="fas fa-play-circle"></i> 学習を続ける
                                            </a>
                                        <?php else: ?>
                                            <a href="detail.php?id=<?= $a['id'] ?>" class="btn btn-small btn-outline">
                                                詳細を見る
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($assignments)): ?>
                    <div class="empty-table">
                        <p>課題がありません</p>
                    </div>
                <?php endif; ?>
            </section>

        <?php endif; ?>

        </div>
    </div>

    <script src="../../assets/js/sidebar.js"></script>
    <script src="top.js"></script>
</body>

</html>