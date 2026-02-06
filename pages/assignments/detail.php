<?php
require_once __DIR__ . '/../../models/assignments/assignment_detail.php';
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($assignment['title']) ?> - 課題詳細</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/sidebar.css" />
    <link rel="stylesheet" href="detail.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../../views/common/sidebar.php'; ?>

    <div class="detail-container">
        <div class="detail-content">

            <!-- A. ヘッダー：課題タイトル -->
            <div class="detail-header">
                <div class="breadcrumb">
                    <a href="/gs_code/lms0128/pages/home/index.php">
                        <i class="fas fa-home"></i> ホーム
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>課題詳細</span>
                </div>

                <h1 class="assignment-title"><?= h($assignment['title']) ?></h1>
            </div>

            <!-- B. 次にやること -->
            <?php if (!empty($nextAction['message'])): ?>
                <div class="next-action-bar <?= h($nextAction['class']) ?>">
                    <div class="next-action-message">
                        <i class="fas fa-info-circle"></i>
                        <span>次にやること：<?= h($nextAction['message']) ?></span>
                    </div>
                    <?php if ($nextAction['button']): ?>
                        <a href="<?= h($nextAction['button']['url']) ?>" class="btn-action">
                            <?= h($nextAction['button']['label']) ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- C. 提出情報カード -->
            <div class="submission-info-card">
                <div class="info-card-main">
                    <!-- 提出日 -->
                    <div class="info-block">
                        <div class="info-block-label">提出日</div>
                        <div class="info-block-value">
                            <?php if ($latestSubmission && $latestSubmission['submitted_at']): ?>
                                <span class="date-year"><?= date('Y年', strtotime($latestSubmission['submitted_at'])) ?></span>
                                <span class="date-main"><?= date('n月j日', strtotime($latestSubmission['submitted_at'])) ?></span>
                            <?php else: ?>
                                <span class="date-main">-</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 採点日 -->
                    <div class="info-block">
                        <div class="info-block-label">採点日</div>
                        <div class="info-block-value">
                            <?php if ($latestSubmission && $latestSubmission['reviewed_at']): ?>
                                <span class="date-year"><?= date('Y年', strtotime($latestSubmission['reviewed_at'])) ?></span>
                                <span class="date-main"><?= date('n月j日', strtotime($latestSubmission['reviewed_at'])) ?></span>
                            <?php else: ?>
                                <span class="date-main">-</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 総合評価 -->
                    <div class="info-block info-block-grade">
                        <div class="info-block-label">総合評価 <i class="fas fa-info-circle" title="スコアに基づいて自動計算されます"></i></div>
                        <div class="info-block-value">
                            <?php if ($grade): ?>
                                <span class="grade-badge grade-<?= strtolower($grade) ?>"><?= h($grade) ?></span>
                                <span class="grade-label"><?= h($gradeLabel) ?></span>
                            <?php else: ?>
                                <span class="grade-badge grade-none">-</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 総合スコア -->
                    <div class="info-block">
                        <div class="info-block-label">総合スコア <i class="fas fa-info-circle" title="講師による採点結果"></i></div>
                        <div class="info-block-value">
                            <?php if ($latestSubmission && $latestSubmission['score'] !== null): ?>
                                <span class="score-value"><?= h($latestSubmission['score']) ?></span>
                                <span class="score-max">/100点</span>
                            <?php else: ?>
                                <span class="score-value">-</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="info-card-sub">
                    <div class="info-row">
                        <span class="info-row-label">提出期限：</span>
                        <span class="info-row-value">
                            <?= $assignment['due_at']
                                ? date('Y/m/d H:i', strtotime($assignment['due_at']))
                                : '期限なし' ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-row-label">最終更新日：</span>
                        <span class="info-row-value">
                            <?= $latestSubmission && $latestSubmission['updated_at']
                                ? date('Y/m/d H:i', strtotime($latestSubmission['updated_at']))
                                : '-' ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-row-label">ステータス：</span>
                        <span class="info-row-value">
                            <?php if ($latestSubmission): ?>
                                <span class="status-tag status-<?= h($latestSubmission['status']) ?>">
                                    <?= h(getStatusLabel($latestSubmission['status'])) ?>
                                </span>
                                <?php if ($subLabel = getStatusSubLabel($latestSubmission['status'])): ?>
                                    <span class="status-sub"><?= h($subLabel) ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="status-tag status-none">未提出</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- D. 課題情報 & 講師コメント -->
            <div class="detail-grid">
                <!-- 課題情報 -->
                <section class="detail-section">
                    <h2 class="section-title">課題情報</h2>
                    <div class="section-content">
                        <p class="description-text"><?= nl2br(h($assignment['description'])) ?></p>

                        <!-- タブボタン -->
                        <div class="info-tabs">
                            <?php if ($assignment['explanation_type'] === 'video' && $assignment['explanation_resource']): ?>
                                <button type="button" class="info-tab-btn active" data-tab="video">
                                    <i class="fas fa-play-circle"></i> 解説動画
                                </button>
                            <?php endif; ?>
                            <?php if (!empty($materials)): ?>
                                <button type="button" class="info-tab-btn <?= $assignment['explanation_type'] !== 'video' ? 'active' : '' ?>" data-tab="materials">
                                    <i class="fas fa-file-alt"></i> 補足資料
                                </button>
                            <?php endif; ?>
                            <?php if ($assignment['requirements']): ?>
                                <button type="button" class="info-tab-btn" data-tab="requirements">
                                    <i class="fas fa-list-check"></i> 提出要件
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- タブコンテンツ -->
                        <div class="info-tab-contents">
                            <?php if ($assignment['explanation_type'] === 'video' && $assignment['explanation_resource']): ?>
                                <div class="info-tab-content active" data-content="video">
                                    <div class="video-wrapper">
                                        <iframe src="<?= h($assignment['explanation_resource']) ?>"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($materials)): ?>
                                <div class="info-tab-content <?= $assignment['explanation_type'] !== 'video' ? 'active' : '' ?>" data-content="materials">
                                    <div class="materials-list">
                                        <?php foreach ($materials as $material): ?>
                                            <a href="<?= h($material['resource_path']) ?>" class="material-item" target="_blank">
                                                <i class="fas fa-file-alt"></i>
                                                <span class="material-label"><?= h($material['label']) ?></span>
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($assignment['requirements']): ?>
                                <div class="info-tab-content" data-content="requirements">
                                    <ul class="requirements-list">
                                        <?php
                                        $requirements = array_filter(explode("\n", $assignment['requirements']), 'trim');
                                        foreach ($requirements as $req):
                                        ?>
                                            <li><i class="far fa-check-square"></i> <?= h($req) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- 講師からのコメント -->
                <section class="detail-section">
                    <h2 class="section-title">
                        講師（運営）からのコメント
                    </h2>
                    <div class="section-content">
                        <div class="comments-container">
                            <?php if (empty($reviewComments)): ?>
                                <p class="no-comments">まだコメントはありません。</p>
                            <?php else: ?>
                                <?php foreach ($reviewComments as $comment):
                                    $cardClass = '';
                                    if ($comment['comment_type'] === 'rework') $cardClass = 'has-rework';
                                    elseif ($comment['comment_type'] === 'passed') $cardClass = 'has-passed';
                                ?>
                                    <div class="comment-card <?= $cardClass ?>">
                                        <div class="comment-icon">
                                            <?php if (!empty($comment['reviewer_icon'])): ?>
                                                <img src="<?= h($comment['reviewer_icon']) ?>" alt="<?= h($comment['reviewer_name'] ?? '講師') ?>">
                                            <?php else: ?>
                                                <i class="fas fa-user-tie"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-header">
                                                <span class="comment-author"><?= h($comment['reviewer_name'] ?? '不明') ?></span>
                                                <span class="comment-footer">
                                                    <?= date('Y/m/d H:i', strtotime($comment['created_at'])) ?>
                                                </span>
                                                <?php if ($badge = getCommentTypeBadge($comment['comment_type'])): ?>
                                                    <span class="comment-badge <?= h($badge['class']) ?>"><?= h($badge['label']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="comment-body">
                                                <?= nl2br(h($comment['comment_text'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </div>

            <!-- E. 提出履歴 -->
            <section class="detail-section submission-history-section">
                <h2 class="section-title">提出履歴</h2>
                <div class="section-content">
                    <?php if (empty($submissions)): ?>
                        <p class="no-submissions">まだ提出はありません。</p>
                    <?php else: ?>
                        <div class="history-table-wrapper">
                            <table class="history-table">
                                <thead>
                                    <tr>
                                        <th>バージョン</th>
                                        <th>提出日時</th>
                                        <th>ステータス</th>
                                        <th>講師コメント</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($submissionsDesc as $sub): ?>
                                        <tr data-submission-id="<?= h($sub['id']) ?>">
                                            <td class="col-version"><?= h($sub['version_label']) ?></td>
                                            <td class="col-date"><?= date('Y/m/d H:i', strtotime($sub['submitted_at'])) ?></td>
                                            <td class="col-status">
                                                <span class="status-tag status-<?= h($sub['status']) ?>">
                                                    <?= h(getStatusLabel($sub['status'])) ?>
                                                </span>
                                            </td>
                                            <td class="col-comment">
                                                <?= $sub['review_comment'] ? h(mb_substr($sub['review_comment'], 0, 30)) . (mb_strlen($sub['review_comment']) > 30 ? '...' : '') : '-' ?>
                                            </td>
                                            <td class="col-action">
                                                <button type="button" class="btn-view-detail" data-submission-id="<?= h($sub['id']) ?>">
                                                    この提出を見る
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- F. 提出内容詳細（展開表示） -->
            <?php foreach ($submissions as $sub): ?>
                <div class="submission-detail-panel" id="submissionDetail_<?= h($sub['id']) ?>" style="display: none;">
                    <div class="panel-header">
                        <h3 class="panel-title">
                            <i class="fas fa-file-alt"></i>
                            <?= h($sub['version_label']) ?> の提出内容
                        </h3>
                        <button type="button" class="btn-close-panel" data-submission-id="<?= h($sub['id']) ?>">
                            <i class="fas fa-times"></i> 閉じる
                        </button>
                    </div>
                    <div class="panel-content">
                        <?php if ($sub['submission_title']): ?>
                            <div class="detail-row">
                                <div class="detail-label">タイトル：</div>
                                <div class="detail-value"><?= h($sub['submission_title']) ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ($sub['text_body']): ?>
                            <div class="detail-row">
                                <div class="detail-label">テキスト：</div>
                                <div class="detail-value text-body"><?= nl2br(h($sub['text_body'])) ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($submissionDetails[$sub['id']]['links'])): ?>
                            <div class="detail-row">
                                <div class="detail-label">リンク：</div>
                                <div class="detail-value">
                                    <ul class="link-list">
                                        <?php foreach ($submissionDetails[$sub['id']]['links'] as $link): ?>
                                            <li>
                                                <a href="<?= h($link['url']) ?>" target="_blank" rel="noopener">
                                                    <i class="fas fa-external-link-alt"></i> <?= h($link['url']) ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($submissionDetails[$sub['id']]['files'])): ?>
                            <div class="detail-row">
                                <div class="detail-label">添付ファイル：</div>
                                <div class="detail-value">
                                    <ul class="file-list">
                                        <?php foreach ($submissionDetails[$sub['id']]['files'] as $file): ?>
                                            <li>
                                                <a href="<?= h($file['file_path']) ?>" target="_blank">
                                                    <i class="fas fa-file"></i>
                                                    <?= h($file['original_filename']) ?>
                                                    <span class="file-size">(<?= formatFileSize($file['file_size']) ?>)</span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($sub['comment']): ?>
                            <div class="detail-row">
                                <div class="detail-label">コメント：</div>
                                <div class="detail-value"><?= nl2br(h($sub['comment'])) ?></div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($commentsBySubmission[$sub['id']])): ?>
                            <tr class="comment-row">
                                <td colspan="5">
                                    <div class="bubble-comments">
                                        <?php foreach ($commentsBySubmission[$sub['id']] as $comment): ?>
                                            <div class="bubble-comment <?= h($comment['comment_type']) ?>">
                                                <div class="bubble-header">
                                                    <span class="bubble-author">
                                                        <i class="fas fa-user-tie"></i>
                                                        <?= h($comment['reviewer_name'] ?? '講師') ?>
                                                    </span>
                                                    <?php if ($badge = getCommentTypeBadge($comment['comment_type'])): ?>
                                                        <span class="bubble-badge <?= h($badge['class']) ?>"><?= h($badge['label']) ?></span>
                                                    <?php endif; ?>
                                                    <span class="bubble-date"><?= date('Y/m/d H:i', strtotime($comment['created_at'])) ?></span>
                                                </div>
                                                <div class="bubble-body">
                                                    <?= nl2br(h($comment['comment_text'])) ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>


                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>

    <!-- トースト通知 -->
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i>
        <span class="toast-message">課題を提出しました！</span>
    </div>

    <script src="../../assets/js/sidebar.js"></script>
    <script src="detail.js"></script>
    <script>
        // 提出成功時のトースト表示
        $(function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('submitted') === '1') {
                const $toast = $('#toast');
                $toast.addClass('show');

                // 3秒後に非表示
                setTimeout(function() {
                    $toast.removeClass('show');
                }, 3000);

                // URLからパラメータを削除（履歴を汚さない）
                const newUrl = window.location.pathname + '?id=' + urlParams.get('id');
                history.replaceState(null, '', newUrl);
            }
        });
    </script>
</body>

</html>