-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- ホスト: localhost
-- 生成日時: 2026 年 2 月 02 日 07:19
-- サーバのバージョン： 10.4.28-MariaDB
-- PHP のバージョン: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `lms_db`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `career_answers`
--

CREATE TABLE `career_answers` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `employment_status` varchar(20) NOT NULL,
  `work_start_time` time DEFAULT NULL,
  `work_end_time` time DEFAULT NULL,
  `work_days` varchar(50) DEFAULT NULL,
  `overtime_hours_month` decimal(5,1) DEFAULT NULL,
  `weekend_work_count` tinyint(4) DEFAULT NULL,
  `current_job_role` varchar(255) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `study_time_slots` text DEFAULT NULL,
  `job_history` text DEFAULT NULL,
  `proud_achievement` text DEFAULT NULL,
  `strengths` text DEFAULT NULL,
  `values_important` text DEFAULT NULL,
  `core_values` text DEFAULT NULL,
  `core_values_note` text DEFAULT NULL,
  `values_not_want` text DEFAULT NULL,
  `job_stress_note` text DEFAULT NULL,
  `future_vision` text DEFAULT NULL,
  `half_year_goals` text DEFAULT NULL,
  `obstacles` text DEFAULT NULL,
  `failure_patterns` text DEFAULT NULL,
  `failure_patterns_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- テーブルのデータのダンプ `career_answers`
--

INSERT INTO `career_answers` (`id`, `session_id`, `user_id`, `employment_status`, `work_start_time`, `work_end_time`, `work_days`, `overtime_hours_month`, `weekend_work_count`, `current_job_role`, `industry`, `study_time_slots`, `job_history`, `proud_achievement`, `strengths`, `values_important`, `core_values`, `core_values_note`, `values_not_want`, `job_stress_note`, `future_vision`, `half_year_goals`, `obstacles`, `failure_patterns`, `failure_patterns_note`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 'employee', '18:50:00', '21:50:00', 'tue,wed,thu,fri,sat', 10.0, 2, 'テスト', 'テスト', '土日午前', 'これまでのキャリアの全体像', '「頑張ったこと」「工夫したこと', 'これまでのキャリアの全体像', '仕事の裁量権がある, 希望する部署で働ける, 休日がしっかり取れる, 効率的な業務', '成長（上達）,挑戦（未知へ）,創造（つくる）,自律（自分で決める）', '「大事にしたい価値観」自由記述', '成果が正当に評価されない,業務が単調,成長実感が持てない,感謝や称賛がない,チームワークを感じない', 'しんどいもやもや', '{\"3y\":{\"work\":\"3年後の理想の姿（仕事）\",\"money\":\"3年後の理想の姿（お金）\",\"life\":\"3年後の理想の姿（生活・環境）\",\"relationship\":\"3年後の理想の姿（人間関係）\",\"health\":\"3年後の理想の姿（健康・メンタル）\"},\"1y\":{\"work\":\"1年後の理想の姿（仕事）\",\"money\":\"1年後の理想の姿（お金）\",\"life\":\"1年後の理想の姿（生活・環境）\",\"relationship\":\"1年後の理想の姿（人間関係）\",\"health\":\"1年後の理想の姿（健康・メンタル）\"}}', '{\"income\":\"? 収入\",\"achievement\":\"? 実績\",\"skill\":\"? スキル\",\"habit\":\"⏰ 習慣（週○時間）\"}', '仕事が忙しすぎる（残業・突発）,家庭の事情（育児・介護など）,予定が不規則で学習時間が固定できない,睡眠不足で夜に勉強できない', '曖昧な目標で迷う（ゴールが見えず不安になる）,計画倒れで挫折（スケジュールが現実的じゃない）', 'モチベーションが下がる状況は？', '2026-01-04 08:43:56', '2026-01-06 11:59:51'),
(2, 16, 25, 'employee', '18:26:00', '18:27:00', 'sun', 1.0, 1, NULL, NULL, '平日夜', 'aaa', 'a', 'a', '仕事の裁量権がある', '成果（結果）', '', '成長実感が持てない', '', '{\"3y\":{\"work\":\"a\",\"money\":\"a\",\"life\":\"a\",\"relationship\":\"a\",\"health\":\"a\"},\"1y\":{\"work\":\"a\",\"money\":\"a\",\"life\":\"a\",\"relationship\":\"a\",\"health\":\"a\"}}', '{\"income\":\"a\",\"achievement\":\"a\",\"skill\":\"a\",\"habit\":\"a\"}', '仕事が忙しすぎる（残業・突発）', '曖昧な目標で迷う（ゴールが見えず不安になる）', '', '2026-01-14 07:23:45', '2026-01-14 07:40:13');

-- --------------------------------------------------------

--
-- テーブルの構造 `career_sessions`
--

CREATE TABLE `career_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `current_step` int(11) NOT NULL DEFAULT 1,
  `status` enum('in_progress','completed') NOT NULL DEFAULT 'in_progress',
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- テーブルの構造 `event_list`
--

CREATE TABLE `event_list` (
  `id` int(12) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `event_name` varchar(50) NOT NULL,
  `title` varchar(100) NOT NULL,
  `subtitle` varchar(100) NOT NULL,
  `header_image` varchar(255) DEFAULT NULL,
  `event_at` datetime NOT NULL,
  `location` varchar(100) NOT NULL,
  `detail` text NOT NULL,
  `fee` int(9) DEFAULT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `event_list`
--

INSERT INTO `event_list` (`id`, `created_at`, `event_name`, `title`, `subtitle`, `header_image`, `event_at`, `location`, `detail`, `fee`, `end_date`) VALUES
(7, '2025-12-31 17:16:19', '新年会', '2026年新年会', '〜サブタイトル〜', 'uploads/headers/header_69112f213c1acfab.png', '2025-12-31 18:00:00', '東京', '※イベント詳細\r\n※イベント詳細', 2000, '0000-00-00'),
(8, '2026-01-01 10:50:02', '1/31〇〇イベント', 'テクネ考 技術開発にアートとデザインは何をもたらすのか', '- 事業に非連続な進化を生む“創造の思考” -', 'uploads/headers/header_4df96fa4be95dc24.jpg', '2026-01-31 10:00:00', '千葉', '「テクネ（Techne）」とは、古代ギリシャ語で“技術”と“芸術”の両方を意味する言葉。\r\n本番組『テクネ考』は、技術とアート/デザインが交わる場から、企業の研究開発活動における新時代のイノベーションの在り方を探求するビジネス情報番組です。\r\n　\r\n第2回のテーマは、「技術開発に非連続な進化をもたらす創造の思考」です。\r\n　\r\n昨今、技術の高度化・汎用化が進む一方で、顧客の価値観や社会課題は複雑さを増し、従来の延長線上では事業の非連続な進化が生まれにくくなっています。\r\n今、求められているのは機能や性能を磨くだけでなく、“何をつくるべきか”という根源的な問いを立てる力。\r\nその発想の源泉として、アートやデザインの思考が改めて注目されています。\r\n　\r\n違和感を起点に「問い」を生み出す力。\r\nその問いを、ユーザー体験・構造・プロトタイプへと翻訳・実装する力。\r\nそれらが技術開発と交わることで、どのように新たな顧客価値や事業の可能性を拓いていけるのか。\r\n本回では、「技術開発」と「アート/デザイン」の領域を横断する実践者を迎え、“創造の思考”が経営や研究開発にいかに作用するかを議論します。\r\n　\r\n本回では、ＤＩＣ株式会社にて技術者として企画・開発・量産化に携わられた後、新事業企画としてCVCの設立やスタートアップとの連携・投資を推進し、2020年に改めて研究開発の責任者にご就任された常務執行役員 有賀 利郎 氏と、ヤマハ発動機株式会社にてモーターサイクル事業本部にてさまざまな役職を歴任された後、2022年にクリエイティブ本部長に就任し、製品・イノベーションに関わるデザインおよび企業ブランディングを統括する執行役員 木下 拓也 氏をゲストにお迎えし、「技術開発にアート/デザインは何をもたらすのか。非連続な進化を生む“創造の思考”」を議論します。\r\n　\r\nなぜ今、技術開発にアートとデザインを取り入れるのか。\r\nそして、非連続な進化を生む組織に必要な条件とは何か。\r\n創造の原点を見つめ、次なる技術開発の形を思索します。\r\n\r\n　　　\r\n＝こんな方におすすめ＝\r\n\r\n技術系部門の組織変革をミッションとする役員・本部長\r\n技術企画・研究開発・知財・事業開発系部門の責任者・担当者\r\n技術起点の新規事業開発に課題を感じる技術企画・研究開発部門の責任者', 1000, '2026-01-20'),
(9, '2026-01-01 21:14:17', '忘年会', '決済テスト', 'サブタイトル', 'uploads/headers/header_5709fd3617e22550.jpg', '2026-01-08 03:13:00', '開催場所', '開催場所', 0, '2026-01-05');

-- --------------------------------------------------------

--
-- テーブルの構造 `event_payments`
--

CREATE TABLE `event_payments` (
  `id` int(12) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `stripe_session_id` varchar(255) NOT NULL,
  `payment_intent_id` varchar(255) DEFAULT NULL,
  `amount` int(11) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'jpy',
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `customer_email` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `paid_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `event_payments`
--

INSERT INTO `event_payments` (`id`, `event_id`, `user_id`, `stripe_session_id`, `payment_intent_id`, `amount`, `currency`, `status`, `customer_email`, `created_at`, `paid_at`) VALUES
(8, 8, 4, 'cs_test_a1MrNC5vpdcNOdKSikhx1XvyGpOpZMLieCBUeoEFTBeZ3UBHHalg44iqLJ', 'pi_3SklTACFnmFv09Yt1KQTViRh', 1000, 'jpy', 'paid', 'mixedhoneymilk@gmail.com', '2026-01-01 21:59:01', '2026-01-01 21:59:13'),
(9, 7, 4, 'cs_test_a1sNSS8FKg9RkPXWVHM34vSjjqfRnHXb42vD7VzRu8kX4kCPuBtE68OMge', 'pi_3SklU6CFnmFv09Yt0IJm6CpE', 2000, 'jpy', 'paid', 'maruyama.916t@gmail.com', '2026-01-01 22:00:00', '2026-01-01 22:00:12'),
(10, 8, 4, 'cs_test_a1NhS0rV1emYZuBCtlt69UHwcvlguByNRKna3jNzB30dyHXZUfGCbfTlEH', 'pi_3SkwHKCFnmFv09Yt1s3mFJMe', 1000, 'jpy', 'paid', 'mixedhoneymilk@gmail.com', '2026-01-02 09:31:21', '2026-01-02 09:31:43'),
(11, 9, 4, 'cs_test_a1x6UNu2KR8pn6v6uMiwT3iF0IlEpzl2yaqCDiafRQlvX2GIHspTmkuG2U', NULL, 0, 'jpy', 'pending', NULL, '2026-01-02 09:56:19', NULL),
(12, 9, 4, 'cs_test_a11ECteXXsd01ZvVDRi66EUZ4eTgvJqYtphTL1sLVNL5CvM0sWf14s23rX', NULL, 0, 'jpy', 'pending', NULL, '2026-01-02 14:27:23', NULL),
(13, 7, 4, 'cs_test_a1zof6gWOfMjsaFkckLv4FxmdCFJGhjkxp7EFKNlLejCm1hrvpM9GiWvcG', NULL, 2000, 'jpy', 'pending', NULL, '2026-01-02 14:27:36', NULL),
(14, 7, 4, 'cs_test_a1ByAAyHHYWTmD7L7767Kpo2gEu9LDwWiQYFCw15faaUzsrdY6IaWiFUYq', NULL, 2000, 'jpy', 'pending', NULL, '2026-01-02 14:36:40', NULL),
(15, 7, 4, 'cs_test_a1sP4xDPrWyZKxn8h9JMClUkjUi9FW5378918kiFDjuWkoLqtN0zWyyw8P', 'pi_3Sl1adCFnmFv09Yt1bqAKclP', 2000, 'jpy', 'paid', 'mixedhoneymilk@gmail.com', '2026-01-02 15:11:51', '2026-01-02 15:12:01'),
(17, 7, 4, 'cs_test_a1DtoE7iwG8lqBXh5AdpaFj83TNlSSwO89jAEvHBh2XWUFZAxnfpwSoMPs', NULL, 2000, 'jpy', 'pending', NULL, '2026-01-04 21:21:56', NULL),
(18, 8, 4, 'cs_test_a1XkSuWgoq76bfcK3hS85mKPRQAQsvE5bDQ3RaE1Qxre0Mf7R7waottohN', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-05 10:27:38', NULL),
(19, 9, 4, 'cs_test_a16m7W6v9EXZJi3r7c3hpWz7SOSpx89UwVFV8qch2BmKnb2SlBppEDa2qk', NULL, 0, 'jpy', 'pending', NULL, '2026-01-05 11:41:41', NULL),
(20, 8, 4, 'cs_test_a1klOOdNjRUSy0X9gn7hJdXQNf2pg7oo9IycASptVovMfgLyiWrKKooOKJ', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-06 20:38:58', NULL),
(21, 9, 4, 'cs_test_a1QhiXkpgJFRqLabGEXNGsdO58EH5jT39IXvQ2ZL2R8qEUscs0dlDxAACL', NULL, 0, 'jpy', 'pending', NULL, '2026-01-06 20:39:24', NULL),
(22, 8, 4, 'cs_test_a1JRpl16kTHH57xfEbPRAN3T41peY9RepqArBjoL5geZiFW0wWptymivv9', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-06 20:39:30', NULL),
(23, 8, 4, 'cs_test_a1wcahEmlnHpuukgqGzngeh1dhulLptrzfUab6sExd4Dv3jfWINi1uCSHz', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-06 20:41:00', NULL),
(24, 8, 4, 'cs_test_a1lAcdjrOLeFzvZpUP4butJ9WSXSJoE3cveX2bkujYUbQrDG1wfe7IhxzO', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-06 20:41:42', NULL),
(25, 8, 4, 'cs_test_a1FaJwSB1aHVSqs2Hx7fCnOd1PnBtaEEg491F7HSt2ZEodAcNg4kWe9HSS', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-06 20:58:19', NULL),
(26, 8, 4, 'cs_test_a1o7i8LwUVRBTWIav9U5bGwAv15dnaRt47yrceRiesLoet2VaYlrH7OAFf', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-16 20:16:01', NULL),
(27, 8, 4, 'cs_test_a10z5zTWzMlKRcj7QbU5GDA5l5kO8XGr6XWVklWywYbqsfEVS8TkmW3gT4', NULL, 1000, 'jpy', 'pending', NULL, '2026-01-16 20:16:56', NULL);

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_action_tasks`
--

CREATE TABLE `lms_action_tasks` (
  `id` int(12) NOT NULL,
  `mentoring_session_id` int(12) NOT NULL COMMENT 'セッションID',
  `user_id` int(12) NOT NULL COMMENT '受講生ID',
  `task_type` enum('routine','one_time') NOT NULL DEFAULT 'one_time' COMMENT 'タスク種類',
  `title` varchar(255) NOT NULL COMMENT 'タスクタイトル',
  `description` text DEFAULT NULL COMMENT '補足・目的',
  `estimated_minutes` int(11) DEFAULT NULL COMMENT '所要時間（分）',
  `priority` enum('high','medium','low') NOT NULL DEFAULT 'medium' COMMENT '優先度',
  `status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending' COMMENT 'ステータス',
  `detail_page_path` varchar(512) DEFAULT NULL COMMENT '詳細ページURL',
  `sort_order` int(11) NOT NULL DEFAULT 0 COMMENT '並び順',
  `routine_start_date` date DEFAULT NULL COMMENT 'ルーティン開始日',
  `routine_end_date` date DEFAULT NULL COMMENT 'ルーティン終了日',
  `routine_frequency` enum('daily','weekly','monthly') DEFAULT NULL COMMENT '繰り返し頻度',
  `due_date` datetime DEFAULT NULL COMMENT '期限',
  `target_count` int(11) DEFAULT NULL COMMENT '目標数',
  `completed_count` int(11) NOT NULL DEFAULT 0 COMMENT '完了数',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT '追加日',
  `completed_at` datetime DEFAULT NULL COMMENT '完了日時',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='アクションタスク';

--
-- テーブルのデータのダンプ `lms_action_tasks`
--

INSERT INTO `lms_action_tasks` (`id`, `mentoring_session_id`, `user_id`, `task_type`, `title`, `description`, `estimated_minutes`, `priority`, `status`, `detail_page_path`, `sort_order`, `routine_start_date`, `routine_end_date`, `routine_frequency`, `due_date`, `target_count`, `completed_count`, `created_at`, `completed_at`, `updated_at`) VALUES
(1, 1, 1, 'one_time', '提案書5件作成', '営業力向上のため、質の高い提案書を作成する', 120, 'high', 'in_progress', NULL, 1, NULL, NULL, NULL, '2025-05-10 23:59:59', 5, 0, '2026-02-02 11:32:29', NULL, '2026-02-02 11:32:29'),
(2, 1, 1, 'one_time', '見込み客リストアップ', 'ターゲット顧客を明確化', 60, 'high', 'completed', NULL, 2, NULL, NULL, NULL, '2025-05-05 23:59:59', 10, 0, '2026-02-02 11:32:29', NULL, '2026-02-02 11:32:29'),
(3, 1, 1, 'routine', '毎日の学習記録', '継続的な学習習慣の定着', 30, 'medium', 'pending', NULL, 3, '2025-05-01', '2025-05-31', 'daily', NULL, NULL, 0, '2026-02-02 11:32:29', NULL, '2026-02-02 11:32:29');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_action_task_logs`
--

CREATE TABLE `lms_action_task_logs` (
  `id` int(12) NOT NULL,
  `task_id` int(12) NOT NULL,
  `user_id` int(12) NOT NULL,
  `action` enum('create','update','progress','complete','reopen','delete') NOT NULL,
  `delta_count` int(11) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_assignments`
--

CREATE TABLE `lms_assignments` (
  `id` int(12) NOT NULL,
  `course_id` int(12) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` mediumtext NOT NULL,
  `submission_hint` mediumtext DEFAULT NULL,
  `page_path` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_assignments`
--

INSERT INTO `lms_assignments` (`id`, `course_id`, `title`, `description`, `submission_hint`, `page_path`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, '【課題】デザイン基礎：良いデザインの3原則（整列・反復・近接）', '【目的】3原則（整列・反復・近接）を「実際の画面」に落とし込めるようにする。\n\n【やること】\n1) 手元にある「情報がごちゃついたバナー/告知画像」を1つ選ぶ（自作でもOK）\n2) 3原則の観点で問題点を3つ書く\n3) 改善版を1案作る（余白/整列/繰り返し要素を入れる）\n\n【提出物】改善前→改善後の画像＋改善ポイント3つ', '画像URLまたはFigmaリンク／改善ポイント3つ（箇条書き）', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(2, 1, '【課題】配色入門：失敗しない色の選び方（トーン＆アクセント）', '【目的】「トーンを揃える」「アクセントを1色に絞る」を体で覚える。\n\n【やること】\n1) 3色だけで配色パターンを2案作る（ベース/サブ/アクセント）\n2) 同じ情報（見出し＋本文＋ボタン）で2案を当てはめて比較\n\n【提出物】2案の配色（色コード付き）＋比較コメント', '色コード（#xxxxxx）を必ず添付。ボタン色の意図を1行で。', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(3, 1, '【課題】タイポグラフィ：読みやすさを作る文字設計', '【目的】文字サイズ・行間・字間の基本バランスを掴む。\n\n【やること】\n1) 見出し（H1）＋本文（3〜5行）＋ボタンのミニレイアウトを作る\n2) 文字サイズ/行間/太さを「読みやすい」設定に調整\n\n【提出物】画面キャプチャ＋設定値（font-size/line-height/letter-spacing）', '設定値を数値で書いてください（例：16px / 1.8 / 0.02em）', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(4, 1, '【課題】余白設計：情報を“スッと入れる”レイアウト術', '【目的】余白で「読む順番」を作れるようにする。\n\n【やること】\n1) 情報量が多い告知を1つ選ぶ\n2) 余白だけで「重要→補足」の順に見えるよう整理\n\n【提出物】改善前/改善後＋「優先順位の設計メモ」', 'どこを最重要にしたか（1行）を書いてください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(5, 1, '【課題】情報設計：見出し・階層・優先度の作り方', '【目的】見出しの階層で「迷わない構造」を作る。\n\n【やること】\n1) 任意のテーマでミニ記事（3セクション）を作る\n2) 見出しレベル（H2/H3）と順番を設計\n\n【提出物】アウトライン（箇条書き）＋完成スクショ', 'アウトライン→スクショの順で提出してください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(6, 1, '【課題】デザインリサーチ：参考の探し方と分解の型', '【目的】参考を「真似」ではなく「分解」して使えるようにする。\n\n【やること】\n1) 参考を5つ集める\n2) それぞれ「色/余白/文字/構図/CTA」を一言で分解\n\n【提出物】参考URL5つ＋分解メモ', 'URLと分解メモをセットで（5つ分）', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(7, 1, '【課題】世界観づくり：ムードボード作成', '【目的】トーン＆マナーの方向性を言語化＋視覚化できるようにする。\n\n【やること】\n1) テーマを決める（例：落ち着き/高級感/ポップ等）\n2) 画像10点＋色3つ＋フォント候補2つでムードボード作成\n\n【提出物】ムードボード（1枚）', '画像10点／色3つ／フォント2つが入っていればOK', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(8, 1, '【課題】UI基礎：ボタン・フォーム・カードの設計', '【目的】UIの基本コンポーネントを揃えられるようにする。\n\n【やること】\n1) ボタン（primary/secondary）\n2) 入力フォーム（text/textarea）\n3) カード（タイトル/本文/ボタン）\nを同じルールで作る\n\n【提出物】UIキット1枚', '角丸/影/余白/文字サイズのルールを一言で添えてください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(9, 1, '【課題】UX基礎：ユーザー視点の要件整理（課題→解決）', '【目的】作る前に「誰の何を解決するか」を固める。\n\n【やること】\n1) 想定ユーザーを1人決める\n2) 困りごと3つ\n3) 解決策（機能/画面）3つ\n\n【提出物】1枚の要件メモ（箇条書き）', 'ユーザー像→課題→解決の順で書いてください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(10, 1, '【課題】ワイヤーフレーム：最短で形にする設計図', '【目的】見た目の前に「配置と導線」を決める。\n\n【やること】\n1) LPかサービスページを想定\n2) FV/特徴/CTA/FAQ の4ブロックをワイヤーで作る\n\n【提出物】ワイヤー（低忠実度）', 'グレー箱＋テキストでOK。装飾は不要。', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(11, 1, '【課題】画面遷移：導線設計と迷わせない構造', '【目的】ユーザーの行動を止めない「流れ」を作る。\n\n【やること】\n1) 3画面のフローを作る（例：一覧→詳細→完了）\n2) 各画面の主CTAを1つに絞る\n\n【提出物】画面遷移図＋各画面の主CTA', '矢印で繋いだ図＋CTA文言を提出', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(12, 1, '【課題】コンポーネント設計：再利用できるUI作り', '【目的】UIを「部品化」してスピードを上げる。\n\n【やること】\n1) 画面から部品を5つ抽出\n2) 各部品のバリエーション（2種）を作る\n\n【提出物】部品一覧＋バリエーション', '例：ボタン2種／カード2種 など', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(13, 1, '【課題】UI改善：既存画面の“微調整”で化けさせる', '【目的】大改修なしで「良くするポイント」を見つける。\n\n【やること】\n1) 既存画面を1つ選ぶ\n2) 微調整だけで改善（余白/文字/整列/コントラスト）\n\n【提出物】Before/After＋改善点5つ', '改善点は必ず5つ（短文でOK）', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(14, 1, '【課題】スマホ最適化：レスポンシブの考え方', '【目的】スマホで崩れない優先順位設計ができるようにする。\n\n【やること】\n1) PC想定のレイアウトを1つ選ぶ\n2) スマホ版に変換（並び替え/幅/余白調整）\n\n【提出物】PC/スマホの2枚', 'スマホで最初に見せたい情報を1行で書いてください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(15, 1, '【課題】Webデザイン：ファーストビュー設計（視線誘導）', '【目的】FVで「誰に何をどうしてほしいか」を即伝える。\n\n【やること】\n1) FVを3案作る（見出しだけ変更でもOK）\n2) 視線誘導（強弱/余白/CTA位置）を意識\n\n【提出物】FV3案＋狙い（各1行）', '各案の「狙い」を1行で添えてください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(16, 1, '【課題】LP構成：成約に繋げるストーリー設計', '【目的】LPの流れを「共感→解決→行動」に組む。\n\n【やること】\n1) ターゲット1人\n2) 悩み→理想→障害→解決策→証拠→CTA の順で文章アウトライン作成\n\n【提出物】LPアウトライン（見出しだけでOK）', '見出しだけでOK。順番の意図を最後に1行。', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(17, 1, '【課題】バナー制作：クリックされる訴求の作り方', '【目的】訴求の「一言化」と視認性の基本を掴む。\n\n【やること】\n1) 同じテーマでバナー3案\n2) 訴求軸を変える（例：ベネフィット/限定/実績）\n\n【提出物】バナー3案＋訴求軸メモ', '訴求軸を各案1行で書いてください', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(18, 1, '【課題】SNS画像：テンプレ化して量産する方法', '【目的】“型”を作って量産できる状態にする。\n\n【やること】\n1) SNS投稿テンプレを3種類作る（ノウハウ/実績/告知）\n2) それぞれ2枚目以降も作れる構造にする\n\n【提出物】テンプレ3種（表紙イメージでOK）', '同じルールで量産できる設計になっているかがポイント', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(19, 1, '【課題】ブランド基礎：ロゴ・トーン＆マナーの整え方', '【目的】ブランドの見た目と言葉の統一ルールを作る。\n\n【やること】\n1) キーワード3つ（例：信頼/親しみ/上質）\n2) 色/フォント/余白のルール\n3) NG例も1つ\n\n【提出物】トンマナ1枚資料', 'キーワード3つ＋ルール＋NG例が入っていればOK', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(20, 1, '【課題】コピー×デザイン：伝わる見出しと余白の関係', '【目的】見出しの強弱と余白で「伝わる」を作る。\n\n【やること】\n1) 同じ内容で見出しを3パターン作る\n2) 余白と文字サイズで見え方を変える\n\n【提出物】3パターン比較画像＋一言コメント', 'どれが一番伝わるか、理由を1行で', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(21, 1, '【課題】ポートフォリオ制作：魅せる構成と文章テンプレ', '【目的】実績がなくても“伝わる”ケース紹介を作る。\n\n【やること】\n1) 架空案件でOK\n2) 課題→工夫→成果（仮）→学び の順で1ページ作成\n\n【提出物】ポートフォリオ1ページ（画像）', '文章は短くてOK。構成が整っているか重視。', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22'),
(22, 1, '【課題】案件獲得・単価設計：提案文／見積もり／継続導線', '【目的】提案→見積→継続の型を作る。\n\n【やること】\n1) 提案テンプレ（3段落）\n2) 見積もり項目（3プラン）\n3) 継続導線（次の一手）\n\n【提出物】テンプレ文章＋プラン表', 'テンプレ文章＋3プラン（ライト/標準/プレミアム）', NULL, 1, '2026-01-29 16:19:22', '2026-01-29 16:19:22');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_chapters`
--

CREATE TABLE `lms_chapters` (
  `id` int(12) NOT NULL,
  `course_id` int(12) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `thumbnail_url` varchar(1024) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_chapters`
--

INSERT INTO `lms_chapters` (`id`, `course_id`, `title`, `sort_order`, `is_published`, `created_at`, `updated_at`, `thumbnail_url`) VALUES
(1, 1, '基礎編｜“土台”を固める', 1, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22', '/gs_code/lms0128/assets/img/chapter1.png'),
(2, 1, '実践編｜“作れる”を増やす', 2, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22', '/gs_code/lms0128/assets/img/chapter2.png'),
(3, 1, '仕事編｜“価値”にする', 3, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22', '/gs_code/lms0128/assets/img/chapter3.png');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_courses`
--

CREATE TABLE `lms_courses` (
  `id` int(12) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `service_period` int(11) NOT NULL,
  `thumbnail_url` varchar(1024) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_courses`
--

INSERT INTO `lms_courses` (`id`, `title`, `description`, `service_period`, `thumbnail_url`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'ベーシックコース', NULL, 180, NULL, 1, '2026-01-29 15:25:22', '2026-02-02 11:49:14');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_course_enrollments`
--

CREATE TABLE `lms_course_enrollments` (
  `id` int(12) NOT NULL,
  `user_id` int(12) NOT NULL,
  `course_id` int(12) NOT NULL,
  `status` enum('active','paused','completed','expired') NOT NULL DEFAULT 'active',
  `started_at` datetime DEFAULT NULL,
  `ended_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_lectures`
--

CREATE TABLE `lms_lectures` (
  `id` int(12) NOT NULL,
  `chapter_id` int(12) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL,
  `youtube_url` varchar(1024) NOT NULL,
  `youtube_video_id` varchar(32) DEFAULT NULL,
  `duration_sec` int(11) DEFAULT NULL,
  `note_text` mediumtext DEFAULT NULL,
  `assignment_id` int(12) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_lectures`
--

INSERT INTO `lms_lectures` (`id`, `chapter_id`, `title`, `sort_order`, `youtube_url`, `youtube_video_id`, `duration_sec`, `note_text`, `assignment_id`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, 'デザイン基礎：良いデザインの3原則（整列・反復・近接）', 1, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 375, 'この講義は「見た目が整う理由」を3原則で説明します。\nまずは整列で基準線を揃え、反復でルールを統一し、近接で情報のまとまりを作るのが基本です。\n迷ったら「揃ってる？同じ要素は同じ見え方？セットの情報は近い？」の3つだけ見直してください。この講義は「見た目が整う理由」を3原則で説明します。\nまずは整列で基準線を揃え、反復でルールを統一し、近接で情報のまとまりを作るのが基本です。\n迷ったら「揃ってる？同じ要素は同じ見え方？セットの情報は近い？」の3つだけ見直してください。この講義は「見た目が整う理由」を3原則で説明します。\nまずは整列で基準線を揃え、反復でルールを統一し、近接で情報のまとまりを作るのが基本です。\n迷ったら「揃ってる？同じ要素は同じ見え方？セットの情報は近い？」の3つだけ見直してください。この講義は「見た目が整う理由」を3原則で説明します。\nまずは整列で基準線を揃え、反復でルールを統一し、近接で情報のまとまりを作るのが基本です。\n迷ったら「揃ってる？同じ要素は同じ見え方？セットの情報は近い？」の3つだけ見直してください。この講義は「見た目が整う理由」を3原則で説明します。\nまずは整列で基準線を揃え、反復でルールを統一し、近接で情報のまとまりを作るのが基本です。\n迷ったら「揃ってる？同じ要素は同じ見え方？セットの情報は近い？」の3つだけ見直してください。この講義は「見た目が整う理由」を3原則で説明します。\nまずは整列で基準線を揃え、反復でルールを統一し、近接で情報のまとまりを作るのが基本です。\n迷ったら「揃ってる？同じ要素は同じ見え方？セットの情報は近い？」の3つだけ見直してください。', NULL, 1, '2026-01-29 15:25:22', '2026-01-30 13:06:32'),
(2, 1, '配色入門：失敗しない色の選び方（トーン＆アクセント）', 2, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 180, '配色は「色を増やすほど難しくなる」ので、最初はベース・サブ・アクセントの3色で十分です。\nトーン（明るさ/くすみ）を揃えると、色の相性が一気に良くなります。\nアクセントは1色だけにして、ボタンや強調に集中させるのが安全です。', NULL, 1, '2026-01-29 15:25:22', '2026-01-30 09:43:31'),
(3, 1, 'タイポグラフィ：読みやすさを作る文字設計', 3, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 250, '文字は「読みやすさ」が最優先です。\nまずはサイズ差（見出し＞本文）、行間（詰めすぎない）、**字間（詰めすぎない）**を整えるだけで見違えます。\n見出しは短く、本文は行幅を長くしすぎないのがコツです。', NULL, 1, '2026-01-29 15:25:22', '2026-01-30 09:44:10'),
(4, 1, '余白設計：情報を“スッと入れる”レイアウト術', 4, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 31, '余白は「空白」ではなく、情報を読みやすくするための設計要素です。\n詰め込みたくなったら、まず余白を増やすのが正解です。\nおすすめは「要素同士の間隔ルール」を決めて、同じ間隔を反復させることです。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:15'),
(5, 1, '情報設計：見出し・階層・優先度の作り方', 5, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 4665, '情報設計は「何から読めばいいか」を決める作業です。\n見出しを付けて階層を作り、重要な順に強調（サイズ/太さ/色）を割り当てます。\n迷ったら「これだけは読んでほしい1文」を先に決めると、全体の優先度が整理しやすいです。', NULL, 1, '2026-01-29 15:25:22', '2026-01-30 09:44:21'),
(6, 1, 'アイコン＆図形：統一感の出し方（線・角丸・余白）', 6, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 2, 'アイコンや図形の統一感は「ルールを揃える」だけで出ます。\n線の太さ、角丸の大きさ、余白の取り方を揃えましょう。\nまずは同じセットの中で、角丸だけ統一するだけでも効果があります。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:35'),
(7, 1, '写真の扱い：トリミングと見栄え補正の基本', 7, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 19, '写真は「切り方」と「明るさ」で印象が決まります。\n最初に主役（見せたい部分）を決めて、不要な情報をトリミングで削ります。\n明るさ・コントラストを軽く整えるだけでも、統一感が出ます。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:10'),
(8, 1, 'デザインリサーチ：参考の探し方と分解の型', 8, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 5, '参考探しは「良い/悪い」ではなく「なぜ良いか」を分解するのが目的です。\nレイアウト、余白、配色、文字、導線の5点を観察すると整理しやすいです。\n気に入った参考は、スクショして「真似するポイント」をメモしておくと再現できます。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:08'),
(9, 1, '世界観づくり：ムードボード作成', 9, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 14, 'ムードボードは「雰囲気の方向性」を揃えるための道具です。\n色・写真のトーン・フォントの雰囲気などを集めて、共通点を見つけます。\n最初は10〜20枚集めて、似ているものだけ残すのがおすすめです。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:19'),
(10, 2, 'デザインルール化：カラーパレット＆文字ルールの整備', 1, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 23, '作業が楽になるのは「ルールがある時」です。\n色はベース/サブ/アクセント、文字は見出し/本文/注釈の3段階くらいでOK。\nルールを決めたら、以後は迷わず当てはめるだけにしましょう。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:13'),
(11, 2, 'UI基礎：ボタン・フォーム・カードの設計', 2, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 12, 'UIは「迷わない」ことが大事です。\nボタンは主役（Primary）を1つにして、他は控えめにします。\nフォームは入力の流れが自然か、エラーが分かりやすいかをチェックしてください。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:42'),
(12, 2, 'UX基礎：ユーザー視点の要件整理（課題→解決）', 3, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 15, 'UXは「相手の困りごと」を先に言語化します。\n誰が、どんな状況で、何に困っていて、どうなったら嬉しいか。\nここが整理できると、画面や機能の優先順位が自然に決まります。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:39'),
(13, 2, 'ワイヤーフレーム：最短で形にする設計図', 4, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 11, 'ワイヤーは「見た目」より「情報の順番」を決める作業です。\nまずは見出しとブロックだけ配置し、必要な要素を並べます。\nここで迷うなら、まずは“完成形の流れ”を文章で書いてから配置すると早いです。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:17'),
(14, 2, '画面遷移：導線設計と迷わせない構造', 5, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 374, '導線は「次に何をすればいいか」が見えることが重要です。\n戻る/進む/完了の導線を毎画面に用意すると迷いが減ります。\nCTA（行動ボタン）の位置は基本固定にすると、安心感が出ます。', NULL, 1, '2026-01-29 15:25:22', '2026-01-30 09:44:26'),
(15, 2, 'コンポーネント設計：再利用できるUI作り', 6, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 3, '同じパーツは同じ見え方にすると、全体が一気に整います。\nボタン、カード、見出し、入力欄はコンポーネント化の優先度が高いです。\n「このUI、他でも使う？」で判断すると迷いません。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:04'),
(16, 2, 'デザインシステム入門：スタイルガイド作成', 7, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 12, 'デザインシステムは“チームの共通言語”です。\n色、タイポ、余白、コンポーネントを一覧にしておくと、品質が安定します。\n最初は「最低限のルール集」でも十分効果があります。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:30'),
(17, 2, 'UI改善：既存画面の“微調整”で化けさせる', 8, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 5648, '改善は大改修よりも、まず微調整が効きます。\n余白、整列、文字サイズ差、色の数を減らす。\nこの4つだけでも見た目と使いやすさがかなり変わります。', NULL, 1, '2026-01-29 15:25:22', '2026-01-30 09:44:17'),
(18, 2, 'アクセシビリティ基礎：読みやすさ・操作しやすさ', 9, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 14, 'アクセシビリティは“誰にとっても使いやすい”の土台です。\n文字サイズ、コントラスト、クリック領域（小さすぎない）を意識しましょう。\n特にボタンやリンクは、押しやすいサイズにするだけで改善します。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:34'),
(19, 2, 'スマホ最適化：レスポンシブの考え方', 10, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 11, 'スマホは「縦スクロール前提」で情報を並べます。\n優先度が低い情報は折りたたむ/下に回すのが基本。\nまずはスマホで破綻しない余白と文字サイズを決めると安定します。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:32'),
(20, 2, 'プロトタイピング：動くモックで確認する', 11, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 11, 'プロトタイプは「作ってみて気づく」ために使います。\n全部作り込まず、主要な導線だけ繋げて動く状態にすると十分です。\n迷うポイントや詰まるポイントを見つけたら、そこから改善します。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:21'),
(21, 3, 'Webデザイン：ファーストビュー設計（視線誘導）', 1, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 14, 'ファーストビューは「誰向けで、何が得られるか」を一瞬で伝える場所です。\nタイトル・補足・CTAの順に視線が流れるように整えます。\n情報を盛り込みすぎず、まずは“主張を1つ”に絞るのがコツです。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:26'),
(22, 3, 'LP構成：成約に繋げるストーリー設計', 2, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 20, 'LPは“順番”が命です。\n共感→問題提起→解決策→根拠→実績→CTAの流れが基本形。\n途中で離脱しないように、要所ごとに「次に読む理由」を置きましょう。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:47'),
(23, 3, 'バナー制作：クリックされる訴求の作り方', 3, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 15, 'バナーは「読ませる」より「瞬間で理解」させるのが目的です。\n強い言葉は1つに絞り、補足で安心材料を添えるとバランスが取れます。\n文字量を減らして、余白を増やすと強く見えます。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:28'),
(24, 3, 'SNS画像：テンプレ化して量産する方法', 4, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 14, 'SNSは継続が大事なので、テンプレ化が最強です。\nタイトル位置、文字サイズ、色、余白のルールを固定しましょう。\n更新するのは“中身のテキスト”だけにすると作業が回ります。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:44'),
(25, 3, 'ブランド基礎：ロゴ・トーン＆マナーの整え方', 5, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', 2, 'ブランドは「世界観の一貫性」です。\n色、フォント、言葉遣い、写真のトーンを揃えるだけでも印象が安定します。\nロゴより先に、まずは“使うルール”を決めるとブレません。', NULL, 1, '2026-01-29 15:25:22', '2026-01-29 16:36:23'),
(26, 3, 'コピー×デザイン：伝わる見出しと余白の関係', 6, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', NULL, NULL, NULL, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22'),
(27, 3, '実案件想定：要望が曖昧でも進める整理術', 7, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', NULL, NULL, NULL, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22'),
(28, 3, 'ポートフォリオ制作：魅せる構成と文章テンプレ', 8, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', NULL, NULL, NULL, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22'),
(29, 3, '案件獲得・単価設計：提案文／見積もり／継続導線', 9, 'https://youtu.be/0OE1MCHBeFY?si=wdI-CkSI9YDwKRAV', '0OE1MCHBeFY', NULL, NULL, NULL, 1, '2026-01-29 15:25:22', '2026-01-29 15:25:22');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_lecture_links`
--

CREATE TABLE `lms_lecture_links` (
  `id` int(12) NOT NULL,
  `lecture_id` int(12) NOT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(2048) NOT NULL,
  `sort_order` tinyint(3) UNSIGNED NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_lecture_links`
--

INSERT INTO `lms_lecture_links` (`id`, `lecture_id`, `label`, `url`, `sort_order`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(2, 1, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(3, 1, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(4, 2, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(5, 2, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(6, 2, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(7, 3, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(8, 3, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(9, 3, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(10, 4, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(11, 4, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(12, 4, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(13, 5, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(14, 5, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(15, 5, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(16, 6, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(17, 6, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(18, 6, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(19, 7, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(20, 7, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(21, 7, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(22, 8, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(23, 8, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(24, 8, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(25, 9, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(26, 9, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(27, 9, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(28, 10, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(29, 10, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(30, 10, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(31, 11, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(32, 11, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(33, 11, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(34, 12, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(35, 12, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(36, 12, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(37, 13, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(38, 13, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(39, 13, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(40, 14, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(41, 14, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(42, 14, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(43, 15, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(44, 15, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(45, 15, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(46, 16, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(47, 16, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(48, 16, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(49, 17, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(50, 17, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(51, 17, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(52, 18, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(53, 18, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(54, 18, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(55, 19, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(56, 19, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(57, 19, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(58, 20, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(59, 20, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(60, 20, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(61, 21, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(62, 21, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(63, 21, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(64, 22, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(65, 22, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(66, 22, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(67, 23, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(68, 23, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(69, 23, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(70, 24, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(71, 24, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(72, 24, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(73, 25, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(74, 25, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(75, 25, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(76, 26, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(77, 26, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(78, 26, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(79, 27, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(80, 27, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(81, 27, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(82, 28, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(83, 28, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(84, 28, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(85, 29, '課題ドキュメント1', 'https://docs.google.com/document/d/1JDNeZNBUnEvIzZg_rL72dwb6U6pQFAEXTw8pYKTUip4/edit?usp=sharing', 1, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(86, 29, '課題ドキュメント2', 'https://docs.google.com/document/d/1HK84E2k7S3xeYZzSUfBt-T_0Jhm4mcRgHDlFCviwbBU/edit?usp=sharing', 2, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18'),
(87, 29, '課題ドキュメント3', 'https://docs.google.com/document/d/1nB9uUq98dGiyBEFfzRfEld2knYVwZ1yzZmDM4BHegDA/edit?usp=sharing', 3, 1, '2026-01-29 16:28:18', '2026-01-29 16:28:18');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_lecture_materials`
--

CREATE TABLE `lms_lecture_materials` (
  `id` int(12) NOT NULL,
  `lecture_id` int(12) NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(1024) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(128) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_lecture_materials`
--

INSERT INTO `lms_lecture_materials` (`id`, `lecture_id`, `title`, `file_path`, `original_name`, `mime_type`, `file_size`, `sort_order`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(2, 2, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(3, 3, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(4, 4, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(5, 5, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(6, 6, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(7, 7, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(8, 8, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(9, 9, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(10, 10, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(11, 11, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(12, 12, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(13, 13, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(14, 14, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(15, 15, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(16, 16, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(17, 17, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(18, 18, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(19, 19, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(20, 20, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(21, 21, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(22, 22, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(23, 23, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(24, 24, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(25, 25, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(26, 26, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(27, 27, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(28, 28, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26'),
(29, 29, '講義資料', '/gs_code/lms0128/assets/img/materials.pdf', 'materials.pdf', 'application/pdf', NULL, 1, 1, '2026-01-29 16:00:26', '2026-01-29 16:00:26');

-- --------------------------------------------------------

--
-- テーブルの構造 `lms_user_lecture_progress`
--

CREATE TABLE `lms_user_lecture_progress` (
  `id` int(12) NOT NULL,
  `user_id` int(12) NOT NULL,
  `lecture_id` int(12) NOT NULL,
  `status` enum('not_started','in_progress','completed') NOT NULL DEFAULT 'not_started',
  `completed_at` datetime DEFAULT NULL,
  `last_accessed_at` datetime DEFAULT NULL,
  `last_open_tab` enum('note','assignment','links') DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `lms_user_lecture_progress`
--

INSERT INTO `lms_user_lecture_progress` (`id`, `user_id`, `lecture_id`, `status`, `completed_at`, `last_accessed_at`, `last_open_tab`, `created_at`, `updated_at`) VALUES
(1, 43, 1, 'completed', NULL, NULL, NULL, '2026-01-30 10:44:45', '2026-01-30 10:50:13'),
(2, 43, 2, 'completed', NULL, NULL, NULL, '2026-01-30 10:50:15', '2026-01-30 12:42:56'),
(3, 43, 3, 'completed', NULL, NULL, NULL, '2026-01-30 12:42:58', '2026-01-30 12:42:58'),
(4, 43, 4, 'completed', NULL, NULL, NULL, '2026-01-30 12:43:06', '2026-01-30 12:43:44'),
(5, 43, 5, 'completed', NULL, NULL, NULL, '2026-01-30 12:44:36', '2026-01-30 12:44:36'),
(6, 43, 6, 'completed', NULL, NULL, NULL, '2026-01-30 12:44:45', '2026-01-30 12:44:45'),
(7, 43, 7, 'completed', NULL, NULL, NULL, '2026-02-01 01:49:07', '2026-02-01 01:55:25'),
(8, 43, 8, 'completed', NULL, NULL, NULL, '2026-02-01 01:55:20', '2026-02-01 01:55:20'),
(9, 43, 9, 'completed', NULL, NULL, NULL, '2026-02-01 01:55:39', '2026-02-01 01:55:39'),
(10, 43, 10, 'completed', NULL, NULL, NULL, '2026-02-01 01:55:42', '2026-02-01 01:55:42'),
(11, 43, 11, 'completed', NULL, NULL, NULL, '2026-02-01 01:55:42', '2026-02-01 01:55:42'),
(12, 43, 12, 'completed', NULL, NULL, NULL, '2026-02-01 01:55:50', '2026-02-01 01:55:50'),
(13, 43, 13, 'completed', NULL, NULL, NULL, '2026-02-01 02:10:16', '2026-02-01 02:10:16'),
(14, 43, 14, 'completed', NULL, NULL, NULL, '2026-02-01 02:10:17', '2026-02-01 02:10:17'),
(15, 43, 15, 'completed', NULL, NULL, NULL, '2026-02-01 02:12:25', '2026-02-01 02:12:25'),
(16, 43, 16, 'completed', NULL, NULL, NULL, '2026-02-01 02:12:26', '2026-02-01 02:12:26'),
(17, 43, 17, 'completed', NULL, NULL, NULL, '2026-02-01 02:14:08', '2026-02-01 02:14:08'),
(18, 43, 18, 'completed', NULL, NULL, NULL, '2026-02-01 02:14:09', '2026-02-01 02:14:09'),
(19, 43, 19, 'completed', NULL, NULL, NULL, '2026-02-01 02:15:06', '2026-02-01 02:15:06'),
(20, 43, 20, 'completed', NULL, NULL, NULL, '2026-02-01 02:15:10', '2026-02-01 02:15:10');

-- --------------------------------------------------------

--
-- テーブルの構造 `mentoring_course_settings`
--

CREATE TABLE `mentoring_course_settings` (
  `id` int(12) NOT NULL,
  `course_id` int(12) NOT NULL COMMENT 'コースID',
  `interval_days` int(11) NOT NULL,
  `override_session_count` int(11) NOT NULL DEFAULT 0,
  `override_sessions_count` int(11) NOT NULL DEFAULT 0,
  `default_duration_minutes` int(11) NOT NULL DEFAULT 30 COMMENT 'デフォルト所要時間（分）',
  `auto_generate_sessions` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'セッション自動生成フラグ',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='コース別メンタリング設定';

--
-- テーブルのデータのダンプ `mentoring_course_settings`
--

INSERT INTO `mentoring_course_settings` (`id`, `course_id`, `interval_days`, `override_session_count`, `override_sessions_count`, `default_duration_minutes`, `auto_generate_sessions`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 0, 0, 30, 1, '2026-02-02 11:32:29', '2026-02-02 11:32:29');

-- --------------------------------------------------------

--
-- テーブルの構造 `mentoring_mentor_assignments`
--

CREATE TABLE `mentoring_mentor_assignments` (
  `id` int(12) NOT NULL,
  `user_id` int(12) NOT NULL COMMENT '受講生ID',
  `mentor_id` int(12) NOT NULL COMMENT 'メンターID',
  `course_id` int(12) NOT NULL COMMENT 'コースID',
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'アサイン日',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '有効フラグ',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='受講生-メンター紐付け';

--
-- テーブルのデータのダンプ `mentoring_mentor_assignments`
--

INSERT INTO `mentoring_mentor_assignments` (`id`, `user_id`, `mentor_id`, `course_id`, `assigned_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 43, 1, 1, '2026-02-02 11:32:29', 1, '2026-02-02 11:32:29', '2026-02-02 11:48:17');

-- --------------------------------------------------------

--
-- テーブルの構造 `mentoring_sessions`
--

CREATE TABLE `mentoring_sessions` (
  `id` int(12) NOT NULL,
  `user_id` int(12) NOT NULL COMMENT '受講生ID',
  `mentor_id` int(12) NOT NULL COMMENT 'メンターID',
  `course_id` int(12) NOT NULL COMMENT 'コースID',
  `session_number` int(11) NOT NULL COMMENT '第○回目',
  `session_title` varchar(255) NOT NULL COMMENT 'セッション名',
  `scheduled_at` datetime DEFAULT NULL COMMENT '予定日時',
  `duration_minutes` int(11) NOT NULL DEFAULT 30 COMMENT '所要時間（分）',
  `status` enum('pending','scheduled','completed','cancelled') NOT NULL DEFAULT 'pending' COMMENT 'ステータス',
  `video_url` varchar(1024) DEFAULT NULL COMMENT '録画動画URL',
  `ai_summary` text DEFAULT NULL COMMENT 'AI要約テキスト',
  `coach_comment` text DEFAULT NULL COMMENT 'コーチコメント',
  `next_week_goal` text DEFAULT NULL COMMENT '次週の目標',
  `this_week_review` text DEFAULT NULL COMMENT '今週の振り返り',
  `weekly_review_id` int(11) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0 COMMENT '並び順',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='メンタリングセッション';

--
-- テーブルのデータのダンプ `mentoring_sessions`
--

INSERT INTO `mentoring_sessions` (`id`, `user_id`, `mentor_id`, `course_id`, `session_number`, `session_title`, `scheduled_at`, `duration_minutes`, `status`, `video_url`, `ai_summary`, `coach_comment`, `next_week_goal`, `this_week_review`, `weekly_review_id`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 43, 1, 1, 1, '第1回目', '2025-05-01 18:00:00', 30, 'completed', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, '初回のメンタリングお疲れ様でした！目標設定がとても具体的で素晴らしいです。次週も頑張りましょう！', '提案書を5件作成し、見込み客10社にアプローチする', NULL, NULL, 1, '2026-02-02 11:32:29', '2026-02-02 11:49:52'),
(2, 43, 1, 1, 2, '第2回目', '2025-05-08 18:00:00', 30, 'scheduled', NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-02-02 11:32:29', '2026-02-02 11:49:55'),
(3, 43, 1, 1, 3, '第3回目', '2025-05-15 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 3, '2026-02-02 11:32:29', '2026-02-02 11:49:57'),
(4, 43, 1, 1, 4, '第4回目', '2025-05-22 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 4, '2026-02-02 11:32:29', '2026-02-02 11:50:00'),
(5, 43, 1, 1, 5, '第5回目', '2025-05-29 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 5, '2026-02-02 11:32:29', '2026-02-02 11:50:02'),
(6, 43, 1, 1, 6, '第6回目', '2025-06-05 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 6, '2026-02-02 11:32:29', '2026-02-02 11:50:04'),
(7, 43, 1, 1, 7, '第7回目', '2025-06-12 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 7, '2026-02-02 11:32:29', '2026-02-02 11:50:06'),
(8, 43, 1, 1, 8, '第8回目', '2025-06-19 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 8, '2026-02-02 11:32:29', '2026-02-02 11:50:09'),
(9, 1, 1, 1, 9, '第9回目', '2025-06-26 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 9, '2026-02-02 11:32:29', '2026-02-02 11:32:29'),
(10, 1, 1, 1, 10, '第10回目', '2025-07-03 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 10, '2026-02-02 11:32:29', '2026-02-02 11:32:29'),
(11, 1, 1, 1, 11, '第11回目', '2025-07-10 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 11, '2026-02-02 11:32:29', '2026-02-02 11:32:29'),
(12, 1, 1, 1, 12, '第12回目', '2025-07-17 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 12, '2026-02-02 11:32:29', '2026-02-02 11:32:29'),
(13, 1, 1, 1, 13, '第13回目', '2025-07-24 18:00:00', 30, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 13, '2026-02-02 11:32:29', '2026-02-02 11:32:29');

-- --------------------------------------------------------

--
-- テーブルの構造 `mentoring__mentors`
--

CREATE TABLE `mentoring__mentors` (
  `id` int(12) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'メンター名',
  `icon_path` varchar(512) DEFAULT NULL COMMENT 'プロフィール画像パス',
  `title` varchar(255) DEFAULT NULL COMMENT '肩書き',
  `email` varchar(255) DEFAULT NULL COMMENT 'メールアドレス',
  `bio` text DEFAULT NULL COMMENT '自己紹介',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '有効フラグ',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='メンター管理';

--
-- テーブルのデータのダンプ `mentoring__mentors`
--

INSERT INTO `mentoring__mentors` (`id`, `name`, `icon_path`, `title`, `email`, `bio`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '山田 花子', '/gs_code/lms0128/assets/img/mentors/yamada.jpg', '担当メンター', 'yamada@example.com', 'Web制作歴10年のシニアメンター', 1, '2026-02-02 11:32:29', '2026-02-02 11:32:29'),
(2, '佐藤 太郎', '/gs_code/lms0128/assets/img/mentors/sato.jpg', 'キャリアコーチ', 'sato@example.com', 'キャリア支援の専門家', 1, '2026-02-02 11:32:29', '2026-02-02 11:32:29'),
(3, '鈴木 一郎', '/gs_code/lms0128/assets/img/mentors/suzuki.jpg', 'テクニカルメンター', 'suzuki@example.com', 'フルスタックエンジニア', 1, '2026-02-02 11:32:29', '2026-02-02 11:32:29');

-- --------------------------------------------------------

--
-- テーブルの構造 `user_table`
--

CREATE TABLE `user_table` (
  `id` int(12) NOT NULL,
  `name_sei` varchar(64) NOT NULL,
  `name_mei` varchar(64) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `birthday` date NOT NULL,
  `lid` varchar(255) NOT NULL,
  `lpw` varchar(255) NOT NULL,
  `kanri_flg` int(1) NOT NULL DEFAULT 0,
  `life_flg` int(1) NOT NULL DEFAULT 1,
  `photo_path` varchar(255) DEFAULT NULL,
  `icon_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `user_table`
--

INSERT INTO `user_table` (`id`, `name_sei`, `name_mei`, `gender`, `birthday`, `lid`, `lpw`, `kanri_flg`, `life_flg`, `photo_path`, `icon_path`) VALUES
(39, '田中', '太郎', '女性', '2026-01-08', 'aaa@example.com', '$2y$10$7jkxxcDCnpuDUOYDRm5NBuEb1K9Po.2tobX2XPOaooNSKsqPtd10y', 0, 1, 'photo_697c70783ed2d.png', 'icon_697c70783eefe.png'),
(43, '丸山', '郁美', '女性', '1994-11-13', 'mixedhoneymilk@gmail.com', '$2y$10$lZ2GaMwmUHS.VCRtwCLrgOVvcuZsL.nqYbNZ.rWUsSfM9U7Gpig.O', 0, 1, '/gs_code/lms0128/uploads/user_images/photo_697c77eaf1791.png', '/gs_code/lms0128/uploads/user_images/icon_697c77eaf1b00.png');

-- --------------------------------------------------------

--
-- テーブルの構造 `weekly_reviews`
--

CREATE TABLE `weekly_reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `achievement_rate` tinyint(3) UNSIGNED NOT NULL,
  `achievement_text` text DEFAULT NULL,
  `emotions` varchar(20) NOT NULL,
  `thoughts` text DEFAULT NULL,
  `hours_mon` decimal(4,1) DEFAULT NULL,
  `hours_tue` decimal(4,1) DEFAULT NULL,
  `hours_wed` decimal(4,1) DEFAULT NULL,
  `hours_thu` decimal(4,1) DEFAULT NULL,
  `hours_fri` decimal(4,1) DEFAULT NULL,
  `hours_sat` decimal(4,1) DEFAULT NULL,
  `hours_sun` decimal(4,1) DEFAULT NULL,
  `hours_sum` decimal(5,1) DEFAULT NULL,
  `curriculum_title` varchar(255) DEFAULT NULL,
  `original_goal` text DEFAULT NULL,
  `mentor_consultation` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `career_answers`
--
ALTER TABLE `career_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_session_id` (`session_id`);

--
-- テーブルのインデックス `career_sessions`
--
ALTER TABLE `career_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_career_sessions_user` (`user_id`),
  ADD KEY `idx_career_sessions_status` (`status`);

--
-- テーブルのインデックス `event_list`
--
ALTER TABLE `event_list`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `event_payments`
--
ALTER TABLE `event_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_session` (`stripe_session_id`),
  ADD UNIQUE KEY `uniq_stripe_session` (`stripe_session_id`),
  ADD UNIQUE KEY `uniq_stripe_session_id` (`stripe_session_id`),
  ADD KEY `idx_event` (`event_id`),
  ADD KEY `idx_user` (`user_id`);

--
-- テーブルのインデックス `lms_action_tasks`
--
ALTER TABLE `lms_action_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session_id` (`mentoring_session_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_task_type` (`task_type`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_due_date` (`due_date`),
  ADD KEY `idx_sort_order` (`sort_order`),
  ADD KEY `idx_action_tasks_session` (`mentoring_session_id`);

--
-- テーブルのインデックス `lms_action_task_logs`
--
ALTER TABLE `lms_action_task_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_task_created` (`task_id`,`created_at`),
  ADD KEY `idx_user_created` (`user_id`,`created_at`);

--
-- テーブルのインデックス `lms_assignments`
--
ALTER TABLE `lms_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lms_assignments_course` (`course_id`);

--
-- テーブルのインデックス `lms_chapters`
--
ALTER TABLE `lms_chapters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lms_chapters_order` (`course_id`,`sort_order`),
  ADD KEY `idx_lms_chapters_course` (`course_id`);

--
-- テーブルのインデックス `lms_courses`
--
ALTER TABLE `lms_courses`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `lms_course_enrollments`
--
ALTER TABLE `lms_course_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lms_enroll` (`user_id`,`course_id`),
  ADD KEY `idx_lms_enroll_course` (`course_id`),
  ADD KEY `idx_lms_enroll_user_status` (`user_id`,`status`);

--
-- テーブルのインデックス `lms_lectures`
--
ALTER TABLE `lms_lectures`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lms_lectures_order` (`chapter_id`,`sort_order`),
  ADD KEY `idx_lms_lectures_chapter` (`chapter_id`),
  ADD KEY `idx_lms_lectures_assignment` (`assignment_id`);

--
-- テーブルのインデックス `lms_lecture_links`
--
ALTER TABLE `lms_lecture_links`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lms_links_order` (`lecture_id`,`sort_order`),
  ADD KEY `idx_lms_links_lecture` (`lecture_id`);

--
-- テーブルのインデックス `lms_lecture_materials`
--
ALTER TABLE `lms_lecture_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lms_materials_lecture` (`lecture_id`),
  ADD KEY `idx_lms_materials_order` (`lecture_id`,`sort_order`);

--
-- テーブルのインデックス `lms_user_lecture_progress`
--
ALTER TABLE `lms_user_lecture_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lms_progress` (`user_id`,`lecture_id`),
  ADD KEY `idx_lms_progress_user` (`user_id`),
  ADD KEY `idx_lms_progress_user_status` (`user_id`,`status`),
  ADD KEY `idx_lms_progress_lecture` (`lecture_id`);

--
-- テーブルのインデックス `mentoring_course_settings`
--
ALTER TABLE `mentoring_course_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_course_id` (`course_id`),
  ADD UNIQUE KEY `uq_mcs_course` (`course_id`);

--
-- テーブルのインデックス `mentoring_mentor_assignments`
--
ALTER TABLE `mentoring_mentor_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_course_active` (`user_id`,`course_id`,`is_active`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_mentor_id` (`mentor_id`),
  ADD KEY `idx_course_id` (`course_id`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- テーブルのインデックス `mentoring_sessions`
--
ALTER TABLE `mentoring_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_mentor_id` (`mentor_id`),
  ADD KEY `idx_course_id` (`course_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_scheduled_at` (`scheduled_at`),
  ADD KEY `idx_sort_order` (`sort_order`),
  ADD KEY `idx_weekly_review_id` (`weekly_review_id`);

--
-- テーブルのインデックス `mentoring__mentors`
--
ALTER TABLE `mentoring__mentors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- テーブルのインデックス `user_table`
--
ALTER TABLE `user_table`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_lid` (`lid`);

--
-- テーブルのインデックス `weekly_reviews`
--
ALTER TABLE `weekly_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_created` (`user_id`,`created_at`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `career_answers`
--
ALTER TABLE `career_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- テーブルの AUTO_INCREMENT `career_sessions`
--
ALTER TABLE `career_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- テーブルの AUTO_INCREMENT `event_list`
--
ALTER TABLE `event_list`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- テーブルの AUTO_INCREMENT `event_payments`
--
ALTER TABLE `event_payments`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- テーブルの AUTO_INCREMENT `lms_action_tasks`
--
ALTER TABLE `lms_action_tasks`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- テーブルの AUTO_INCREMENT `lms_action_task_logs`
--
ALTER TABLE `lms_action_task_logs`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT;

--
-- テーブルの AUTO_INCREMENT `lms_assignments`
--
ALTER TABLE `lms_assignments`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- テーブルの AUTO_INCREMENT `lms_chapters`
--
ALTER TABLE `lms_chapters`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- テーブルの AUTO_INCREMENT `lms_courses`
--
ALTER TABLE `lms_courses`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- テーブルの AUTO_INCREMENT `lms_course_enrollments`
--
ALTER TABLE `lms_course_enrollments`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT;

--
-- テーブルの AUTO_INCREMENT `lms_lectures`
--
ALTER TABLE `lms_lectures`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- テーブルの AUTO_INCREMENT `lms_lecture_links`
--
ALTER TABLE `lms_lecture_links`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- テーブルの AUTO_INCREMENT `lms_lecture_materials`
--
ALTER TABLE `lms_lecture_materials`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- テーブルの AUTO_INCREMENT `lms_user_lecture_progress`
--
ALTER TABLE `lms_user_lecture_progress`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- テーブルの AUTO_INCREMENT `mentoring_course_settings`
--
ALTER TABLE `mentoring_course_settings`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- テーブルの AUTO_INCREMENT `mentoring_mentor_assignments`
--
ALTER TABLE `mentoring_mentor_assignments`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- テーブルの AUTO_INCREMENT `mentoring_sessions`
--
ALTER TABLE `mentoring_sessions`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- テーブルの AUTO_INCREMENT `mentoring__mentors`
--
ALTER TABLE `mentoring__mentors`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- テーブルの AUTO_INCREMENT `user_table`
--
ALTER TABLE `user_table`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- テーブルの AUTO_INCREMENT `weekly_reviews`
--
ALTER TABLE `weekly_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- ダンプしたテーブルの制約
--

--
-- テーブルの制約 `career_sessions`
--
ALTER TABLE `career_sessions`
  ADD CONSTRAINT `fk_career_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `user_table` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_action_tasks`
--
ALTER TABLE `lms_action_tasks`
  ADD CONSTRAINT `fk_action_tasks_session` FOREIGN KEY (`mentoring_session_id`) REFERENCES `mentoring_sessions` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_action_task_logs`
--
ALTER TABLE `lms_action_task_logs`
  ADD CONSTRAINT `fk_task_logs_task` FOREIGN KEY (`task_id`) REFERENCES `lms_action_tasks` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_assignments`
--
ALTER TABLE `lms_assignments`
  ADD CONSTRAINT `fk_lms_assignments_course` FOREIGN KEY (`course_id`) REFERENCES `lms_courses` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_chapters`
--
ALTER TABLE `lms_chapters`
  ADD CONSTRAINT `fk_lms_chapters_course` FOREIGN KEY (`course_id`) REFERENCES `lms_courses` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_course_enrollments`
--
ALTER TABLE `lms_course_enrollments`
  ADD CONSTRAINT `fk_lms_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `lms_courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lms_enroll_user` FOREIGN KEY (`user_id`) REFERENCES `user_table` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_lectures`
--
ALTER TABLE `lms_lectures`
  ADD CONSTRAINT `fk_lms_lectures_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `lms_assignments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_lms_lectures_chapter` FOREIGN KEY (`chapter_id`) REFERENCES `lms_chapters` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_lecture_links`
--
ALTER TABLE `lms_lecture_links`
  ADD CONSTRAINT `fk_lms_links_lecture` FOREIGN KEY (`lecture_id`) REFERENCES `lms_lectures` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_lecture_materials`
--
ALTER TABLE `lms_lecture_materials`
  ADD CONSTRAINT `fk_lms_materials_lecture` FOREIGN KEY (`lecture_id`) REFERENCES `lms_lectures` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `lms_user_lecture_progress`
--
ALTER TABLE `lms_user_lecture_progress`
  ADD CONSTRAINT `fk_lms_progress_lecture` FOREIGN KEY (`lecture_id`) REFERENCES `lms_lectures` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lms_progress_user` FOREIGN KEY (`user_id`) REFERENCES `user_table` (`id`) ON DELETE CASCADE;

--
-- テーブルの制約 `weekly_reviews`
--
ALTER TABLE `weekly_reviews`
  ADD CONSTRAINT `fk_weekly_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `user_table` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
