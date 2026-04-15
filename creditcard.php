<?php session_start(); ?>
<?php
$page_title = 'カード情報';
require 'header.php';
?>
<?php
//入力データを格納
$valid_name=$card_number=$card_bland=$valid_month=$valid_year=$security_code='';

//エラーメッセージをセッション
if (isset($_SESSION['errors'])) {
  $errors=$_SESSION['errors'];
  $valid_name=$_SESSION['creditcard']['valid_name'];
  $card_number=$_SESSION['creditcard']['card_number'];
  $card_bland=$_SESSION['creditcard']['card_bland'];
  $valid_month=$_SESSION['creditcard']['valid_month'];
  $valid_year=$_SESSION['creditcard']['valid_year'];
  $security_code=$_SESSION['creditcard']['security_code'];
}else if(isset($_SESSION['customers'])) {
  $db = require 'app/db_config.php';
  $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
  $pdo = new PDO($dsn, $db['user'], $db['password']);
  $sql=$pdo->prepare('select * from creditcard where customer_id=?');
  $sql->execute([$_SESSION['customers']['id']]);
  foreach ($sql as $row) {
    $valid_name=$row['valid_name'];
    $card_number=$row['card_number'];
    $card_bland=$row['card_bland'];
    $valid_month=$row['valid_month'];
    $valid_year=$row['valid_year'];
  }
  
}

//表示後にエラーデータは消す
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
    <a href="index.php">TOP</a> &gt; <span><a href="cart.php">カート</a></span> &gt; <span><a href="purchase.php">購入確認</a></span> &gt; <span>カード情報</span>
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
    <h3><span>カード情報登録</span></h3>
    <?php
    if(isset($_SESSION['customers'])){
      echo '<form action="app/creditcard-check.php" method="post" class="creditcardInner">';
      echo '<label>お名前<span class="must">（必須）</span><br><input type="text" name="valid_name" value="',$valid_name,'"></label>';
      if(isset($errors)){errorMessage($errors, 'valid_name');}
      echo '<label>カード番号<span class="must">（必須）</span><br><input type="text" name="card_number" value="',$card_number,'"></label>';
      if(isset($errors)){errorMessage($errors, 'card_number');}
      echo '<label>カード会社<span class="must">（必須）</span></label>
            <div class="card">
              <label class="card_bland"><input type="radio" name="card_bland" value="JCB">JCB</label>
              <label class="card_bland"><input type="radio" name="card_bland" value="Visa">Visa</label>
              <label class="card_bland"><input type="radio" name="card_bland" value="Mastercard">Mastercard</label>
            </div>';
      if(isset($errors)){errorMessage($errors, 'card_bland');}     
      echo '<label>有効期限<span class="must">（必須）</span><br>
            <div class="card">
              <input type="text" name="valid_month" value="',$valid_month,'"><span class="month">月</span>
            </div>';
      if(isset($errors)){errorMessage($errors, 'valid_month');}
      echo '<div class="card">
              <input type="text" name="valid_year" value="',$valid_year,'"><span class="year">年
            </span></label>
            </div>';
      if(isset($errors)){errorMessage($errors, 'valid_year');}
      echo '<label>セキュリティコード<span class="must">（必須）</span><br><input type="password" name="security_code" value="',$security_code,'"></label>';
      if(isset($errors)){errorMessage($errors, 'security_code');}
      echo '<p class="confirmBtn button"><input type="submit" value="入力確認する"></p>';
      echo '</form>';
    }else {
      echo '<div class="creditcardInner">';
      echo '<div class="output">';
      echo '<p class="cart_login">クレジットカード登録にはログインが必要です。</p>';
      echo '<p class="button"><a href="login.php">ログインする</a><p>';
      echo '</div>';
      echo '</div>';
    }
    ?>
    
  </section>
</main>
<?php require 'footer.php'; ?>