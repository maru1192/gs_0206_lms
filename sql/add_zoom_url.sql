-- mentoring_sessionsテーブルにzoom_urlカラムを追加
ALTER TABLE mentoring_sessions
ADD COLUMN zoom_url VARCHAR(500) NULL AFTER video_url;

-- 既存データに仮のZOOM URLを設定（テスト用）
-- UPDATE mentoring_sessions SET zoom_url = 'https://zoom.us/j/1234567890' WHERE status = 'scheduled';
