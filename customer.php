<?php session_start(); ?>
<?php
$page_title = '会員登録';
require 'header.php';
?>
<?php
//入力データを格納
$name=$furigana=$postcode_a=$postcode_b=$address=$mail=$password='';

//エラーメッセージをセッション
if (isset($_SESSION['errors'])) {
  $errors = $_SESSION['errors'];
  $name=$_SESSION['customer']['name'];
  $furigana=$_SESSION['customer']['furigana'];
  $postcode_a=$_SESSION['customer']['postcode_a'];
  $postcode_b=$_SESSION['customer']['postcode_b'];
  $address=$_SESSION['customer']['address'];
  $mail=$_SESSION['customer']['mail'];
  $password=$_SESSION['customer']['password'];
}else if(isset($_SESSION['customers'])) {
  $name=$_SESSION['customers']['name'];
  $furigana=$_SESSION['customers']['furigana'];
  $postcode_a=$_SESSION['customers']['postcode_a'];
  $postcode_b=$_SESSION['customers']['postcode_b'];
  $address=$_SESSION['customers']['address'];
  $mail=$_SESSION['customers']['mail'];
}
//表示後にエラーデータは消す
unset($_SESSION['errors'],$_SESSION['customer']);
//エラーメッセージを表示
function errorMessage($errors, $field) {
  if(isset($errors[$field])){
    echo '<p class="error">',$errors[$field],'</p>';
  }
}
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="login.php">ログイン</a></span> &gt; <span>会員登録</span>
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
  <section class="customer">
    <h3><span>会員登録</span></h3>
    <form action="app/customer-check.php" method="post" class="customerInner">
      <?php
      echo '<label>お名前<span class="must">（必須）</span><br><input type="text" name="name" value="',$name,'"></label>';
      if(isset($errors)){errorMessage($errors, 'name');}
      echo '<label>お名前（フリガナ）<span class="must">（必須）</span><br><input type="text" name="furigana" value="',$furigana,'"></label>';
      if(isset($errors)){errorMessage($errors, 'furigana');}
      echo '<label>郵便番号<span class="must">（必須）</span><br>
              <input type="text" name="postcode_a" value="',$postcode_a,'">
              <input type="text" name="postcode_b" value="',$postcode_b,'">
            </label>';
      if(isset($errors)){errorMessage($errors, 'postcode');}
      echo '<label>住所<span class="must">（必須）</span><br><input type="text" name="address" value="',$address,'"></label>';
      if(isset($errors)){errorMessage($errors, 'address');}
      echo '<label>メールアドレス<span class="must">（必須）</span><br><input type="email" name="mail" value="',$mail,'"></label>';
      if(isset($errors)){errorMessage($errors, 'mail');}
      echo '<label>メールアドレス確認用<span class="must">（必須）</span><br><input type="email" name="mail_confirm"></label>';
      if(isset($errors)){errorMessage($errors, 'mail_confirm');}
      echo '<label>パスワード<span class="must">（必須）</span><br><span class="rule">半角英数字8文字以上20文字以内で入力してください。※記号の使用はできません</span><br><input type="password" name="password" value="',$password,'"></label>';
      if(isset($errors)){errorMessage($errors, 'password');}
      echo '<label>パスワード確認用<span class="must">（必須）</span><br><input type="password" name="password_confirm"></label>';
      if(isset($errors)){errorMessage($errors, 'password_confirm');}
      ?>
      <p class="confirmBtn button"><input type="submit" value="入力確認する"></p>
    </form>
  </section>
</main>
<?php require 'footer.php'; ?>