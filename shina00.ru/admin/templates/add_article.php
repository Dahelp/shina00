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
 Файл: add_article.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить статью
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
if(isset($_SESSION['add_article']['res'])){
    echo $_SESSION['add_article']['res'];
    unset($_SESSION['add_article']['res']);
}
?>
<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Добавление статьи:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название статьи:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" /></div>
	        <div class="cont_td_1">Позиция статьи:</div><div class="cont_td_2"><input class="form-control" type="text" name="position" value="<?=$_SESSION['add_article']['position']?>" placeholder="0" /></div>
			<div class="cont_td_1">Краткий текст (выводиться в каталоге статей):</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="anons"><?=$_SESSION['add_article']['anons']?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor1' );
</script>
		</div>
	        <div class="cont_td_1">Текст статьи:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor2" class="full-text" name="text"><?=$_SESSION['add_article']['text']?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor2' );
</script>
		</div>
		<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
				 <?php if($_SESSION['auth']['role'] == "3"): // доступно только для старшего админа ?>
					<option value="lock" />Скрытый</option>
				<?php endif; ?>
			  </select>
        </div>
		<div class="cont_td_1">Фото для статьи:</div><div class="cont_td_2"><input type="file" name="baseimg" /></div>
        <?php include ("includes/add_article_tiposize.php"); ?>
	</div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=htmlspecialchars($_SESSION['add_article']['url_alt'])?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=htmlspecialchars($_SESSION['add_article']['title'])?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=htmlspecialchars($_SESSION['add_article']['description'])?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=htmlspecialchars($_SESSION['add_article']['keywords'])?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
<?php unset($_SESSION['add_article']); ?>
