<?php session_start(); ?>
<?php
$db = require 'db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
//入力データ
$creditcard = [
  'valid_name'=>$_REQUEST['valid_name'],
  'card_number'=>$_REQUEST['card_number'],
  'card_bland'=>$_REQUEST['card_bland'],
  'valid_month'=>$_REQUEST['valid_month'],
  'valid_year'=>$_REQUEST['valid_year'],
  'security_code'=>$_REQUEST['security_code']
];
$errors=[];

//未入力チェック
foreach($creditcard as $key => $value) {
  if($value === '') {
    if($key === 'card_bland') {
      $errors[$key] = 'どれか一つを選択してください。';
    } else {
      $errors[$key] = '入力してください。';
    }
  }
}

//アルファベットチェック(全角 → 半角変換)
$creditcard['valid_name'] = mb_convert_kana($creditcard['valid_name'], 'a');
if(!preg_match('/^[A-Z ]+$/',$creditcard['valid_name'])) {
  $errors['valid_name'] = '大文字のアルファベットで入力してください。';
}

//カード番号チェック（全角 → 半角変換）
$creditcard['card_number'] = mb_convert_kana($creditcard['card_number'], 'n');
if(!preg_match('/^[0-9]{16}$/',$creditcard['card_number'])) {
  $errors['card_number'] = '16桁の数字で入力してください。';
}

//有効期限の形式チェック
$creditcard['valid_month'] = mb_convert_kana($creditcard['valid_month'], 'n');
if(!preg_match('/^[0-9]{1,2}$/',$creditcard['valid_month']) || $creditcard['valid_month'] < 1 || $creditcard['valid_month'] > 12){
    $errors['valid_month'] = '1～12の数字で入力してください。';
}else {
  $creditcard['valid_month'] = sprintf('%02d', $creditcard['valid_month']);
}


$creditcard['valid_year'] = mb_convert_kana($creditcard['valid_year'], 'n');
if(!preg_match('/^[0-9]{2}$/',$creditcard['valid_year'])){
    $errors['valid_year'] = '西暦の下2桁で入力してください。';
}

//セキュリティコードの形式チェック
$creditcard['security_code'] = mb_convert_kana($creditcard['security_code'], 'n');
if(!preg_match('/^[0-9]{3,6}$/',$creditcard['security_code'])){
    $errors['security_code'] = '3～6桁までの数字で入力してください。';
}

//エラーがあれば会員登録情報入力ページに戻る
if(!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['creditcard'] = $creditcard;
  header('Location: ../creditcard.php');
  exit;
}else {
  $_SESSION['creditcard'] = $creditcard;
  header('Location: ../creditcard-confirm.php');
  exit;
}
?>