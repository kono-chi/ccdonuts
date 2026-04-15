<?php session_start(); ?>
<?php
$page_title = '購入確認';
require 'header.php';
?>
<?php
if(isset($_SESSION['customers'])){
  $db = require 'app/db_config.php';
  $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
  $pdo = new PDO($dsn, $db['user'], $db['password']);
  $sql=$pdo->prepare('select * from creditcard where customer_id=?');
  $sql->execute([$_SESSION['customers']['id']]);
  foreach ($sql as $row) {
    $creditcard_id=$row['id'];
    $card_bland=$row['card_bland'];
  }
}
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="cart.php">カート</a></span> &gt; <span>購入確認</span>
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
    <h3><span>ご購入確認</span></h3>
    <?php
    if(isset($_SESSION['customers'])){
      if(!empty($_SESSION['products'])) {
        echo '<form action="purchase-output.php" method="post" class="purchaseInner">';
        require 'app/getTotal.php';
        $_SESSION['total'] = getTotal($_SESSION['products']);
        require 'app/purchase-input.php';
        echo '<h4>お支払方法</h4>';
        if(empty($creditcard_id)) {
          echo '<div class="purchase_item payment">';
          echo '<p class=button><a href="creditcard.php">カード情報登録する</a></p>';
          echo '<p class="text">カード情報登録がまだのお客様はこちらへお進みください。</p>';
          echo '</div>';
        }else {
          echo '<div class="purchase_item">';
          echo '<dl>';
          echo '<dt>お支払い</dt>';
          echo '<dd>クレジットカード</dd>';
          echo '<input type="hidden" name="creditcard_id" value="',$creditcard_id,'">';
          echo '</dl>';
          echo '<dl>';
          echo '<dt>ブランド</dt>';
          echo '<dd>',$card_bland,'</dd>';
          echo '</dl>';
          echo '</div>';
          echo '<p class="link_Btn change"><a href="creditcard.php">お支払情報を変更する</a></p>';
          echo '<p class="button"><input type="submit" value="購入を確定する"></p>';
        }
        echo '</form>';
      }else {
        echo '<div class="purchaseInner">';
        echo '<div class="output">';
        echo '<p class="cart_login">ご購入予定の商品がありません。</p>';
        echo '</div>';
        echo '<p class="link_Btn"><a href="products.php">商品一覧ページへすすむ</a></p>';
        echo '</div>';
        
      }
      
    }else {
      echo '<div class="purchaseInner">';
      echo '<div class="output">';
      echo '<p class="cart_login">ご購入する商品の確認にはログインが必要です。</p>';
      echo '<p class="button"><a href="login.php">ログインする</a><p>';
      echo '</div>';
      echo '</div>';
    }
    ?>
  </section>
</main>
<?php require 'footer.php'; ?>