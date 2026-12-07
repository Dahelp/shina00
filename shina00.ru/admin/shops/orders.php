<?php

// получение количества необработанных заказов
$count_new_orders = count_new_orders();

switch($shop){
	case('orders'):
        // подтверждение заказа
        if(isset($_GET['confirm'])){
            $order_id = (int)$_GET['confirm'];
            if(confirm_order($order_id)){
              $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Статус заказа №{$order_id} успешно изменен.</div></div>";
            }else{
                $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Статус заказа №{$order_id} не удалось изменить. Возможно, заказа с таким номером нет или он уже подтвержден.</div></div>";
            }
            redirect("?shop=orders&status=0");
        }
        
        // удаление заказа
        if(isset($_GET['del_order'])){
            $order_id = (int)$_GET['del_order'];
            if(del_order($order_id)){
              $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Заказ удален.</div></div>";
            }else{
              $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка! Возможно этот заказ был уже удален.</div></div>";
            }
            redirect("?shop=orders");
        }
         $statusx = $_GET['status'];
         if($statusx > 0){
            $status = " WHERE orders.status = '$statusx'";
        }
        elseif($statusx === '0') {  $status = " WHERE orders.status = '0'";
        }
        else{
            $status = null;
        }

        // параметры для навигации
        $perpage = 20; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_orders($status); // общее кол-во заказов
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $orders = orders($status, $start_pos, $perpage);
    break;
    
    case('show_order'):
        $order_id = (int)$_GET['order_id'];
        $show_order = show_order($order_id);
        if($show_order[0]['status']){
            $state = "обработан";
        }else{
            $state = "не обработан";
        }
    break;

}

?>