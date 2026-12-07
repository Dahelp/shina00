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
 Файл: edit_protector.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование протектора
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Протекторы</h1></div>
    <div class="admin_mn">
        <a href="?plag=protectors" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_protector" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_protector']['res'])){
    echo $_SESSION['edit_protector']['res'];
    unset($_SESSION['edit_protector']['res']);
}
?>
<div id="prot_id" style="display: none;"><?=$protectors['prot_id']?></div>
<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Добавление протектора:</span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Наименование:</div><div class="cont_td_2"><input class="form-control" type="text" name="prot_name" value="<?=htmlspecialchars($protectors['prot_name'])?>" /></div>
			<div class="cont_td_1">Описание:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="prot_text"><?=$protectors['prot_text']?></textarea>
			    <script type="text/javascript">
				    CKEDITOR.replace( 'editor1' );
			    </script>
		    </div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="prot_hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
		    <div class="cont_td_1">Фото:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2">
		        <?php if($protectors['prot_img'] =='' ) { echo "<input type=\"file\" name=\"baseimg\" />"; }
		        else { echo "<div class=\"baseimg\">$baseimg</div>"; }
		        ?>		
		    </div>
        </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=$protectors['url_alt']?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="prot_title" value="<?=$protectors['prot_title']?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="prot_description" value="<?=$protectors['prot_description']?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="prot_keywords" value="<?=$protectors['prot_keywords']?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
