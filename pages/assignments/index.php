<?php
require_once __DIR__ . '/../../models/assignments/assignments.php';
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($assignment['title']) ?> - 課題提出</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../assets/css/sidebar.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../../views/common/sidebar.php'; ?>

    <div class="assignment-container">
        <div class="assignment-content">
            <!-- A. ヘッダー -->
            <div class="assignment-header">
                <div class="breadcrumb">
                    <a href="/gs_code/lms0128/pages/home/index.php">
                        <i class="fas fa-home"></i> ホーム
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>課題を提出する</span>
                </div>

                <div class="header-main">
                    <h1 class="assignment-title"><?= h($assignment['title']) ?></h1>
                    <?php if ($assignment['due_at']): ?>
                        <div class="deadline-badge <?= h($deadlineBadgeClass) ?>">
                            <?= h($deadlineBadgeText) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 提出情報 -->
                <div class="assignment-info">
                    <?php if ($assignment['due_at']): ?>
                        <div class="info-item">
                            <i class="fa-regular fa-clock"></i>
                            <div class="info-content">
                                <span class="info-label">提出期日：<?= date('Y年m月d日 H:i', strtotime($assignment['due_at'])) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="info-item">
                        <i class="fas fa-file-upload"></i>
                        <div class="info-content">
                            <span class="info-label">提出形式：
                                <?php
                                $formats = [];
                                if ($assignment['allow_text_submission']) $formats[] = 'テキスト';
                                if ($assignment['allow_link_submission']) $formats[] = 'リンク';
                                if ($assignment['allow_file_submission']) $formats[] = 'ファイル';
                                echo h(implode(' / ', $formats));
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- B. 課題説明 -->
            <section class="assignment-section">
                <div class="section-content">
                    <h2 class="section-title"><i class="fas fa-check-square"></i> 課題の詳細内容</h2>
                    <p class="description-text"><?= nl2br(h($assignment['description'])) ?></p>
                </div>

                <!-- C. 解説（動画 or pptx） -->
                <?php if ($assignment['explanation_type'] === 'video' && $assignment['explanation_resource']): ?>
                    <div class="kaisetsu_siryou">
                        <div class="section-content">
                            <div class="video-wrapper">
                                <iframe src="<?= h($assignment['explanation_resource']) ?>"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </section>



            <!-- D. 補足資料 / ファイル -->
            <?php if (!empty($materials)): ?>
                <section class="assignment-section">
                    <h2 class="section-title">補足資料 / ファイル</h2>
                    <div class="section-content">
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
                </section>
            <?php endif; ?>

            <!-- E. 提出物の要件 -->
            <?php if ($assignment['requirements']): ?>
                <section class="assignment-section">
                    <h2 class="section-title">提出物の要件</h2>
                    <div class="section-content">
                        <div class="requirements-list">
                            <ul>
                                <?php
                                $requirements = array_filter(explode("\n", $assignment['requirements']), 'trim');
                                foreach ($requirements as $req):
                                ?>
                                    <li><i class="far fa-check-square"></i> <?= h($req) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- F. 提出欄 -->
            <section class="assignment-section">
                <div class="section-header-toggle" id="submissionToggle">
                    <i class="fas fa-chevron-down toggle-icon"></i>
                    <h2 class="section-title">提出欄</h2>
                </div>
                <div class="section-content section-collapsible" id="submissionContent">
                    <form id="submissionForm" enctype="multipart/form-data">
                        <!-- タイトル -->
                        <?php if ($assignment['title_enabled']): ?>
                            <div class="form-group">
                                <label for="submissionTitle">
                                    タイトル
                                    <?php if ($assignment['title_required']): ?>
                                        <span class="required-mark">*</span>
                                    <?php endif; ?>
                                </label>
                                <input type="text"
                                    id="submissionTitle"
                                    name="submission_title"
                                    class="form-input"
                                    placeholder="提出物のタイトルを入力"
                                    value="<?= h($submission['submission_title'] ?? '') ?>">
                            </div>
                        <?php endif; ?>

                        <!-- タブ -->
                        <div class="submission-tabs">
                            <?php if ($assignment['allow_text_submission']): ?>
                                <button type="button" class="tab-btn active" data-tab="text">
                                    <i class="fas fa-file-alt"></i> テキスト
                                </button>
                            <?php endif; ?>
                            <?php if ($assignment['allow_link_submission']): ?>
                                <button type="button" class="tab-btn <?= !$assignment['allow_text_submission'] ? 'active' : '' ?>" data-tab="link">
                                    <i class="fas fa-link"></i> リンク
                                </button>
                            <?php endif; ?>
                            <?php if ($assignment['allow_file_submission']): ?>
                                <button type="button" class="tab-btn <?= !$assignment['allow_text_submission'] && !$assignment['allow_link_submission'] ? 'active' : '' ?>" data-tab="file">
                                    <i class="fas fa-paperclip"></i> 添付ファイル
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- テキストタブ -->
                        <?php if ($assignment['allow_text_submission']): ?>
                            <div class="tab-content active" id="textContent">
                                <textarea id="textBody"
                                    name="text_body"
                                    class="form-textarea"
                                    rows="10"
                                    placeholder="提出内容を入力してください"><?= h($submission['text_body'] ?? '') ?></textarea>
                                <div class="char-count" id="charCount">0文字</div>
                            </div>
                        <?php endif; ?>

                        <!-- リンクタブ -->
                        <?php if ($assignment['allow_link_submission']): ?>
                            <div class="tab-content <?= !$assignment['allow_text_submission'] ? 'active' : '' ?>" id="linkContent">
                                <div id="linksList" class="links-list">
                                    <?php if (!empty($submissionLinks)): ?>
                                        <?php foreach ($submissionLinks as $index => $link): ?>
                                            <div class="link-item">
                                                <input type="url" class="form-input link-input" placeholder="https://example.com" value="<?= h($link['url']) ?>" data-index="<?= $index ?>">
                                                <button type="button" class="btn-remove-link" onclick="removeLinkItem(this)">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="link-item">
                                            <input type="url" class="form-input link-input" placeholder="https://example.com" data-index="0">
                                            <button type="button" class="btn-remove-link" onclick="removeLinkItem(this)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn-add-link" id="addLinkBtn">
                                    <i class="fas fa-plus"></i> リンクを追加
                                </button>
                            </div>
                        <?php endif; ?>

                        <!-- ファイルタブ -->
                        <?php if ($assignment['allow_file_submission']): ?>
                            <div class="tab-content <?= !$assignment['allow_text_submission'] && !$assignment['allow_link_submission'] ? 'active' : '' ?>" id="fileContent">
                                <div class="file-upload-area">
                                    <input type="file" id="fileInput" name="files[]" multiple class="file-input">
                                    <label for="fileInput" class="file-upload-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>ファイルを選択またはドラッグ&ドロップ</span>
                                        <small>許可される拡張子: <?= h($assignment['allowed_extensions']) ?></small>
                                    </label>
                                </div>
                                <div id="filesList" class="files-list">
                                    <?php if (!empty($submissionFiles)): ?>
                                        <?php foreach ($submissionFiles as $file): ?>
                                            <div class="file-item">
                                                <i class="fas fa-file"></i>
                                                <div class="file-info">
                                                    <div class="file-name"><?= h($file['original_filename']) ?></div>
                                                    <div class="file-size"><?= formatFileSize($file['file_size']) ?></div>
                                                </div>
                                                <span style="color: #657786; font-size: 12px;">提出済み</span>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </section>

            <!-- G. コメント / 相談 -->
            <section class="assignment-section">
                <div class="section-header-toggle" id="commentToggle">
                    <i class="fas fa-chevron-down toggle-icon"></i>
                    <h2 class="section-title">コメント / 相談・講師に聞きたいこと / 補足</h2>
                </div>
                <div class="section-content section-collapsible" id="commentContent">
                    <textarea id="comment"
                        name="comment"
                        class="form-textarea"
                        rows="5"
                        placeholder="講師への相談や補足事項があれば記入してください（任意）"><?= h($submission['comment'] ?? '') ?></textarea>
                </div>
            </section>

            <!-- 提出ボタン -->
            <div class="submit-button-container">
                <?php if ($canSubmit): ?>
                    <?php if ($submission && !$assignment['allow_resubmission']): ?>
                        <button type="button" class="btn-submit" disabled>提出済み（再提出不可）</button>
                    <?php else: ?>
                        <button type="button" id="submitBtn" class="btn-submit">
                            <?= $submission && $assignment['allow_resubmission'] ? '再提出する' : '課題を提出する' ?>
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <button type="button" class="btn-submit" disabled>提出期限を過ぎています</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 提出確認モーダル -->
    <div id="submitModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">提出前の最終確認</h3>
                <button type="button" class="modal-close" id="closeSubmitModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p class="modal-description">以下の項目を確認してください</p>
                <div class="checklist-items">
                    <?php foreach ($checklists as $index => $item): ?>
                        <div class="checklist-item">
                            <input type="checkbox"
                                id="checklist_<?= $index ?>"
                                class="checklist-checkbox">
                            <label for="checklist_<?= $index ?>"><?= h($item['item_text']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" id="cancelSubmit">キャンセル</button>
                <button type="button" class="btn-submit-confirm" id="confirmSubmit" disabled>
                    課題を提出する
                </button>
            </div>
        </div>
    </div>

    <script>
        // PHPからJavaScriptに渡すデータ
        window.ASSIGNMENT_DATA = {
            id: <?= $assignmentId ?>,
            minTextLength: <?= (int)($assignment['min_text_length'] ?? 0) ?>,
            maxLinkCount: <?= (int)($assignment['max_link_count'] ?? 5) ?>,
            maxFileCount: <?= (int)($assignment['max_file_count'] ?? 5) ?>,
            maxFileSize: <?= (int)($assignment['max_file_size'] ?? 10485760) ?>,
            allowedExtensions: '<?= h($assignment['allowed_extensions']) ?>',
            titleEnabled: <?= $assignment['title_enabled'] ? 'true' : 'false' ?>,
            titleRequired: <?= $assignment['title_required'] ? 'true' : 'false' ?>,
            hasChecklists: <?= !empty($checklists) ? 'true' : 'false' ?>
        };
    </script>
    <script src="../../assets/js/sidebar.js"></script>
    <script src="app.js?v=<?= time() ?>"></script>
</body>

</html>