<?php
//日付取得
date_default_timezone_set('Japan');
$purchase_date = date('Y-m-d H:i:s');

echo '<h4>ご購入商品</h4>';
foreach ($_SESSION['products'] as $id => $product){
  echo '<div class="purchase_item">';
  echo '<dl>';
  echo '<dt>商品名</dt>';
  echo '<dd>',$product['name'],'</dd>';
  echo '</dl>';
  echo '<dl>';
  echo '<dt>数量</dt>';
  echo '<dd>',$product['count'],'個</dd>';
  echo '</dl>';
  echo '<dl>';
  echo '<dt>金額</dt>';
  echo '<dd>税込 ¥',number_format($product['price']),'</dd>';
  echo '</dl>';
  echo '</div>';
}
echo '<div class="purchase_item total">';
echo '<dl>';
echo '<dt>合計数量</dt>';
echo '<dd>',$_SESSION['total']['count'],'個</dd>';
echo '</dl>';
echo '<dl>';
echo '<dt>合計金額</dt>';
echo '<dd>税込 ¥',number_format($_SESSION['total']['price']),'</dd>';
echo '</dl>';
echo '</div>';
echo '<p class="link_Btn change"><a href="cart.php">商品内容を変更する</a></p>';
echo '<h4>お届け先</h4>';
echo '<div class="purchase_item">';
echo '<dl>';
echo '<dt>お名前</dt>';
echo '<dd>',$_SESSION['customers']['name'],'</dd>';
echo '</dl>';
echo '<dl>';
echo '<dt>郵便番号</dt>';
echo '<dd>',$_SESSION['customers']['postcode_a'],'-',$_SESSION['customers']['postcode_b'],'</dd>';
echo '</dl>';
echo '<dl>';
echo '<dt>住所</dt>';
echo '<dd>',$_SESSION['customers']['address'],'</dd>';
echo '</dl>';
echo '</div>';
echo '<p class="link_Btn change"><a href="customer.php">会員情報を変更する</a></p>';
echo '<input type="hidden" name="purchase_date" value="',$purchase_date,'">';
?>