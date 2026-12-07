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
 Файл: export_products.php
-----------------------------------------------------
 Назначение: админпанель -> Экспорт товаров
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>

<div class="admin_options">
    <div class="admin_h1"><h1>Экспорт товаров</h1></div>
    <div class="admin_mn">
        <a href="?shop=export_products" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<script>
function Selected(a) {
        var label = a.value;
        if (label==1) {
            document.getElementById("Block1").style.display='block';
            document.getElementById("Block2").style.display='none';
			document.getElementById("Block3").style.display='none';
        } else if (label==2) {
            document.getElementById("Block1").style.display='none';
            document.getElementById("Block2").style.display='block';  
			document.getElementById("Block3").style.display='none';			
        } else if (label==3) {
            document.getElementById("Block1").style.display='none';
            document.getElementById("Block2").style.display='none';
			document.getElementById("Block3").style.display='block';        
		} else if (label==4) {
            document.getElementById("Block1").style.display='block';
            document.getElementById("Block2").style.display='none';
			document.getElementById("Block3").style.display='block';
        }
		else {
            document.getElementById("Block1").style.display='none';
            document.getElementById("Block2").style.display='none';
			document.getElementById("Block3").style.display='none';
        }
         
}
</script>
<?php

if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}

echo "<form action=\"\" method=\"post\">
  <div class=\"cont_table\">
    <div class=\"cont_th\"><span>Параметры экспорта:</span></div>
       <div class=\"cont_tr\">
	        <div class=\"cont_td_1\">Формат файла:</div><div class=\"cont_td_2\">
				<select name=\"format\">
					<option value=\"xml\">XML (YML)</option>
					<option value=\"xls_ys\">XLS (Яндекс справочник)</option>
					<option value=\"xls_price_opt\">XLS (Прайс опт)</option>
					<option value=\"xls_price_roznica\">XLS (Прайс розница)</option>
				</select>
			</div>";
			echo "<div class=\"cont_td_1\">Название файла:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"text\" name=\"name_file\" placeholder=\"Укажите название файла для выгрузки (латиница) или цифры\" /></div>";
			
    echo "<div class=\"cont_td_1\">Настройки:</div>
        <div class=\"cont_td_2\">
		    <select id=\"actSelect\" class=\"Validate_Required\" name=\"actSelect\" aria-required=\"true\" onChange=\"Selected(this)\">
                <option value=\"5\">Выгрузить все товары</option>
                <option value=\"1\">Определенную категорию</option>
                <option value=\"2\">Артикул товара</option>
				<option value=\"3\">По производителю</option>
				<option value=\"4\">Категория и производитель</option>
            </select>
		</div>";
		
		
    echo "<div id='Block1' style='display: none;'>
	        <div class=\"cont_td_1\">Категория товара:</div>
			<div class=\"cont_td_2\">"; ?>
			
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
	
<?php echo "</div>
		</div>";
    echo "<div id='Block2' style='display: none;'><div class=\"cont_td_1\">Артикул товара:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"text\" name=\"article\" placeholder=\"Укажите артикул товара для экспорта\" /></div></div>";
	echo "<div id='Block3' style='display: none;'><div class=\"cont_td_1\">Производитель:</div><div class=\"cont_td_2\"><select name=\"vendor\">"; ?>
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
	<?php echo "</select></div></div>";
    echo "</div></div>
        <div class=\"cont_btn\">	
	         <input type=\"submit\" name=\"option\" class=\"btn-success\" value=\"Экспорт\">
        </div>

</form>";

?>