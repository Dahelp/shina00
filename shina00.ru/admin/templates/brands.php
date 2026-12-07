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
 Файл: brands.php
-----------------------------------------------------
 Назначение: админпанель -> Основные категории
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Категории</h1></div>
    <div class="admin_mn">
        <a href="?shop=brands" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_brand" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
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
		
	    $sqld="SELECT*FROM brands WHERE `brand_id` = '$numbid'";
        $resultd= mysql_query($sqld); 
        $r = mysql_fetch_array($resultd);
	
	    if( $r["img_cat"]!="" ){ @unlink("../userfiles/brands/baseimg/".$r["img_cat"]); } //Удаление картинки

 	    $sql = mysql_query("DELETE FROM brands WHERE `brand_id` = '$numbid'"); //Удаление категории
	    $sql2 = mysql_query("DELETE FROM url_alias WHERE `view` = 'catalog=$numbid'"); //Удаление ссылки ЧПУ	
  
    }	
  }
  	echo "<div class='info_okk'><div class='info_okk_text'>Выбранные категории удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?shop=brands\">";
}
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Основные категории:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1" class="checkbox"></th>
		<th class="tdz_2">Изображение</th>
		<th class="tdz_3">Название страницы</th>
		<th class="tdz_3">Ссылка</th>
		<th class="tdz_3">Сортировка</th>
		<th class="tdz_1">Ред.</th>
	  </tr>
<?php $j = 1; ?>	  
<?php foreach($cat as $ct): ?>
<tr class="cont_td_znach">
  	    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$ct['brand_id']?>"></td>
	    <td class="tdz_2"><img src="<?php
		if($ct['img_cat'] == "") { echo "../userfiles/no_image.jpg"; }
		else { echo "".BRANDIMG."".$ct['img_cat'].""; }
		?>" alt="<?=$ct['brand_name']?>" width="50" /></td>
        <td class="tdz_3"><?=$ct['brand_name']?></td>
		<td class="tdz_3">[../<?=$ct['alt_cat']?>]</td>
		<td class="tdz_3"><?=$ct['position']?></td>
	    <td class="tdz_1"><a href="?shop=edit_brand&amp;brand_id=<?=$ct['brand_id']?>" class="bt_edit">Изменить</a></a></td>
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