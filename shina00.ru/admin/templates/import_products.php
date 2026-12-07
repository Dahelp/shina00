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
 Файл: import_products.php
-----------------------------------------------------
 Назначение: админпанель -> Импорт товаров
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>

<div class="admin_options">
    <div class="admin_h1"><h1>Импорт товаров</h1></div>
    <div class="admin_mn">
        <a href="?shop=import_products" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>

<?php

if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}

echo "<form action=\"\" method=\"post\" enctype=\"multipart/form-data\">
  <div class=\"cont_table\">
    <div class=\"cont_th\"><span>Параметры импорта:</span></div>
       <div class=\"cont_tr\">
	        <div class=\"cont_td_1\">Формат файла:</div><div class=\"cont_td_2\">
				<select name=\"format\">
					<option value=\"xml\">XML</option>
				</select>
			</div>";
?>			
	<div class="cont_td_1">Категория:</div><div class="cont_td_2">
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
			            }
					?>
                <?php endforeach; // конец цикла дочерних категорий ?>
                <?php elseif($item[0]): // если самостоятельная категория ?>
                <option <?php if($key_parent == $brand_id) echo "selected" ?> value="<?=$key_parent?>"><?=$item[0]?></option>
                <?php endif; // конец условия родительская категория ?>
            <?php endforeach; ?>
            </select>
            </div>
			
<?php echo "<div class=\"cont_td_1\">URL-файл:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"text\" name=\"url_file\" placeholder=\"Укажите URL путь к файлу\"/></div>";
        

echo "</div></div>
        <div class=\"cont_btn\">	
	         <input type=\"submit\" name=\"imports\" class=\"btn-success\" value=\"Импортировать\">
        </div>

</form>";

?>