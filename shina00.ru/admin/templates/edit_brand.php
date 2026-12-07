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
 Файл: edit_brand.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование категории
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
if(isset($_SESSION['edit_brand']['res'])){
    echo $_SESSION['edit_brand']['res'];
    unset($_SESSION['edit_brand']);
}
?>
<div id="brand_id" style="display: none;"><?=$brand['brand_id']?></div>
<form action="" method="post" enctype="multipart/form-data">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование категории:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Название категории:</div><div class="cont_td_2"><input class="form-control" type="text" name="brand_name" value="<?=$brand['brand_name']?>" /></div>
			<div class="cont_td_1">Название пункта меню:</div><div class="cont_td_2"><input class="form-control" type="text" name="brand_menu"  value="<?=$brand['brand_menu']?>" placeholder="Заполняется, если отличается от названия" /></div>
	        <div class="cont_td_1">Родительская категория:</div>
<?php 	  
	  if($brand['parent_id'] == 0){$brand_name = "Основная категория";}
      else {
		  
		  $sqlp = "SELECT*FROM brands WHERE brand_id = '".$brand['parent_id']."'";
          $resp = mysql_query($sqlp);
	      $rp = mysql_fetch_array($resp);
	      $brand_name = $rp["brand_name"];
	      $parent_id = $rp["parent_id"];
		  
	  }
        echo "<div class=\"cont_td_2\"><select name=\"parent_id\">
		    <option value=\"".$brand['parent_id']."\">$brand_name</option>
			<option value=\"\">---------------</option>";
	  if($parent_id != 0) { echo "<option value=\"0\">Основная категория</option>"; }
	  
	  $sqlp = "SELECT*FROM brands WHERE brand_name != '".$rp["brand_name"]."'";
      $resp = mysql_query($sqlp);
	  $p = mysql_num_rows($resp);
	  
	  for($i=0; $i<$p; $i++) {
	  
	    $r=mysql_fetch_array($resp);
	    $brand_name2 = $r["brand_name"];
	    $brand_id2 = $r["brand_id"];
	  
	  echo "<option value=\"$brand_id2\">$brand_name2</option>";
	  
	  }

          echo "</select></div>";
 ?>
 <div class="cont_td_1">Тип категории:</div><div class="cont_td_2"><input class="form-control" type="text" name="tip" value="<?=$brand['tip']?>" placeholder="Заполняется, если используются различные варианты вывода шаблона для категорий" /></div>
 <div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="hide">
			    <?php if($brand['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
				      if($brand['hide']=="hide") { $hide = "Не активный"; $hide_show = "show"; }
				?>
				<option value="<?=$hide_show?>" /><?=$hide?></option>
				<option value="" />------------</option>
			    <option value="show" />Активный</option>
				<option value="hide" />Не активный</option>
			  </select>
            </div>
            <div class="cont_td_1">Позиция:</div><div class="cont_td_2"><input class="form-control" type="text" name="position"  value="<?=$brand['position']?>" placeholder="0" /></div>
			<div class="cont_td_1">Описание:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			<textarea id="editor1" class="anons-text" name="brand_content"><?=htmlspecialchars($brand['brand_content'])?></textarea>
                <script type="text/javascript">
	                CKEDITOR.replace( 'editor1' );
                </script>
		    </div>
			<div class="cont_td_1">Фото:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2">
		        <?php if($brand['img_cat'] =='' ) { echo "<input type=\"file\" name=\"baseimg\" />"; }
		        else { echo "<div class=\"baseimg\">$baseimg</div>"; }
		        ?>		
		    </div>		
        
      </div>
	  </div>
	  <div class="cont_table">
    <div class="cont_th"><span>SEO:</span></div>
	<div class="cont_tr">
		    <div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="alt_cat" value="<?=$brand['alt_cat']?>" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="title" value="<?=$brand['title']?>" placeholder="Если пусто, то используется Название" /></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="description" value="<?=$brand['description']?>" placeholder="Описание категории (130-150 символов)" /></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" value="<?=$brand['keywords']?>" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
	</div>        
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
