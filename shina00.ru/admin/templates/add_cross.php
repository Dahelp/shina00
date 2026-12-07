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
 Файл: cross.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить кросс номера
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
    <div class="cont_th"><span>Добавление кросс-номера:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Код кросс-номера:</div><div class="cont_td_2"><input class="form-control" type="text" name="goods_cross_id" placeholder="<?=$num_cross?>" /></div>
			<div class="cont_td_1">Код товара:</div><div class="cont_td_2"><input class="form-control" type="text" name="goods_id" /></div>
		    <div class="cont_td_1">Название:</div><div class="cont_td_2"><input class="form-control" type="text" name="cross_name" /></div>
			<div class="cont_td_1">Краткое наименование:</div><div class="cont_td_2"><input class="form-control" type="text" name="cross_abbreviated_name" /></div>			
		    <div class="cont_td_1">Производитель:</div><div class="cont_td_2">
			    <select name="parent_id">
        	        <option value="0">Выберите производителя</option>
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
			     <option value="1" />Внешняя часть</option>
				 <option value="2" />Внутренняя часть</option>
				 <option value="3" />Не определено</option>
				 <option value="4" />Комплект из 2х частей</option>
			  </select>
			</div>
			<div class="cont_td_1">Производитель техники:</div><div class="cont_td_2">
			  <select name="equipment_manufacturer">
			     <option value="1" />Да (OEM)</option>
				 <option value="2" />Нет (Аналог)</option>
			  </select>
			</div>
		
        </div>
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
