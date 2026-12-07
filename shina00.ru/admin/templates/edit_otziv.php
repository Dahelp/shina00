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
 Файл: edit_otziv.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование отзыва
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Отзывы</h1></div>
    <div class="admin_mn">
        <a href="?shop=otziv" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_otziv" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_otziv']['res'])){
    echo $_SESSION['edit_otziv']['res'];
    unset($_SESSION['edit_otziv']);
}
?>

<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование отзыва:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Артикул товара:</div><div class="cont_td_2"><input class="form-control" type="text" name="goods_id" value="<?=htmlspecialchars($get_otziv['article'])?>" /></div>
			<div class="cont_td_1">Название товара:</div><div class="cont_td_2"><?=htmlspecialchars($get_otziv['name'])?></div>
		    <div class="cont_td_1">Дата:</div><div class="cont_td_2"><input class="form-control" type="text" name="otz_date" value="<?=htmlspecialchars($get_otziv['otz_date'])?>" /></div>
			<div class="cont_td_1">Имя:</div><div class="cont_td_2"><input class="form-control" type="text" name="otz_imya" value="<?=htmlspecialchars($get_otziv['otz_imya'])?>" /></div>
			<div class="cont_td_1">Отзыв:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			    <textarea id="editor1" class="full-text" name="otz_text"><?=$get_otziv['otz_text']?></textarea>
                    <script type="text/javascript">
                      CKEDITOR.replace( 'editor1' );
                    </script>
		    </div>
	        <div class="cont_td_1">Город:</div><div class="cont_td_2"><input class="form-control" type="text" name="otz_sity" value="<?=$get_otziv['otz_sity']?>" /></div>
			<div class="cont_td_1">Оценка:</div><div class="cont_td_2">
			    <select name="otz_bal">
			        <option value="5" />5</option>
				    <option value="4" />4</option>
					<option value="3" />3</option>
					<option value="2" />2</option>
					<option value="1" />1</option>
			    </select>
			</div>
	        <div class="cont_td_1">Статус:</div><div class="cont_td_2">
                <select name="otz_hide">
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