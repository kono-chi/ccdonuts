'use strict';

$(document).ready(function(){
  //ドロワーメニューの開閉
  $('.menu-openBtn').on('click',function(){
    $('.drawerMenu').addClass('active');
    $(this).addClass('activebtn');
  });
  $('.menu-closeBtn').on('click',function(){
    $('.drawerMenu').removeClass('active');
    $('.menu-openBtn').removeClass('activebtn');
  });

  //お気に入り登録
  $('.heart').on('click',function(){
    $(this).addClass('active');
  });
});