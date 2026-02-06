-- ============================================
-- アクションタスク関連 新規テーブル
-- ============================================

-- 1. ユーザー目標管理テーブル
CREATE TABLE IF NOT EXISTS lms_user_goals (
    id INT(12) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(12) NOT NULL COMMENT 'ユーザーID',
    goal_type ENUM('yearly','half_year','monthly') NOT NULL COMMENT '目標種別',
    title VARCHAR(255) NOT NULL COMMENT '目標タイトル',
    description TEXT DEFAULT NULL COMMENT '詳細説明',
    target_year INT(4) NOT NULL COMMENT '対象年',
    target_month INT(2) DEFAULT NULL COMMENT '対象月（monthly時のみ）',
    is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT '有効フラグ',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_user_goals_user (user_id),
    INDEX idx_user_goals_type (user_id, goal_type, is_active),
    FOREIGN KEY (user_id) REFERENCES user_table(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ユーザー目標管理';

-- 2. ロードマップステップテーブル
CREATE TABLE IF NOT EXISTS lms_user_roadmap_steps (
    id INT(12) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(12) NOT NULL COMMENT 'ユーザーID',
    goal_id INT(12) DEFAULT NULL COMMENT '紐づく目標ID',
    step_number INT(11) NOT NULL COMMENT 'ステップ番号',
    title VARCHAR(255) NOT NULL COMMENT 'ステップタイトル',
    description TEXT DEFAULT NULL COMMENT '詳細',
    target_date DATE DEFAULT NULL COMMENT '目標日',
    is_completed TINYINT(1) NOT NULL DEFAULT 0 COMMENT '完了フラグ',
    sort_order INT(11) NOT NULL DEFAULT 0 COMMENT '表示順',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_roadmap_user (user_id),
    INDEX idx_roadmap_goal (goal_id),
    FOREIGN KEY (user_id) REFERENCES user_table(id) ON DELETE CASCADE,
    FOREIGN KEY (goal_id) REFERENCES lms_user_goals(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ロードマップステップ';

-- 3. サンプルデータ（user_idは環境に合わせて変更してください）
INSERT INTO lms_user_goals (user_id, goal_type, title, description, target_year, target_month, is_active) VALUES
(39, 'yearly', '年間売上目標1000万円達成', '営業スキルを向上させ、年間売上1000万円を達成する', 2026, NULL, 1),
(39, 'half_year', '新規顧客50社獲得', '上半期で新規顧客を50社獲得する', 2026, NULL, 1),
(39, 'monthly', '提案書10件作成', '今月中に質の高い提案書を10件作成する', 2026, 2, 1);

INSERT INTO lms_user_roadmap_steps (user_id, goal_id, step_number, title, description, target_date, is_completed, sort_order) VALUES
(39, 1, 1, '営業基礎の習得', '営業トークスクリプトの作成と練習', '2026-03-31', 1, 1),
(39, 1, 2, '3ヶ月デザイン集中月間', 'デザイン思考を使った提案書作成', '2026-06-30', 0, 2),
(39, 1, 3, '実践フェーズ', '学んだスキルを実案件で活用', '2026-09-30', 0, 3),
(39, 1, 4, '目標達成・振り返り', '年間目標の達成確認と振り返り', '2026-12-31', 0, 4);
