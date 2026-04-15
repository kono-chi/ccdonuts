<?php session_start(); ?>
<?php
$page_title = 'お気に入り';
require 'header.php';
?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="products.php">商品一覧</a></span> &gt; <span>お気に入り登録</span>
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
    <h3><span>お気に入り登録</span></h3>
    <div class="favoriteInner">
      <div class="output">
        <?php
        if(isset($_SESSION['customers'])) {
          $sql=$pdo->prepare('select * from favorite where customer_id=? and product_id=?');
          $sql->execute([$_SESSION['customers']['id'],$_REQUEST['id']]);
          if(!$sql->fetch()) {
            $sql=$pdo->prepare('insert into favorite values(?,?)');
            $sql->execute([$_SESSION['customers']['id'],$_REQUEST['id']]);
            echo '<p>お気に入りに商品を追加しました。</p>';
          }else {
            echo '<p>すでにお気に入りに登録されています。</p>';
          }
        }else {
          echo '<p>お気に入りに商品を追加するには、<br>ログインしてください。</p>';
          echo '<p class="button"><a href="login.php">ログインする</a></p>';
        }
        ?>
      </div>
      <p class="link_Btn"><a href="favorite.php">お気に入り一覧はこちら</a></p>
      <p class="link_Btn"><a href="products.php">商品一覧ページへすすむ</a></p>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>