<?php

//XSS対策用エスケープ関数
//@param{string} エスケープ対象文字列
//@return{string} エスケープ後文字列
function h($s){
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

//DB接続用関数
//@param なし 
//@return{} 

//🌟ローカルで作業する場合はこちら
function db_conn(){
try {
    $db_name = 'lms_db';
    $db_id = 'root';
    $db_pw = '';    //XAMPPの場合は不要
    $db_host = 'localhost';

    //Password:MAMP='root',XAMPP=''
    $pdo = new PDO("mysql:dbname=$db_name;charset=utf8;host=$db_host", $db_id, $db_pw);
    return $pdo;
} catch (PDOException $e) {
    exit('DBConnectError' . $e->getMessage());
}
}

//別ページにリダイレクトさせる関数
//@param リダイレクト先のファイル名（右側はデフォルト値）
//@return なし（ページ先にリダイレクト）
function redirect($to = 'form_append.php'){
    header("Location: {$to}");
    exit;
}

//Sessionチェック関数
//@param なし
//@return なし（不正アクセス時にexit()）
function sschk(){
if(!isset($_SESSION['chk_ssid'])||$_SESSION['chk_ssid'] != session_id()){
    header('Location: /gs_code/lms0128/pages/login/index.php');
    exit('LOGIN ERROR');
} else {
    //Login成功時
    session_regenerate_id(true);
    $_SESSION['chk_ssid'] = session_id();
}
}

//秒数を「〇分〇秒」形式にフォーマットする関数
//@param int $sec 秒数
//@return string フォーマットされた文字列
function fmt_duration($sec) {
    if ($sec == null || $sec === '') return '';
    $s = (int)$sec;
    if ($s <= 0) return '';
    $m = floor($s / 60);
    $r = $s % 60;
    if ($m <= 0) return "{$r}秒";
    return $r > 0 ? "{$m}分{$r}秒" : "{$m}分";
}
