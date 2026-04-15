<?php session_start(); ?>
<?php
if (isset($_SESSION['customers'])) {
  // カート削除
  unset($_SESSION['products']);
  unset($_SESSION['customers']);
}
?>
<?php
$page_title = 'ログアウト';
require 'header.php';
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span>ログアウト完了</span>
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
    <h3><span>ログアウト完了</span></h3>
    <div class="loginInner">
      <div class="login_info">
      <?php
      if (!isset($_SESSION['customers'])) {
        echo 'ログアウトしました。';
      }
      ?>
      </div>
      <p class="link_Btn"><a href="index.php">TOPページへもどる</a></p>
    </div>
</section>
</main>
<?php require 'footer.php'; ?>