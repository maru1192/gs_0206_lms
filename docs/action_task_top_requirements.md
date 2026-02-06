# アクションタスクTOPページ 要件定義書

## 1. ページ概要

- **目的**: ユーザーの全アクションタスクを一元管理するTOPページ
- **URL**: `/gs_code/lms0128/pages/action_tasks/top.php`
- **特徴**: メンタリングセッション横断で全タスクを俯瞰。目標管理・統計・一覧をワンページで表示

---

## 2. セクション構成（デザイン画像準拠）

デザイン: `assets/img/actiontask_top.png`

### A. 統計エリア（ページ上部）

| UI要素 | データソース | 実装方法 |
|--------|------------|----------|
| ルーティン完了率ゲージ（円形） | `lms_action_tasks` WHERE task_type='routine' | CSS conic-gradient + JS |
| 単発タスク完了率ゲージ（円形） | `lms_action_tasks` WHERE task_type='one_time' | CSS conic-gradient + JS |
| タスク完了率の推移グラフ | `lms_action_task_logs` 週単位集計 | Chart.js 折れ線グラフ |

### B. 目標達成のためのロードマップ

| UI要素 | データソース |
|--------|------------|
| 今年の目標（長期） | `lms_user_goals` WHERE goal_type='yearly' |
| 半年後の目標（中期） | `lms_user_goals` WHERE goal_type='half_year' |
| 今月の目標（短期） | `lms_user_goals` WHERE goal_type='monthly' |
| ロードマップステップ（横並び） | `lms_user_roadmap_steps` |
| ロードマップ追加ボタン | モーダルでCRUD |

### C. 今週のタスク（カード横並び）

| UI要素 | データソース |
|--------|------------|
| 今週期限のタスクカード | `lms_action_tasks` WHERE due_date が今週内 OR ルーティンで今週該当 |
| 各カード: タスク名/目標/バッジ | title, target_count, status |
| 「タスクを追加する」ボタン | モーダルで新規作成 |

### D. タスク一覧（メインテーブル）

| UI要素 | 詳細 |
|--------|------|
| フィルタータブ | すべて / 今日 / 今週 / 期限切れ / 緊急 / ルーティン / 単発 |
| テーブルカラム | No. / タスク（名+目標+メモ） / ステータス / 優先度 / 期限 / アクション |
| ステータスバッジ | 完了(緑) / 進行中(青) / 未着手(グレー) / キャンセル(赤) |
| 優先度バッジ | 高(赤) / 中(黄) / 低(グレー) |
| アクションボタン | 詳細/編集/削除 |

---

## 3. データベーステーブル

### 既存テーブル（変更なし）

#### `lms_action_tasks` - アクションタスク本体

| カラム | 型 | 説明 |
|--------|-----|------|
| id | INT(12) PK AUTO_INCREMENT | |
| mentoring_session_id | INT(12) NOT NULL | FK → mentoring_sessions.id |
| user_id | INT(12) NOT NULL | 受講生ID |
| task_type | ENUM('routine','one_time') DEFAULT 'one_time' | タスク種別 |
| title | VARCHAR(255) NOT NULL | タスク名 |
| description | TEXT NULL | メモ/目的 |
| estimated_minutes | INT NULL | 見積時間（分） |
| priority | ENUM('high','medium','low') DEFAULT 'medium' | 優先度 |
| status | ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending' | ステータス |
| detail_page_path | VARCHAR(512) NULL | 詳細ページリンク |
| sort_order | INT DEFAULT 0 | 表示順 |
| routine_start_date | DATE NULL | ルーティン開始日 |
| routine_end_date | DATE NULL | ルーティン終了日 |
| routine_frequency | ENUM('daily','weekly','monthly') NULL | ルーティン頻度 |
| due_date | DATETIME NULL | 期限 |
| target_count | INT NULL | 目標件数 |
| completed_count | INT DEFAULT 0 | 完了件数 |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| completed_at | DATETIME NULL | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE | |

#### `lms_action_task_logs` - タスク操作履歴

| カラム | 型 | 説明 |
|--------|-----|------|
| id | INT(12) PK AUTO_INCREMENT | |
| task_id | INT(12) NOT NULL | FK → lms_action_tasks.id |
| user_id | INT(12) NOT NULL | |
| action | ENUM('create','update','progress','complete','reopen','delete') | 操作種別 |
| delta_count | INT NULL | 増減値 |
| note | TEXT NULL | メモ |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |

#### `mentoring_sessions` - メンタリングセッション（参照のみ）

タスクの紐づけ元。session_number, next_week_goal 等を参照。

### 新規テーブル

#### `lms_user_goals` - ユーザー目標管理

| カラム | 型 | 説明 |
|--------|-----|------|
| id | INT(12) PK AUTO_INCREMENT | |
| user_id | INT(12) NOT NULL | FK → user_table.id |
| goal_type | ENUM('yearly','half_year','monthly') NOT NULL | 目標の種類 |
| title | VARCHAR(255) NOT NULL | 目標タイトル |
| description | TEXT NULL | 詳細説明 |
| target_year | INT NOT NULL | 対象年 |
| target_month | INT NULL | 対象月（monthly時のみ） |
| is_active | TINYINT(1) DEFAULT 1 | 有効フラグ |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE | |

#### `lms_user_roadmap_steps` - ロードマップステップ

| カラム | 型 | 説明 |
|--------|-----|------|
| id | INT(12) PK AUTO_INCREMENT | |
| user_id | INT(12) NOT NULL | FK → user_table.id |
| goal_id | INT(12) NULL | FK → lms_user_goals.id |
| step_number | INT NOT NULL | ステップ番号 |
| title | VARCHAR(255) NOT NULL | ステップタイトル |
| description | TEXT NULL | 詳細 |
| target_date | DATE NULL | 目標日 |
| is_completed | TINYINT(1) DEFAULT 0 | 完了フラグ |
| sort_order | INT DEFAULT 0 | 表示順 |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE | |

---

## 4. ファイル構成

### 新規作成

```
pages/action_tasks/
├── top.php          # TOPページビュー（HTML）
├── top.css          # スタイルシート
└── top.js           # JS（Chart.js, フィルター, AJAX）

models/action_tasks/
├── top.php          # TOPページデータ取得
├── save_goal.php    # 目標保存API（POST）
└── save_roadmap.php # ロードマップ保存API（POST）

sql/
└── action_tasks.sql # 新規テーブル定義（lms_user_goals, lms_user_roadmap_steps）
```

### 更新

| ファイル | 変更内容 |
|----------|---------|
| `views/common/sidebar.php` L137 | アクションタスクのリンク `#` → `/gs_code/lms0128/pages/action_tasks/top.php` |

---

## 5. API方針

### タスクCRUD（既存API共用）

タスクの作成・更新・削除・ステータス変更は、既存の `models/mentoring/` にあるAPIを共用する:

| API | ファイル | メソッド |
|-----|---------|---------|
| タスク作成 | `models/mentoring/create_task.php` | POST |
| タスク更新 | `models/mentoring/update_task.php` | POST |
| ステータス変更/削除 | `models/mentoring/task_crud.php` | POST |

### 目標・ロードマップCRUD（新規API）

| API | ファイル | メソッド |
|-----|---------|---------|
| 目標保存 | `models/action_tasks/save_goal.php` | POST |
| ロードマップ保存 | `models/action_tasks/save_roadmap.php` | POST |

---

## 6. 外部ライブラリ

| ライブラリ | バージョン | 用途 |
|-----------|-----------|------|
| Chart.js | CDN最新 | タスク完了率推移の折れ線グラフ |
| jQuery | 3.6.0（既存） | AJAX通信 |
| Font Awesome | 6.4.0（既存） | アイコン |
