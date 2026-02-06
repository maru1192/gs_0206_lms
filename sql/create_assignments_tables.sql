-- ============================================
-- 課題提出機能のテーブル定義
-- ============================================

-- 1. 課題マスタテーブル
CREATE TABLE IF NOT EXISTS assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(500) NOT NULL COMMENT '課題タイトル',
    description TEXT NOT NULL COMMENT '課題説明（本文）',
    requirements TEXT COMMENT '提出物の要件（箇条書き）',

    -- 解説コンテンツ
    explanation_type ENUM('video', 'pptx', 'none') DEFAULT 'none' COMMENT '解説タイプ',
    explanation_resource VARCHAR(1000) COMMENT '解説リソース（URL or ファイルパス）',

    -- 提出方法の許可設定
    allow_text_submission BOOLEAN DEFAULT TRUE COMMENT 'テキスト提出を許可',
    allow_link_submission BOOLEAN DEFAULT FALSE COMMENT 'リンク提出を許可',
    allow_file_submission BOOLEAN DEFAULT FALSE COMMENT 'ファイル提出を許可',

    -- タイトル欄の設定
    title_enabled BOOLEAN DEFAULT TRUE COMMENT '提出物タイトル欄を表示',
    title_required BOOLEAN DEFAULT FALSE COMMENT '提出物タイトルを必須にする',

    -- 期限設定
    allow_late_submission BOOLEAN DEFAULT FALSE COMMENT '期限超過後の提出を許可',

    -- バリデーション設定（任意）
    min_text_length INT DEFAULT NULL COMMENT 'テキストの最小文字数',
    max_link_count INT DEFAULT 5 COMMENT 'リンクの最大件数',
    max_file_count INT DEFAULT 5 COMMENT 'ファイルの最大件数',
    max_file_size INT DEFAULT 10485760 COMMENT 'ファイルの最大サイズ（バイト）デフォルト10MB',
    allowed_extensions VARCHAR(500) DEFAULT 'pdf,doc,docx,ppt,pptx,jpg,jpeg,png,zip' COMMENT '許可する拡張子',

    -- 再提出設定
    allow_resubmission BOOLEAN DEFAULT FALSE COMMENT '提出後の再提出を許可',

    -- 公開設定
    is_published BOOLEAN DEFAULT TRUE COMMENT '公開状態',
    available_from DATETIME DEFAULT NULL COMMENT '公開開始日時',

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_published (is_published),
    INDEX idx_available (available_from)
) COMMENT='課題マスタ';

-- 2. ユーザーごとの個別期限テーブル
CREATE TABLE IF NOT EXISTS assignment_user_deadlines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL COMMENT '課題ID',
    user_id INT NOT NULL COMMENT 'ユーザーID',
    due_at DATETIME NOT NULL COMMENT '提出期限',
    available_from DATETIME DEFAULT NULL COMMENT '個別の公開開始日時',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_assignment_user (assignment_id, user_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user_table(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_due_at (due_at)
) COMMENT='ユーザーごとの課題期限';

-- 3. 補足資料テーブル
CREATE TABLE IF NOT EXISTS assignment_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL COMMENT '課題ID',
    label VARCHAR(255) NOT NULL COMMENT '資料名',
    resource_type ENUM('url', 'file') NOT NULL COMMENT 'リソースタイプ',
    resource_path VARCHAR(1000) NOT NULL COMMENT 'URL or ファイルパス',
    display_order INT DEFAULT 0 COMMENT '表示順',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    INDEX idx_assignment (assignment_id),
    INDEX idx_order (assignment_id, display_order)
) COMMENT='課題の補足資料';

-- 4. 提出前チェックリストテーブル
CREATE TABLE IF NOT EXISTS assignment_checklists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL COMMENT '課題ID',
    item_text TEXT NOT NULL COMMENT 'チェック項目の文言',
    display_order INT DEFAULT 0 COMMENT '表示順',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    INDEX idx_assignment (assignment_id),
    INDEX idx_order (assignment_id, display_order)
) COMMENT='提出前チェックリスト';

-- 5. 提出データテーブル
CREATE TABLE IF NOT EXISTS assignment_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL COMMENT '課題ID',
    user_id INT NOT NULL COMMENT '提出者ID',

    -- 提出内容
    submission_title VARCHAR(500) DEFAULT NULL COMMENT '提出物タイトル',
    text_body TEXT COMMENT 'テキスト本文',
    comment TEXT COMMENT 'コメント・相談内容',

    -- 提出状態
    status ENUM('draft', 'submitted', 'reviewing', 'passed', 'rework', 'rejected') DEFAULT 'submitted' COMMENT '提出状態',
    is_late BOOLEAN DEFAULT FALSE COMMENT '遅延提出フラグ',

    -- 提出日時
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '提出日時',
    reviewed_at DATETIME DEFAULT NULL COMMENT 'レビュー日時',

    -- レビュー情報（管理側で使用）
    reviewer_id INT DEFAULT NULL COMMENT 'レビュアーID',
    review_comment TEXT COMMENT 'レビューコメント',
    score INT DEFAULT NULL COMMENT '評価スコア',

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user_table(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_assignment (assignment_id),
    INDEX idx_status (status),
    INDEX idx_submitted (submitted_at)
) COMMENT='課題提出データ';

-- 6. 提出リンクテーブル
CREATE TABLE IF NOT EXISTS assignment_submission_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT NOT NULL COMMENT '提出ID',
    url VARCHAR(1000) NOT NULL COMMENT 'URL',
    display_order INT DEFAULT 0 COMMENT '表示順',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (submission_id) REFERENCES assignment_submissions(id) ON DELETE CASCADE,
    INDEX idx_submission (submission_id)
) COMMENT='提出されたリンク';

-- 7. 提出ファイルテーブル
CREATE TABLE IF NOT EXISTS assignment_submission_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT NOT NULL COMMENT '提出ID',
    original_filename VARCHAR(500) NOT NULL COMMENT '元のファイル名',
    stored_filename VARCHAR(500) NOT NULL COMMENT '保存ファイル名',
    file_path VARCHAR(1000) NOT NULL COMMENT 'ファイルパス',
    file_size INT NOT NULL COMMENT 'ファイルサイズ（バイト）',
    mime_type VARCHAR(255) COMMENT 'MIMEタイプ',
    display_order INT DEFAULT 0 COMMENT '表示順',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (submission_id) REFERENCES assignment_submissions(id) ON DELETE CASCADE,
    INDEX idx_submission (submission_id)
) COMMENT='提出されたファイル';
