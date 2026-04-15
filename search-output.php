<?php session_start(); ?>
<?php
$page_title = '検索';
require 'header.php'; ?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
$sql=$pdo->prepare('select * from products where name like ?');
$sql->execute(['%'.$_REQUEST['keyword'].'%']);
$result=$sql->fetchAll();

require 'app/products-input.php';
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span>検索結果</span>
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
  <section class="serch_result">
    <?php
    echo '<h3><span>「',$_REQUEST['keyword'],'」の検索結果</span></h3>';
    echo '<div class="products container">';
    if(empty($result)){
      echo '<p class="search_empty">該当する商品はありませんでした。</p>';
    }else {
      foreach ($result as $row) {
        renderItem($row);
      }
    }
    echo '</div>';
    ?>
  </section>
</main>
<?php require 'footer.php'; ?>