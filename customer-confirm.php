<?php session_start(); ?>
<?php
$page_title = '会員登録';
require 'header.php';
?>
<?php
$customer = $_SESSION['customer'];
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="login.php">ログイン</a></span> &gt; <span><a href="customer.php">会員登録</a></span> &gt; <span>入力確認</span>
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
    <h3><span>入力確認</span></h3>
    <form action="customer-output.php" method="post" class="customerInner">
      <?php
      echo '<dl>';
      echo '<dt>お名前</dt>';
      echo '<dd>',$customer['name'],'</dd>';
      echo '<input type="hidden" name="name" value="',$customer['name'],'">';
      echo '<dt>お名前（フリガナ）</dt>';
      echo '<dd>',$customer['furigana'],'</dd>';
      echo '<input type="hidden" name="furigana" value="',$customer['furigana'],'">';
      echo '<dt>郵便番号</dt>';
      echo '<dd>',$customer['postcode_a'].$customer['postcode_b'],'</dd>';
      echo '<input type="hidden" name="postcode_a" value="',$customer['postcode_a'],'">';
      echo '<input type="hidden" name="postcode_b" value="',$customer['postcode_b'],'">';
      echo '<dt>住所</dt>';
      echo '<dd>',$customer['address'],'</dd>';
      echo '<input type="hidden" name="address" value="',$customer['address'],'">';
      echo '<dt>メールアドレス</dt>';
      echo '<dd>',$customer['mail'],'</dd>';
      echo '<input type="hidden" name="mail" value="',$customer['mail'],'">';
      echo '<dt>メールアドレス確認用</dt>';
      echo '<dd>',$customer['mail_confirm'],'</dd>';
      echo '<dt>パスワード</dt>';
      echo '<dd>',$customer['password'],'</dd>';
      echo '<input type="hidden" name="password" value="',$customer['password'],'">';
      echo '<dt>パスワード確認用</dt>';
      echo '<dd>',$customer['password_confirm'],'</dd>';
      echo '</dl>';
      ?>
      <p class="signUpBtn button"><input type="submit" value="登録する"></p>
    </form>
  </section>
<?php require 'footer.php'; ?>