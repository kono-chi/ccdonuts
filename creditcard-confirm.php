<?php session_start(); ?>
<?php
$page_title = 'カード情報';
require 'header.php';
?>
<?php
$creditcard = $_SESSION['creditcard'];
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="cart.php">カート</a></span> &gt; <span><a href="purchase.php">購入確認</a></span> &gt; <span><a href="creditcard.php">カード情報</a></span> &gt; <span>情報確認</span>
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
  <section class="creditcard">
    <h3><span>入力情報確認</span></h3>
    <form action="creditcard-output.php" method="post" class="creditcardInner">
      <?php
      echo '<dl>';
      echo '<dt>お名前</dt>';
      echo '<dd>',$creditcard['valid_name'],'</dd>';
      echo '<input type="hidden" name="valid_name" value="',$creditcard['valid_name'],'">';
      echo '<dt>カード番号</dt>';
      echo '<dd>',$creditcard['card_number'],'</dd>';
      echo '<input type="hidden" name="card_number" value="',$creditcard['card_number'],'">';
      echo '<dt>カード会社</dt>';
      echo '<dd>',$creditcard['card_bland'],'</dd>';
      echo '<input type="hidden" name="card_bland" value="',$creditcard['card_bland'],'">';
      echo '<dt>有効期限</dt>';
      echo '<dd><p class="card_date">',$creditcard['valid_month'],'</p><span>月</span></dd>';
      echo '<input type="hidden" name="valid_month" value="',$creditcard['valid_month'],'">';
      echo '<dd><p class="card_date">',$creditcard['valid_year'],'</p><span>年</span></dd>';
      echo '<input type="hidden" name="valid_year" value="',$creditcard['valid_year'],'">';
      echo '<dt>セキュリティコード</dt>';
      echo '<dd>',$creditcard['security_code'],'</dd>';
      echo '<input type="hidden" name="security_code" value="',$creditcard['security_code'],'">';
      echo '</dl>';
      ?>
      <p class="signUpBtn button"><input type="submit" value="登録する"></p>
    </form>
  </section>
<?php require 'footer.php'; ?>