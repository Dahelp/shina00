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
 Файл: add_product.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить продукцию
=====================================================
*/

defined('BYPSHOP') or die('Access denied');

?>
<div class="admin_options">
    <div class="admin_h1"><h1>Прайс товаров</h1></div>
    <div class="admin_mn">
        <a href="?shop=price" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_product" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['add_product']['res'])){
    echo $_SESSION['add_product']['res'];
}
?>
<form action="" method="post" enctype="multipart/form-data">
  <div class="cont_table">
    <div class="cont_th"><span>Добавление товара:</span></div>
	    <div class="prod_tab">
	        <input class="prod_input" id="tab_1" type="radio" name="tab" checked="checked" />
		  	<input class="prod_input" id="tab_2" type="radio" name="tab" />
		  	<input class="prod_input" id="tab_3" type="radio" name="tab" />
			<input class="prod_input" id="tab_4" type="radio" name="tab" />
		  	<label for="tab_1" id="tab_l1">Основное</label>
		  	<label for="tab_2" id="tab_l2">Атрибуты</label>
		  	<label for="tab_3" id="tab_l3">SEO</label>
			<label for="tab_4" id="tab_l4" style="padding:0 10px">Доп. параметры</label>			
        <div class="cont_tr_add">		  	
		  <div id="tab_c1">
		    <div class="cont_td_1">Название товара:</div><div class="cont_td_2"><input class="form-control form-name" type="text" name="name" data-field="item" /><div class="form-simvol" data-field="target">0</div></div>
	        <div class="cont_td_1">Родительская категория:</div><div class="cont_td_2">
			<select name="category">
        	<?php foreach($price as $key_parent => $item): ?>
                <?php if(count($item) > 1): // если это родительская категория ?>
                <option disabled=""><?=$item[0]?></option>
                <?php $i = 0; ?>
                <?php foreach($item['sub'] as $key => $sub): // цикл дочерних категорий ?>
                <option <?php if($key == $brand_id OR $key_parent == $brand_id AND $i == 0) {echo "selected"; $i = 1;} ?> value="<?=$key?>">&nbsp;&nbsp;- <?=$sub?></option>
				<?php 
                        $query2 = "SELECT * FROM brands WHERE parent_id = '$key' ORDER BY parent_id, brand_name";
                        $res2 = mysql_query($query2) or die(mysql_query());			
			
			            while($row2 = mysql_fetch_assoc($res2)){							
							echo "<option value=\"".$row2['brand_id']."\">&nbsp;&nbsp;&nbsp;&nbsp;-- ".$row2['brand_name']."</option>";

						
                        $query3 = "SELECT * FROM brands WHERE parent_id = '".$row2['brand_id']."' ORDER BY parent_id, brand_name";
                        $res3 = mysql_query($query3) or die(mysql_query());			
			
			            while($row3 = mysql_fetch_assoc($res3)){							
							echo "<option value=\"".$row3['brand_id']."\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- ".$row3['brand_name']."</option>";				        
			            }
					
			            }
					?>
                <?php endforeach; // конец цикла дочерних категорий ?>
                <?php elseif($item[0]): // если самостоятельная категория ?>
                <option <?php if($key_parent == $brand_id) echo "selected" ?> value="<?=$key_parent?>"><?=$item[0]?></option>
                <?php endif; // конец условия родительская категория ?>
            <?php endforeach; ?>
            </select>
            </div>
	        <div class="cont_td_1">Артикул товара:</div><div class="cont_td_2"><input class="form-control" type="text" name="article" value="<?=$_SESSION['add_product']['article']?>" /></div>
	        <div class="cont_td_1">Цена:</div><div class="cont_td_2"><input class="form-control" type="text" name="price" value="<?=$_SESSION['add_product']['price']?>" /></div>
			<div class="cont_td_1">Цена со скидкой:</div><div class="cont_td_2"><input class="form-control" type="text" name="paysys_action" value="<?=$_SESSION['add_product']['paysys_action']?>" /></div>
			<div class="cont_td_1">Модель:</div><div class="cont_td_2"><input class="form-control" type="text" name="model" value="<?=$_SESSION['add_product']['model']?>" /></div>
            <div class="cont_td_1">Производитель:</div><div class="cont_td_2"><select name="vendor">
                    <?php 

                    $sqlp = "SELECT*FROM manufacturer";
                    $resp = mysql_query($sqlp);
	                $p = mysql_num_rows($resp);
	  
	                    for($i=0; $i<$p; $i++) {
	  
	                    $r=mysql_fetch_array($resp);
	                    $manufacturer_name = $r["manufacturer_name"];
	                    $manufacturer_id = $r["manufacturer_id"];
					
					    echo "<option value=\"$manufacturer_name\">$manufacturer_name</option>";
					
					    }
		
			        ?>
                </select></div>
	        <div class="cont_td_1">Описание:</div><div class="cont_td_2"></div>
	        <div class="cont_td_3">
			    <textarea id="editor1" class="anons-text" name="content"><?=$_SESSION['add_product']['content']?></textarea>
                <script type="text/javascript">
	                CKEDITOR.replace( 'editor1' );
                </script>
		    </div>
	        <div class="cont_td_1">Отметить как:</div><div class="cont_td_2">
	            <input type="checkbox" name="new" value="1" /> Новинка <br />
                <input type="checkbox" name="hits" value="1" /> Лидер продаж <br />
                <input type="checkbox" name="sale" value="1" /> Распродажа <br />
			</div>
            <div class="cont_td_1">Статус:</div><div class="cont_td_2">
			<select name="hide">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
				 <option value="lock" />Закрытый от индексации</option>
			  </select>
				</div>
			<div class="cont_td_1">Статус наличия:</div><div class="cont_td_2">
			<select name="stock_status_id">
			    <option value="1" />В наличии</option>
				<option value="2" />Нет в наличии</option>
				<option value="3" />Под заказ</option>
				<option value="4" />Ожидается поступление</option>
			</select>
		</div>
		<div class="cont_td_1">Количество:</div><div class="cont_td_2"><input class="form-control" type="text" name="quantity" value="" /></div>	
            <div class="cont_td_1">Фото товара:</div><div class="cont_td_2"><input type="file" name="baseimg" /></div>
	        <div class="cont_td_1">Картинки галереи:</div><div class="cont_td_2" id="btnimg"><input type="file" name="galleryimg[]" /><br />
                <input type="button" id="add" value="Добавить поле" />
                <input type="button" id="del" value="Удалить поле" />
            </div>
        </div><!-- form-1 -->
		<div id="tab_c2">
		<table id="table_container">
             <tr>
                    <td><strong>Атрибут</strong></td><td><strong>Текст</strong></td><td></td>
             </tr>
        </table>
        <br/>
        <div style="float:right;padding:0 30px 0 0"><input type="button" value="Добавить атрибут" class="bt_add" onclick="return add_new_image();"></div>
		</div><!-- form-2 -->
		<div id="tab_c3">
		<div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" placeholder="Если пусто, создается автоматически" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control form-name" type="text" name="title" placeholder="Если пусто, то используется Название" data-field="item2" /><div class="form-simvol" data-field="target2">0</div></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control form-name" type="text" name="description" placeholder="Описание категории (130-150 символов)" data-field="item3" /><div class="form-simvol" data-field="target3">0</div></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" placeholder="Заполняются через запятую (4-6 фраз)" /></div>
			<div class="cont_td_1">Теги товара:<br /></div><div class="cont_td_2"><input class="form-control" type="text" name="name_tag" placeholder="Заполняются через запятую (1-5 фраз)" value="" /></div>
            
		</div><!-- form-3 -->
		<div id="tab_c4">
			<div class="cont_td_1">Рекомендуемые товары:</div><div class="cont_td_2"><input class="form-control" type="text" name="recomend" placeholder="Артикул товара, через запятую" /></div>
			<div class="cont_td_1">Ссылка на видео:</div><div class="cont_td_2"><input class="form-control" type="text" name="url_video" placeholder="Ссылка на видео" /></div>
			<div class="cont_td_1">Ключевые слова для поиска:<br /></div><div class="cont_td_2"><input class="form-control" type="text" name="abbreviated_name" placeholder="Аббревиатура для поиска, слова заполняется слитно через запятую" /></div>            
		</div><!-- form-4 -->
		<div style="clear:both"></div>
		</div>
		</div> 
		
    </div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
<?php unset($_SESSION['add_product']); ?>	
<script type="text/javascript">
var total = 0;
function add_new_image(){
   total++;
   $('<tr>')
   .attr('id','tr_image_'+total)
   .css({lineHeight:'20px'})
   .append (
       $('<td>')
       .attr('id','td_name_'+total)
       .css({padding:'5px 10px',width:'30%'})
       .append(
           $('<select>')
           .css({padding:'5px 10px',width:'80%'})
           .attr('name','product_attribute['+total+'][attribute_id]')
		   .attr('class','form-control')
<?php 
$sqlp = "SELECT*FROM attribute WHERE attribute_group_id = '0'";
      $resp = mysql_query($sqlp);
	  $p = mysql_num_rows($resp);
	  
	  for($i=0; $i<$p; $i++) {
	  
	    $r=mysql_fetch_array($resp);
	    $attribute_name = $r["attribute_name"];
	    $attribute_id = $r["attribute_id"];
?>
		   .append(
		       $('<option>')               
			   .attr('value','<?=$attribute_id?>')
			   .css({color:'green'})
			   .append(
			      document.createTextNode("<?=$attribute_name?>")
				)
           )
		   <?php 
		   
		   $sqlp3 = "SELECT*FROM attribute WHERE attribute_group_id = '".$attribute_id."'";
           $resp3 = mysql_query($sqlp3);
	       $p3 = mysql_num_rows($resp3);
	  
	         for($j=0; $j<$p3; $j++) {
	  
	        $r3=mysql_fetch_array($resp3);
	        $attribute_name3 = $r3["attribute_name"];
	        $attribute_id3 = $r3["attribute_id"];		   
		   ?>
		   .append(
		       $('<option>')               
			   .attr('value','<?=$attribute_id3?>')
			   .append(
			      document.createTextNode("-- <?=$attribute_name3?>")
				)
           )		   
		   
<?php } } ?>
       )                             
                              
    )
	.append (
       $('<td>')
       .attr('id','td_text_'+total)
       .css({padding:'5px 10px',width:'40%'})
       .append(
           $('<textarea />')
           .css({padding:'5px 10px',width:'80%'})
           .attr('id','attribute_text_'+total)
           .attr('name','product_attribute['+total+'][text]')
		   .attr('class','form-control')
       )                             
                              
    )
    .append(
        $('<td>')
        .css({padding:'5px 10px',width:'15%'})
        .append(
           $('<span id="progress_'+total+'"><a href="#" onclick="$(\'#tr_image_'+total+'\').remove();" class="bt_edit">Удалить</a></span>')
         )
     )
     .appendTo('#table_container');                
}
$(document).ready(function() {
    add_new_image();
});
</script>
