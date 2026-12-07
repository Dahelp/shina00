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
 Файл: callback.php
-----------------------------------------------------
 Назначение: админпанель -> Заказы обратного звонка
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Обратный звонок</h1></div>
    <div class="admin_mn">
        <a href="?plag=callback" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<div class="admin_options"><a href="?plag=callback&status=show">Новые</a> | <a href="?plag=callback&status=hide">Обработанные</a> | <a href="?plag=callback&status=lock">Заблокированные</a></div>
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

 	    $sql = mysql_query("DELETE FROM callback WHERE `callback_id` = '$numbid'");
	
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Выбранные заказы обратного звонка удалены</div></div>";
        echo "<meta http-equiv=refresh content=0 url=\"?plag=callback\">";
 
    }
	if ($vibr_sumbit == 2) {

 	    $query2 = "UPDATE callback SET hide = 'hide', date_expiry = '".date("Y-m-j H:i:s")."' WHERE `callback_id` = '$numbid'";
        $res2 = mysql_query($query2) or die(mysql_error());
	
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Выбранные заказы обратного звонка обработаны</div></div>";
        echo "<meta http-equiv=refresh content=0 url=\"?plag=callback\">";
 
    }
	if ($vibr_sumbit == 3) {

 	    $query2 = "UPDATE callback SET hide = 'lock', date_expiry = '".date("Y-m-j H:i:s")."' WHERE `callback_id` = '$numbid'";
        $res2 = mysql_query($query2) or die(mysql_error());
	
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Выбранные позиции заблокированы</div></div>";
        echo "<meta http-equiv=refresh content=0 url=\"?plag=callback\">";
 
    }

  }
}
?>
<?php if($callback): ?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Обратный звонок:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th class="tdz_1">№</th>
		<th class="tdz_3">Ф.И.О.</th>
        <th class="tdz_3">Тема</th>
		<th class="tdz_3">Номер</th>
		<th class="tdz_3">E-mail</th>
        <th class="tdz_3">Дата запроса</th>
		<?php if($_GET["status"]!="show"){ echo "<th class=\"tdz_3\">Дата обработки</th>"; } ?>
    </tr>
<?php foreach($callback as $item): ?>
<tr class="cont_td_znach" <?php 
 
if($item['status'] == 0) { echo "id='td_main_3'"; }
else { echo "id='td_main_2'";} ?> >
    
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['callback_id']?>"></td>
    <td class="tdz_1"><?=$item['callback_id']?></td>
	<td class="tdz_3"><?=htmlspecialchars($item['callback_imya'])?></td>
    <td class="tdz_3"><?=htmlspecialchars($item['callback_prim'])?></td>
	<td class="tdz_3"><?=htmlspecialchars($item['callback_number'])?></td>
	<td class="tdz_3"><?=htmlspecialchars($item['callback_email'])?></td>
    <td class="tdz_3"><?=$item['date_zakaz']?></td>
	<?php if($_GET["status"]!="show"){ echo "<th class=\"tdz_3\">".$item['date_expiry']."</th>"; } ?>
	</tr>
<?php endforeach; ?>
</table>
  </div>
  </div> <!-- .content -->
  <div class="cont_btn">
  <div class="vibr_admin"><div class="admin_imgvibr"><img src="<?=ADMIN_TEMPLATE?>images/str_up.png" width="30" height="20" border="0"></div>
      <div class="admin_vibr">
            <select name="vibr_sumbit">
			   <option value="2">Обработать выбранные позиции</option>
			   <option value="3">Заблокировать выбранные позиции</option>
               <option value="1">Удалить выбранные позиции</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>
<?php else: ?>
<div class="error">Нет новых заказов обратного звонка</div>
<?php endif; ?>

	</div> <!-- .content -->