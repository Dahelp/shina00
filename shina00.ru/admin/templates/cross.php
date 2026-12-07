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
 Файл: cross.php
-----------------------------------------------------
 Назначение: админпанель -> Кросс номера
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Кроссы</h1></div>
    <div class="admin_mn">
	    <a href="?plag=config_cross" class="btn btn-conf" data-tooltip="Настройки"><i class="fa fa-cogs" aria-hidden="true"></i></a>
	    <a href="?plag=import_cross" class="btn btn-add-cat" data-tooltip="Импорт"><i class="fa fa-plus-square" aria-hidden="true"></i></a>
        <a href="?plag=cross" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_cross" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>		
	</div>
</div>

<?php include("includes/search_cross.php");?>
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
		
 	    $sql = mysql_query("DELETE FROM goods_cross WHERE `goods_cross_id` = '$numbid'");
    }	
  }
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные кросс-номера удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=cross\">";
}

?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Кросс-номера:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1" class="checkbox"></th>
		<th class="tdz_3">Код</th>
		<th class="tdz_3">Название</th>
		<th class="tdz_3">Производитель</th>
		<th class="tdz_3">Наименование<br />товара</th>
		<th class="tdz_3">Часть<br />фильтра</th>
		<th class="tdz_3">Производитель<br />технки</th>
		<th>Ред.</th>
	  </tr>
<?php $j = 1; ?>	  
<?php foreach($crosses as $ct): ?>
<tr class="cont_td_znach">
  	    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$ct['goods_cross_id']?>"></td>
	    <td class="tdz_1"><?=$ct['goods_cross_id']?></td>
        <td class="tdz_3"><?=$ct['cross_name']?></td>
		<td class="tdz_3"><?=$ct['manufacturer_name']?></td>
		<td class="tdz_3"><?=$ct['name']?></td>
		<td class="tdz_3"><?php 
		                    if($ct['tip_cross'] == 1) { $tip = "Внешняя часть"; }
							if($ct['tip_cross'] == 2) { $tip = "Внутренняя часть"; }
							if($ct['tip_cross'] == 3) { $tip = "Не определено"; }
							echo "$tip";?></td>
		<td class="tdz_3"><?php 
		                    if($ct['equipment_manufacturer'] == 1) { $equipment = "Да (OEM)"; }
							if($ct['equipment_manufacturer'] == 2) { $equipment = "Нет (Аналог)"; }
							echo "$equipment";
							?></td>
	    <td class="tdz_1"><a href="?plag=edit_cross&amp;cross_id=<?=$ct['goods_cross_id']?>" class="bt_edit">Изменить</a></a></td>
</tr>
<?php $j++; ?>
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
  
  <?php if($pages_count > 1) page_admin($page, $pages_count); ?>