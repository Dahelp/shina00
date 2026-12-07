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
 Файл: add_news.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить новость
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Новости</h1></div>
    <div class="admin_mn">
        <a href="?view=news" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_news" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>	
<?php
if(isset($_SESSION['add_news']['res'])){
    echo $_SESSION['add_news']['res'];
    unset($_SESSION['add_news']['res']);
}
?>

<form action="" method="post" enctype="multipart/form-data">	
<div class="cont_table">
    <div class="cont_th"><span>Добавить новость:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название новости:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" /></div>
	        <div class="cont_td_1">Краткий текст новости:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			    <textarea id="editor1" class="full-text" name="anons"><?=$_SESSION['add_news']['anons']?></textarea>
                    <script type="text/javascript">
	                    CKEDITOR.replace( 'editor1' );
                    </script>
		    </div>
	        <div class="cont_td_1">Полный текст новости:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			    <textarea id="editor2" class="full-text" name="text"><?=$_SESSION['add_news']['text']?></textarea>
                    <script type="text/javascript">
	                    CKEDITOR.replace( 'editor2' );
                    </script>
		    </div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
			<div class="cont_td_1">Фото для новости:</div><div class="cont_td_2"><input type="file" name="baseimg" /></div>
			<div class="cont_td_1">Картинки галереи:</div><div class="cont_td_2" id="btnimg"><input type="file" name="galleryimg[]" /><br />
                <input type="button" id="add" value="Добавить поле" />
                <input type="button" id="del" value="Удалить поле" />
            </div>
	    </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=htmlspecialchars($_SESSION['add_news']['url_alt'])?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=htmlspecialchars($_SESSION['add_news']['title'])?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=htmlspecialchars($_SESSION['add_news']['description'])?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=htmlspecialchars($_SESSION['add_news']['keywords'])?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
<?php unset($_SESSION['add_news']); ?>