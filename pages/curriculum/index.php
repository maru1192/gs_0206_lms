<?php
require_once __DIR__ . '/../../models/curriculum/curriculum.php';
?>

<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= h($course['title']) ?> | カリキュラム</title>
    <link rel="stylesheet" href="../../assets/css/reset.css" />
    <link rel="stylesheet" href="../../assets/css/sidebar.css" />
    <link rel="stylesheet" href="./style.css" />
    <!-- Font Awesome（サイドバーのアイコンに必要） -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>

    <?php require_once __DIR__ . '/../../views/common/sidebar.php'; ?>

    <div class="app-shell" data-layout3 data-curr-sidebar>

        <!-- 赤枠：講義ツリー -->
        <aside class="sidepanel" id="curriculumSidebarPanel" aria-label="Curriculum Sidebar">
            <div class="sidepanel-head">
                <div class="course-title"><?= h($course['title']) ?></div>
                <!-- <button class="icon-btn" type="button" data-curr-sidebar-toggle>
                    << /button> -->
            </div>

            <div class="sidepanel-search">
                <input id="lectureSearch" type="search" placeholder="講義を検索…" autocomplete="off" />
            </div>

            <div class="chapter-list" id="chapterList">
                <?php if (!$lectureIds): ?>
                    <div class="empty-note">公開中の講義がまだありません。</div>
                <?php else: ?>
                    <?php $firstOpen = true;
                    foreach ($chapters as $ch): $isOpen = $firstOpen;
                        $firstOpen = false; ?>
                        <section class="chapter <?= $isOpen ? 'is-open' : '' ?>" data-chapter-id="<?= (int)$ch['id'] ?>">
                            <button class="chapter-toggle" type="button" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                                <div class="chapter-thumb">
                                    <?php if (!empty($ch['thumbnail_url'])): ?>
                                        <img src="<?= h($ch['thumbnail_url']) ?>" alt="" loading="lazy">
                                    <?php else: ?>
                                        <div class="thumb-fallback"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="chapter-meta">
                                    <div class="chapter-title"><?= h($ch['title']) ?></div>
                                    <div class="chapter-sub"><?= count($ch['lectures']) ?> 講義</div>
                                </div>
                                <div class="chapter-caret" aria-hidden="true">▾</div>
                            </button>

                            <ul class="lecture-list">
                                <?php foreach ($ch['lectures'] as $lec): $lid = (int)$lec['id'];
                                    $active = ($selectedLectureId === $lid); ?>
                                    <li>
                                        <button class="lecture-item <?= $active ? 'is-active' : '' ?>" type="button" data-lecture-id="<?= $lid ?>">
                                            <span class="lecture-title"><?= h($lec['title']) ?></span>
                                            <span class="lecture-meta"><?= h(fmt_duration($lec['duration_sec'])) ?></span>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>

        <!-- mobile backdrop -->
        <div class="backdrop" data-curr-sidebar-backdrop aria-hidden="true"></div>

        <!-- 黄枠：動画＋補足/課題 -->
        <main class="main">
            <header class="topbar">
                <button class="icon-btn curr-collapse-btn" type="button" data-curr-collapse-toggle aria-expanded="true">
                    &lt;
                </button>
                <div class="topbar-title">
                    <div class="topbar-page topbar-page--row">【Chapter：<span id="currentChapterId"></span>】<span id="lectureChapter"></span></div>
                    <div class="topbar-next-btn-wrap">
                        <button id="nextLectureBtn" class="pill" style="font-size:14px; padding:8px 32px;">視聴完了 ▶</button>
                    </div>
                </div>
            </header>

            <div class="content">
                <section class="player-card">
                    <div class="player">
                        <iframe id="playerFrame" src="" title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>

                    <div class="player-info">
                        <div class="lecture-head">
                            <div class="lecture-subline lecture-subline--row">
                                <h1 id="lectureTitle" class="lecture-h1" style="margin:0; font-size:20px;"></h1>
                                <span id="lectureDuration" class="pill"></span>
                            </div>
                        </div>

                        <div class="tab-panels">
                            <!-- タブ見出し -->
                            <div class="tabs">
                                <button type="button" class="tab is-active" data-tab="note">補足・解説</button>
                                <button type="button" class="tab" data-tab="assignment">課題</button>
                                <button type="button" class="tab" data-tab="links">ダウンロード/リンク</button>
                            </div>

                            <!-- タブ中身 -->
                            <div class="tab-panels">
                                <div class="tab-panel is-active" data-panel="note">
                                    <div id="lectureNote" class="prose"></div>
                                </div>

                                <div class="tab-panel" data-panel="assignment">
                                    <div id="assignmentWrap"></div>
                                    <div id="assignmentEmpty" class="muted" style="display:none;">この講義に紐づく課題はありません。</div>
                                </div>

                                <div class="tab-panel" data-panel="links">
                                    <div id="linksWrap" class="link-list"></div>
                                    <div id="linksEmpty" class="muted" style="display:none;">この講義にリンクはありません。</div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>
            </div>
        </main>

        <!-- 水色枠：資料カラム（lms_lecture_materials） -->
        <aside class="materials-panel" aria-label="Materials">
            <div class="materials-head">
                <div>
                    <div class="materials-title">資料</div>
                </div>
                <a id="materialOpen" class="materials-open" href="#" target="_blank" rel="noopener noreferrer" style="display:none;">
                    別タブで開く ↗
                </a>
            </div>

            <div id="materialEmpty" class="muted" style="display:none; padding:0 14px 14px;">この講義に資料はありません。</div>

            <div class="material-preview" id="materialPreview">
            </div>
        </aside>

    </div>

    <script>
        window.__LMS_DATA__ = <?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        window.__ALLOWED_LECTURE_IDS__ = <?= json_encode($allowedLectureIds, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        window.__LECTURE_ORDER__ = <?= json_encode(($payload['lectureOrder'] ?? []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    </script>
    
    <!-- JQueryが先 -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- jsが後 -->
    <script src="/gs_code/lms0128/assets/js/sidebar.js"></script>
    <script src="./app.js"></script>
</body>

</html>