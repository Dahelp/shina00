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
 Файл: edit_link.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование стр. информера
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Страницы информера</h1></div>
    <div class="admin_mn">
        <a href="?view=informers" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_link" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_link']['res'])){
    echo $_SESSION['edit_link']['res'];
    unset($_SESSION['edit_link']['res']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование страницы информера:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название страницы:</div><div class="cont_td_2"><input class="form-control" type="text" name="link_name" value="<?=htmlspecialchars($get_link['link_name'])?>" /></div>
	        <div class="cont_td_1">Информер:</div><div class="cont_td_2"><select name="parent_informer">
                <?php foreach($informers as $item): ?>
                    <option <?php if($item['informer_id'] == $get_link['parent_informer']) echo "selected" ?> value="<?=$item['informer_id']?>"><?=$item['informer_name']?></option>
                <?php endforeach; ?>
                </select></div>
	        <div class="cont_td_1">Позиция страницы:</div><div class="cont_td_2"><input class="form-control" type="text" name="links_position" value="<?=$get_link['links_position']?>" placeholder="0" /></div>
	        <div class="cont_td_1">Содержание страницы:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			    <textarea id="editor1" class="full-text" name="text"><?=$get_link['text']?></textarea>
                     <script type="text/javascript">
	                     CKEDITOR.replace( 'editor1' );
                     </script>
		    </div>
			<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
				<?php if($get_link['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
						if($get_link['hide']=="hide") { $hide = "Не активный"; $hide_show = "hide"; }
					?>
				 <option value="<?=$hide_show?>" /><?=$hide?></option>
				 <option value="" />------------</option>
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
	  </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
	<div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=$get_link['url_alt']?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=$get_link['title']?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=$get_link['description']?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=$get_link['keywords']?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>