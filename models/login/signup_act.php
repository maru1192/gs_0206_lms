<?php
//最初にセッションを開始
session_start();

// エラー表示を有効化（デバッグ用）
ini_set('display_errors', 1);
error_reporting(E_ALL);

//関数ファイルの読み込み
require_once __DIR__ . '/../../funcs.php';

//1. POSTデータ取得

$lastName = $_POST['lastName'] ?? '';
$firstName = $_POST['firstName'] ?? '';
$gender = $_POST['gender'] ?? '';
$birthdate = $_POST['birthdate'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// 画像アップロード処理
$photoPath = null;
$iconPath = null;



function save_uploaded_image($file, $prefix = 'img_') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','gif','webp'], true)) return null;

    $name = $prefix . uniqid() . '.' . $ext;

    // ✅ /lms0128/models/login から 2つ上 = /lms0128
    $projectRoot = dirname(__DIR__, 2);
    $saveDir = $projectRoot . '/uploads/user_images/';

    if (!is_dir($saveDir)) {
        if (!mkdir($saveDir, 0775, true)) {
            $e = error_get_last();
            throw new RuntimeException('mkdir failed: ' . ($e['message'] ?? 'unknown'));
        }
    }

    $savePath = $saveDir . $name;

    if (!move_uploaded_file($file['tmp_name'], $savePath)) {
        $e = error_get_last();
        throw new RuntimeException('move_uploaded_file failed: ' . ($e['message'] ?? 'unknown'));
    }

    return '/gs_code/lms0128/uploads/user_images/' . $name;
}



if (isset($_FILES['photo'])) {
    $photoPath = save_uploaded_image($_FILES['photo'], 'photo_');
}

if (isset($_FILES['icon'])) {
    $iconPath = save_uploaded_image($_FILES['icon'], 'icon_');
}

// 入力値チェック
if (empty($lastName) || empty($firstName) || empty($email) || empty($password)) {
    exit('必須項目が入力されていません');
}

//2. DB接続します
$pdo = db_conn();

//３．データ登録SQL作成

//パスワードをハッシュ保存（セキュリティ対策）
$hashed = password_hash($password, PASSWORD_DEFAULT);


// 1. SQL文を用意（画像パスも登録）
$stmt = $pdo->prepare("INSERT INTO 
    user_table(name_sei, name_mei, gender, birthday, lid, lpw, kanri_flg, life_flg, photo_path, icon_path) 
    VALUES(:lastName, :firstName, :gender, :birthdate, :email, :password, 0, 1, :photoPath, :iconPath)");

//  2. バインド変数を用意
// Integer 数値の場合 PDO::PARAM_INT
// String文字列の場合 PDO::PARAM_STR

$stmt->bindValue(':lastName', $lastName, PDO::PARAM_STR);
$stmt->bindValue(':firstName', $firstName, PDO::PARAM_STR);
$stmt->bindValue(':gender', $gender, PDO::PARAM_STR);
$stmt->bindValue(':birthdate', $birthdate, PDO::PARAM_STR);
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
$stmt->bindValue(':password', $hashed, PDO::PARAM_STR);
$stmt->bindValue(':photoPath', $photoPath, PDO::PARAM_STR);
$stmt->bindValue(':iconPath', $iconPath, PDO::PARAM_STR);

//  3. 実行
try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    // 1062 = Duplicate entry
    if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
        exit('このメールアドレスは既に登録されています');
    }
    throw $e; // それ以外は普通に落として原因を見える化
}


$_SESSION['chk_ssid'] = session_id();
$_SESSION['kanri_flg'] = 0;
$_SESSION['name_sei'] = $lastName;
$_SESSION['name_mei'] = $firstName;
$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['icon_path'] = $val['icon_path'];




//４．データ登録処理後
if ($status === false) {
    //SQL実行時にエラーがある場合（エラーオブジェクト取得して表示）
    $error = $stmt->errorInfo();
    exit('ErrorMessage:' . $error[2]);
} else {
    //５．リダイレクト（ログインページへ）
    // 絶対パスで指定（ドキュメントルートからのパス）
    redirect('/gs_code/lms0128/pages/home/index.php');
}
