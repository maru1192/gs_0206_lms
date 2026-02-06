<?php
//関数ファイルの読み込み
require_once __DIR__ . '/../../funcs.php';

// session_start() と sschk() は呼び出し元で既に実行済み

$icon_path = $_SESSION['icon_path'] ?? '/gs_code/lms0128/assets/img/default-avatar.png';
$lastName  = $_SESSION['name_sei']   ?? '';
$firstName = $_SESSION['name_mei']   ?? '';
?>

<!-- Sidebar -->
    <div class="sidebar" data-sidebar>
        <!-- 左の細いバー -->
        <aside class="rail" aria-label="Sidebar rail">
            <!-- ブランド（これを押すと開閉） -->
            <button class="rail__brand" type="button" data-sidebar-toggle aria-label="Toggle menu">
                <img src="/gs_code/lms0128/assets/img/logo1.png" alt="Logo" width="40" height="40" style="width:40px;height:40px;object-fit:contain;" />
            </button>

            <nav class="rail__nav" aria-label="Primary">
                <a class="rail__item" href="#" data-sidebar-open title="Home">
                    <i class="fa-solid fa-house" aria-hidden="true"></i>
                </a>

                <a class="rail__item is-active" href="#" data-sidebar-open title="Curriculum">
                    <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                </a>

                <a class="rail__item" href="#" data-sidebar-open title="live class">
                    <i class="fa-solid fa-video" aria-hidden="true"></i>
                </a>

                <a class="rail__item" href="#" data-sidebar-open title="Community Chat">
                    <i class="fa-solid fa-comments" aria-hidden="true"></i>
                </a>

                <a class="rail__item" href="#" data-sidebar-open title="p2p">
                    <i class="fas fa-people-arrows" aria-hidden="true"></i>
                </a>

                <a class="rail__item" href="#" data-sidebar-open title="Action">
                    <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                </a>

                <a class="rail__item" href="#" data-sidebar-open title="ai_chat">
                    <i class="fa-solid fa-robot" aria-hidden="true"></i>
                </a>

                <div class="rail__spacer"></div>

                <a class="rail__item" href="#" data-sidebar-open title="Setting">
                    <i class="fa-solid fa-gear" aria-hidden="true"></i>
                </a>

                <button class="rail__avatar" type="button" data-sidebar-open aria-label="Account">
                    <img src="<?= $icon_path ?>" alt="">
                </button>
            </nav>
        </aside>

        <!-- 右に出るメニュー -->
        <aside class="panel" id="sidebarPanel" aria-label="Sidebar panel" aria-hidden="true">

            <!-- ロゴエリア -->
            <div class="panel__head">
                <div class="panel__brand">
                    <img src="/gs_code/lms0128/assets/img/logo2.png" alt="Logo2" width="120" height="43" style="width:120px;height:43px;object-fit:contain;display:block;" />
                </div>

                <button class="panel__close" type="button" data-sidebar-close aria-label="Close menu">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="panel__nav" aria-label="Menu">
                <!-- HOME -->
                <details class="panel__acc" open>
                    <summary class="panel__item panel__item--summary">
                        <i class="fa-solid fa-house"></i><span>Home</span>
                        <i class="fa-solid fa-chevron-down panel__chev" aria-hidden="true"></i>
                    </summary>
                    <div class="panel__sub">
                        <a class="panel__subitem" href="/gs_code/lms0128/pages/home/index.php">ダッシュボード</a>
                        <a class="panel__subitem" href="#">分析</a>
                    </div>
                </details>

                <!-- カリキュラム動画 -->
                <details class="panel__acc" open>
                    <summary class="panel__item panel__item--summary">
                        <i class="fa-brands fa-youtube"></i><span>カリキュラム動画</span>
                        <i class="fa-solid fa-chevron-down panel__chev" aria-hidden="true"></i>
                    </summary>
                    <div class="panel__sub">
                        <a class="panel__subitem" href="/gs_code/lms0128/pages/curriculum/index.php?course_id=1">コースA</a>
                        <a class="panel__subitem" href="/gs_code/lms0128/pages/curriculum/index.php?course_id=2">コースB</a>

                    </div>
                </details>


                <!-- ライブ授業 -->
                <details class="panel__acc" open>
                    <summary class="panel__item panel__item--summary">
                        <i class="fa-solid fa-video"></i><span>ライブ授業</span>
                        <i class="fa-solid fa-chevron-down panel__chev" aria-hidden="true"></i>
                    </summary>
                    <div class="panel__sub">
                        <a class="panel__subitem" href="#">スケジュール</a>
                        <a class="panel__subitem" href="#">アーカイブ</a>
                    </div>
                </details>

                <!-- コミュニティ -->
                <details class="panel__acc" open>
                    <summary class="panel__item panel__item--summary">
                        <i class="fa-solid fa-comments"></i><span>コミュニティ</span>
                        <i class="fa-solid fa-chevron-down panel__chev" aria-hidden="true"></i>
                    </summary>
                    <div class="panel__sub">
                        <a class="panel__subitem" href="#">チャット</a>
                        <a class="panel__subitem" href="#">ノート</a>
                        <a class="panel__subitem" href="#">イベント</a>
                        <a class="panel__subitem" href="#">みんなの課題</a>
                    </div>
                </details>

                <!-- アクション -->
                <details class="panel__acc" open>
                    <summary class="panel__item panel__item--summary">
                        <i class="fa-solid fa-clipboard-check"></i><span>アクション</span>
                        <i class="fa-solid fa-chevron-down panel__chev" aria-hidden="true"></i>
                    </summary>
                    <div class="panel__sub">
                        <a class="panel__subitem" href="/gs_code/lms0128/pages/assignments/top.php">課題</a>
                        <a class="panel__subitem" href="/gs_code/lms0128/pages/action_tasks/top.php">アクションタスク</a>
                    </div>
                </details>

                <!-- メンタリング（コーチング） -->
                <a class="panel__item" href="/gs_code/lms0128/pages/mentoring"><i class="fas fa-people-arrows"></i><span>メンタリング</span></a>

                <!-- AIチャット -->
                <a class="panel__item" href="#"><i class="fa-solid fa-robot"></i><span>AI chat</span></a>

                <div class="panel__sep"></div>

            </nav>

            <div class="panel__footer">
                <div class="panel__user">
                    <img class="panel__userimg" src="<?= $icon_path ?>" alt="">
                    <div class="panel__userinfo">
                        <div class="panel__username"><?= h($lastName) . ' ' . h($firstName) ?></div>
                        <div class="panel__userrole">※※※※※※</div>
                    </div>
                    <a class="panel__logout" href="../../models/login/logout.php" aria-label="Logout" title="Logout">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- うしろの暗い幕（外クリックで閉じる） -->
        <div class="backdrop" data-sidebar-backdrop aria-hidden="true"></div>
    </div>