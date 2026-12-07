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
 Файл: edit_cross.php
-----------------------------------------------------
 Назначение: админпанель -> Редактировать кросс номер
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Кроссы</h1></div>
    <div class="admin_mn">
        <a href="?plag=cross" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_cross" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['add_cross']['res'])){
    echo $_SESSION['add_cross']['res'];
    unset($_SESSION['add_cross']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование кросс-номера: ID <?=$cross["goods_id"]?><input type="hidden" name="goods_id" value="<?=$cross["goods_id"]?>" /></span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Код кросс-номера:</div><div class="cont_td_2"><input class="form-control" type="text" name="goods_cross_id" value="<?=$cross["goods_cross_id"]?>" /></div>
			<div class="cont_td_1">Код товара:</div><div class="cont_td_2"><input class="form-control" type="text" name="article" value="<?=$cross["article"]?>" /></div>
		    <div class="cont_td_1">Название:</div><div class="cont_td_2"><input class="form-control" type="text" name="cross_name" value="<?=$cross["cross_name"]?>" /></div>
			<div class="cont_td_1">Краткое наименование:</div><div class="cont_td_2"><input class="form-control" type="text" name="cross_abbreviated_name" value="<?=$cross["cross_abbreviated_name"]?>" /></div>			
		    <?php
			   $sqlabb = mysql_query("SELECT*FROM goods_abbreviated_name WHERE abbreviated_name = '".$cross["cross_abbreviated_name"]."'");
			   $rowabb = mysql_fetch_array($sqlabb);			   
			?><input type="hidden" name="abbreviated_id" value="<?=$rowabb["abbreviated_id"]?>" />
			<div class="cont_td_1">Производитель:</div><div class="cont_td_2">
			    <select name="parent_id">
				
        	        <option value="<?=$cross["manufacturer_id"]?>"><?=$cross["manufacturer_name"]?></option>
					<option value="0">-----------------------------------</option>
                    <?php 

                    $sqlp = "SELECT*FROM manufacturer";
                    $resp = mysql_query($sqlp);
	                $p = mysql_num_rows($resp);
	  
	                    for($i=0; $i<$p; $i++) {
	  
	                    $r=mysql_fetch_array($resp);
	                    $manufacturer_name = $r["manufacturer_name"];
	                    $manufacturer_id = $r["manufacturer_id"];
					
					    echo "<option value=\"$manufacturer_id\">$manufacturer_name</option>";
					
					    }
		
			        ?>
                </select>
			</div>
			<div class="cont_td_1">Тип кросса:</div><div class="cont_td_2">
			  <select name="tip_cross">
			     <?php 
				    if($cross["tip_cross"] == 1) { $tip_cross = "Внешняя часть"; }
					if($cross["tip_cross"] == 2) { $tip_cross = "Внутренняя часть"; }
					if($cross["tip_cross"] == 3) { $tip_cross = "Не определено"; }
					if($cross["tip_cross"] == 4) { $tip_cross = "Комплект из 2х частей"; }
				 ?>
				 <option value="<?=$cross["tip_cross"]?>" /><?=$tip_cross?></option>
				 <option value="0" />-------------</option>
			     <option value="1" />Внешняя часть</option>
				 <option value="2" />Внутренняя часть</option>
				 <option value="3" />Не определено</option>
				 <option value="4" />Комплект из 2х частей</option>
			  </select>
			</div>
			<div class="cont_td_1">Производитель техники:</div><div class="cont_td_2">
			  <select name="equipment_manufacturer">
			  <?php 
				    if($cross["equipment_manufacturer"] == 1) { $equipment = "Да (OEM)"; }
					if($cross["equipment_manufacturer"] == 2) { $equipment = "Нет (Аналог)"; }
				 ?>
				 <option value="<?=$cross["equipment_manufacturer"]?>" /><?=$equipment?></option>
				 <option value="0" />------------</option>
			     <option value="1" />Да (OEM)</option>
				 <option value="2" />Нет (Аналог)</option>
			  </select>
			</div>
		
        </div>
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
