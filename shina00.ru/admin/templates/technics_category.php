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
 Файл: technics.php
-----------------------------------------------------
 Назначение: админпанель -> Модуль техника
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Техника</h1></div>
    <div class="admin_mn">
        <a href="?plag=technics" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_technics" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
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

    if ($vibr_sumbit == 1) {
		
		$checkbox  = $_POST["checkbox"]; 
		$col = 0;

		foreach  ($checkbox as $numbid) {
			
			$col  = $col + 1;
		
			$sqld="SELECT*FROM technics WHERE id_tech = '$numbid'";
			$resultd= mysql_query($sqld); 
			$r = mysql_fetch_array($resultd);
			if( $r["img_tech"]!="" ){ @unlink("../../userfiles/technics/baseimg/".$r["img_tech"]); } //Удаление картинки

			$sql = mysql_query("DELETE FROM technics WHERE `id_tech` = '$numbid'");
			$sql2 = mysql_query("DELETE FROM url_alias WHERE `view` = 'technics=$numbid'"); //Удаление ссылки ЧПУ
		}

	}       
	if ($vibr_sumbit == 2) {
		
		$checkbox  = $_POST["checkbox"]; 
		$col = 0;
		
		$date = date("Y-m-d H:m");
		$fd = fopen("../userfiles/exportfiles/export_technics.xml", 'w+') or die("не удалось создать файл");
		
		$text = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
				  <yml_catalog date=\"".$date."\">
				  <shop>
					<name></name>
					<company></company>
					<url>".PATH."</url>
					<offers>";
					
		foreach  ($checkbox as $numbid) {
			
			$col  = $col + 1;
		
			$sqlpr = mysql_query("SELECT*FROM technics WHERE id_tech = '$numbid'");
			$epr = mysql_fetch_array($sqlpr);
			
			$sqlsz = mysql_query("SELECT*FROM technics_shina WHERE id_tech = '$numbid'");
			$esz = mysql_fetch_array($sqlsz);			
			
			if($epr["img_tech"] != "") { $img = "".TECHNICSIMG."".$epr["img_tech"].""; }
			else { $img = ""; }
			
			$text .= "<offer id=\"$numbid\" available=\"true\">
					  <tip>".$epr["tip_technics"]."</tip>
					  <name>".$epr["name_technics"]."</name>					 
					  <model>".$epr["model_technics"]."</model>
					  <size>".$esz["size"]."</size>
					  <size_back>".$esz["size_back"]."</size_back>
					  <size_alt>".$esz["size_alt"]."</size_alt>
					  <size_alt_back>".$esz["size_alt_back"]."</size_alt_back>
					  <picture>$img</picture>";
			/*		  
			$query = "SELECT*FROM attribute_technics, technics_attribute WHERE attribute_technics.attribute_id = technics_attribute.attribute_id AND technics_attribute.tech_id = '".$numbid."' AND technics_attribute.attribute_id = '5' ORDER BY attribute_technics.attribute_name";
			$result = mysql_query($query);		  
			$n = mysql_num_rows($result);

			for($i=0; $i<$n; $i++){			
			$rows = mysql_fetch_array($result);
			
					  $text.= "<param name=\"".$rows["attribute_name"]."\">".$rows["attribute_text"]."</param>";
			}
			*/
			$text.= "</offer>";				
		}
		
		$text.= "</offers>
				</shop>
				</yml_catalog>";
		fwrite($fd, $text);
		fclose($fd);

		$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Товар экспортирован! URL для скачивания ".PATH."userfiles/exportfiles/export_technics.xml</div></div>";
	}
  
	echo "<div class='info_okk'><div class='info_okk_text'>Выполнено</div></div>";
	echo "<meta http-equiv=refresh content=2 url=\"\">";
	
}
if($technics) {
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Техника:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
		<th class="tdz_2">Изображение</th>
		<th class="tdz_3">Тип техники</th>
		<th class="tdz_3">Марка техники</th>
		<th class="tdz_3">Модель техники</th>
		<th class="tdz_3">Размер шин</th>
		<th>Просмотр</th>
		<th>Ред.</th>
	  </tr>
<?php $i = 1; ?>
<?php foreach($technics as $item): ?>
	<?php 
		$sqlts = mysql_query("SELECT*FROM technics WHERE id_tech = '".$item['id_tech']."'");
		$rtech = mysql_fetch_array($sqlts);
	?>
<tr class="cont_td_znach">
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['id_tech'];?>"></td>
	<td class="tdz_1"><?=$i?></td>
	<td class="tdz_2"><img src="<?php
		if($item['img_tech'] != "") { echo "../userfiles/technics/baseimg/".$item['img_tech'].""; }
		else { echo "../userfiles/no_image.jpg"; }
		?>" alt="<?=$item['tip_technics']?>" width="50" /></td>
	<td class="tdz_3"><?=$item['tip_technics']?></td>
	<td class="tdz_3"><?=$item['name_technics']?></td>
	<td class="tdz_3"><?=$item['model_technics']?></td>
	<td class="tdz_3">
		<?php 
			$sqlts = mysql_query("SELECT*FROM technics_shina WHERE id_tech = '".$item['id_tech']."'");
			$nts = mysql_num_rows($sqlts);
			
			if($nts>0){ ?>
				<a href="?plag=technics_shina&amp;id_tech=<?=$item['id_tech']?>" class="btn-kol" title="Все размеры шин на технику <?=$rtech["tip_technics"]?> <?=$rtech["name_technics"]?> <?=$rtech["model_technics"]?>">
					<?=$nts?>
				</a>
			<?php }
			else { ?>
				<span class="btn-not-kol"><?=$nts?></span>
			<?php } ?>
			<a href="?plag=add_technics_shina&amp;id_tech=<?=$item['id_tech']?>" class="btn-add" title="Добавить размер шины на технику <?=$rtech["tip_technics"]?> <?=$rtech["name_technics"]?> <?=$rtech["model_technics"]?>"><i class="fa fa-plus-square" aria-hidden="true"></i></a>
	</td>
	
	<td class="tdz_2"><a target="_blank" href="/<?=$item['url_alt_technics']?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
	<td class="tdz_1"><a href="?plag=edit_technics&amp;id_tech=<?=$item['id_tech']?>" class="bt_edit">Изменить</a></td>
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
			   <option value="2">Экспорт в XML</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>
<?php } ?>