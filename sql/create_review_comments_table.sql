-- ============================================
-- 講師コメント履歴テーブル
-- ============================================

CREATE TABLE IF NOT EXISTS assignment_review_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submission_id INT NOT NULL COMMENT '提出ID',
    reviewer_id INT NOT NULL COMMENT 'レビュアー（講師）ID',
    comment_type ENUM('review', 'rework', 'passed', 'rejected') NOT NULL COMMENT 'コメントタイプ',
    comment_text TEXT NOT NULL COMMENT 'コメント内容',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (submission_id) REFERENCES assignment_submissions(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES user_table(id) ON DELETE CASCADE,
    INDEX idx_submission (submission_id),
    INDEX idx_created (created_at)
) COMMENT='講師からのコメント履歴';
