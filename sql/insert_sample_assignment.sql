-- ============================================
-- 課題提出機能のサンプルデータ
-- ============================================

-- 1. サンプル課題を追加
INSERT INTO assignments (
    title,
    description,
    requirements,
    explanation_type,
    explanation_resource,
    allow_text_submission,
    allow_link_submission,
    allow_file_submission,
    title_enabled,
    title_required,
    allow_late_submission,
    min_text_length,
    is_published
) VALUES (
    'UI/UXデザインの基本原則（課題タイトル仮）',
    'ユーザーインターフェースデザインの基本原則について、実際のWebサイトやアプリを例に挙げて分析してください。',
    '- 最低1000文字以上で記述すること
- 具体的な事例を3つ以上含めること
- 参考文献を明記すること',
    'video',
    'https://www.youtube.com/embed/dQw4w9WgXcQ',
    TRUE,
    TRUE,
    TRUE,
    TRUE,
    FALSE,
    FALSE,
    1000,
    TRUE
);

SET @assignment_id = LAST_INSERT_ID();

-- 2. 補足資料を追加
INSERT INTO assignment_materials (assignment_id, label, resource_type, resource_path, display_order) VALUES
(@assignment_id, 'XXX-資料1.pdf', 'url', 'https://example.com/materials/xxx-1.pdf', 1),
(@assignment_id, 'XXX-資料2.zip', 'url', 'https://example.com/materials/xxx-2.zip', 2);

-- 3. 提出前チェックリストを追加
INSERT INTO assignment_checklists (assignment_id, item_text, display_order) VALUES
(@assignment_id, 'すべての提出物が適切な形式であることを確認しました', 1),
(@assignment_id, '要件に記載されている内容をすべて満たしていることを確認しました', 2),
(@assignment_id, '誤字脱字がないか、最終確認を行いました', 3),
(@assignment_id, '参考資料・引用元を適切に明記しています', 4);

-- 4. ユーザーごとの期限を設定（例: user_id = 39 のユーザーに対して）
-- ※実際のuser_idは環境に合わせて調整してください
INSERT INTO assignment_user_deadlines (assignment_id, user_id, due_at, available_from) VALUES
(@assignment_id, 39, DATE_ADD(NOW(), INTERVAL 7 DAY), NOW()),
(@assignment_id, 43, DATE_ADD(NOW(), INTERVAL 14 DAY), NOW());
