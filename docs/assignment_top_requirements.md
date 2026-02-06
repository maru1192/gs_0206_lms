# 課題TOPページ 要件定義書

## 1. 概要

### 1.1 目的
ユーザーが参加しているコースの課題状況を一覧で確認し、効率的に課題に取り組めるようにするためのダッシュボードページ。

### 1.2 ファイル構成
```
pages/assignments/
├── top.php          # ビュー（メインページ）
├── top.css          # スタイルシート
└── top.js           # jQuery スクリプト

models/assignments/
└── top.php          # モデル（データ取得ロジック）
```

### 1.3 URL
`/gs_code/lms0128/pages/assignments/top.php`

---

## 2. データベース構造

### 2.1 使用テーブル

| テーブル名 | 用途 |
|-----------|------|
| `lms_courses` | コース情報（service_period: サービス期間日数） |
| `lms_course_enrollments` | ユーザーのコース登録（started_at: 入学日） |
| `lms_chapters` | チャプター情報 |
| `lms_lectures` | 講義情報（assignment_id: 紐付く課題ID） |
| `lms_user_lecture_progress` | ユーザーの講義進捗（status: completed で視聴完了） |
| `assignments` | 課題マスタ |
| `assignment_user_deadlines` | ユーザーごとの課題期限（due_at） |
| `assignment_submissions` | 課題提出データ（status: 提出状況） |

### 2.2 課題と講義の紐付け
- `lms_lectures.assignment_id` で `assignments.id` と紐付け
- 講義を視聴完了（`lms_user_lecture_progress.status = 'completed'`）すると課題が解禁

### 2.3 在籍日数の計算
- 入学日: `lms_course_enrollments.started_at`
- サービス期間: `lms_courses.service_period`（日数）
- 残り在籍日数: `service_period - (現在日 - started_at)`

---

## 3. 画面構成

### 3.1 セクションA: 今週締切の課題（ページ上部）
**表示条件:** 今日から7日以内に締切がある課題

**表示内容:**
- 課題タイトル
- 提出期限（日時）
- 残り日数バッジ（「あと○日」）
- 「提出する」ボタン → 課題提出ページへ遷移

**デザイン:**
- アラートカード形式
- 背景: 薄い黄色またはオレンジ（警告色）
- 複数ある場合は縦に並べて表示

---

### 3.2 セクションB: 再提出が必要な課題
**表示条件:** `assignment_submissions.status = 'rework'` の課題

**表示内容:**
- 課題タイトル
- 「修正が必要です」メッセージ
- 「再提出する」ボタン → 課題詳細ページ（detail.php）へ遷移

**デザイン:**
- 赤系のアラートカード
- 複数ある場合は個数分表示（縦並び）

---

### 3.3 セクションC: 課題進捗サマリー
2カラム構成のカードエリア

#### 左カード: 課題進捗率
**表示内容:**
- 進捗率（パーセント）: `合格課題数 / 総課題数 × 100`
- プログレスバー
- 「○件中○件完了」テキスト

#### 右カード: ステータス別件数 + 円グラフ
**表示内容:**
| ステータス | 説明 | 算出方法 |
|-----------|------|---------|
| 合格 | 合格した課題 | `status = 'passed'` |
| 未提出 | 解禁済みで未提出 | 解禁済み AND 提出なし |
| 確認待ち | 提出済みで確認待ち | `status IN ('submitted', 'reviewing')` |
| 再提出 | 差し戻し | `status = 'rework'` |
| 未解禁 | 講義未視聴 | 紐付く講義が未完了 |

**円グラフ:**
- 各ステータスの割合を表示
- 中央に「残り○日」（残り在籍日数）を表示

---

### 3.4 セクションD: 現在取り組み中の課題
**表示条件:**
- 解禁済み（紐付く講義が視聴完了）
- ステータスが `submitted`, `reviewing`, `rework` のいずれか、または未提出

**カード形式で表示:**
| 項目 | 説明 |
|------|------|
| 課題名 | assignments.title |
| ステータス | バッジ形式（提出済み/確認中/差し戻し/未提出） |
| 提出形式 | テキスト/リンク/ファイル（アイコン表示） |
| 提出期日 | assignment_user_deadlines.due_at |
| 経過日数 | 期限超過の場合「○日超過」を赤字で表示 |
| 詳細ボタン | 「詳細を見る」→ detail.php へ遷移 |

**表示順:**
1. 期限超過（古い順）
2. 期限が近い順

---

### 3.5 セクションE: 課題一覧テーブル

#### フィルターボタン（タブ形式）
| ボタン | フィルター条件 |
|--------|---------------|
| すべて | 全課題 |
| 未提出 | 解禁済み AND 未提出 |
| 合格済 | status = 'passed' |
| 再提出 | status = 'rework' |
| 未解禁 | 紐付く講義が未視聴 |

#### テーブルカラム
| カラム | 内容 |
|--------|------|
| No. | 課題番号（表示順） |
| 課題名 | assignments.title |
| 提出状況 | ステータスバッジ |
| 提出期限 | due_at（7日以内は「あと○日」表示、超過は警告表示） |
| 提出日 | submitted_at（未提出は「-」） |
| 操作 | 詳細ボタン or 学習継続ボタン |

#### 未解禁課題の動作
- 課題情報は表示（タイトル等）
- 詳細ボタンの代わりに「学習を続ける」ボタンを表示
- クリックで `/pages/curriculum/index.php` へ遷移

---

## 4. ステータス定義

### 4.1 assignment_submissions.status
| 値 | 日本語 | バッジ色 |
|----|--------|---------|
| draft | 下書き | グレー |
| submitted | 提出済み | 青 |
| reviewing | 確認中 | 青 |
| passed | 合格 | 緑 |
| rework | 差し戻し | 赤 |
| rejected | 不合格 | 黒 |

### 4.2 表示用ステータス（計算で算出）
| 表示名 | 条件 |
|--------|------|
| 未提出 | 解禁済み AND 提出レコードなし |
| 未解禁 | 紐付く講義の進捗が 'completed' でない |

---

## 5. データ取得ロジック

### 5.1 解禁判定
```php
// 講義の視聴完了チェック
SELECT lp.status
FROM lms_user_lecture_progress lp
INNER JOIN lms_lectures l ON l.id = lp.lecture_id
WHERE lp.user_id = :user_id
  AND l.assignment_id = :assignment_id
  AND lp.status = 'completed'
```
→ レコードが存在すれば解禁済み

### 5.2 ユーザーの課題一覧取得
```sql
SELECT
    a.*,
    aud.due_at,
    l.id AS lecture_id,
    COALESCE(ulp.status, 'not_started') AS lecture_status,
    (
        SELECT sub.status
        FROM assignment_submissions sub
        WHERE sub.assignment_id = a.id
          AND sub.user_id = :user_id
        ORDER BY sub.submitted_at DESC
        LIMIT 1
    ) AS submission_status,
    (
        SELECT sub.submitted_at
        FROM assignment_submissions sub
        WHERE sub.assignment_id = a.id
          AND sub.user_id = :user_id
        ORDER BY sub.submitted_at DESC
        LIMIT 1
    ) AS submitted_at
FROM assignments a
INNER JOIN lms_lectures l ON l.assignment_id = a.id
INNER JOIN lms_chapters ch ON ch.id = l.chapter_id
INNER JOIN lms_courses c ON c.id = ch.course_id
INNER JOIN lms_course_enrollments ce ON ce.course_id = c.id AND ce.user_id = :user_id
LEFT JOIN assignment_user_deadlines aud ON aud.assignment_id = a.id AND aud.user_id = :user_id
LEFT JOIN lms_user_lecture_progress ulp ON ulp.lecture_id = l.id AND ulp.user_id = :user_id
WHERE a.is_published = 1
  AND ce.status = 'active'
ORDER BY ch.sort_order, l.sort_order
```

### 5.3 在籍日数計算
```php
$startedAt = new DateTime($enrollment['started_at']);
$servicePeriod = (int)$course['service_period'];
$now = new DateTime();
$daysPassed = $now->diff($startedAt)->days;
$remainingDays = max(0, $servicePeriod - $daysPassed);
```

---

## 6. UI/UXガイドライン

### 6.1 デザイン基準
- pages/curriculum/index.php のスタイルを踏襲
- CSS変数を使用（--bg, --panel, --text, --muted, --line 等）
- カード形式のレイアウト
- Font Awesome アイコン使用

### 6.2 レスポンシブ対応
- モバイル: 1カラム表示
- タブレット: 2カラム表示
- デスクトップ: マルチカラム表示

### 6.3 色設計
| 用途 | 色 |
|------|-----|
| 合格 | #28a745（緑） |
| 未提出 | #6c757d（グレー） |
| 確認待ち | #1da1f2（青） |
| 再提出/警告 | #dc3545（赤） |
| 未解禁 | #adb5bd（薄グレー） |
| 期限警告 | #ffc107（黄） |

---

## 7. 技術仕様

### 7.1 使用技術
- PHP 7.4+
- jQuery 3.x
- Font Awesome 6.x
- CSS3（Flexbox, Grid）

### 7.2 円グラフ
- CSS のみで実装（conic-gradient使用）
- または Chart.js を使用（軽量版）

### 7.3 フィルター機能
- jQuery でクライアントサイドフィルタリング
- ページリロードなし

---

## 8. ページ遷移

| アクション | 遷移先 |
|-----------|--------|
| 課題提出ボタン | /pages/assignments/index.php?id={assignment_id} |
| 詳細を見るボタン | /pages/assignments/detail.php?id={assignment_id} |
| 再提出ボタン | /pages/assignments/index.php?id={assignment_id}&resubmit=1 |
| 学習を続けるボタン | /pages/curriculum/index.php |

---

## 9. 将来の拡張性

### 9.1 検討事項
- 課題の検索機能
- ソート機能（期限順、提出日順）
- 課題カテゴリ別表示
- コース別フィルター（複数コース受講時）

---

## 10. 作成日

- 作成日: 2026年2月4日
- 作成者: Claude Code
