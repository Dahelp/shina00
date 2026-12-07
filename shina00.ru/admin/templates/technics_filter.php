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
 Файл: technics_filter.php
-----------------------------------------------------
 Назначение: админпанель -> Фильтры для техники
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Фильтры для техники</h1></div>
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

		$sql = mysql_query("DELETE FROM technics_filter WHERE `id_tf` = '$numbid'");

	}
	
	$modeng = explode("-", $vibr_sumbit);
   
	$vibrsumbit = "".$modeng[0]."";
	$id_eng = "".$modeng[1]."";
	
	if ($vibrsumbit == 2) {	

		$query = "INSERT INTO `technics_engine_filters`(`id_tech`, `id_eng`, `id_filter`) VALUES ('".$_GET['id_tech']."', '$id_eng', '$numbid')";
        $res = mysql_query($query);	

	}
	
       

  }
	echo "<div class='info_okk'><div class='info_okk_text'>Действие сохранено</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=technics_filter\">"; 
	
}

		$sqlts = mysql_query("SELECT*FROM technics WHERE id_tech = '".$_GET['id_tech']."'");
		$rtech = mysql_fetch_array($sqlts);

	
if($technics_filter) {
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Фильтры для техники: <font style="color:#01b6af"><?=$rtech["tip_technics"]?> <?=$rtech["name_technics"]?> <?=$rtech["model_technics"]?></font></span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
		<th class="tdz_3">ID фильтра</th>
		<th class="tdz_3">Номер фильтра</th>
		<th class="tdz_3">Название товара</th>
		<th class="tdz_3">Двигатель</th>
		<th>Ред.</th>
	  </tr>
<?php $i = 1; ?>
<?php foreach($technics_filter as $item): ?>
<?php 
	$sqlnc = mysql_query("SELECT*FROM goods, goods_cross WHERE goods.goods_id = goods_cross.goods_id AND goods_cross.goods_cross_id = '".$item['id_cross']."'");
	$rnc = mysql_fetch_array($sqlnc);
?>
<tr class="cont_td_znach">
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['id_tf'];?>"></td>
	<td class="tdz_1"><?=$i?></td>
	<td class="tdz_3"><?=$item['id_cross']?></td>
	<td class="tdz_3"><?=$rnc['cross_name']?></td>
	<td class="tdz_3"><?=$rnc['name']?></td>
	<td class="tdz_3">
		<?php
			$vtech3 = mysql_query("SELECT technics_engine.name_engine FROM technics_engine_filters, technics_engine WHERE technics_engine.id_eng = technics_engine_filters.id_eng AND technics_engine_filters.id_filter = '".$item['id_tf']."'");											
			$nv3 = mysql_num_rows($vtech3);
			$name_engine = array();												
			while($rv3 = mysql_fetch_assoc($vtech3)){													
				$name_engine[] = "".$rv3["name_engine"];													
			}
			if($name_engine[1]) {
				echo "".$name_engine[0].", ".$name_engine[1]."";
			} 
			elseif($name_engine[2]) { echo "".$name_engine[0].", ".$name_engine[1].", ".$name_engine[2].""; }
			else { echo "".$name_engine[0].""; }
		?></td>
	<td class="tdz_1"><a href="?plag=edit_technics_filter&amp;id_tech=<?=$rtech['id_tech']?>&amp;id_tf=<?=$item['id_tf']?>" class="bt_edit">Изменить</a></td>
</tr>
<?php $i++; ?>
<?php endforeach; ?>      
	</table>
  </div>
  </div> <!-- .content -->
  <div class="cont_btn">
  <div class="vibr_admin"><div class="admin_imgvibr"><img src="<?=ADMIN_TEMPLATE?>images/str_up.png" width="30" height="20" border="0"></div>
      <div class="admin_vibr">
            <select name="vibr_sumbit">
				<option value="">Выберите действие</option>
                <option value="1">Удалить выбранные позиции</option>
				<?php
					$engsql = mysql_query("SELECT id_eng, name_engine FROM technics_engine WHERE id_tech = '".$_GET['id_tech']."'");
					while($reng = mysql_fetch_array($engsql)){					
							echo "<option value=\"2-".$reng["id_eng"]."\">Добавить к двигателю: ".$reng["name_engine"]."</option>";						
					}				
				?>
								
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>
<?php } ?>
