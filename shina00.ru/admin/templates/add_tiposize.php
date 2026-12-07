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
 Файл: add_tiposize.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить описание к размеру шины
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Типоразмеры</h1></div>
    <div class="admin_mn">
	    <a href="?plag=config_tiposize" class="btn btn-conf" data-tooltip="Настройки"><i class="fa fa-cogs" aria-hidden="true"></i></a>
	    <a href="?plag=tiposize" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_tiposize" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>	
	</div>
</div>
<?php
if(isset($_SESSION['add_tiposize']['res'])){
    echo $_SESSION['add_tiposize']['res'];
    unset($_SESSION['add_tiposize']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Добавление описания к типоразмеру:</span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Типоразмер:</div><div class="cont_td_2"><input class="form-control" type="text" name="size" value="<?=$_GET["size"]?>" placeholder="Размер шины" /></div>
			<div class="cont_td_1">Описание:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="text"><?=$_SESSION['add_tiposize']['text']?></textarea>
			    <script type="text/javascript">
				    CKEDITOR.replace( 'editor1' );
			    </script>
		    </div>        
        </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
			<?php 
				$sqlop = mysql_query("SELECT*FROM options WHERE tip = 'tiposize' AND alt_name = 'url_alting_size'");
				$pq = mysql_fetch_array($sqlop);
			?>
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt_size" value="<?php if($pq["znachenie"]) { echo "".$pq["znachenie"]."-";} ?><?=$_GET["size"]?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title_size" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description_size" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords_size" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
<div class="cont_btn">	
	<input type="submit" class="btn-success" value="Добавить">
</div>

</form>
