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
 Файл: manufacturer.php
-----------------------------------------------------
 Назначение: админпанель -> Производитель
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Производители</h1></div>
    <div class="admin_mn">
        <a href="?shop=manufacturer" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_manufacturer" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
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
		
	    $sqld="SELECT*FROM manufacturer WHERE `manufacturer_id` = '$numbid'";
        $resultd= mysql_query($sqld); 
        $r = mysql_fetch_array($resultd);
	
 	    $sql = mysql_query("DELETE FROM manufacturer WHERE `manufacturer_id` = '$numbid'");
    }
	
	echo "<div class='info_okk'><div class='info_okk_text'>Выбранные производители удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?shop=manufacturer\">";
	
  }
}
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Производители:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1" class="checkbox"></th>
		<th class="tdz_1">ID</th>
		<th class="tdz_3">Производитель</th>
		<th class="tdz_3">Описание</th>
		<th class="tdz_1">Ред.</th>
	  </tr>
<?php $j = 1; ?>	  
<?php foreach($manufacturer as $ct): ?>
<tr class="cont_td_znach">
  	    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$ct['manufacturer_id']?>"></td>
	    <td class="tdz_1"><?=$ct['manufacturer_id']?></td>
		<td class="tdz_3"><?=$ct['manufacturer_name']?></td>
		<td class="tdz_3"><?php if($ct['manufacturer_text'] !="") { ?><i class="fa fa-check" aria-hidden="true"></i><?php } ?></td>
	    <td class="tdz_1"><a href="?shop=edit_manufacturer&amp;manufacturer_id=<?=$ct['manufacturer_id']?>" class="bt_edit">Изменить</a></a></td>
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