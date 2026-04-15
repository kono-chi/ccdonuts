<?php session_start(); ?>
<?php
$page_title = '商品一覧';
require 'header.php';
?>
<?php require 'app/products-input.php'; ?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span>商品一覧</span>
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
  <h3 class="product_title"><span>商品一覧</span></h3>
  <section class="productList">
    <h4>メインメニュー</h4>
    <div class="products container">
      <?php
      $sql=$pdo->query("select * from products where name not like '%セット%' and name not like '%ボックス%'");
      foreach ($sql as $row) {
        renderItem($row);
      }
      ?>
    </div>
  </section>
  <section class="productList">
    <h4>バラエティセット</h4>
    <div class="products container">
      <?php
      $sql=$pdo->query("select * from products where name like '%セット%' or name like '%ボックス%'");
      foreach ($sql as $row) {
        renderItem($row);
      }
      ?>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
 