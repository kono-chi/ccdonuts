<?php session_start(); ?>
<?php
$page_title = 'ログイン';
require 'header.php';
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span>ログイン</span>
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
  <section class="login">
    <h3><span>ログイン</span></h3>
    <div class="loginInner">
      <?php
      //ログインしていない場合
      if(!isset($_SESSION['customers'])){
        echo '<form action="login-output.php" method="post" class="login_info">';
        echo '<label class="user_mail">メールアドレス<br><input type="email" name="mail"></label>';
        echo '<label class="user_password">パスワード<br><input type="password" name="password"></label>';
        echo '<p class="loginBtn button"><input type="submit" value="ログインする"></p>';
        echo '</form>';
        echo '<p class="link_Btn"><a href="customer.php">会員登録はこちら</a></p>';
      }else { //ログインしている場合
        echo '<div class="login_info">';
        echo '<p>すでにログインしています。</p>';
        echo '<p class="logoutBtn button"><a href="logout.php">ログアウトする</a></p>';
        echo '</div>';
        echo '<p class="link_Btn"><a href="customer.php">会員情報を変更する</a></p>';
        echo '<p class="link_Btn"><a href="favorite.php">お気に入り一覧はこちら</a></p>';
      }
      ?>
    </div>
</section>
</main>
<?php require 'footer.php'; ?>