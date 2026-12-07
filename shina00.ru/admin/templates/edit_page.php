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
 Файл: edit_page.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование страниц меню
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>

<div class="admin_options">
    <div class="admin_h1"><h1>Страницы</h1></div>
    <div class="admin_mn">
        <a href="?view=pages" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_page" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_page']['res'])){
    echo $_SESSION['edit_page']['res'];
    unset($_SESSION['edit_page']['res']);
}
?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование страницы:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название страницы:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" value="<?=htmlspecialchars($get_page['name'])?>" /></div>
			<div class="cont_td_1">Отобразить:</div><div class="cont_td_2">
              <select name="cat_page">			        
			  <?php $sql_ep = mysql_query("SELECT*FROM pages WHERE page_id = '".$get_page['page_id']."'"); 
			        $ep = mysql_fetch_array($sql_ep);
					$cat_page = $ep["cat_page"];
					if($cat_page == 1){ $cat_name_page = "Меню";}
					if($cat_page == 2){ $cat_name_page = "На сайте";}
			  ?>    <option value="<?=$cat_page?>" /><?=$cat_name_page?></option>
			        <option value="" />----------</option>
			        <option value="1" />Меню</option>
				    <option value="2" />На сайте</option>
			  </select>
            </div>
			<div class="cont_td_1">Подкатегория (для меню):</div><div class="cont_td_2">
              <select name="parent_id">
			  <?php $sqlp = mysql_query("SELECT*FROM pages WHERE page_id = '".$get_page['parent_id']."'");
                    $p = mysql_fetch_array($sqlp);
					$name_p = $p["name"];
					$page_pid = $p["page_id"];
			        if($page_pid){
			  ?>
			        <option value="<?=$page_pid?>" /><?=$name_p?></option>
					<option value="0" />------------</option>
				<?php } ?>	
			        <option value="0" />Не выбрано</option>
					<option value="0" />------------</option>
			    <?php $sqlv = mysql_query("SELECT*FROM pages WHERE cat_page ='1' AND parent_id = '0'");
         			  $nv = mysql_num_rows($sqlv);
					
					for($i=0; $i<$nv; $i++) { 
					$rv = mysql_fetch_array($sqlv);
					$page_id = $rv["page_id"];
					$name = $rv["name"];
				?>
					
			        <option value="<?=$page_id?>" /><?=$name?></option>
				<?php } ?>				 
			  </select>
            </div>
	        <div class="cont_td_1">Позиция страницы:</div><div class="cont_td_2"><input class="form-control" type="text" name="position" value="<?=$get_page['position']?>" /></div>
	        <div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
					<?php if($get_page['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
						if($get_page['hide']=="hide") { $hide = "Не активный"; $hide_show = "hide"; }
					?>
				 <option value="<?=$hide_show?>" /><?=$hide?></option>
				 <option value="" />------------</option>
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
			<div class="cont_td_1">Содержание страницы:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="full-text" name="text"><?=$get_page['text']?></textarea>
                  <script type="text/javascript">
                      CKEDITOR.replace( 'editor1' );
                  </script>
		</div>
        </div>
</div>
	  <div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" value="<?=$get_page['url_alt']?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=$get_page['title']?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=$get_page['description']?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=$get_page['keywords']?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
