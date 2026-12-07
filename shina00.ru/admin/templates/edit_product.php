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
 Файл: edit_product.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование продукции
=====================================================
*/

defined('BYPSHOP') or die('Access denied'); $categories = get_cat();
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Прайс товаров</h1></div>
    <div class="admin_mn">
        <a href="?shop=price" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_product" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_product']['res'])){
    echo $_SESSION['edit_product']['res'];
    unset($_SESSION['edit_product']);
}

?>

<div class="crosh">
<?php

if( isset($_GET['goods_id']) ){
	$goods_id = (int)$_GET['goods_id'];
	// массив данных продукта
	$get_goods = get_product($goods_id);
	// получаем ID категории
	$id = $get_product['goods_brandid'];
}else{
	$id = (int)$_GET['category'];
}

// хлебные крошки
// return true (array not empty) || return false
$breadcrumbs_array = breadcrumbs($categories, $id);

if($breadcrumbs_array){
	$breadcrumbs = "<a href='?shop=price'><i class='fa fa-home' aria-hidden='true'></i></a> / ";
	foreach($breadcrumbs_array as $id => $title){
		$breadcrumbs .= "<a href='" .PATHADMIN. "?shop=cat&amp;category={$id}'>{$title}</a> / ";
	}
	if( !isset($get_product) ){
		$breadcrumbs = rtrim($breadcrumbs, " / ");
		$breadcrumbs = preg_replace("#(.+)?<a.+>(.+)</a>$#", "$1<span>$2</span>", $breadcrumbs);
	}else{
		$breadcrumbs .= $get_product['name'];
	}
}else{
	$breadcrumbs = "<a href='?shop=price'><i class='fa fa-home' aria-hidden='true'></i></a> / Каталог";
}

?>
<?=$breadcrumbs;?>

</div> <!-- .kroshka -->

<div id="goods_id" style="display: none;"><?=$get_product['goods_id']?></div>
<form action="" method="post" enctype="multipart/form-data">
  <div class="cont_table">
    <div class="cont_th"><span>Редактирование товара:</span><div class="admin_options" style="float:right;padding: 16px 15px 0 0;"><a class="btn btn-add" href="?shop=add_copy_product&amp;goods_id=<?=$get_product['goods_id']?>"><i class="fa fa-clone" aria-hidden="true"></i></a></div></div>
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
		    <div class="cont_td_1">Название товара:</div>
				<div class="cont_td_2">
					<input class="form-control form-name <?php $namesimvol = strlen(utf8_decode($get_product['name'])); if($namesimvol>=5 && $namesimvol<= 200) { echo "brd-green"; } if($namesimvol<=5 OR $namesimvol>= 200) { echo "brd-red"; } ?>" type="text" name="name" value="<?=htmlspecialchars($get_product['name'])?>" data-field="item" />
					<div data-field="target" class="form-simvol"><?php echo strlen(utf8_decode($get_product['name'])); ?></div>
				</div>
	        <div class="cont_td_1">Родительская категория:</div><div class="cont_td_2"><select name="category">
			<?php
                $sql_opt = mysql_query("SELECT*FROM brands, goods WHERE brands.brand_id = goods.goods_brandid AND goods.goods_id = '".$get_product['goods_id']."'");
				$opt = mysql_fetch_array($sql_opt);				
            ?>
                <option value="<?=$opt["brand_id"]?>"><?=$opt["brand_name"]?></option>
				<option value="">----------------------</option>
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
	  <div class="clr"></div>
	  <div class="cont_td_1">Артикул товара:</div><div class="cont_td_2"><input class="form-control" type="text" name="article" value="<?=htmlspecialchars($get_product['article'])?>" /></div>
	  <div class="cont_td_1">Цена:</div><div class="cont_td_2"><input class="form-control" type="text" name="price" value="<?=$get_product['price']?>" /></div>
	  <div class="cont_td_1">Цена со скидкой:</div><div class="cont_td_2"><input class="form-control" type="text" name="paysys_action" value="<?=$get_product['paysys_action']?>" /></div>
	  <div class="cont_td_1">Модель:</div><div class="cont_td_2"><input class="form-control" type="text" name="model" value="<?=$get_product['model']?>" /></div>
	  <div class="cont_td_1">Производитель:</div><div class="cont_td_2">
			    <select name="vendor">
				
        	        <option value="<?=$get_product["vendor"]?>"><?=$get_product["vendor"]?></option>
					<option value="0">-----------------------------------</option>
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
                </select>
			</div>
	  <div class="cont_td_1">Подробное описание:</div><div class="cont_td_2"></div>
	  <div class="cont_td_3">
			<textarea id="editor1" class="anons-text" name="content"><?=htmlspecialchars($get_product['content'])?></textarea>
<script type="text/javascript">
	CKEDITOR.replace( 'editor1' );
</script>
		</div>
	    <div class="cont_td_1">Отметить как:</div><div class="cont_td_2">
	        <input type="checkbox" name="new" value="1" <?php if($get_product['new']==1) { echo 'checked=""'; } ?> /> Новинка <br />
        	<input type="checkbox" name="hits" value="1" <?php if($get_product['hits']==1) { echo 'checked=""'; } ?> /> Лидер продаж <br />
            <input type="checkbox" name="sale" value="1" <?php if($get_product['sale']==1) { echo 'checked=""'; }  ?> /> Распродажа (акция) <br />
		</div>
        <div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
			<select name="hide">
			<?php 
			    if($get_product['ghide']=="show"){$hide_text="Активный";}
				if($get_product['ghide']=="hide"){$hide_text="Не активный";}
				if($get_product['ghide']=="lock"){$hide_text="Закрытый от индексации";}
			?>
			    <option value="<?=$get_product['ghide']?>" /><?=$hide_text?></option>
			    <option value="" />----------</option>
			    <option value="show" />Активный</option>
				<option value="hide" />Не активный</option>
				<option value="lock" />Закрытый от индексации</option>
			</select>
		</div>
		<div class="cont_td_1">Статус наличия:</div><div class="cont_td_2">
			<select name="stock_status_id">
			    <?php 
			    if($get_product['stock_status_id']=="1"){$stock_status_text="В наличии";}
				if($get_product['stock_status_id']=="0"){$stock_status_text="Нет в наличии";}
			    ?>
			    <option value="<?=$get_product['stock_status_id']?>" /><?=$stock_status_text?></option>
			    <option value="" />----------</option>
			    <option value="1" />В наличии</option>
				<option value="0" />Нет в наличии</option>
				<!--<option value="3" />Под заказ</option>
				<option value="4" />Ожидается поступление</option>-->
			</select>
		</div>
		<div class="cont_td_1">Количество:</div><div class="cont_td_2"><input class="form-control" type="text" name="quantity" value="<?=$get_product['quantity']?>" /></div>
        <div class="cont_td_1">Фото товара:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2">
		<?php if($get_product['img'] =='' ) { echo "<input type=\"file\" name=\"baseimg\" />"; }
		else { echo "<div class=\"baseimg\">$baseimg</div>"; }
		?>		
		</div>
	    <div class="cont_td_1">Картинки галереи:<br /><span class="small">Для удаления картинки кликните по ней</span></div><div class="cont_td_2"><div class="slideimg"><?=$imgslide?></div><div id="filesUpload"></div></div>
        <div class="cont_td_1"></div><div class="cont_td_2">
            <div id="butUpload">Выбрать файл</div>            
        </div>
		</div><!-- form-1 -->
		<div id="tab_c2">
		<table id="table_container">
             <tr>
                    <td><strong>Атрибут</strong></td><td><strong>Текст</strong></td><td></td>
             </tr>
<?php 

$sql_att = "SELECT*FROM goods_attribute, attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND goods_attribute.goods_id = '$goods_id'";
$row_att = mysql_query($sql_att);
$ratt = mysql_num_rows($row_att);

  for($k=0; $k<$ratt; $k++ ) {
	
	$rt = mysql_fetch_array($row_att);
	$attribute_id = $rt["attribute_id"];
	$attribute_text = $rt["attribute_text"];
	$attribute_name = $rt["attribute_name"];
	
	echo "<tr id=\"tr_image_$k\" style=\"line-height: 20px;\">
	        <td id=\"td_name_$k\" style=\"padding: 5px 10px; width: 30%;\">
			    <select style=\"padding: 5px 10px; width: 80%;\" name=\"product_attribute[$k][attribute_id]\" class=\"form-control\">
				    <option value=\"$attribute_id\" />$attribute_name</option>
				</select>
			</td>
			<td id=\"td_text_$k\" style=\"padding: 5px 10px; width: 40%;\">
			    <textarea rows=\"1\" style=\"padding: 15px 10px 0 10px; width: 80%;\" id=\"attribute_text_$k\" name=\"product_attribute[$k][text]\" class=\"form-control\">$attribute_text</textarea>
			</td>
			<td style=\"padding: 5px 10px; width: 15%;\">
			    <span id=\"progress_$k\"><a href=\"#\" onclick=\"$('#tr_image_$k').remove();\" class=\"bt_edit\">Удалить</a></span>
			</td>
			</tr>";
	
}

?>
        </table>
        <br/>
        <div style="float:right;padding:0 30px 0 0"><input type="button" value="Добавить атрибут" class="bt_add" onclick="return add_new_image();"></div>
		</div><!-- form-2 -->
		<div id="tab_c3">
		<div class="cont_td_1">Ссылка страницы:</div><div class="cont_td_2"><span class="span-url">../</span><input class="form-control" id="span-url" type="text" name="url_alt" placeholder="Если пусто, создается автоматически" value="<?=$get_prod_desc['url_alt']?>" /></div>
	        <div class="cont_td_1">Заголовок:<br />(&lt;title&gt;&lt;/title&gt;)</div><div class="cont_td_2"><input class="form-control form-name <?php $titlesimvol = strlen(utf8_decode($get_product['name'])); if($titlesimvol >4 && $titlesimvol < 71) { echo "brd-green"; } if($titlesimvol < 5 OR $titlesimvol > 70) { echo "brd-red"; } ?>" type="text" name="title" placeholder="Если пусто, то используется Название" value="<?=$get_prod_desc['title']?>" data-field="item2" /><div class="form-simvol" data-field="target2"><?php echo strlen(utf8_decode($get_prod_desc['title'])); ?></div></div>
			<div class="cont_td_1">Ключевое описание:<br />(&lt;meta name="description" /&gt;)</div><div class="cont_td_2"><input class="form-control form-name <?php $descriptionsimvol = strlen(utf8_decode($get_product['name'])); if($descriptionsimvol > 4 && $descriptionsimvol < 171) { echo "brd-green"; } if($descriptionsimvol <5 OR $descriptionsimvol > 170) { echo "brd-red"; } ?>" type="text" name="description" placeholder="Описание категории (130-150 символов)" value="<?=$get_prod_desc['description']?>" data-field="item3" /><div class="form-simvol" data-field="target3"><?php echo strlen(utf8_decode($get_prod_desc['description'])); ?></div></div>
			<div class="cont_td_1">Ключевые слова:<br />(&lt;meta name="keywords" /&gt;)</div><div class="cont_td_2"><input class="form-control" type="text" name="keywords" placeholder="Заполняются через запятую (4-6 фраз)" value="<?=$get_prod_desc['keywords']?>" /></div>			
			<div class="cont_td_1">Теги товара:<br /></div><div class="cont_td_2"><input class="form-control" type="text" name="name_tag" placeholder="Заполняются через запятую (1-5 фраз)" value="<?php
                $query = "SELECT name_tg FROM tags WHERE goods_tg = '".$get_product['goods_id']."'";
                $res = mysql_query($query);
                $name_tg = array(); // Создаем массив
                 while ($row = mysql_fetch_row($res)) { // Перебираем все выбранные из MySQL значения в созданный массив $names
                        $name_tg[] = $row[0]; 
                 }
                 echo implode(', ', $name_tg).""; //Выводим выборку из массива через запятую после последнего значения ставим точку
                unset ($name_tg); // удаляем массив $names если больше не нужен.  
			?>" /></div>
		</div><!-- form-3 -->
		<div id="tab_c4">
			<div class="cont_td_1">Рекомендуемые товары:</div><div class="cont_td_2"><input class="form-control" type="text" name="recomend" value="<?=$get_product['recomend']?>" placeholder="Артикул товара, через запятую" /></div>
			<div class="cont_td_1">Ссылка на видео:</div><div class="cont_td_2"><input class="form-control" type="text" name="url_video" value="<?=$get_product['url_video']?>" placeholder="Ссылка на видео" /></div>
			<div class="cont_td_1">Ключевые слова для поиска:<br /></div><div class="cont_td_2"><input class="form-control" type="text" name="abbreviated_name" placeholder="Аббревиатура для поиска, слова заполняется слитно" value="<?php
                $query_abb = "SELECT abbreviated_name FROM goods_abbreviated_name WHERE goods_id = '".$get_product['goods_id']."'";
                $res_abb = mysql_query($query_abb);
                $abbreviated_name = array(); // Создаем массив
                 while ($row_abb = mysql_fetch_row($res_abb)) { // Перебираем все выбранные из MySQL значения в созданный массив $names
                        $abbreviated_name[] = $row_abb[0]; 
                 }
                 echo implode(', ', $abbreviated_name).""; //Выводим выборку из массива через запятую после последнего значения ставим точку
                unset ($abbreviated_name); // удаляем массив $names если больше не нужен.  
			?>" /></div>
			<div class="cont_td_1">QR-code:</div><div class="cont_td_2">
				<?php 				
					//set it to writable location, a place for temp generated PNG files
					$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'qrcode/temp'.DIRECTORY_SEPARATOR;
	
					//html PNG location prefix
					$PNG_WEB_DIR = ''.PATHADMIN.'templates/qrcode/temp/';
					include "qrcode/qrlib.php"; 
					
					//ofcourse we need rights to create temp dir
					if (!file_exists($PNG_TEMP_DIR))
					mkdir($PNG_TEMP_DIR);
    
    
					$filename = $PNG_TEMP_DIR.''.$get_product['model'].'_'.$get_product['goods_id'].'.png';
					
					//processing form input
					//remember to sanitize user input in real-life solution !!!
					$errorCorrectionLevel = 'L';
					if(isset($_REQUEST['level']) && in_array($_REQUEST['level'], array('L','M','Q','H')))
					$errorCorrectionLevel = $_REQUEST['level'];    

					$matrixPointSize = 4;
					if(isset($_REQUEST['size']))
					$matrixPointSize = min(max((int)$_REQUEST['size'], 1), 10);
	
					QRcode::png(''.PATH.''.$get_prod_desc['url_alt'].'', $filename, $errorCorrectionLevel, $matrixPointSize, 2); 
					
					 //display generated file
					echo "<img src='".$PNG_WEB_DIR.basename($filename)."' />";
				
				?>
			</div>
		</div><!-- form-4 -->
		<div style="clear:both"></div>
		</div>
		</div> 
		
    </div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>
<?php $ratt = $ratt - 1;?>
<script type="text/javascript">
var total = <?=$ratt?>;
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

<script type="text/javascript">
// загрузка картинок
var button = $("#butUpload"), interval; // кнопка загрузки + интервал ожидания
var path = '<?=GALLERYIMG?>photos/'; // путь к папке превью
var id = $("#goods_id").text(); // ID товара

new AjaxUpload(button, {
    action: './',
    name: 'userfile',
    data: {id: id},
    onSubmit: function(file, ext){
        if (! (ext && /^(jpg|png|jpeg|gif)$/i.test(ext))){
            alert('Запрещенный тип файла');
            // cancel upload
            return false;
        }
        button.text("Загрузка");
        this.disable();
        
        interval = window.setInterval(function(){
            var text = button.text();
            if(text.length < 11){
                button.text(text + '.');
            }else{
                button.text("Загрузка");
            }
        },300);
    },
    onComplete: function(file, response){
        button.text("Загрузить еще?");
        window.clearInterval(interval);
        this.enable();
        var res = JSON.parse(response);
        if(res.answer == "OK"){
            $("#filesUpload").append("<img src='" + path + res.file + "' />");
        }else{
            alert(res.answer);
        }
    }
});
</script>