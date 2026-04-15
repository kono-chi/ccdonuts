<?php session_start(); ?>
<?php
$page_title = '購入確認';
require 'header.php';
?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
$purchase_id=1;
foreach($pdo->query('select max(id) from purchase')as $row){
  $purchase_id=$row['max(id)']+1;
}
$sql=$pdo->prepare('insert into purchase values(?,?)');
if ($sql->execute([$purchase_id,$_SESSION['customers']['id']])) {
  foreach ($_SESSION['products'] as $product_id=>$product){
    $sql=$pdo->prepare('insert into purchase_detail values(?,?,?,?)');
    $sql->execute([$purchase_id, $product_id, $product['count'],$_REQUEST['purchase_date']]);
  }
  unset($_SESSION['products']);
  $sql=$pdo->prepare('insert into payment values(?,?)');
  $sql->execute([$purchase_id, $_REQUEST['creditcard_id']]);
}
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="cart.php">カート</a></span> &gt; <span><a href="purchase.php">購入確認</a></span> &gt; <span>購入完了</span>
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
  <section class="purchase">
    <h3><span>カード情報登録完了</span></h3>
    <div class="purchaseInner">
      <div class="output">
        <?php
        echo '<p>ご購入いただきありがとうございました。</p>';
        echo '<p>今後ともご愛顧の程、宜しくお願いいたします。</p>';
        ?>
      </div>
      <p class="link_Btn"><a href="index.php">TOPページへすすむ</a></p>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>