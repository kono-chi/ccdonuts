<?php session_start(); ?>
<?php
$page_title = '商品一覧';
require 'header.php';
?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);

//商品取得
$sql=$pdo->prepare('select * from products where id=?');
$sql->execute([$_REQUEST['id']]);
$product = $sql->fetchAll();

if (isset($_SESSION['errors'])) {
  $errors = $_SESSION['errors'];
}
unset($_SESSION['errors']);
//エラーメッセージを表示
function errorMessage($errors, $field) {
  if(isset($errors[$field])){
    echo '<p class="error">',$errors[$field],'</p>';
  }
}
?>

<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt;
    <span><a href="products.php">商品一覧</a></span> &gt;
    <span><?= htmlspecialchars($product[0]['name']) ?></span>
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
  <section class="detail">
    <?php
    foreach ($product as $row){
      echo '<p class="product_img"><img src="images/images_',$row['id'],'.jpg" alt="',$row['name'],'"></p>';
      echo '<form action="app/cart-add.php" method="post">';
      echo '<p class="name"><span>';
      if($row['is_new'] == 1){
        echo '【新作】';
      }
      echo '</span>',$row['name'],'</p>';
      echo '<p class="introduction">',$row['introduction'],'</p>';
      echo '<p class="price">税込 ￥<span>',number_format($row['price']),'</span></p>';
      echo '<input type="hidden" name="id" value="', $row['id'], '">';
      echo '<input type="hidden" name="name" value="', $row['name'], '">';
      echo '<input type="hidden" name="price" value="', $row['price'], '">';
      echo '<div class="detailInner">';
      echo '<p class="count"><input type="number" name="count" min="1"><span>個</span></p>';
      echo '<p class="cartbutton"><input type="submit" value="カートに入れる"></p>';
      echo '<p class="heart"><a href="favorite-insert.php?id=',$row['id'],'"><img src="images/favoriteIcon.svg" alt="お気に入りアイコン"></a></p>';
      echo '</div>';
      if(isset($errors)){errorMessage($errors, 'product_count');}
      echo '</form>';
    }
    ?>
  </section>
</main>
<?php require 'footer.php'; ?>