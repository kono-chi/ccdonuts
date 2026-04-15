<?php session_start(); ?>
<?php require 'header.php'; ?>
<?php
$db = require 'app/db_config.php';
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
$pdo = new PDO($dsn, $db['user'], $db['password']);
$sql=$pdo->query('SELECT 
                p.id,
                p.name,
                p.price,
                p.is_new,
                SUM(pd.purchase_count) AS total_sales
              FROM purchase_detail pd
              JOIN products p ON pd.product_id = p.id
              GROUP BY p.id, p.name, p.price
              ORDER BY total_sales DESC
              LIMIT 6;');

?>
<main>
  <div class="username">
    <?php
    if (isset($_SESSION['customers'])) {
      echo htmlspecialchars($_SESSION['customers']['name']), '　様';
    }else {
      echo 'ようこそ　ゲスト様';
    }
    ?>
  </div>
  <div class="hero"></div>
  <div class="banner">
    <div class="banner_1"><a href="detail.php?id=5"><img src="images/banner_1.jpg" alt="新商品バナー"></a></div>
    <div class="banner_2"><a href="#"><img src="images/banner_2.jpg" alt="コラムバナー"></a></div>
    <div class="banner_3"><a href="products.php"><img src="images/banner_ProductList.jpg" alt="商品一覧ページへ移動"></a></div>
  </div>
  <div class="philosophy">
    <div class="title">
      <h2>Philosophy</h2>
      <p>私たちの信念</p>
    </div>
    <p class="text">"Creating Connections"<span>「ドーナツでつながる」</span></p>
  </div>
  <section class="ranking">
    <h3><span>人気ランキング</span></h3>
    <div class="container">
      <?php
      foreach ($sql->fetchAll() as $index => $row) {
        echo '<form action="app/cart-add.php" method="post" class="item">';
        echo '<p class="rank" id="rank',$index+1,'"><span>',$index+1,'</span></p>';
        echo '<div class="product_image">';
        echo '<a href="detail.php?id=',$row['id'],'"><img src="images/images_',$row['id'],'.jpg" alt="',$row['name'],'"></a>';
        if($row['is_new'] == 1){
          echo '<p class="newIcon"><img src="images/newIcon.svg"></p>';
        }
        echo '</div>';
        echo '<p class="name"><a href="detail.php?id=',$row['id'],'"><span>';
        if($row['is_new'] == 1){
          echo '【新作】';
        }
        echo '</span>',$row['name'],'</a></p>';
        echo '<input type="hidden" name="id" value="',$row['id'],'">';
        echo '<input type="hidden" name="name" value="',$row['name'],'">';
        echo '<input type="hidden" name="price" value="',$row['price'],'">';
        echo '<input type="hidden" name="count" min="1" value="1">';
        echo '<p class="price">税込 ￥<span>';
        echo number_format($row['price']);
        echo '</span></P>';
        echo '<p class="cartbutton"><input type="submit" value="カートに入れる"></p>';
        echo '</form>';
      }
      ?>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>