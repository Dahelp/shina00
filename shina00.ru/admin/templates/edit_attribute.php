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
 Файл: edit_attribute.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование информера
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
if(isset($_SESSION['edit_attribute']['res'])){
    echo $_SESSION['edit_attribute']['res'];
    unset($_SESSION['edit_attribute']['res']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование атрибута: <?=$att_id?></span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название атрибута:</div><div class="cont_td_2"><input class="form-control" type="text" name="attribute_name" value="<?=htmlspecialchars($get_attribut['attribute_name'])?>" /></div>
			<div class="cont_td_1">Родительская категория:</div><?php 	  
	  
	  if($get_attribut['attribute_group_id'] == 0){$attribute_name = "Основная категория";}
      else {
		  
		  $sqlp = "SELECT*FROM attribute WHERE attribute_id = '".$get_attribut['attribute_group_id']."'";
          $resp = mysql_query($sqlp);
	      $rp = mysql_fetch_array($resp);
	      $attribute_name = $rp["attribute_name"];
	      $attribute_id = $rp["attribute_id"];
		  
	  }
        echo "<div class=\"cont_td_2\"><select name=\"attribute_group_id\">
		    <option value=\"$attribute_id\">$attribute_name</option>
			<option value=\"\">---------------</option>";

	  
	  $sqlp = "SELECT*FROM attribute WHERE attribute_group_id = '0'";
      $resp = mysql_query($sqlp);
	  $p = mysql_num_rows($resp);
	  
	  for($i=0; $i<$p; $i++) {
	  
	    $r=mysql_fetch_array($resp);
	    $attribute_name2 = $r["attribute_name"];
	    $attribute_id2 = $r["attribute_id"];
	    
	  echo "<option value=\"$attribute_id2\" style=\"color:green\">$attribute_name2</option>";
	  
	  
	   $sqlp3 = "SELECT*FROM attribute WHERE attribute_group_id = '".$attribute_id2."'";
       $resp3 = mysql_query($sqlp3);
	   $p3 = mysql_num_rows($resp3);
	  
	  for($j=0; $j<$p3; $j++) {
	  
	    $r3=mysql_fetch_array($resp3);
	    $attribute_name3 = $r3["attribute_name"];
	    $attribute_id3 = $r3["attribute_id"];
	  
	  echo "<option value=\"$attribute_id3\"> -- $attribute_name3</option>";
	  }
	  
	  }

          echo "</select></div>";
 ?>
		<div class="cont_td_1">Позиция:</div><div class="cont_td_2"><input class="form-control" type="text" name="attribute_position" value="<?=$get_attribut['attribute_position']?>" placeholder="0" /></div>
		<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="attribute_hide">
				<option value="<?=$get_attribut['attribute_hide']?>" /><?php if($get_attribut['attribute_hide']=="show") { echo "Активный"; }else{ echo "Не активный"; } ?></option>
				<option value="hide" />------------</option>
			    <option value="show" />Активный</option>
				<option value="hide" />Не активный</option>
			  </select>
			</div>
	  </div>
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
