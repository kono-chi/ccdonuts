<?php
//合計商品点数・小計の計算
function getTotal($products) {
  $totalCount = 0;
  $totalPrice = 0;

  foreach ($products as $product) {
    $totalCount += $product['count'];
    $totalPrice += $product['count']*$product['price'];
  }
  return [
    'count' => $totalCount,
    'price' => $totalPrice
  ];
}
?>