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
 Файл: edit_article.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование статеи
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>

<div class="admin_options">
    <div class="admin_h1"><h1>Статьи</h1></div>
    <div class="admin_mn">
        <a href="?view=articles" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_article" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_article']['res'])){
    echo $_SESSION['edit_article']['res'];
    unset($_SESSION['edit_article']['res']);
}
?>

<div id="tid" style="display: none;"><?=$articles['articles_id']?></div>
<div id="put" style="display: none;">articles</div>
<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование статьи:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название статьи:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" value="<?=htmlspecialchars($articles['name'])?>" /></div>
	        <div class="cont_td_1">Позиция статьи:</div><div class="cont_td_2"><input class="form-control" type="text" name="position" value="<?=htmlspecialchars($articles['position'])?>" placeholder="0" /></div>
	        <div class="cont_td_1">Дата статьи:</div><div class="cont_td_2"><input class="form-control" type="text" name="date" value="<?=$articles['date']?>" /></div>
			<div class="cont_td_1">Краткий текст (выводиться в каталоге статей):</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="anons"><?=$articles['anons']?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor1' );
</script>
		</div>
	        <div class="cont_td_1">Текст статьи:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor2" class="full-text" name="text"><?=$articles['text']?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor2' );
</script>
		</div>
		<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
            <select name="hide">				
				<?php if($articles['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
				      if($articles['hide']=="hide") { $hide = "Не активный"; $hide_show = "hide"; }
					  if($articles['hide']=="lock") { $hide = "Скрытый"; $hide_show = "lock"; }
				?>
				 <option value="<?=$hide_show?>" /><?=$hide?></option>
				 <option value="" />------------</option>
			    <option value="show" />Активный</option>
				<option value="hide" />Не активный</option>
				<?php if($_SESSION['auth']['role'] == "3"): // доступно только для старшего админа ?>
					<option value="lock" />Скрытый</option>
				<?php endif; ?>
			</select>
        </div>
		<div class="cont_td_1">Фото:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2">
		<?php if($articles['img'] =='' ) { echo "<input type=\"file\" name=\"baseimg\" />"; }
		else { echo "<div class=\"baseimg\">$baseimg</div>"; }
		?>		
		</div>
		<?php include ("includes/edit_article_tiposize.php"); ?>
		</div>
	  </div>

<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
	<div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=$articles['url_alt']?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=$articles['title']?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=$articles['description']?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=$articles['keywords']?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
