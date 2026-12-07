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
 Файл: sitemaps.php
-----------------------------------------------------
 Назначение: админпанель -> Sitemaps
=====================================================
*/

// запрет прямого обращения
define('BYPSHOP', TRUE);
// подключение файла конфигурации
require_once 'config.php';
// подключение контроллера
require_once CONTROLLER;


    $fd = fopen("sitemap.xml", 'w+') or die("не удалось создать файл");
    $text = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
    <urlset
        xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\"
        xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\"
        xsi:schemaLocation=\"http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd\">";

        $query = "SELECT*FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id";
        $result = mysql_query($query);
        while ($row = mysql_fetch_array($result)) {     
            $text.= "<url><loc>".PATH."".$row['url_alt']."".PREFIX."</loc></url>";       
        }
	 
	    $sql_nw = mysql_query("SELECT*FROM news");
	    $nwres = mysql_num_rows($sql_nw);
	    for($i=0; $i<$nwres; $i++) {
  	    $nw = mysql_fetch_array($sql_nw);   
		$text.= "<url><loc>".PATH."".$nw["url_alt"]."".PREFIX."</loc></url>";
        }
	    
		$sql_stm = mysql_query("SELECT*FROM brands");
		$bres = mysql_num_rows($sql_stm);
		for($i=0; $i<$bres; $i++) {
  		$br = mysql_fetch_array($sql_stm);   
		$text.= "<url><loc>".PATH."".$br["alt_cat"]."".PREFIX."</loc></url>";
		}
		
		$sql_pg = mysql_query("SELECT*FROM pages");
		$pgres = mysql_num_rows($sql_pg);
		for($i=0; $i<$pgres; $i++) {
   		$pg = mysql_fetch_array($sql_pg);   
		$text.= "<url><loc>".PATH."".$pg["url_alt"]."".PREFIX."</loc></url>";
		}
		
		$sql_art = mysql_query("SELECT*FROM articles");
		$artres = mysql_num_rows($sql_art);
		for($i=0; $i<$artres; $i++) {
   		$art = mysql_fetch_array($sql_art);   
		$text.= "<url><loc>".PATH."".$art["url_alt"]."".PREFIX."</loc></url>";
		}
		
		$sql_tip = mysql_query("SELECT*FROM tiposize");
		$tipres = mysql_num_rows($sql_tip);
		for($i=0; $i<$tipres; $i++) {
   		$tip = mysql_fetch_array($sql_tip);   
		$text.= "<url><loc>".PATH."".$tip["url_alt_size"]."".PREFIX."</loc></url>";
		}
	 
  $text.= "</urlset>";
  fwrite($fd, $text);
  fclose($fd);

  ?>