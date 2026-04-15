<?php session_start(); ?>
<?php require 'header.php'; ?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="login.php">ログイン</a></span> &gt; <span><a href="favorite.php">お気に入り一覧</a></span> &gt; <span>お気に入り削除完了</span>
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
    <h3><span>お気に入り削除完了</span></h3>
    <div class="favoriteInner">
      <div class="output">
      <?php
      if (isset($_SESSION['customers'])) {
      $db = require 'app/db_config.php';
      $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
      $pdo = new PDO($dsn, $db['user'], $db['password']);
      $sql=$pdo->prepare(
        'delete from favorite where customer_id=? and product_id=?');
      $sql->execute([$_SESSION['customers']['id'], $_REQUEST['id']]);
      echo '<p>お気に入りから商品を削除しました。</p>';
      }
      ?>
      </div>
      <p class="link_Btn"><a href="favorite.php">お気に入り一覧はこちら</a></p>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>