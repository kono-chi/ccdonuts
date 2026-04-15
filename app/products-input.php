<?php
  //DBから商品情報を読み取り・表示
  $db = require 'db_config.php';
  $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
  $pdo = new PDO($dsn, $db['user'], $db['password']);
  function renderItem($row, $isFavorite = false) {
  echo '<form action="app/cart-add.php" method="post" class="item">';
  echo '<div class="product_image">';
  echo '<a href="detail.php?id=',$row['id'],'"><img src="images/images_',$row['id'],'.jpg" alt="',$row['name'],'"></a>';
  if($row['is_new'] == 1){
    echo '<p class="newIcon"><img src="images/newIcon.svg"></p>';
  }
  echo '</div>';
  echo '<input type="hidden" name="id" value="', $row['id'], '">';
  echo '<input type="hidden" name="name" value="', $row['name'], '">';
  echo '<input type="hidden" name="price" value="', $row['price'], '">';
  echo '<input type="hidden" name="count" min="1" value="1">';
  echo '<p class="name"><a href="detail.php?id=',$row['id'],'"><span>';
  if($row['is_new'] == 1){
    echo '【新作】';
  }
  echo '</span>',$row['name'],'</a></p>';
  echo '<p class="price">税込 ￥<span>',number_format($row['price']),'</span></p>';
  echo '<p class="cartbutton"><input type="submit" value="カートに入れる"></p>';
  // お気に入り削除ボタンの追加
  if ($isFavorite) {
    echo '<a href="favorite-delete.php?id='.$row['id'].'" class="fav_deleteBtn"><span></span></a>';
  }

  echo '</form>';
}
?>