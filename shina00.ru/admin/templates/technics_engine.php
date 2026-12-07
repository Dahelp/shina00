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
 Файл: technics_engine.php
-----------------------------------------------------
 Назначение: админпанель -> Двигатель к технике
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Двигатели к технике</h1></div>
    <div class="admin_mn">
        <a href="?plag=technics" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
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

		$sql = mysql_query("DELETE FROM technics_engine WHERE `id_eng` = '$numbid'");

	}
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранный двигатель техники удален</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=technics_engine\">";    

  }
}

	$sqlts = mysql_query("SELECT*FROM technics WHERE id_tech = '".$_GET['id_tech']."'");
	$rtech = mysql_fetch_array($sqlts);

	
if($technics_engine) {
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Двигатель к технике: <font style="color:#01b6af"><?=$rtech["tip_technics"]?> <?=$rtech["name_technics"]?> <?=$rtech["model_technics"]?></font></span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
		<th class="tdz_3">Двигатель</th>		
		<th>Ред.</th>
	  </tr>
<?php $i = 1; ?>
<?php foreach($technics_engine as $item): ?>

<tr class="cont_td_znach" style="background:#eee">
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['id_eng'];?>"></td>
	<td class="tdz_1"><?=$i?></td>
	<td class="tdz_3"><?=$item['name_engine']?></td>	
	<td class="tdz_1"><a href="?plag=edit_technics_engine&amp;id_tech=<?=$rtech['id_tech']?>&amp;id_eng=<?=$item['id_eng']?>" class="bt_edit">Изменить</a></td>
</tr>
<?php 
	$engsql = mysql_query("SELECT goods_cross.cross_name, technics_engine_filters.id_engfil FROM technics_filter, technics_engine_filters, goods_cross WHERE technics_engine_filters.id_filter = technics_filter.id_tf AND technics_filter.id_cross = goods_cross.goods_cross_id AND technics_filter.id_tech = '".$_GET['id_tech']."' AND technics_engine_filters.id_eng = '".$item['id_eng']."'");
	$reng = mysql_num_rows($engsql);
	
	if($reng>0) { ?>
	<tr class="cont_td_znach">
	<td colspan="4">
	<table style="width:100%">
	<tr class="cont_td_name">
	    <th></th>
		<th></th>
	    <th>№</th>
		<th class="tdz_3">Фильтр ориг.номер</th>		
		<th>Удалить</th>
	</tr>
	
	<?php for($j=0; $j<$reng; $j++){
		$rne = mysql_fetch_array($engsql);
		$position = $j+1;
?>
<tr class="cont_td_znach">
  	<td class="tdz_1"></td>
	<td class="tdz_1"></td>
	<td class="tdz_1"><?=$position?></td>
	<td class="tdz_3"><?=$rne['cross_name']?></td>	
	<td class="tdz_1"><a href="?plag=technics_engine&amp;mod=delete&amp;id_engfil=<?=$rne['id_engfil']?>&amp;id_tech=<?=$item['id_tech']?>" class="bt_del"><i class="fa fa-trash-o" aria-hidden="true"></i></a></td>
</tr>
	<?php } ?>
	</table></td></tr>
	<?php } ?>
<?php $i++; ?>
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
<?php } ?>
