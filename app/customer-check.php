<?php session_start(); ?>
<?php
$db = require 'db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
//入力データ
$customer = [
  'name'=>$_REQUEST['name'],
  'furigana'=>$_REQUEST['furigana'],
  'postcode_a'=>$_REQUEST['postcode_a'],
  'postcode_b'=>$_REQUEST['postcode_b'],
  'address'=>$_REQUEST['address'],
  'mail'=>$_REQUEST['mail'],
  'mail_confirm'=>$_REQUEST['mail_confirm'],
  'password'=>$_REQUEST['password'],
  'password_confirm'=>$_REQUEST['password_confirm']
];
$errors=[];

//未入力チェック
foreach($customer as $key => $value) {
  if($value === '') {
    $errors[$key] = '入力してください。';
  }
}

//フリガナチェック(半角 → 全角変換)
$customer['furigana'] = mb_convert_kana($customer['furigana'], 'KV');
if(!preg_match('/^[ァ-ヴー]+$/u',$customer['furigana'])){
  $errors['furigana'] = 'カタカナで入力してください。';
}

//郵便番号チェック（全角 → 半角変換）
$customer['postcode_a'] = mb_convert_kana($customer['postcode_a'], 'n');
$customer['postcode_b'] = mb_convert_kana($customer['postcode_b'], 'n');
if(!preg_match('/^[0-9]{3}$/',$customer['postcode_a']) || !preg_match('/^[0-9]{4}$/',$customer['postcode_b'])) {
  $errors['postcode'] = '3桁-4桁の数字で入力してください。';
}

//メールアドレスの形式チェック
if(!preg_match('/^[a-zA-Z0-9_.+-]+@([a-zA-Z0-9][a-zA-Z0-9-]*[a-zA-Z0-9]*\.)+[a-zA-Z]{2,}$/',$customer['mail'])){
  $errors['mail'] = 'メールアドレスの形式が正しくありません。';
}

//確認用との比較
if($customer['mail'] !== $customer['mail_confirm']) {
  $errors['mail_confirm'] = 'メールアドレスが一致しません。';
}

//パスワードの形式チェック
if(!preg_match('/^[a-zA-Z0-9]{8,20}$/',$customer['password'])){
    $errors['password'] = 'パスワードが正しくありません。';
}

//確認用との比較
if($customer['password'] !== $customer['password_confirm']) {
  $errors['password_confirm'] = 'パスワードが一致しません。';
}

if(empty($errors)){
  //DBチェック
  if (isset($_SESSION['customers'])) {
    $id=$_SESSION['customers']['id'];
    $sql=$pdo->prepare('select * from customers where id!=? and mail=?');
    $sql->execute([$id, $_REQUEST['mail']]);
  }else {
    $sql=$pdo->prepare('select * from customers where mail=?');
    $sql->execute([$_REQUEST['mail']]);
  }
  if (!empty($sql->fetch())){
    $errors['mail'] = 'メールアドレスが既に使用されています。';
  }
}

//エラーがあれば会員登録情報入力ページに戻る
if(!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['customer'] = $customer;
  header('Location: ../customer.php');
  exit;
}else {
  $_SESSION['customer'] = $customer;
  header('Location: ../customer-confirm.php');
  exit;
}
?>