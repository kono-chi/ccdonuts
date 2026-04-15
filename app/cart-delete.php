<?php session_start(); ?>
<?php
unset($_SESSION['products'][$_REQUEST['id']]);
//処理終わったら移動
header('Location: ../cart.php');
?>
