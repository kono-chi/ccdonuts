<?php session_start(); ?>
<?php 
$page_title = 'カート';
require 'header.php';
?>
<?php
require 'app/getTotal.php';
if(isset($_SESSION['products'])){
  $getTotal = getTotal($_SESSION['products']);
}

//合計商品点数・小計の表示関数
function cartSummary($getTotal){
  echo '<p>現在　商品',$getTotal['count'],'点</p>';
  echo '<p>ご注文小計：税込 <span>￥',number_format($getTotal['price']),'</span></p>';
  echo '<p class="purchase_inputBtn"><a href="purchase.php">購入確認へ進む</a></p>';
}
?>
<!-- カートページのHTML表示 -->
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt;
    <span>カート</span>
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
  <section class="cart">
    <div class="cart_total">
      <?php
      //合計商品点数・小計の表示
      if(!isset($_SESSION['customers'])){
        echo '<p class="cart_login">カートをご利用いただくにはログインが必要です。<br>ログインしてお買い物をお楽しみください。</p>';
        echo '<p class="button"><a href="login.php">ログインする</a><p>';

      }else if(!empty($_SESSION['products'])){
        cartSummary($getTotal);
      }else {
        echo '<p class="cart_empty">現在カートに商品はありません。</p>';
      }
      ?>
    </div>
    <?php
    //カート内の商品情報を表示
    if(!empty($_SESSION['products']) && isset($_SESSION['customers'])){
      foreach ($_SESSION['products'] as $id=>$product){
        echo '<div class="cart_product">';
        echo '<p class="images"><img src="images/images_',$id,'.jpg" alt="',$product['name'],'">';
        echo '<form action="app/cart-update.php" method="post">';
        echo '<input type="hidden" name="id" value="', $id, '">';
        echo '<p class="name">',$product['name'],'</p>';
        echo '<div class="cartInner">';
        echo '<p class="price">税込 ￥',number_format($product['price']),'</p>';
        echo '<p class="count"><span>数量</span><input type="number" name="count" min="1" value="',$product['count'],'"><span>個</span></p>';
        echo '</div>';
        echo '<p class="updateBtn"><input type="submit" value="再計算"></p>';
        echo '<p class="deleteBtn"><a href="app/cart-delete.php?id=',$id,'">削除する</a></p>';
        echo '</form>';
        echo '</div>';
      }
      echo '<div class="cart_total">';
      cartSummary($getTotal);
      echo '</div>';
    }
    if(isset($_SESSION['customers'])){
      echo '<p class="continueBtn"><a href="products.php">買い物を続ける</a></p>';
    }
    ?>
  </section>
</main>
<?php require 'footer.php'; ?>