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
 Файл: search_cross.php
-----------------------------------------------------
 Назначение: админпанель -> Поиск кросс-номера
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<h1>Поиск по кросс-номерам</h1>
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

    if ($vibr_sumbit == 1) {
       foreach  ($checkbox as $numbid) {            

        $col  = $col + 1;   
		
 	    $sql = mysql_query("DELETE FROM goods_cross WHERE `goods_cross_id` = '$numbid'");
        }
	    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные кросс-номера удалены</div></div>";
	}
	if ($vibr_sumbit == 2) {
		
		$date = date("Y-m-d H:m");

        $fd = fopen("../userfiles/exportfiles/export_cross.xml", 'w+') or die("не удалось создать файл");
        $text = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
                    <yml_catalog date=\"".$date."\">
                        <shop>
						    <offers>";
						
		foreach  ($checkbox as $numbid) {            

            $col  = $col + 1;
			
			$crsql = mysql_query("SELECT*FROM goods, goods_cross, manufacturer WHERE goods.goods_id = goods_cross.goods_id AND goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_cross_id = '$numbid'");
			$cr = mysql_fetch_array($crsql);
		
 	    	$text.= "<offer id=\"$numbid\" available=\"true\">
                      <goods>".$cr["article"]."</goods>					 
                      <manufacturer>".$cr["manufacturer_name"]."</manufacturer>
                      <name>".$cr["cross_name"]."</name>
                      <abbreviated>".$cr["cross_abbreviated_name"]."</abbreviated>
					  <tip>".$cr["tip_cross"]."</tip>
                      <equipment>".$cr["equipment_manufacturer"]."</equipment>
					  </offer>";	
		
        }
		
		$text.= "</offers>
            </shop>
        </yml_catalog>";
        fwrite($fd, $text);
        fclose($fd);
	}
  
    
    echo "<meta http-equiv=refresh content=2 url=\"?plag=cross\">";
}

if($_POST['search_name']) { $search_name = clear($_POST['search_name']); }
if($_GET['search_name']) { $search_name = clear($_GET['search_name']); }
if($_POST['poisk']) { $poisk = clear($_POST['poisk']); }

if($_POST['search_name']) {
if($poisk == "1"){ $concat = "goods_cross.goods_cross_id, goods_cross.cross_abbreviated_name"; $group = "GROUP BY goods.name"; }
if($poisk == "2"){ $concat = "goods.article"; $group = "GROUP BY goods_cross.goods_cross_id"; }
if($poisk == "3"){ $concat = "goods.name"; $group = "GROUP BY goods_cross.goods_cross_id"; }

$query = "select * from goods, goods_cross, goods_abbreviated_name, manufacturer where goods.goods_id = goods_abbreviated_name.goods_id 
          AND goods.goods_id = goods_cross.goods_id
		  AND goods.goods_id = goods_abbreviated_name.goods_id
 		  AND goods_cross.manufacturer_id = manufacturer.manufacturer_id
		  AND concat($concat) like '%$search_name%' 
		  $group";
$res = mysql_query($query) or die(mysql_error());

if(mysql_num_rows($res) > 0){
?>

<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Кросс-номера: <?=$search_name?></span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1" class="checkbox"></th>
		<th class="tdz_3">ID cross</th>
		<th class="tdz_3">Название</th>
		<th class="tdz_3">Производитель</th>
		<th class="tdz_3">Наименование товара</th>
		<th class="tdz_3">Часть фильтра</th>
		<th class="tdz_3">Производитель технки</th>
		<th>Редактировать</th>
	  </tr>
<?php while($ct = mysql_fetch_assoc($res)) { 
	
	$goods_cross_id = $ct['goods_cross_id'];
	$cross_name = $ct['cross_name'];
	$manufacturer_name = $ct['manufacturer_name'];
	$name = $ct['name'];
	$tip_cross = $ct['tip_cross'];
	$equipment_manufacturer = $ct['equipment_manufacturer'];
	$price = $ct['price'];
	
	?>
<tr class="cont_td_znach <?php if($goods_cross_id == $search_name) { echo "tr_green"; } ?>">
  	    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$ct['goods_cross_id']?>"></td>
	    <td class="tdz_1"><?=$ct['goods_cross_id']?></td>
        <td class="tdz_3"><?=$ct['cross_name']?></td>
		<td class="tdz_3"><?=$ct['manufacturer_name']?></td>
		<td class="tdz_3"><?=$ct['name']?></td>
		<td class="tdz_3"><?php 
		                    if($ct['tip_cross'] == 1) { $tip = "Внешняя часть"; }
							if($ct['tip_cross'] == 2) { $tip = "Внутренняя часть"; }
							if($ct['tip_cross'] == 3) { $tip = "Не определено"; }
							if($ct['tip_cross'] == 4) { $tip = "Комплект из 2х частей"; }
							echo "$tip";?></td>
		<td class="tdz_3"><?php 
		                    if($ct['equipment_manufacturer'] == 1) { $equipment = "Да (OEM)"; }
							if($ct['equipment_manufacturer'] == 2) { $equipment = "Нет (Аналог)"; }
							echo "$equipment";
							?></td>
	    <td class="tdz_1"><a href="?plag=edit_cross&amp;cross_id=<?=$ct['goods_cross_id']?>" class="bt_edit">Изменить</a></a></td>
</tr>
<?php } ?>
   
	</table>
  </div>
  </div> <!-- .content -->
  <div class="cont_btn">
  <div class="vibr_admin"><div class="admin_imgvibr"><img src="<?=ADMIN_TEMPLATE?>images/str_up.png" width="30" height="20" border="0"></div>
      <div class="admin_vibr">
            <select name="vibr_sumbit">
               <option value="1">Удалить выбранные позиции</option>
			   <option value="2">Экспорт выбранныx позиций</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php } } ?>
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>