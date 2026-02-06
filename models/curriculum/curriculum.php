<?php
//関数ファイルの読み込み
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();


$pdo = db_conn();

$userId  = (int)($_SESSION['user_id'] ?? 0);
$courseId = (int)($_GET['course_id'] ?? 0);

if (!$userId) exit('login required');
if (!$courseId) exit('course_id required');

// 1) コース取得（あなたの既存に合わせてOK）
$stmt = $pdo->prepare("SELECT * FROM lms_courses WHERE id=:id");
$stmt->execute([':id' => $courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$course) exit('course not found');

// 2) 講義を“正しい順序”で取得（これが解禁の基準）
$stmt = $pdo->prepare("
  SELECT l.*
  FROM lms_lectures l
  JOIN lms_chapters ch ON ch.id = l.chapter_id
  WHERE ch.course_id = :course_id
    AND l.is_published = 1
  ORDER BY ch.sort_order ASC, l.sort_order ASC, l.id ASC
");
$stmt->execute([':course_id' => $courseId]);
$orderedLectures = $stmt->fetchAll(PDO::FETCH_ASSOC);
$lectureOrderIds = array_map('intval', array_column($orderedLectures, 'id'));

// 3) ユーザーの完了済み講義を取得
$completedSet = [];
if ($lectureOrderIds) {
    $in = implode(',', array_fill(0, count($lectureOrderIds), '?'));
    $stmt = $pdo->prepare("
    SELECT lecture_id
    FROM lms_user_lecture_progress
    WHERE user_id = ?
      AND status = 'completed'
      AND lecture_id IN ($in)
  ");
    $stmt->execute(array_merge([$userId], $lectureOrderIds));
    $completed = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    $completedSet = array_flip($completed);
}

// 4) ✅ allowedLectureIds を計算（飛び級禁止：連続完了＋次の1本だけ解禁）
$allowedLectureIds = [];
if ($lectureOrderIds) {
    // 最初は必ず1本目を許可
    $maxAllowedIdx = 0;

    for ($i = 0; $i < count($lectureOrderIds); $i++) {
        $lid = (int)$lectureOrderIds[$i];
        if (isset($completedSet[$lid])) {
            // 完了が連続している間は、次も解禁対象になる
            $maxAllowedIdx = min($i + 1, count($lectureOrderIds) - 1);
            continue;
        }
        break; // 途中で未完了が出たら止める（飛び級させない）
    }

    $allowedLectureIds = array_slice($lectureOrderIds, 0, $maxAllowedIdx + 1);
}

// 5) 選択講義ID（GETで来てもallowed外なら強制的にallowed内へ）
$selectedLectureId = (int)($_GET['lecture_id'] ?? 0);
if (!$selectedLectureId || !in_array($selectedLectureId, $allowedLectureIds, true)) {
    $selectedLectureId = $allowedLectureIds[0] ?? ($lectureOrderIds[0] ?? 0);
}

// 6) chapters を組み立て（あなたの既存ロジックがあるならそれを優先でOK）
//   ここでは view で使ってる $chapters の形（lecturesを内包）になるように作る例
$stmt = $pdo->prepare("
  SELECT *
  FROM lms_chapters
  WHERE course_id = :course_id
  ORDER BY sort_order ASC, id ASC
");
$stmt->execute([':course_id' => $courseId]);
$chaptersRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

// lecture を chapter_id ごとに束ねる
$lecturesByChapter = [];
foreach ($orderedLectures as $l) {
    $cid = (int)$l['chapter_id'];
    $lecturesByChapter[$cid][] = $l;
}

$chapters = [];
$lectureIds = [];
foreach ($chaptersRaw as $ch) {
    $cid = (int)$ch['id'];
    $lects = $lecturesByChapter[$cid] ?? [];
    foreach ($lects as $l) $lectureIds[] = (int)$l['id'];

    $ch['lectures'] = $lects;
    $chapters[] = $ch;
}

// 7) 講義リンクを取得
$lectureLinks = [];
if ($lectureIds) {
    $in = implode(',', array_fill(0, count($lectureIds), '?'));
    $stmt = $pdo->prepare("
        SELECT lecture_id, id, label, url
        FROM lms_lecture_links
        WHERE lecture_id IN ($in)
          AND is_published = 1
        ORDER BY lecture_id ASC, sort_order ASC, id ASC
    ");
    $stmt->execute($lectureIds);
    $linksRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($linksRaw as $link) {
        $lid = (int)$link['lecture_id'];
        if (!isset($lectureLinks[$lid])) {
            $lectureLinks[$lid] = [];
        }
        $lectureLinks[$lid][] = [
            'id' => (int)$link['id'],
            'label' => $link['label'],
            'url' => $link['url']
        ];
    }
}

// 資料データを取得
$lectureMaterials = [];
if ($lectureIds) {
    $in = implode(',', array_fill(0, count($lectureIds), '?'));
    $stmt = $pdo->prepare("
        SELECT lecture_id, id, title, file_path, mime_type
        FROM lms_lecture_materials
        WHERE lecture_id IN ($in)
          AND is_published = 1
        ORDER BY lecture_id ASC, sort_order ASC, id ASC
    ");
    $stmt->execute($lectureIds);
    $materialsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($materialsRaw as $mat) {
        $lid = (int)$mat['lecture_id'];
        if (!isset($lectureMaterials[$lid])) {
            $lectureMaterials[$lid] = [];
        }
        $lectureMaterials[$lid][] = [
            'id' => (int)$mat['id'],
            'label' => $mat['title'],
            'url' => $mat['file_path'],
            'mime_type' => $mat['mime_type']
        ];
    }
}

// 課題データを取得（講義に紐付く課題をassignmentsテーブルから取得）
$lectureAssignments = [];
if ($lectureIds) {
    $in = implode(',', array_fill(0, count($lectureIds), '?'));
    $stmt = $pdo->prepare("
        SELECT
            a.id,
            a.title,
            a.description,
            a.requirements,
            a.submission_hint,
            l.id AS lecture_id
        FROM assignments a
        INNER JOIN lms_lectures l ON l.assignment_id = a.id
        WHERE l.id IN ($in)
          AND a.is_published = 1
        ORDER BY l.id ASC
    ");
    $stmt->execute($lectureIds);
    $assignmentsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 講義IDごとに課題をマッピング
    foreach ($assignmentsRaw as $assign) {
        $lid = (int)$assign['lecture_id'];
        $lectureAssignments[$lid] = [
            'id' => (int)$assign['id'],
            'title' => $assign['title'],
            'description' => $assign['description'],
            'requirements' => $assign['requirements'],
            'submission_hint' => $assign['submission_hint']
        ];
    }
}

// 8) lecturesById / payload を作る（あなたの app.js が参照してく形に合わせる）
$lecturesById = [];
foreach ($orderedLectures as $l) {
    $lid = (int)$l['id'];
    $l['links'] = $lectureLinks[$lid] ?? [];
    $l['materials'] = $lectureMaterials[$lid] ?? [];
    // 課題: 講義に紐付く課題を設定（lms_lectures.assignment_id経由）
    $l['assignment'] = $lectureAssignments[$lid] ?? null;
    $lecturesById[$lid] = $l;
}

// 選択中講義
$lecture = $lecturesById[$selectedLectureId] ?? ($orderedLectures[0] ?? null);

$payload = [
    'course' => $course,
    'chapters' => $chapters,
    'lecturesById' => $lecturesById,
    'selectedLectureId' => $selectedLectureId,
    // 次へ移動のために順序も渡しておく（堅くする）
    'lectureOrder' => $lectureOrderIds,
];
