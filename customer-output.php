<?php session_start(); ?>
<?php
$page_title = '会員登録';
require 'header.php';
?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
if(isset($_SESSION['customers'])) {
  $sql=$pdo->prepare('update customers set name=?, furigana=?, postcode_a=?, postcode_b=?, address=?, mail=?, password=? where id=?');
  $sql->execute([
    $_REQUEST['name'],$_REQUEST['furigana'],$_REQUEST['postcode_a'],
    $_REQUEST['postcode_b'],$_REQUEST['address'],$_REQUEST['mail'],
    $_REQUEST['password'],$_SESSION['customers']['id']]);
  $_SESSION['customers'] = [
    'id'=>$_SESSION['customers']['id'],
    'name'=>$_REQUEST['name'],
    'furigana'=>$_REQUEST['furigana'],
    'postcode_a'=>$_REQUEST['postcode_a'],
    'postcode_b'=>$_REQUEST['postcode_b'],
    'address'=>$_REQUEST['address'],
    'mail'=>$_REQUEST['mail'],
    'password'=>$_REQUEST['password'],
  ];
}else {
  $sql=$pdo->prepare('insert into customers values(null,?,?,?,?,?,?,?)');
  $sql->execute([
    $_REQUEST['name'],$_REQUEST['furigana'],$_REQUEST['postcode_a'],
    $_REQUEST['postcode_b'],$_REQUEST['address'],$_REQUEST['mail'],
    $_REQUEST['password']]);
}
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="login.php">ログイン</a></span> &gt; <span><a href="customer.php">会員登録</a></span> &gt; <span><a href="customer-confirm.php">入力確認</a></span> &gt; <span>会員登録完了</span>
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
  <section class="customer">
    <h3><span>入力確認</span></h3>
    <div class="customerInner">
      <div class="output">
        <?php
        if(isset($_SESSION['customers']['id'])){
          echo '<p>会員登録情報を更新しました。</p>';
        }else {
          echo '<p>会員登録が完了しました。</p>';
          echo '<p>ログインページへお進みください。</p>';
        }
        ?>
      </div>
      <p class="link_Btn"><a href="login.php">ログインページへすすむ</a></p>
      <p class="link_Btn"><a href="creditcard.php">クレジットカード登録へすすむ</a></p>
      <p class="link_Btn"><a href="purchase.php">購入確認ページへすすむ</a></p>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>