$(function () {
//ここから下を編集する


    // 1) 必要な要素を取る（変数に入れる）
    const $root = $('[data-sidebar]');
    if ($root.length === 0) return;

    const $panel = $root.find('#sidebarPanel');
    const $toggleBtn = $root.find('[data-sidebar-toggle]');
    const $closeBtn = $root.find('[data-sidebar-close]');
    const $backdrop = $root.find('[data-sidebar-backdrop]');
    const $openers = $root.find('[data-sidebar-open]');

    const $body = $('body');               // ★追加：bodyを操作する
    const BODY_OPEN_CLASS = 'is-sidebar-open'; // ★追加：押し出し用クラス名

    // 2) 状態チェック（開いてる？）
    function isOpen() {
        return $root.hasClass('is-open');
    }

    // 3) aria属性を更新（アクセシビリティ用）
    function updateAria(open) {
        $panel.attr('aria-hidden', String(!open));
        $toggleBtn.attr('aria-expanded', String(open));
    }

    // 4) bodyにクラスを付ける（押し出し用）
    function setBodyOpen(open) {
        $body.toggleClass(BODY_OPEN_CLASS, open);
    }

    // 5) 開く（見た目を変える）
    function openMenu() {
        $root.addClass('is-open');
        updateAria(true);
        setBodyOpen(true); // ★追加
    }

    // 6) 閉じる（見た目を戻す）
    function closeMenu() {
        $root.removeClass('is-open');
        updateAria(false);
        setBodyOpen(false); // ★追加
    }

    // 7) 開閉を切り替える
    function toggleMenu() {
        if (isOpen()) {
            closeMenu();
        } else {
            openMenu();
        }
    }

    // 8) ESCキーで閉じる
    function closeOnEsc(e) {
        if (e.key === 'Escape' && isOpen()) {
            closeMenu();
        }
    }

    // 9) イベント登録（クリックしたら何する？）
    function bindEvents() {
        $toggleBtn.on('click', toggleMenu);   // ブランドボタンで開閉
        $closeBtn.on('click', closeMenu);     // ×ボタンで閉じる
        $backdrop.on('click', closeMenu);     // 背景クリックで閉じる
        $openers.on('click', openMenu);       // railのアイコン押したら開く
        $(document).on('keydown', closeOnEsc);// ESCで閉じる
    }

    // 10) 最初の状態（閉じた状態から開始）
    function init() {
        closeMenu();
        bindEvents();
    }

    // 実行
    init();


    
//ここから下は消さない
});
