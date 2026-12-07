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
 Файл: add_attribute.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить атрибут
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
if(isset($_SESSION['add_attribute']['res'])){
    echo $_SESSION['add_attribute']['res'];
    unset($_SESSION['add_attribute']['res']);
}
?>

<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Добавление атрибута: <?=$attribute_group_id?></span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название атрибута:</div><div class="cont_td_2"><input class="form-control" type="text" name="attribute_name" /></div>
			<div class="cont_td_1">Родительская категория:</div><div class="cont_td_2">
			<select name="category">
        	<option value="0">Основная категория</option>
            <?php 

                echo "<option value=\"\">---------------</option>";

	  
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
		
			?>
            </select>
            </div>
			<div class="cont_td_1">Позиция:</div><div class="cont_td_2"><input class="form-control" type="text" name="attribute_position" placeholder="0" /></div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="attribute_hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
			</div>
	    </div>
    </div>

      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
