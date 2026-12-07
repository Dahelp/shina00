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
 Файл: add_brand.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить категорию
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Категории</h1></div>
    <div class="admin_mn">
        <a href="?shop=brands" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_brand" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['add_brand']['res'])){
    echo $_SESSION['add_brand']['res'];
    unset($_SESSION['add_brand']);
}
?>
<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Добавление категории:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название категории:</div><div class="cont_td_2"><input class="form-control" type="text" name="brand_name" /></div>
			<div class="cont_td_1">Название пункта меню:</div><div class="cont_td_2"><input class="form-control" type="text" name="brand_menu" placeholder="Заполняется, если отличается от названия" /></div>
			<div class="cont_td_1">Родительская категория:</div><div class="cont_td_2">
			    <select name="parent_id">
        	<option value="0">Основная категория</option>
            <?php 

                $sqlp = "SELECT*FROM brands WHERE brand_name != '".$rp["brand_name"]."'";
                $resp = mysql_query($sqlp);
	            $p = mysql_num_rows($resp);
	  
	                for($i=0; $i<$p; $i++) {
	  
	                $r=mysql_fetch_array($resp);
	                $brand_name = $r["brand_name"];
	                $brand_id = $r["brand_id"];
					
					echo "<option value=\"$brand_id\">$brand_name</option>";
					
					}
		
			?>

        </select></div>
		<div class="cont_td_1">Тип категории:</div><div class="cont_td_2"><input class="form-control" type="text" name="tip" placeholder="Заполняется, если используются различные варианты вывода шаблона для категорий" /></div>
		<div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
			<div class="cont_td_1">Позиция:</div><div class="cont_td_2"><input class="form-control" type="text" name="position" placeholder="0" /></div>
			<div class="cont_td_1">Описание:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			    <textarea id="editor1" class="anons-text" name="brand_content"><?=$_SESSION['add_brand']['brand_content']?></textarea>
                <script type="text/javascript">
	                CKEDITOR.replace( 'editor1' );
                </script>
		    </div>
			<div class="cont_td_1">Фото категории:</div><div class="cont_td_2"><input type="file" name="baseimg" /></div>
		
        </div>
</div>
<div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="alt_cat" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
