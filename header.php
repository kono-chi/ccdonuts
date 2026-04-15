<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>
  <?php
  if (isset($page_title)) {
    echo htmlspecialchars($page_title) . " | C.C.Donuts";
  } else {
    echo "C.C.Donuts";
  }
  ?>
  </title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="common/reset.css">
  <link rel="stylesheet" href="styles/style.css">
</head>
<body>
  <header>
    <h1 class="headerLogo">
      <a href="index.php"><img src="images/logo.svg" alt="C.C.Donutsロゴ"></a>
    </h1>
    <nav class="navIcon">
      <div class="heartIcon">
        <a href="favorite.php">
          <img src="images/heart_navIcon.svg" alt="お気に入りページへ移動">
          <p>お気に入り
          </p>
        </a> 
      </div>
      <div class="loginIcon">
          <?php
          if (isset($_SESSION['customers'])) {
            echo '<a href="logout.php">';
            echo '<img src="images/logoutIcon.svg" alt="ログアウトページへ移動">';
            echo '<p>ログアウト</p>';
            echo '</a>';
          }else {
            echo '<a href="login.php">';
            echo '<img src="images/loginIcon.svg" alt="ログインページへ移動">';
            echo '<p>ログイン</p>';
            echo '</a>';
          }
          ?>
      </div>
      <div class="cartIcon ">
        <a href="cart.php">
          <img src="images/cartIcon.svg" alt="カートページへ移動">
          <p>カート
          </p>
        </a>                  
      </div>
    </nav>
    <button class="menu-openBtn"><span></span></button>
    <div class="drawerMenu">
      <img src="images/logo.svg" alt="C.C.Donutsロゴ">
      <ul class="menu">
        <li><a href="index.php">TOP</a></li>
        <li><a href="products.php">商品一覧</a></li>
        <li><a href="favorite.php">お気に入り一覧</a></li>
        <li><a href="#">よくある質問</a></li>
        <li><a href="#">問い合わせ</a></li>
        <li><a href="#">当サイトのポリシー</a></li>
      </ul>
      <button class="menu-closeBtn"><span></span></button>
    </div>
    <div class="search">
      <form action="search-output.php" method="post">
        <button type="submit"><img src="images/searchIcon.svg" alt="検索"></button>
        <input type="text" name="keyword">
      </form>
    </div>
  </header>