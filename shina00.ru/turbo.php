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
 Файл: turbo.php
-----------------------------------------------------
 Назначение: Tutbo страницы
=====================================================
*/

// запрет прямого обращения
define('BYPSHOP', TRUE);
// подключение файла конфигурации
require_once 'config.php';
// подключение контроллера
require_once CONTROLLER;

if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
    $protocol = 'https://'.$_SERVER[HTTP_HOST].'/';
    } else {
    $protocol = 'http://'.$_SERVER[HTTP_HOST].'/';
    }

    $date = date("Y-m-d H:m");

    $fd = fopen("userfiles/exportfiles/turbo.xml", 'w+') or die("не удалось создать файл");
    $text = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
              <yml_catalog date=\"".$date."\">
              <shop>
                <name></name>
                <company></company>
                <url>".PATH."</url>
                <currencies>
                  <currency id=\"RUR\" rate=\"1\"/>
                </currencies>
				<categories>";
				
    $query = "SELECT*FROM brands WHERE hide !='hide'";
    $result = mysql_query($query);

while ($r = mysql_fetch_array($result)) {

$brand_id = $r['brand_id'];
$brand_name = $r['brand_name'];
$parentid = $r['parent_id'];
if($parentid =="0"){ $parent = ""; }
else { $parent = "parentId='".$parentid."'"; } 

$text.= "<category id=\"$brand_id\" $parent>$brand_name</category>";           

}

$text.= "</categories>				
				<offers>";

    $query2 = "SELECT*FROM brands, goods, goods_description WHERE brands.brand_id = goods.goods_brandid AND goods.goods_id = goods_description.goods_id AND goods.article != '' AND goods.img != '' AND goods.hide ='show' AND goods.price != '0' AND goods.quantity > '0'";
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
		  if($quantity==0){ $available = "false"; }
		  else { $available = "true"; }	   

          if($img != "") { $img = "".PRODUCTIMG."$img"; }
          else { $img = ""; }
		  
		  $querytur = mysql_query("SELECT*FROM goods WHERE goods_id = '$goods_id'");
		              $tur = mysql_fetch_array($querytur);
					  
					  $content = $tur["content"];
					  $content=str_replace("&nbsp;","",$content);
		              $content=str_replace("&ndash;","",$content);
					  $content=str_replace("&laquo;","",$content);
					  $content=str_replace("&raquo;","",$content);
					  $content=str_replace("&bull;","",$content);
					  $content=str_replace("&frac12;","1/2",$content);
					  if($content !="") { $desc = "".$content.""; }
		              else{			          			  
			  			  
			        $desc = "Купить";
				    $desc .= mb_strtolower($row['name'], 'UTF-8');
				    $desc .= "  и получить скидку можно в нашем магазине SHINA00. Мы официальные поставщики, у нас самые низкие цены на опт и розницу";				
			  
			  
		            }
	   
            $text.= "<offer id=\"$article\" available=\"$available\">
                      <url>".$protocol."$url_alt".PREFIX."</url>
                      <price>$price</price>					 
                      <currencyId>RUR</currencyId>
                      <categoryId>$goods_brandid</categoryId>
                      <picture>$img</picture>
					  <quantity>$quantity</quantity>
					  <store>true</store>
  				      <pickup>true</pickup>
  				      <delivery>true</delivery>
					  <local_delivery_cost></local_delivery_cost>
                      <name>$name</name>
					  <model>$model</model>
                      <vendor>$vendor</vendor>                     
					  <sales_notes></sales_notes>
					  <description>$desc</description>";
					  
			$query = "SELECT*FROM attribute, goods_attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND goods_attribute.goods_id = '".$goods_id."' ORDER BY attribute.attribute_name";
            $result = mysql_query($query);		  
			$n = mysql_num_rows($result);

            for($i=0; $i<$n; $i++){			
            $rows = mysql_fetch_array($result);
            
                      $text.= "<param name=\"".$rows["attribute_name"]."\">".$rows["attribute_text"]."</param>";
            }
$text.= "<country_of_origin></country_of_origin>
</offer>";        
       
     }
	 
/*analogs*/	 

$text.= "</offers>
  </shop>
</yml_catalog>";
fwrite($fd, $text);
fclose($fd);

?>