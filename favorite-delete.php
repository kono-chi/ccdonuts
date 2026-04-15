<?php session_start(); ?>
<?php 
$page_title = 'お気に入り';
require 'header.php';
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="login.php">ログイン</a></span> &gt; <span><a href="favorite.php">お気に入り一覧</a></span> &gt; <span>お気に入り削除</span>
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
  <section class="favorite">
    <h3><span>お気に入り削除</span></h3>
    <div class="favoriteInner">
      <div class="output">
      <?php
      echo '<p>お気に入りから削除しますか？</p>';
      echo '<div class="fav_detaleBtn_area">';
      echo '<p class="button noBtn"><a href="favorite.php">いいえ</a></p>';
      echo '<p class="button yesBtn"><a href="favorite-output.php?id=',$_REQUEST['id'],'">はい</a></p>';
      echo '</div>';
      ?>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>