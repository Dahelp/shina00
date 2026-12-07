<?php

defined('BYPSHOP') or die('Access denied');

/* ===Распечатка массива=== */
function print_arr($arr){
    echo "<pre>";
    print_r($arr);
    echo "</pre>";
}
/* ===Распечатка массива=== */

/* ===Фильтрация входящих данных=== */
function clear($var){
    $var = mysql_real_escape_string(strip_tags($var));
	$var = htmlspecialchars($var);
    return $var;
}
/* ===Фильтрация входящих данных=== */

/* ===Редирект=== */
function redirect($http = false){
    if($http) $redirect = $http;
        else    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : PATH;
    header("Location: $redirect");
    exit;
}
/* ===Редирект=== */

/* ===Выход пользователя=== */
function logout(){
    unset($_SESSION['auth']);
}
/* ===Выход пользователя=== */

/* ===Добавление в корзину=== */
function addtocart($goods_id, $qty = 1){
    if(isset($_SESSION['cart'][$goods_id])){
        // если в массиве cart уже есть добавляемый товар
        $_SESSION['cart'][$goods_id]['qty'] += $qty;
        return $_SESSION['cart'];
    }else{
        // если товар кладется в корзину впервые
        $_SESSION['cart'][$goods_id]['qty'] = $qty;
        return $_SESSION['cart'];
    }
}
/* ===Добавление в корзину=== */

/* ===Удаление из корзины=== */
function delete_from_cart($id){
    if($_SESSION['cart']){
        if(array_key_exists($id, $_SESSION['cart'])){
            $_SESSION['total_quantity'] -= $_SESSION['cart'][$id]['qty'];
            $_SESSION['total_sum'] -= $_SESSION['cart'][$id]['qty'] * $_SESSION['cart'][$id]['price'];
            unset($_SESSION['cart'][$id]);
        }
    }
}
/* ===Удаление из корзины=== */

/* ===кол-во товара в корзине + защита от ввода несуществующего ID товара=== */
function total_quantity(){
    $_SESSION['total_quantity'] = 0;
    foreach($_SESSION['cart'] as $key => $value){
        if(isset($value['price'])){
            // если получена цена товара из БД - суммируем кол-во
            $_SESSION['total_quantity'] += $value['qty'];
        }else{
            // иначе - удаляем такой ID из сессиии (корзины)
            unset($_SESSION['cart'][$key]);
        }
    }
}
/* ===кол-во товара в корзине + защита от ввода несуществующего ID товара=== */

/* ===Постраничная навигация=== */
function pagination($page, $pages_count){
$route = $_GET['route'];
$uri = "".$_SERVER['REQUEST_URI']."";
$exp = explode("&", $uri);
$uri = current($exp); //myimage.jpg
    
    // формирование ссылок
    $back = ''; // ссылка НАЗАД
    $forward = ''; // ссылка ВПЕРЕД
    $startpage = ''; // ссылка В НАЧАЛО
    $endpage = ''; // ссылка В КОНЕЦ
    $page2left = ''; // вторая страница слева
    $page1left = ''; // первая страница слева
    $page2right = ''; // вторая страница справа
    $page1right = ''; // первая страница справа
    
    if($page > 1){
      $back = "<li><a class='page-numbers' href='{$route}.html?page=" .($page-1). "'>&lt;</a></li>";
    }
    if($page < $pages_count){
      $forward = "<li><a class='page-numbers' href='{$route}.html?page=" .($page+1). "'>&gt;</a></li>";
    }
    if($page > 3){
      $startpage = "<li><a class='page-numbers' href='{$route}.html?page=1'>&laquo;</a></li>";
    }
    if($page < ($pages_count - 2)){
      $endpage = "<li><a class='page-numbers' href='{$route}.html?page={$pages_count}'>&raquo;</a></li>";
    }
    if($page - 2 > 0){
      $page2left = "<li><a class='page-numbers' href='{$route}.html?page=" .($page-2). "'>" .($page-2). "</a></li>";
    }
    if($page - 1 > 0){
      $page1left = "<li><a class='page-numbers' href='{$route}.html?page=" .($page-1). "'>" .($page-1). "</a></li>";
    }
    if($page + 2 <= $pages_count){
      $page2right = "<li><a class='page-numbers' href='{$route}.html?page=" .($page+2). "'>" .($page+2). "</a></li>";
    }
    if($page + 1 <= $pages_count){
      $page1right = "<li><a class='page-numbers' href='{$route}.html?page=" .($page+1). "'>" .($page+1). "</a></li>";
    }
    
    // формируем вывод навигации
    echo '<div class="pagination-center pagination-row"><ul class="pagination">' .$startpage.$back.$page2left.$page1left.'<li class="active"><span><span class="page-numbers current">'.$page.'</span></span></li>'.$page1right.$page2right.$forward.$endpage. '</ul></div>';
}
/* ===Постраничная навигация=== */
