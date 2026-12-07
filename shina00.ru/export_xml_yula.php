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
 Файл: news.php
-----------------------------------------------------
 Назначение: админпанель -> Новости
=====================================================
*/

// запрет прямого обращения
define('BYPSHOP', TRUE);
// подключение файла конфигурации
require_once 'config.php';
// подключение контроллера
require_once CONTROLLER;
  
$goods_id = $_GET["id"];
$date = date("Y-m-d H:m");

  $fd = fopen("export_yula.xml", 'w+') or die("не удалось создать файл");
  $text = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
              <yml_catalog date=\"".$date."\">
              <shop>
				<offers>";

  $query2 = "SELECT*FROM brands, goods, goods_description WHERE brands.brand_id = goods.goods_brandid AND goods.goods_id = goods_description.goods_id AND goods.hide = 'show' AND goods.price != '0' GROUP BY goods.article";
  $result2 = mysql_query($query2);

     while ($row = mysql_fetch_array($result2)) {

          $goods_id = $row['goods_id'];
          $goods_brandid = $row['goods_brandid'];
          $article = $row['article'];
          $price = $row['price'];
          $name = $row['name'];
		  $model = $row['model'];
          $vendor = $row['vendor'];
          $url_alt = $row['url_alt'];
          $img = $row['img'];
          $quantity = $row['quantity'];
		  $content = $row['content'];
		  if($quantity==0){ $available = "false"; }
		  else { $available = "true"; }
		  $content = strip_tags($content);
		  $content = substr($content, 0, 250);
		  $content = rtrim($content, "!,.-");
		  $content = substr($content, 0, strrpos($content, ' '));		  

       if($img != "") { $img = "https://shina00.ru/userfiles/product_img/baseimg/$img"; }
       else { $img = ""; }
	   
           $text.= "<offer id=\"$article\">
                      <url>https://shina00.ru/".$url_alt."".PREFIX."</url>
                      <price>$price</price>                      
                      <youlaCategoryId>1</youlaCategoryId>
					  <youlaCategoryId>110</youlaCategoryId>
					  <address>Московская область, городской округ Подольск, микрорайон Климовск, ул. Коммунальная, 26, стр. 2</address>
					  <phone>8 925 134-77-34</phone>
					  <managerName>Максим</managerName>					  
                      <picture>$img</picture>
                      <name>$name</name>
					  <description>
                         <![CDATA[";
							$query = "SELECT*FROM attribute, goods_attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND goods_attribute.goods_id = '".$goods_id."' ORDER BY attribute.attribute_name";
							$result = mysql_query($query);		  
							$n = mysql_num_rows($result);

							for($i=0; $i<$n; $i++){			
							$rows = mysql_fetch_array($result);
			
								$text.= "".$rows["attribute_name"].": ".$rows["attribute_text"]."\r\n";
							
							}
                         $text.= "]]>
                      </description>
					 </offer>";        
       
     }

$text.= "</offers>
  </shop>
</yml_catalog>";
fwrite($fd, $text);
fclose($fd);  
  ?>