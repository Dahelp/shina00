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
 Файл: edit_informer.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование информера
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
if(isset($_SESSION['edit_informer']['res'])){
    echo $_SESSION['edit_informer']['res'];
    unset($_SESSION['edit_informer']['res']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование информера:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название информера:</div><div class="cont_td_2"><input class="form-control" type="text" name="informer_name" value="<?=htmlspecialchars($get_informer['informer_name'])?>" /></div>
	        <div class="cont_td_1">Позиция информера:</div><div class="cont_td_2"><input class="form-control" type="text" name="informer_position" value="<?=$get_informer['informer_position']?>" /></div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
					<?php if($get_informer['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
						if($get_informer['hide']=="hide") { $hide = "Не активный"; $hide_show = "hide"; }
					?>
				 <option value="<?=$hide_show?>" /><?=$hide?></option>
				 <option value="" />------------</option>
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
