<?php session_start(); ?>
<?php
$page_title = 'ログアウト';
require 'header.php';
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span>ログアウト</span>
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
    <h3><span>ログアウト</span></h3>
    <div class="loginInner">
      <div class="login_info">
        <p>ログアウトしますか？</p>
        <div class="logout_Btn_area">
          <p class="button noBtn"><a href="index.php">いいえ</a></p>
          <p class="button yesBtn"><a href="logout-output.php">はい</a></p>
        </div>
      </div>
      <p class="link_Btn"><a href="index.php">TOPページへもどる</a></p>
    </div>
</section>
</main>
<?php require 'footer.php'; ?>