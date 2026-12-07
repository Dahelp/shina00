<?php
/*
=====================================================
 BYPCMS - Система управления сайтом
-----------------------------------------------------
 http://www.bypcms.ru/
-----------------------------------------------------
 Copyright (c) 2011
=====================================================
 Данный код защищен авторскими правами
=====================================================
 Файл: show_order.php
-----------------------------------------------------
 Назначение: админпанель -> Просмотр заказа
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Заказы:</h1></div>
    <div class="admin_mn">
        <a href="?shop=orders" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<div class="admin_options"><a href="?shop=orders&status=0">Новые заказы</a> | <a href="?shop=orders&status=1">Обработанные заказы</a></div>

<?php if($show_order): ?>

<div class="cont_table">
<div class="cont_th"><span>Заказ № <?=$order_id?> (<?=$state?>)</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th>№</th>
        <th class="tdz_3">Название товара</th>
        <th class="tdz_3">Цена</th>
        <th class="tdz_3">Количество</th>
    </tr>
<?php $i = 1; $total_sum = 0; ?>
<?php foreach($show_order as $item): ?>
    <tr class="cont_td_znach">
        <td class="tdz_1"><?=$i?></td>
        <td class="tdz_3"><?=$item['name']?></td>
        <td class="tdz_3"><?=$item['price']?></td>
        <td class="tdz_3"><?=$item['quantity']?></td>
    </tr>
<?php $i++; $total_sum += $item['price'] * $item['quantity']; ?>
<?php endforeach; ?>
</table>
</div>
</div>
<br /><br />
Общая цена заказа: <span style="color:#e35a0f;"><?=$total_sum?></span><br />
Дата заказа: <span style="color:#e35a0f;"><?=$item['date']?></span><br />
Способ доставки: <span style="color:#e35a0f;">
<?php $sqld = mysql_query("SELECT*FROM orders, dostavka WHERE dostavka.dostavka_id = orders.dostavka_id AND orders.order_id='$order_id'");
      $ds = mysql_fetch_array($sqld);
	  echo "".$ds["dostavka_name"]."";
 ?></span></h3><br /><br />

<div class="cont_table">
<div class="cont_th"><span>Данные покупателя:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_3">ФИО</th>
        <th class="tdz_3">Email</th>
        <th class="tdz_3">Примечание</th>
    </tr>
    <tr class="cont_td_znach">
        <td class="tdz_3"><?=htmlspecialchars($item['customer'])?></td>
        <td class="tdz_3"><?=htmlspecialchars($item['email'])?></td>
        <td class="tdz_3"><?=htmlspecialchars($item['prim'])?></td>
    </tr>
</table>
</div>
</div>
<p class="bt_inf">
<?php if($show_order[0]['status'] == 0): ?>
<a href="?view=orders&amp;confirm=<?=$order_id?>"><input type="submit" value="Подтвердить заказ"></a> 
<?php endif; ?> 
<a href="?view=orders&amp;del_order=<?=$order_id?>"><input type="submit" value="Удалить заказ"></a>
</p>

<?php else: ?>
<div class="error">Заказа с таким номером нет</div>
<?php endif; ?>
	</div> <!-- .content -->