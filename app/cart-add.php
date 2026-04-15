<?php
session_start();
$db = require 'db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
$errors=[];

if(!isset($_SESSION['customers'])) {
  header('Location: ../cart.php');
  exit;
}

$id=$_REQUEST['id'];

if (empty($_REQUEST['count'])) {
    $errors['product_count'] = '個数を入力してください。';
    $_SESSION['errors'] = $errors;
    header('Location: ../detail.php?id=' . $id);
    exit;
  }

if(!isset($_SESSION['products'])) {
  $_SESSION['products']=[];
}

$count=0;
if (isset($_SESSION['products'][$id])) {
  $count=$_SESSION['products'][$id]['count'];
}
$_SESSION['products'][$id]=[
  'name'=>$_REQUEST['name'], 
  'price'=>$_REQUEST['price'], 
  'count'=>$count+$_REQUEST['count']
];

//処理終わったら移動
header('Location: ../cart.php');
exit;
?>