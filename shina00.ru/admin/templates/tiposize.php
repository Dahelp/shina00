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
 Файл: tiposize.php
-----------------------------------------------------
 Назначение: админпанель -> Модуль типоразмер
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Типоразмеры</h1></div>
    <div class="admin_mn">
	    <a href="?plag=config_tiposize" class="btn btn-conf" data-tooltip="Настройки"><i class="fa fa-cogs" aria-hidden="true"></i></a>
	    <a href="?plag=tiposize" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_tiposize" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>	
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

 	$sql = mysql_query("DELETE FROM tiposize WHERE `size_id` = '$numbid'");
	}
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные типоразмеры удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=tiposize\">";    

  }
}
if($tiposizes > 0) {
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span><?=$pluglng["PLAGINSNAME"]?>:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
		<th class="tdz_2">Размер шины</th>
		<th class="tdz_2">SEO</th>
		<th>Просмотр</th>
		<th>Ред.</th>
	  </tr>
<?php $i = 1; ?>
<?php foreach($tiposizes as $item): 
	$queryt = mysql_query("SELECT * FROM tiposize WHERE size = '".$item['attribute_text']."'");
    $tipo = mysql_fetch_array($queryt);
	
	$sqlop = mysql_query("SELECT*FROM options WHERE tip = 'tiposize' AND alt_name = 'url_alting_size'");
	$pq = mysql_fetch_array($sqlop);
?>
<tr class="cont_td_znach">
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$tipo['size_id'];?>"></td>
	<td class="tdz_1"><?=$i?></td>
	<td class="tdz_2"><?=$item['attribute_text']?></td>
	<td class="tdz_2"><?php if($tipo['size_id']){
		    if($tipo['url_alt_size']=="") { $seo1 = ""; }else{$seo1=20;}
		  	if($tipo['title_size']=="") { $seo2 = ""; }else{$seo2=20;}
			if($tipo['description_size']=="") { $seo3 = ""; }else{$seo3=20;}
			if($tipo['keywords_size']=="") { $seo4 = ""; }else{$seo4=20;}
			if($tipo['text']=="") { $seo5 = ""; }else{$seo5=20;}			  
		  
			$itog_seo = $seo1+$seo2+$seo3+$seo4+$seo5;
			  
			if($itog_seo == 20){ $st_ok = "ok1"; }
			if($itog_seo == 40){ $st_ok = "ok1"; }
			if($itog_seo == 60){ $st_ok = "ok2"; }
			if($itog_seo == 80){ $st_ok = "ok3"; }
			if($itog_seo == 100){ $st_ok = "ok3"; }
			  
			  echo "<span class=\"itog_seo_$st_ok\">$itog_seo %</span>";
	} ?></td>
	<td class="tdz_2"><a target="_blank" href="/<?php if($pq["znachenie"]) { echo "".$pq["znachenie"]."-";} ?><?=$item['attribute_text']?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
	<td class="tdz_1">
	<?php if($tipo['size_id']){ ?>
	<a href="?plag=edit_tiposize&amp;size_id=<?=$tipo['size_id']?>" class="bt_edit">Изменить</a>
	<?php } else { ?>
	<a href="?plag=add_tiposize&amp;size=<?=$item['attribute_text']?>" class="bt_edit color_red">Добавить</a>
	<?php } ?>
	</td>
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
               <option value="1">Удалить выбранные позиции</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) page_admin($page, $pages_count); } ?>
