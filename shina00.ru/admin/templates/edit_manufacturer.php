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
 Файл: edit_manufacturer.php
-----------------------------------------------------
 Назначение: админпанель -> Редактировать производителя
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
if(isset($_SESSION['edit_manufacturer']['res'])){
    echo $_SESSION['edit_manufacturer']['res'];
    unset($_SESSION['edit_manufacturer']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование производителя:</span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Производитель:</div><div class="cont_td_2"><input class="form-control" type="text" name="manufacturer_name" value="<?=$get_manufacturer['manufacturer_name']?>" /></div>	
        </div>
</div>
	  
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
