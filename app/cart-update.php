<?php
session_start();

$id=$_REQUEST['id'];

if (isset($_SESSION['products'][$id])){
  $_SESSION['products'][$id]['count'] = $_REQUEST['count'];

	//処理終わったら移動
	header('Location: ../cart.php');
}
?>