<?php session_start(); ?>
<?php
$page_title = 'お気に入り';
require 'header.php';
?>
<?php
if (isset($_SESSION['customers'])) {
  $db = require 'app/db_config.php';
  $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
  $pdo = new PDO($dsn, $db['user'], $db['password']);
  
  $sql=$pdo->prepare('select * from favorite, products where customer_id=? and product_id=id');
  $sql->execute([$_SESSION['customers']['id']]);
  $result=$sql->fetchAll();

  //お気に入りDB(favorite)に商品の登録があるかどうか
  $sql=$pdo->prepare('select * from favorite where customer_id=?');
  $sql->execute([$_SESSION['customers']['id']]);
  $favorites = $sql->fetchAll();

  require 'app/products-input.php';
}
?>
<!-- カートページのHTML表示 -->
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span>お気に入り一覧</span>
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
  <section class="favorite">
    <h3><span>お気に入り一覧</span></h3>
    <div class="products container">
      <?php
      //カート内の商品情報を表示
      if(isset($_SESSION['customers'])){
        if (empty($favorites)) {
          echo '<p class="favorite_empty">お気に入り商品の登録がありません。</p>';
        }else {
          foreach ($result as $row) {
            renderItem($row, true);
          }
        } 
      } else {
        echo '<div class="favorite_messege">';
        echo '<p>お気に入りに商品を追加するには、<br>ログインしてください。</p>';
        echo '<p class="button"><a href="login.php">ログインする</a></p>';
        echo '</div>';
      }
      ?>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>