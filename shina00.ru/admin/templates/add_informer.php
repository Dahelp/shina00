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
 Файл: add_informer.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить информер
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Информеры</h1></div>
    <div class="admin_mn">
        <a href="?view=informers" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_informer" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>

<?php
if(isset($_SESSION['add_informer']['res'])){
    echo $_SESSION['add_informer']['res'];
    unset($_SESSION['add_informer']['res']);
}
?>

<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Добавление информера:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название информера:</div><div class="cont_td_2"><input class="form-control" type="text" name="informer_name" /></div>
	        <div class="cont_td_1">Позиция информера:</div><div class="cont_td_2"><input class="form-control" type="text" name="informer_position" placeholder="0"/></div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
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
