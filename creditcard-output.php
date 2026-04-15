<?php session_start(); ?>
<?php
$page_title = 'カード情報';
require 'header.php';
?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);

// ユーザーID
$customer_id = $_SESSION['customers']['id'];
// 既存データ確認
$check = $pdo->prepare('select id from creditcard where customer_id = ?');
$check->execute([$customer_id]);
if ($check->fetch()) {
  $sql=$pdo->prepare('update creditcard set valid_name=?,card_number=?,card_bland=?,valid_month=?,valid_year=?,security_code=? where customer_id=?');
}else {
  $sql=$pdo->prepare('insert into creditcard values(null,?,?,?,?,?,?,?)');
}
// 共通で実行
$sql->execute([
  $_REQUEST['valid_name'],$_REQUEST['card_number'],$_REQUEST['card_bland'],
  $_REQUEST['valid_month'],$_REQUEST['valid_year'],$_REQUEST['security_code'],
  $customer_id]);
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="cart.php">カート</a></span> &gt; <span><a href="purchase.php">購入確認</a></span> &gt; <span><a href="creditcard.php">カード情報</a></span> &gt; <span><a href="creditcard-confirm.php">情報確認</span> &gt; <span>登録完了</span>
  </div>
  <div class="username common">
    <?php
    if (isset($_SESSION['customers'])) {
      echo htmlspecialchars($_SESSION['customers']['name']), '　様';
    }else {
      echo 'ようこそ　ゲスト様';
    }
    ?>
  </div>
  <section class="creditcard">
    <h3><span>カード情報登録完了</span></h3>
    <div class="creditcardInner">
      <div class="output">
        <?php
        echo '<p>支払い情報登録が完了しました。</p>';
        echo '<p>続けて購入確認ページへお進みください。</p>';
        ?>
      </div>
      <p class="link_Btn"><a href="purchase.php">購入確認ページへすすむ</a></p>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>