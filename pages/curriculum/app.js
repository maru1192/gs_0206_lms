// app.js（jQuery版）
$(function () {
    const data = window.__LMS_DATA__ || {};
    const lecturesById = data.lecturesById || {};
    const chapters = data.chapters || [];
    let currentLectureId = data.selectedLectureId || null;

    // sidebar open/close
    const $root = $(".app-shell[data-layout3]");
    const $panel = $("#curriculumSidebarPanel");
    const $toggleBtn = $("[data-curr-sidebar-toggle]");
    const $closeBtn = $("[data-curr-sidebar-close]");
    const $backdrop = $("[data-curr-sidebar-backdrop]");

    // =========================
    // ✅ 左の講義ツリーを「折りたたむ」(矢印も同期)
    // =========================

    // 折りたたむ対象
    const $currPanel = $("#curriculumSidebarPanel");

    // トグルボタン（サイド内の < ボタン）
    const $currToggleInner = $("[data-curr-sidebar-toggle]");

    // トグルボタン（topbar側：あれば使う / 無ければ無視）
    const $currToggleTop = $("[data-curr-collapse-toggle]");

    // 矢印とariaを同期
    const syncCurrToggleUI = (collapsed) => {
        const label = collapsed ? ">" : "<";

        if ($currToggleInner.length) $currToggleInner.text(label);
        if ($currToggleTop.length) {
            $currToggleTop.text(label);
            $currToggleTop.attr("aria-expanded", String(!collapsed));
        }

        // inner側にもariaを付けたい場合
        if ($currToggleInner.length) {
            $currToggleInner.attr("aria-expanded", String(!collapsed));
        }
    };

    // 折りたたみ状態の反映
    const setCurrCollapsed = (collapsed) => {
        $currPanel.toggleClass("is-collapsed", collapsed);
        $root.toggleClass("is-curr-collapsed", collapsed);
        syncCurrToggleUI(collapsed);
    };

    // クリックイベント（inner / top 両対応）
    const toggleCurrCollapsed = () => {
        const collapsed = !$currPanel.hasClass("is-collapsed");
        setCurrCollapsed(collapsed);
    };

    if ($currToggleInner.length) $currToggleInner.off("click.curr").on("click.curr", toggleCurrCollapsed);
    if ($currToggleTop.length) $currToggleTop.off("click.curr").on("click.curr", toggleCurrCollapsed);

    // 初期状態：いまのDOM状態に合わせて矢印だけ同期
    setCurrCollapsed($currPanel.hasClass("is-collapsed"));





    const setOpen = (open) => {
        if (!$root.length) return;
        $root.toggleClass("is-open", !!open);
        $panel.attr("aria-hidden", String(!open));
    };

    $toggleBtn.on("click", () => setOpen(!$root.hasClass('is-open')));
    $closeBtn.on("click", () => setOpen(false));
    $backdrop.on("click", () => setOpen(false));
    $(window).on("keydown", (e) => {
        if (e.key === "Escape") setOpen(false);
    });

    const escapeHTML = (s) =>
        String(s ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");

    const formatDuration = (sec) => {
        if (sec == null || sec === "") return "";
        const s = Number(sec);
        if (!Number.isFinite(s)) return "";
        const m = Math.floor(s / 60);
        const r = s % 60;
        if (m <= 0) return `${r}秒`;
        return `${m}分${r ? String(r).padStart(2, "0") + "秒" : ""}`;
    };

    const extractYouTubeId = (url) => {
        if (!url) return null;
        try {
            const u = new URL(url);
            if (u.hostname.includes("youtu.be")) return u.pathname.replace("/", "") || null;
            const v = u.searchParams.get("v");
            if (v) return v;
            const m = u.pathname.match(/\/embed\/([a-zA-Z0-9_-]{6,})/);
            if (m) return m[1];
            return null;
        } catch {
            return null;
        }
    };

    const buildEmbedUrl = (lecture) => {
        const id = lecture.youtube_video_id || extractYouTubeId(lecture.youtube_url);
        if (!id) return "";
        return `https://www.youtube.com/embed/${encodeURIComponent(id)}?rel=0`;
    };

    const findChapterTitle = (chapterId) => {
        for (const ch of chapters) {
            if (Number(ch.id) === Number(chapterId)) return ch.title || "";
        }
        return "";
    };

    // materials type guess（mime_type優先）
    const guessType = (url, mime) => {
        const m = String(mime || "").toLowerCase();
        if (m.includes("pdf")) return "pdf";
        if (m.startsWith("image/")) return "image";

        const u = String(url || "").toLowerCase();
        if (u.includes(".pdf")) return "pdf";
        if (u.match(/\.(png|jpg|jpeg|webp|gif)(\?.*)?$/)) return "image";
        return "link";
    };

    // DOM
    const $playerFrame = $("#playerFrame");
    const $lectureTitleEl = $("#lectureTitle");
    const $lectureDurationEl = $("#lectureDuration");
    const $lectureChapterEl = $("#lectureChapter");
    const $lectureNoteEl = $("#lectureNote");
    const $assignmentWrapEl = $("#assignmentWrap");
    const $assignmentEmptyEl = $("#assignmentEmpty");
    const $linksWrapEl = $("#linksWrap");
    const $linksEmptyEl = $("#linksEmpty");

    // materials (right column)
    const $materialListEl = $("#materialList");
    const $materialEmptyEl = $("#materialEmpty");
    const $materialPreviewEl = $("#materialPreview");
    const $materialOpenEl = $("#materialOpen");

    // tabs（←ここだけ差し替え）
    const $tabScope = $(".player-card");
    const $tabButtons = $tabScope.find(".tabs .tab");
    const $panels = $tabScope.find(".tab-panels > .tab-panel");


    const setTab = (name) => {
        $tabButtons.each(function () {
            $(this).toggleClass("is-active", $(this).data("tab") === name);
        });
        $panels.each(function () {
            $(this).toggleClass("is-active", $(this).data("panel") === name);
        });
    };

    $tabButtons.on("click", function () {
        setTab($(this).data("tab"));
    });


    // chapter accordion
    $(".chapter-toggle").on("click", function () {
        const $btn = $(this);
        const $section = $btn.closest(".chapter");
        if (!$section.length) return;
        const open = !$section.hasClass("is-open");
        $section.toggleClass("is-open", open);
        $btn.attr("aria-expanded", String(open));
    });

    // search
    const $searchInput = $("#lectureSearch");
    const $lectureBtns = $(".lecture-item");

    const applySearch = (q) => {
        const needle = String(q || "").trim().toLowerCase();
        if (!needle) {
            $lectureBtns.css("display", "");
            return;
        }
        $lectureBtns.each(function () {
            const $b = $(this);
            const t = ($b.find(".lecture-title").text() || "").toLowerCase();
            $b.css("display", t.includes(needle) ? "" : "none");
        });
    };

    $searchInput.on("input", function () {
        applySearch($(this).val());
    });

    const markActiveLecture = (id) => {
        $lectureBtns.each(function () {
            const $b = $(this);
            $b.toggleClass("is-active", Number($b.data("lectureId")) === Number(id));
        });
    };

    // サイドバー内で該当講義のチャプターを開き、該当ボタンを表示領域へスクロールする
    const highlightLectureInSidebar = (lectureId) => {
        const $btn = $lectureBtns.filter(function () {
            return Number($(this).data('lectureId')) === Number(lectureId);
        });
        if (!$btn.length) return;

        const $chapter = $btn.closest('.chapter');
        if ($chapter.length && !$chapter.hasClass('is-open')) {
            $chapter.addClass('is-open');
            $chapter.find('.chapter-toggle').attr('aria-expanded', 'true');
        }

        // スクロール（チャプターリスト内でボタンが見えるようにする）
        const $container = $('#chapterList');
        if ($container.length && $btn.length) {
            const containerTop = $container.offset().top;
            const btnTop = $btn.offset().top;
            const scrollTop = $container.scrollTop();
            const relative = btnTop - containerTop + scrollTop - 20;
            $container.animate({ scrollTop: relative }, 250);
        }
    };

    const renderNote = (noteText) => {
        const escaped = escapeHTML(noteText || "");
        const withBold = escaped.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
        const html = (withBold.replace(/\n/g, "<br>")) || `<span class="muted">補足はありません。</span>`;
        $lectureNoteEl.html(html);
    };

    const renderAssignment = (assignment) => {
        $assignmentWrapEl.empty();
        if (!assignment) {
            $assignmentEmptyEl.show();
            return;
        }
        $assignmentEmptyEl.hide();

        const html = `
      <h3>${escapeHTML(assignment.title || "課題")}</h3>
      <div class="prose">${escapeHTML(assignment.description || "").replace(/\n/g, "<br>")}</div>
      ${assignment.submission_hint
                ? `<div class="muted" style="margin-top:10px;"><strong>提出ヒント：</strong> ${escapeHTML(
                    assignment.submission_hint
                )}</div>`
                : ""
            }
    `;

        const $card = $("<div />", { class: "assignment-card" }).html(html);
        
        // page_pathがあれば課題ページへのボタンを追加
        if (assignment.page_path) {
            const $btn = $("<a />", {
                href: assignment.page_path,
                class: "assignment-btn pill",
                style: "display:inline-block; margin-top:16px; padding:10px 24px; text-decoration:none;",
                target: "_blank",
                rel: "noopener noreferrer"
            }).text("課題ページを開く ↗");
            $card.append($btn);
        }
        
        $assignmentWrapEl.append($card);
    };

    const renderLinks = (links) => {
        $linksWrapEl.empty();
        const arr = Array.isArray(links) ? links : [];
        if (!arr.length) {
            $linksEmptyEl.show();
            return;
        }
        $linksEmptyEl.hide();

        arr.forEach((l) => {
            const $row = $("<div />", { class: "link-item" }).html(`
        <a href="${escapeHTML(l.url)}" target="_blank" rel="noopener noreferrer">${escapeHTML(
                l.label || "リンク"
            )}</a>
        <span class="muted">↗</span>
      `);
            $linksWrapEl.append($row);
        });
    };

    // materials preview
    const setMaterialPreview = (item) => {
        $materialPreviewEl.empty();

        if (!item) {
            $materialOpenEl.hide();
            $materialPreviewEl.html(`<div class="muted">左の資料を選ぶと、ここに表示されます。</div>`);
            return;
        }

        const url = item.url;
        const type = guessType(url, item.mime_type);

        $materialOpenEl.attr("href", url).css("display", "inline-flex");

        if (type === "pdf") {
            const $iframe = $("<iframe />", {
                src: url,
                title: item.label || "PDF",
                loading: "lazy",
            });
            $materialPreviewEl.append($iframe);
            return;
        }

        if (type === "image") {
            const $img = $("<img />", {
                src: url,
                alt: item.label || "image",
                loading: "lazy",
            });
            $materialPreviewEl.append($img);
            return;
        }

        $materialPreviewEl.html(`
      <div style="font-weight:900; margin-bottom:8px;">${escapeHTML(item.label || "リンク")}</div>
      <div class="muted">この資料はプレビューできない形式です。右上の「別タブで開く」から確認してください。</div>
    `);
    };

    const renderMaterials = (materials) => {
        $materialListEl.empty();
        const arr = Array.isArray(materials) ? materials : [];

        if (!arr.length) {
            $materialEmptyEl.show();
            setMaterialPreview(null);
            $materialOpenEl.hide();
            return;
        }

        $materialEmptyEl.hide();

        let activeIdx = 0;

        arr.forEach((m, idx) => {
            const type = guessType(m.url, m.mime_type).toUpperCase();
            const $btn = $("<button />", { type: "button", class: "material-btn" }).html(
                `<span>${escapeHTML(m.label || "資料")}</span><span class="sub">${type}</span>`
            );

            $btn.on("click", () => {
                activeIdx = idx;
                $materialListEl.find(".material-btn").each(function (i) {
                    $(this).toggleClass("is-active", i === activeIdx);
                });
                setMaterialPreview(arr[activeIdx]);
            });

            $materialListEl.append($btn);
        });

        $materialListEl.find(".material-btn").first().addClass("is-active");
        setMaterialPreview(arr[0]);
    };

    const updateUrl = (lectureId) => {
        try {
            const url = new URL(window.location.href);
            url.searchParams.set("lecture_id", String(lectureId));
            if (!url.searchParams.get("course_id") && data.course?.id) {
                url.searchParams.set("course_id", String(data.course.id));
            }
            history.pushState({ lectureId }, "", url.toString());
        } catch { }
    };

    const selectLecture = (lectureId, { pushState = true } = {}) => {
        const lec = lecturesById[lectureId];
        if (!lec) return;

        currentLectureId = lectureId;
        markActiveLecture(lectureId);
        // サイドバー側を開いて選択状態にする
        highlightLectureInSidebar(lectureId);

        const src = buildEmbedUrl(lec);
        if ($playerFrame.length) $playerFrame.attr("src", src);


        $lectureTitleEl.text(lec.title || "");
        $lectureDurationEl.text(formatDuration(lec.duration_sec) || "—");
        $lectureChapterEl.text(findChapterTitle(lec.chapter_id) || "—");
        $("#currentChapterId").text(lec.chapter_id || "");

        renderNote(lec.note_text);
        renderAssignment(lec.assignment);
        renderLinks(lec.links);

        // 右カラム資料
        renderMaterials(lec.materials);

        // default tab
        setTab("note");

        if (pushState) updateUrl(lectureId);

        // mobile close
        if (window.matchMedia && window.matchMedia("(max-width: 980px)").matches) setOpen(false);
    };

    $lectureBtns.on("click", function () {
        const id = Number($(this).data("lectureId"));
        if (!id) return;
        selectLecture(id, { pushState: true });
    });

    $(window).on("popstate", function (e) {
        const state = e.originalEvent?.state;
        const id = state?.lectureId;
        if (id && lecturesById[id]) selectLecture(id, { pushState: false });
    });

    // --- 🌟追加: 次の動画に進むボタン ---
    $("#nextLectureBtn").on("click", function () {
        if (!currentLectureId) return;

        // 1) サーバーに「視聴完了」を保存
        $.post('/gs_code/lms0128/models/curriculum/update_progress.php', {
            lecture_id: currentLectureId,
            status: 'completed',
            course_id: window.__LMS_DATA__?.course?.id
        }).done(function (res) {

            // 成功したらUI更新（該当の講義を完了スタイルにする）
            $lectureBtns.each(function () {
                const $b = $(this);
                if (Number($b.data('lectureId')) === Number(currentLectureId)) {
                    $b.addClass('is-completed');
                }
            });

            // 2) 次の講義へ移動
            const order = (window.__LECTURE_ORDER__ || []).map(Number);
            const idx = order.indexOf(Number(currentLectureId));
            if (idx >= 0 && idx < order.length - 1) {
                const nextId = order[idx + 1];
                
                // 🌟 次の講義のグレーアウトを解除
                $lectureBtns.each(function () {
                    const $btn = $(this);
                    if (Number($btn.data("lectureId")) === nextId) {
                        $btn.removeClass("is-disabled").attr("disabled", false).css({
                            opacity: 1,
                            pointerEvents: "auto"
                        });
                    }
                });
                
                // グローバル変数も更新
                const currentAllowed = (window.__ALLOWED_LECTURE_IDS__ || []).map(Number);
                if (!currentAllowed.includes(nextId)) {
                    window.__ALLOWED_LECTURE_IDS__ = [...currentAllowed, nextId];
                }
                
                selectLecture(nextId, { pushState: true });
            } else {
                alert('次の動画はありません。');
            }
        }).fail(function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.error) || '進捗の保存に失敗しました。';
            alert(msg);
        });
    });

    // --- 視聴可能な動画以外をグレーアウト＆クリック不可 ---
    const allowedIds = (window.__ALLOWED_LECTURE_IDS__ || []).map(Number);
    $lectureBtns.each(function () {
        const $btn = $(this);
        const id = Number($btn.data("lectureId"));
        if (!allowedIds.includes(id)) {
            $btn.addClass("is-disabled").attr("disabled", true).css({
                opacity: 0.5,
                pointerEvents: "none"
            });
        } else {
            $btn.removeClass("is-disabled").attr("disabled", false).css({
                opacity: 1,
                pointerEvents: "auto"
            });
        }
    });

    // initial
    if (currentLectureId && lecturesById[currentLectureId]) {
        selectLecture(currentLectureId, { pushState: false });
    } else {
        const firstKey = Object.keys(lecturesById)[0];
        const firstId = Number(firstKey || 0);
        if (firstId) selectLecture(firstId, { pushState: false });
    }

});
