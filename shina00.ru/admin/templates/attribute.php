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
 Файл: attribute.php
-----------------------------------------------------
 Назначение: админпанель -> Атрибуты
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Атрибуты</h1></div>
    <div class="admin_mn">
        <a href="?shop=attribute" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_attribute" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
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

 	$sql = mysql_query("DELETE FROM attribute WHERE `attribute_id` = '$numbid'");      
 
    }
  }
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные атрибуты удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?shop=attribute\">";
}

?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Атрибуты:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1" class="checkbox"></th>
		<th class="tdz_1">№</th>
		<th class="tdz_3">Название атрибута</th>
		<th class="tdz_3">Категория атрибута</th>
		<th class="tdz_3">Позиция</th>
		<th class="tdz_1">Ред.</th>
	  </tr>
<?php $j = 1; ?>	  
<?php foreach($attributs as $attribut): ?>
<tr class="cont_td_znach<?php if($attribut['attribute_hide']) { echo "_".$attribut['attribute_hide'].""; } ?>">
  	    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$attribut['attribute_id']?>"></td>
	    <td class="tdz_1"><?=$j?></td>
        <td class="tdz_3"><?=$attribut['attribute_name']?></td>
		<td class="tdz_3"><?php $quer = mysql_query("SELECT*FROM attribute WHERE attribute_id = '".$attribut['attribute_group_id']."'");
		                        $rew = mysql_fetch_array($quer); $attribute_name = $rew["attribute_name"]; if($attribute_name=="") { echo "Основная категория"; } else { echo $rew["attribute_name"]; } ?></td>
	    <td class="tdz_3"><?=$attribut['attribute_position']?></td>
		<td class="tdz_1"><a href="?shop=edit_attribute&amp;attribute_id=<?=$attribut['attribute_id']?>" class="bt_edit">Изменить</a></a></td>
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