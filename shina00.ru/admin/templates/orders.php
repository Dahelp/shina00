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
 Файл: orders.php
-----------------------------------------------------
 Назначение: админпанель -> Заказы
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Заказы</h1></div>
    <div class="admin_mn">
        <a href="?shop=orders" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<div class="admin_options"><a href="?shop=orders&status=0">Новые заказы</a> | <a href="?shop=orders&status=1">Обработанные заказы</a></div>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}

$sumbit_vibr = $_POST['sumbit_vibr'];
$vibr_sumbit = $_POST['vibr_sumbit'];

if ($sumbit_vibr) {

    $checkbox  = $_POST["checkbox"]; 
    $col = 0;

       foreach  ($checkbox as $numbid) {            

       $col  = $col + 1;

    if ($vibr_sumbit == 1) {

 	$sql = mysql_query("DELETE FROM orders WHERE `order_id` = '$numbid'");
    $sql = mysql_query("DELETE FROM zakaz_tovar WHERE `orders_id` = '$numbid'");
	
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные заказы удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"\">";       
 
    }

  }
}
?>
<?php if($orders): ?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Заказы:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th class="tdz_1">№ заказа</th>
        <th class="tdz_3">Покупатель</th>
        <th class="tdz_3">Дата</th>
        <th class="tdz_3">Просмотр</th>
    </tr>
<?php foreach($orders as $item): ?>
<tr class="cont_td_znach" <?php 
 
if($item['status'] == 0) { echo "id='td_main_3'"; }
else { echo "id='td_main_2'";} ?> >
    
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['order_id']?>"></td>
    <td class="tdz_1"><?=$item['order_id']?></td>
    <td class="tdz_3"><?=htmlspecialchars($item['name'])?></td>
    <td class="tdz_3"><?=$item['date']?></td>
    <td class="tdz_3"><a href="?shop=show_order&amp;order_id=<?=$item['order_id']?>" class="bt_edit">Просмотр</a></td></tr>
<?php endforeach; ?>
</table>
  </div>
  </div> <!-- .content -->
  <div class="cont_btn">
  <div class="vibr_admin"><div class="admin_imgvibr"><img src="<?=ADMIN_TEMPLATE?>images/str_up.png" width="30" height="20" border="0"></div>
      <div class="admin_vibr">
            <select name="vibr_sumbit">
               <option value="1">Удалить выбранные позиции</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) pagination($page, $pages_count); ?>
<?php else: ?>
<div class="error">Нет необработанных заказов</div>
<?php endif; ?>

	</div> <!-- .content -->