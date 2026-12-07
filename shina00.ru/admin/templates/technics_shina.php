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
 Файл: technics_shina.php
-----------------------------------------------------
 Назначение: админпанель -> Размер шин для техники
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Размер шин для техники</h1></div>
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

		$sql = mysql_query("DELETE FROM technics_shina WHERE `id_ts` = '$numbid'");

	}
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранный размер шины на технику удален</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=technics_shina\">";    

  }
}

		$sqlts = mysql_query("SELECT*FROM technics WHERE id_tech = '".$_GET['id_tech']."'");
		$rtech = mysql_fetch_array($sqlts);

	
if($technics_shina) {
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Размер шин для техники: <font style="color:#01b6af"><?=$rtech["tip_technics"]?> <?=$rtech["name_technics"]?> <?=$rtech["model_technics"]?></font></span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
		<th class="tdz_3">Размер шин</th>
		<th class="tdz_3">Размер шин (задний)</th>
		<th class="tdz_3">Альтернативный размер шин</th>
		<th class="tdz_3">Альтернативный размер шин (задний)</th>
		<th>Ред.</th>
	  </tr>
<?php $i = 1; ?>
<?php foreach($technics_shina as $item): ?>

<tr class="cont_td_znach">
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['id_ts'];?>"></td>
	<td class="tdz_1"><?=$i?></td>
	<td class="tdz_3"><?=$item['size']?></td>	
	<td class="tdz_3"><?=$item['size_back']?></td>
	<td class="tdz_3"><?=$item['size_alt']?></td>
	<td class="tdz_3"><?=$item['size_alt_back']?></td>
	<td class="tdz_1"><a href="?plag=edit_technics_shina&amp;id_tech=<?=$rtech['id_tech']?>&amp;id_ts=<?=$item['id_ts']?>" class="bt_edit">Изменить</a></td>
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
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>
<?php } ?>
