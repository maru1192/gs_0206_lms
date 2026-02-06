<?php
// 課題提出API
require_once __DIR__ . '/../../funcs.php';

session_start();
sschk();

header('Content-Type: application/json; charset=utf-8');

$pdo = db_conn();
$userId = (int)($_SESSION['user_id'] ?? 0);

if (!$userId) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'ログインが必要です']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// POSTデータを取得
$assignmentId = (int)($_POST['assignment_id'] ?? 0);
$submissionTitle = $_POST['submission_title'] ?? '';
$textBody = $_POST['text_body'] ?? '';
$comment = $_POST['comment'] ?? '';
$links = isset($_POST['links']) ? json_decode($_POST['links'], true) : [];

if ($assignmentId <= 0) {
    echo json_encode(['success' => false, 'message' => '課題IDが不正です']);
    exit;
}

try {
    // 1. 課題情報とユーザーの期限を取得
    $stmt = $pdo->prepare("
        SELECT
            a.*,
            aud.due_at
        FROM assignments a
        LEFT JOIN assignment_user_deadlines aud ON aud.assignment_id = a.id AND aud.user_id = :user_id
        WHERE a.id = :assignment_id AND a.is_published = 1
    ");
    $stmt->execute([
        ':assignment_id' => $assignmentId,
        ':user_id' => $userId
    ]);
    $assignment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$assignment) {
        echo json_encode(['success' => false, 'message' => '課題が見つかりません']);
        exit;
    }

    // 2. 期限チェック
    $now = new DateTime();
    $dueAt = $assignment['due_at'] ? new DateTime($assignment['due_at']) : null;
    $isLate = false;

    if ($dueAt && $now > $dueAt) {
        $isLate = true;
        if (!$assignment['allow_late_submission']) {
            echo json_encode(['success' => false, 'message' => '提出期限を過ぎています']);
            exit;
        }
    }

    // 3. バリデーション
    // タイトルチェック
    if ($assignment['title_enabled'] && $assignment['title_required'] && empty(trim($submissionTitle))) {
        echo json_encode(['success' => false, 'message' => 'タイトルは必須です']);
        exit;
    }

    // テキストの文字数チェック
    if ($assignment['allow_text_submission'] && $assignment['min_text_length']) {
        $textLength = mb_strlen($textBody);
        if ($textLength < $assignment['min_text_length']) {
            echo json_encode(['success' => false, 'message' => "テキストは最低{$assignment['min_text_length']}文字必要です（現在{$textLength}文字）"]);
            exit;
        }
    }

    // リンク数チェック
    if ($assignment['allow_link_submission'] && count($links) > $assignment['max_link_count']) {
        echo json_encode(['success' => false, 'message' => "リンクは最大{$assignment['max_link_count']}件までです"]);
        exit;
    }

    // 少なくとも1つの提出物が必要
    $hasContent = !empty(trim($textBody)) || !empty($links) || !empty($_FILES['files']['name'][0]);
    if (!$hasContent) {
        echo json_encode(['success' => false, 'message' => '提出内容を入力してください']);
        exit;
    }

    // 4. 既存の提出をチェック（再提出の場合）
    $stmt = $pdo->prepare("
        SELECT id, status FROM assignment_submissions
        WHERE assignment_id = :assignment_id AND user_id = :user_id
        ORDER BY submitted_at DESC
        LIMIT 1
    ");
    $stmt->execute([
        ':assignment_id' => $assignmentId,
        ':user_id' => $userId
    ]);
    $existingSubmission = $stmt->fetch(PDO::FETCH_ASSOC);

    // 再提出可否の判定：
    // - allow_resubmissionがtrueなら常に再提出可能
    // - ステータスがrework（差し戻し）なら再提出可能
    if ($existingSubmission) {
        $canResubmit = $assignment['allow_resubmission'] || $existingSubmission['status'] === 'rework';
        if (!$canResubmit) {
            echo json_encode(['success' => false, 'message' => 'この課題は再提出できません']);
            exit;
        }
    }

    // 5. トランザクション開始
    $pdo->beginTransaction();

    // 6. 提出データを保存
    $stmt = $pdo->prepare("
        INSERT INTO assignment_submissions (
            assignment_id,
            user_id,
            submission_title,
            text_body,
            comment,
            status,
            is_late,
            submitted_at
        ) VALUES (
            :assignment_id,
            :user_id,
            :submission_title,
            :text_body,
            :comment,
            'submitted',
            :is_late,
            NOW()
        )
    ");

    $stmt->execute([
        ':assignment_id' => $assignmentId,
        ':user_id' => $userId,
        ':submission_title' => $submissionTitle,
        ':text_body' => $textBody,
        ':comment' => $comment,
        ':is_late' => $isLate ? 1 : 0
    ]);

    $submissionId = $pdo->lastInsertId();

    // 7. リンクを保存
    if (!empty($links) && $assignment['allow_link_submission']) {
        $stmt = $pdo->prepare("
            INSERT INTO assignment_submission_links (submission_id, url, display_order)
            VALUES (:submission_id, :url, :display_order)
        ");

        foreach ($links as $index => $url) {
            if (!empty(trim($url))) {
                $stmt->execute([
                    ':submission_id' => $submissionId,
                    ':url' => trim($url),
                    ':display_order' => $index
                ]);
            }
        }
    }

    // 8. ファイルをアップロード
    if (!empty($_FILES['files']['name'][0]) && $assignment['allow_file_submission']) {
        $uploadDir = __DIR__ . '/../../uploads/assignments/' . $assignmentId . '/';

        // ディレクトリが存在しない場合は作成
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileCount = count($_FILES['files']['name']);
        if ($fileCount > $assignment['max_file_count']) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => "ファイルは最大{$assignment['max_file_count']}件までです"]);
            exit;
        }

        $allowedExtensions = explode(',', $assignment['allowed_extensions']);
        $stmt = $pdo->prepare("
            INSERT INTO assignment_submission_files (
                submission_id,
                original_filename,
                stored_filename,
                file_path,
                file_size,
                mime_type,
                display_order
            ) VALUES (
                :submission_id,
                :original_filename,
                :stored_filename,
                :file_path,
                :file_size,
                :mime_type,
                :display_order
            )
        ");

        for ($i = 0; $i < $fileCount; $i++) {
            if ($_FILES['files']['error'][$i] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['files']['tmp_name'][$i];
                $originalFilename = $_FILES['files']['name'][$i];
                $fileSize = $_FILES['files']['size'][$i];
                $mimeType = $_FILES['files']['type'][$i];

                // ファイルサイズチェック
                if ($fileSize > $assignment['max_file_size']) {
                    $pdo->rollBack();
                    $maxSizeMB = round($assignment['max_file_size'] / 1048576, 2);
                    echo json_encode(['success' => false, 'message' => "ファイルサイズは最大{$maxSizeMB}MBまでです"]);
                    exit;
                }

                // 拡張子チェック
                $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
                if (!in_array($extension, $allowedExtensions)) {
                    $pdo->rollBack();
                    echo json_encode(['success' => false, 'message' => "拡張子 .{$extension} は許可されていません"]);
                    exit;
                }

                // ユニークなファイル名を生成
                $storedFilename = uniqid() . '_' . time() . '.' . $extension;
                $filePath = $uploadDir . $storedFilename;

                // ファイルを移動
                if (move_uploaded_file($tmpName, $filePath)) {
                    $stmt->execute([
                        ':submission_id' => $submissionId,
                        ':original_filename' => $originalFilename,
                        ':stored_filename' => $storedFilename,
                        ':file_path' => $filePath,
                        ':file_size' => $fileSize,
                        ':mime_type' => $mimeType,
                        ':display_order' => $i
                    ]);
                } else {
                    $pdo->rollBack();
                    echo json_encode(['success' => false, 'message' => 'ファイルのアップロードに失敗しました']);
                    exit;
                }
            }
        }
    }

    // 9. コミット
    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => '課題を提出しました',
        'submission_id' => $submissionId
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました: ' . $e->getMessage()]);
}
