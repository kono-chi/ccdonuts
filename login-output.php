<?php session_start(); ?>
<?php
  unset($_SESSION['products']);
  unset($_SESSION['customers']);
  $db = require 'app/db_config.php';
  $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
  $pdo = new PDO($dsn, $db['user'], $db['password']);
  $sql=$pdo->prepare('select * from customers where mail=? and password=?');
  $sql->execute([$_REQUEST['mail'],$_REQUEST['password']]);
  foreach ($sql as $row) {
    $_SESSION['customers']=[
      'id'=>$row['id'],'name'=>$row['name'],'furigana'=>$row['furigana'],
      'postcode_a'=>$row['postcode_a'],'postcode_b'=>$row['postcode_b'],
      'address'=>$row['address'],'mail'=>$row['mail'],'password'=>$row['password']
    ];
  }
?>
<?php
$page_title = 'ログイン';
require 'header.php';
?>
<main>
  <div class="breadcrumb">
    <a href="index.php">TOP</a> &gt; <span><a href="login.php">ログイン</a></span> &gt; <span>ログイン完了</span>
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
    <h3><span>ログイン完了</span></h3>
    <div class="loginInner">
      <div class="output">
        <?php
        if(isset($_SESSION['customers'])){
          echo '<p>ログインが完了しました。</p>';
          echo '<p>引き続きお楽しみください。</p>';
        }else if(empty($_REQUEST['mail'])||empty($_REQUEST['password'])){
          echo '<p>メールアドレスまたはパスワード</p>';
          echo '<p>を入力してください。</p>';
        }
        else {
          echo '<p>メールアドレスまたはパスワードが違います。</p>';
        }
        ?>
      </div>
      <p class="link_Btn"><a href="purchase.php">購入確認ページへすすむ</a></p>
      <p class="link_Btn"><a href="index.php">TOPページへもどる</a></p>
    </div>
  </section>
  <?php require 'footer.php'; ?>