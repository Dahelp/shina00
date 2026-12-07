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
 Файл: otziv.php
-----------------------------------------------------
 Назначение: админпанель -> Отзывы о товарах
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Отзывы</h1></div>
    <div class="admin_mn">
        <a href="?shop=otziv" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_otziv" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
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
		
 	$sql = mysql_query("DELETE FROM otziv WHERE `otz_id` = '$numbid'"); //Удаление отзывов

    }

  } 
    echo "<meta http-equiv=refresh content=0 url=\"?shop=otziv\">";
    $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Выбранные отзывы удалены</div></div>";
}
?>

<?php if($otzivs) { ?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Отзывы:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th class="tdz_2">Дата</th>
		<th class="tdz_3">Имя</th>
		<th class="tdz_3">Отзыв</th>
		<th class="tdz_2">Город</th>
		<th class="tdz_2">Оценка</th>
		<th class="tdz_2">Статус</th>
		<th class="tdz_2">Просмотр</th>
		<th class="tdz_1">Ред.</th>
	  </tr>
<?php $i = 1; ?>      
<?php foreach($otzivs as $otziv): ?>
<tr class="cont_td_znach">
    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$otziv['otz_id']?>"></td>
    <td class="tdz_2"><?=$otziv['otz_date']?></td>
    <td class="tdz_3"><?=$otziv['otz_imya']?></td>
	<td class="tdz_3"><?=$otziv['otz_text']?></td>
    <td class="tdz_2"><?=$otziv['otz_sity']?></td>
	<td class="tdz_2"><?=$otziv['otz_bal']?></td>
	<td class="tdz_2"><?php
         	                if($otziv['otz_hide']=="show") { $otz_hide = "Активный"; }
							if($otziv['otz_hide']=="hide") { $otz_hide = "Не активный"; }
							echo "$otz_hide";
						?></td>
	<td class="tdz_1"><a target="_blank" href="/<?=$otziv['url_alt']?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
    <td class="tdz_1"><a href="?shop=edit_otziv&amp;otziv_id=<?=$otziv['otz_id']?>" class="bt_edit">Изменить</a></td>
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
<?php } else { echo "Отзывы еще не добавлены"; } ?>  
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>