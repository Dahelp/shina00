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
 Файл: add_technics.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить технику
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Техника</h1></div>
    <div class="admin_mn">
        <a href="?plag=technics" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_technics" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['add_technics']['res'])){
    echo $_SESSION['add_technics']['res'];
    unset($_SESSION['add_technics']);
}
?>
<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Добавление техники:</span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Тип техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="tip_technics" placeholder="Минипогрузчик" /></div>
			<div class="cont_td_1">Марка техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_technics" placeholder="Bobcat" /></div>
			<div class="cont_td_1">Модель техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="model_technics" placeholder="S130" /></div>
			<div class="cont_td_1">Описание:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="info_technics"><?=$_SESSION['add_technics']['info_technics']?></textarea>
			    <script type="text/javascript">
				    CKEDITOR.replace( 'editor1' );
			    </script>
		    </div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
        </div>
		<div class="cont_td_1">Позиция:</div><div class="cont_td_2"><input class="form-control" type="text" name="position_technics" value="<?=$_SESSION['add_technics']['position_technics']?>" placeholder="0" /></div>
		    <div class="cont_td_1">Фото:</div><div class="cont_td_2"><input type="file" name="baseimg" /></div>
        </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=htmlspecialchars($_SESSION['add_technics']['url_alt'])?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=htmlspecialchars($_SESSION['add_technics']['title'])?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=htmlspecialchars($_SESSION['add_technics']['description'])?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=htmlspecialchars($_SESSION['add_technics']['keywords'])?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
