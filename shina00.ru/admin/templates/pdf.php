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
 Файл: pdf.php
-----------------------------------------------------
 Назначение: админпанель -> PDF
=====================================================
*/

defined('BYPSHOP') or die('Access denied');

header("Content-Type: text/html; charset=utf8");
require_once("dompdf/dompdf_config.inc.php");
require_once("dompdf/dompdf_config.custom.inc.php");
include( "../config.php" );

$sql = mysql_query("SELECT*FROM goods WHERE goods_id ='".$_GET['mod']."'");
$n = mysql_num_rows($sql);
mysql_set_charset( 'utf8' );

for($k=0; $k<$n; $k++) {
	
	$r = mysql_fetch_array($sql);
	$name = $r["name"];
	$model = $r["model"];
	$img = $r["img"];
	$goods_id = $r["goods_id"];
	$goods_brandid = $r["goods_brandid"];
	
	$htmls .= "<!DOCTYPE html>	
		<html>	
			<head>		
				<meta http-equiv='Content-Type' content='text/html; charset=utf8' />
				<title>$model</title>
			
<style type=\"text/css\">
*{margin:0;padding:0}
@page { margin: 120px 40px; }
body{margin:0;padding:0;font-family: calibri}
.name{width:100%}
.name h1{font-size:18px;margin:0;padding:0 0 40px 0;text-transform: uppercase;color: #0E486E;}
.main{width:100%;padding:0;margin:100px 0 0 30px}
.shapka{position:fixed;width:100%;height:90px;background:#06aa53;float:left;}
.logo{float:left;width:40%}
.logo img{width:68px;padding:18px 0 0 20px}
.info{float:right;width:60%;text-align:right;padding:20px 30px 0 0;color:#fff;}
.tell{font-size:14px;}
.main_img{float:left;width:45%}
.main_info{float:right;width:55%}
.vpr_hart{width:375px;}
.vpr_hart table{width:100%}
.vpr_hart tr.tr1{background: url('https://vsemposhine.ru/views/bypshop/images/dott.png') 0 14px repeat-x;}
.vpr_hart td.td1{float:left;text-align:left;font-size:12px}
.vpr_hart td.td2{float:right;text-align:right;font-size:12px}
.inf_1{float:left;width:45%}
.inf_2{float:right;width:45%}
.analog_table{width:100%;border:1px solid #06aa53}
.analog_table2{width:100%;border:1px solid #06aa53}
.analog_tr{text-align:center;height:25px}
.analog_td1{float:left;width:125px;height:25px;padding:3px 0;font-size:12px}
.analog_td2{float:left;width:100px;height:25px;padding:3px 0;margin:0 0 0 125px;font-size:12px}
.analog_td3{float:left;width:125px;height:25px;padding:3px 0;margin:0 0 0 225px;font-size:12px}
.analog_td-1{width:187,5px;height:25px;float:left;padding:3px 0;font-size:12px}
.analog_td-2{width:187,5px;height:25px;float:left;padding:3px 0;margin:0 0 0 187,5px;font-size:12px}
.analog{float:right;width:49%;padding:20px 0 0 0;vertical-align: top;}
.cross{float:left;width:49%;padding:20px 0 0 0;vertical-align: top;}
.zag{width:100%;border-bottom:1px solid #06aa53}
.zag h4{background:#06aa53;padding:3px 15px 7px 15px;margin:0;width:90px;color:#fff}
.block{float:left;width:100%;margin:0 30px}
.block-2{width:100%;margin:30px 30px 0 30px}
</style>				
			</head>		
			<body>
			    <div class=\"shapka\">
				    <div class=\"logo\"><img src=\"https://vsemposhine.ru/views/bypshop/images/mlogo.jpg\" /></div>
					<div class=\"info\">
					    <div class=\"inf_1\"><span class=\"tell\">Тел: +7 (985) 067-62-24</span><br /><span class=\"tell\">Skype/WhatsApp: +7 (985) 067-62-24</span></div>
						<div class=\"inf_2\">Email: info@vsemposhine.ru<br />vsemposhine.ru</div>
					</div>
				</div>								
				<div class=\"main\">
				<div class=\"name\"><h1>".$r["name"]."</h1></div>
				    <div class=\"main_img\">";
						
						if($img !="") {
					        $htmls .= "<img src=\"https://vsemposhine.ru/userfiles/product_img/baseimg/$img\" width=\"300\" />";
						}else {
							$htmls .= "<img src=\"https://vsemposhine.ru/userfiles/nof_orig.jpg\" width=\"300\" />";
						}
						
						$htmls .= "<br /><div style=\"color:#555;font-size:12px;padding:10px 0 0 30px\">Артикул: ".$r["article"]."</div></div>
					<div class=\"main_info\">					    
					    <div class=\"vpr_hart\">
				            <table>
							    
										<tr class=\"tr1\">
											<td class=\"td1\"><span style=\"background:#fff;padding:0 12px 0 0\">Производитель</span></td>
											<td class=\"td2\"><span style=\"background:#fff;padding:0 0 0 12px\">".$r["vendor"]."</span></td>
										</tr>
										<tr class=\"tr1\">
											<td class=\"td1\"><span style=\"background:#fff;padding:0 12px 0 0\">Модель</span></td>
											<td class=\"td2\"><span style=\"background:#fff;padding:0 0 0 12px\">".$r["model"]."</span></td>
										</tr>";
							
							            $sql_att2 = mysql_query("SELECT * FROM attribute, goods_attribute WHERE attribute.attribute_id = goods_attribute.attribute_group_id AND goods_attribute.goods_id = '".$r['goods_id']."' GROUP BY goods_attribute.attribute_group_id ORDER BY attribute.attribute_position ASC");
					            	    $rat2 = mysql_num_rows($sql_att2);
										mysql_set_charset( 'utf8' );
										
					            	    for($j=0; $j<$rat2; $j++) {
					            		    $ra2 = mysql_fetch_array($sql_att2);
					            		    $attribute_name2 = $ra2["attribute_name"];
					            		    $attribute_group_id2 = $ra2["attribute_group_id"];
											
				                        $htmls .= "<thead>
                                        <tr>
                                        <td colspan=\"2\"><strong>".$attribute_name2."</strong></td>
                                        	    </tr>
                                            </thead>
                                        <tbody>";			
			
				
			
			                            $sql_att = mysql_query("SELECT*FROM attribute, goods_attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND goods_attribute.attribute_group_id = '".$attribute_group_id2."' AND goods_attribute.goods_id = '".$r['goods_id']."' ORDER BY attribute.attribute_position");
					                    $rat = mysql_num_rows($sql_att);					            
										mysql_set_charset( 'utf8' );
										
					                    for($i=0; $i<$rat; $i++) {
					
					            	        $ra = mysql_fetch_array($sql_att);
					            	        $attribute_name = $ra["attribute_name"];					            	       
					            	        $attribute_text  = $ra["attribute_text"];
					
					                        $htmls .= "<tr class=\"tr1\">
															<td class=\"td1\"><span style=\"background:#fff;padding:0 12px 0 0\">$attribute_name</span></td>
															<td class=\"td2\"><span style=\"background:#fff;padding:0 0 0 12px\">$attribute_text</span></td>
													</tr>";
				                        } 
								
					                    $htmls .= "</tbody>";
					                    } 
                                        $htmls .= "</table>			    
					
                        </div>
				
					</div>
				</div>
			<div style=\"clear:both\"></div>
			<div class=\"block\">
			<div class=\"cross\">";
				
				    $sqlan3 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '1'");
				    $resan3 = mysql_num_rows($sqlan3);
					
				    $sqlan2 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '1' LIMIT 15");
				    $resan2 = mysql_num_rows($sqlan2);
					if($resan2){
					$htmls .= "<div class=\"zag\"><h4>OEM номера</h4></div><div class=\"analog_table\">"; 
					for($g=0; $g<$resan2; $g++) {
						$ran2 = mysql_fetch_array($sqlan2);
						$cross_name2 = $ran2["cross_name"];
						$manufacturer_name2 = $ran2["manufacturer_name"];
						$tip_cross2 = $ran2["tip_cross"];
						$cross_abbreviated_name2 = $ran2["cross_abbreviated_name"];
						
						if($tip_cross2 == 1){ $tip_cross2 = "Внешняя часть";}
						if($tip_cross2 == 2){ $tip_cross2 = "Внутренняя часть";}
						if($tip_cross2 == 4){ $tip_cross2 = "Комплект из 2х частей";}
						
						$color2 = ($g % 2) ? "#fff" :'#eee';
                        if($tip_cross2 != 3) { 						
                            $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color2\"><div class=\"analog_td1\">$manufacturer_name2</div><div class=\"analog_td2\">$cross_name2</div><div class=\"analog_td3\">$tip_cross2</div></div>";						
						}else {
						    $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color2\"><div class=\"analog_td-1\">$manufacturer_name2</div><div class=\"analog_td-2\">$cross_name2</div></div>";																			
						}
					  }
					  
					  $htmls .= "</div>";
					   }
			$htmls .= "</div>
            
            <div class=\"analog\">";

                      $sqlan4 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '2'");
				      $resan4 = mysql_num_rows($sqlan4);
					  
				      $sqlan = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '2' LIMIT 15");
				      $resan = mysql_num_rows($sqlan);
                      if($resan){
					  $htmls .= "<div class=\"zag\"><h4>Аналоги</h4></div><div class=\"analog_table\">";
  
					  for($t=0; $t<$resan; $t++) {
						$ran = mysql_fetch_array($sqlan);
						$cross_name = $ran["cross_name"];
						$manufacturer_name = $ran["manufacturer_name"];
						$tip_cross = $ran["tip_cross"];
						$cross_abbreviated_name = $ran["cross_abbreviated_name"];
						
						if($tip_cross == 1){ $tip_cross = "Внешняя часть";}
						if($tip_cross == 2){ $tip_cross = "Внутренняя часть";}
						if($tip_cross == 4){ $tip_cross = "Комплект из 2х частей";}
						
						$color = ($t % 2) ? "#fff" :'#eee';
						if($tip_cross != 3) { 						
                            $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color\"><div class=\"analog_td1\">$manufacturer_name</div><div class=\"analog_td2\">$cross_name</div><div class=\"analog_td3\">$tip_cross</div></div>";						
						}else {
						    $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color\"><div class=\"analog_td-1\">$manufacturer_name</div><div class=\"analog_td-2\">$cross_name</div></div>";																			
						}
					  } 
                    $htmls .= "</div>";
					   }
				
			$htmls .= "</div>
			</div>";
			
            if($resan3 > 15 or $resan4 > 15) { 

			    $htmls .= "<div style=\"page-break-before: always;\"></div>
				<div style=\"clear:both\"></div>
				<div class=\"block-2\">
			<div class=\"cross\">";				

				    $sqlan5 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '1' LIMIT 15, 33");
				    $resan5 = mysql_num_rows($sqlan5);
					if($resan5){
					$htmls .= "<div class=\"zag\"><h4>OEM номера</h4></div><div class=\"analog_table\">"; 
					for($g5=0; $g5<$resan5; $g5++) {
						$ran5 = mysql_fetch_array($sqlan5);
						$cross_name5 = $ran5["cross_name"];
						$manufacturer_name5 = $ran5["manufacturer_name"];
						$tip_cross5 = $ran5["tip_cross"];
						$cross_abbreviated_name5 = $ran5["cross_abbreviated_name"];
						
						if($tip_cross5 == 1){ $tip_cross5 = "Внешняя часть";}
						if($tip_cross5 == 2){ $tip_cross5 = "Внутренняя часть";}
						if($tip_cross5 == 4){ $tip_cross5 = "Комплект из 2х частей";}
						
						$color5 = ($g5 % 2) ? "#fff" :'#eee';
                        if($tip_cross5 != 3) { 						
                            $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color5\"><div class=\"analog_td1\">$manufacturer_name5</div><div class=\"analog_td2\">$cross_name5</div><div class=\"analog_td3\">$tip_cross5</div></div>";						
						}else {
						    $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color5\"><div class=\"analog_td-1\">$manufacturer_name5</div><div class=\"analog_td-2\">$cross_name5</div></div>";																			
						}
					  }
					  
					  $htmls .= "</div>";
					   }
			$htmls .= "</div>
            
            <div class=\"analog\">";
					  
				      $sqlan6 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '2' LIMIT 15, 33");
				      $resan6 = mysql_num_rows($sqlan6);
                      if($resan6){
					  $htmls .= "<div class=\"zag\"><h4>Аналоги</h4></div><div class=\"analog_table\">";
  
					  for($t6=0; $t6<$resan6; $t6++) {
						$ran6 = mysql_fetch_array($sqlan6);
						$cross_name6 = $ran6["cross_name"];
						$manufacturer_name6 = $ran6["manufacturer_name"];
						$tip_cross6 = $ran6["tip_cross"];
						$cross_abbreviated_name6 = $ran6["cross_abbreviated_name"];
						
						if($tip_cross6 == 1){ $tip_cross6 = "Внешняя часть";}
						if($tip_cross6 == 2){ $tip_cross6 = "Внутренняя часть";}
						if($tip_cross6 == 4){ $tip_cross6 = "Комплект из 2х частей";}
						
						$color6 = ($t6 % 2) ? "#fff" :'#eee';
						if($tip_cross6 != 3) { 						
                            $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color6\"><div class=\"analog_td1\">$manufacturer_name6</div><div class=\"analog_td2\">$cross_name6</div><div class=\"analog_td3\">$tip_cross6</div></div>";						
						}else {
						    $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color6\"><div class=\"analog_td-1\">$manufacturer_name6</div><div class=\"analog_td-2\">$cross_name6</div></div>";																			
						}
					  } 
                    $htmls .= "</div>";
					   }
				
			$htmls .= "</div>
			</div>";
				

			}

			if($resan3 > 48 or $resan4 > 48) { 

			    $htmls .= "<div style=\"page-break-before: always;\"></div>
				<div style=\"clear:both\"></div>
				<div class=\"block-2\">
			<div class=\"cross\">";				

				    $sqlan7 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '1' LIMIT 48, 33");
				    $resan7 = mysql_num_rows($sqlan7);
					if($resan7){
					$htmls .= "<div class=\"zag\"><h4>OEM номера</h4></div><div class=\"analog_table\">"; 
					for($g7=0; $g7<$resan7; $g7++) {
						$ran7 = mysql_fetch_array($sqlan7);
						$cross_name7 = $ran7["cross_name"];
						$manufacturer_name7 = $ran7["manufacturer_name"];
						$tip_cross7 = $ran7["tip_cross"];
						$cross_abbreviated_name7 = $ran7["cross_abbreviated_name"];
						
						if($tip_cross7 == 1){ $tip_cross7 = "Внешняя часть";}
						if($tip_cross7 == 2){ $tip_cross7 = "Внутренняя часть";}
						if($tip_cross7 == 4){ $tip_cross7 = "Комплект из 2х частей";}
						
						$color7 = ($g7 % 2) ? "#fff" :'#eee';
                        if($tip_cross7 != 3) { 						
                            $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color7\"><div class=\"analog_td1\">$manufacturer_name7</div><div class=\"analog_td2\">$cross_name7</div><div class=\"analog_td3\">$tip_cross7</div></div>";						
						}else {
						    $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color7\"><div class=\"analog_td-1\">$manufacturer_name7</div><div class=\"analog_td-2\">$cross_name7</div></div>";																			
						}
					  }
					  
					  $htmls .= "</div>";
					   }
			$htmls .= "</div>
            
            <div class=\"analog\">";
					  
				      $sqlan8 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$r['goods_id']."' AND goods_cross.equipment_manufacturer = '2' LIMIT 48, 33");
				      $resan8 = mysql_num_rows($sqlan8);
                      if($resan8){
					  $htmls .= "<div class=\"zag\"><h4>Аналоги</h4></div><div class=\"analog_table\">";
  
					  for($t8=0; $t8<$resan8; $t8++) {
						$ran8 = mysql_fetch_array($sqlan8);
						$cross_name8 = $ran8["cross_name"];
						$manufacturer_name8 = $ran8["manufacturer_name"];
						$tip_cross8 = $ran8["tip_cross"];
						$cross_abbreviated_name8 = $ran8["cross_abbreviated_name"];
						
						if($tip_cross8 == 1){ $tip_cross8 = "Внешняя часть";}
						if($tip_cross8 == 2){ $tip_cross8 = "Внутренняя часть";}
						if($tip_cross8 == 4){ $tip_cross8 = "Комплект из 2х частей";}
						
						$color8 = ($t8 % 2) ? "#fff" :'#eee';
						if($tip_cross8 != 3) { 						
                            $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color8\"><div class=\"analog_td1\">$manufacturer_name8</div><div class=\"analog_td2\">$cross_name8</div><div class=\"analog_td3\">$tip_cross8</div></div>";						
						}else {
						    $htmls .= "<div class=\"analog_tr\" style=\"background-color:$color8\"><div class=\"analog_td-1\">$manufacturer_name8</div><div class=\"analog_td-2\">$cross_name8</div></div>";																			
						}
					  } 
                    $htmls .= "</div>";
					   }
				
			$htmls .= "</div>
			</div>";
				

			}            
			
			$htmls .= "</body>
		
		</html>";

	    
	    $dompdf = new DOMPDF();
	    $dompdf->load_html($htmls);
		$dompdf->render();
		$date = date("Y-m-d");
		$canvas = $dompdf->get_canvas();
		$font = Font_Metrics::get_font("calibri", "12");
		$canvas->page_text(500, 770, "страница {PAGE_NUM} - {PAGE_COUNT}", $font, 10, array(0,0,0));
		$canvas->page_text(260, 770, "".$name."", $font, 10, array(0,0,0));
		$canvas->page_text(43, 770, $date, $font, 10, array(0,0,0));
		$pdf = $dompdf->output();
		$pdf_name = "".$goods_id."";
		$file_location = "../userfiles/pdf/".$pdf_name.".pdf";
		file_put_contents($file_location,$pdf);
		if($_SESSION['page']) { $pg = "&page=".$_SESSION['page'].""; }
		$date = date("Y-m-d");
		$sql_pdf = mysql_query("SELECT*FROM goods_pdf WHERE goods_id ='".$_GET['mod']."'");
		$n_pdf = mysql_num_rows($sql_pdf);
		if($n_pdf>0) {			
			$update_pdf = "UPDATE goods_pdf SET                    
					date_modified_pdf = '$date'
					WHERE goods_id = '".$_GET['mod']."'";
			$update_pdf = mysql_query($update_pdf) or die(mysql_error()); ?>
			<meta http-equiv="refresh" content="0; url=?shop=cat&category=<?=$goods_brandid?><?=$pg?>"> 
			<?php
		}else{
			$insert_pdf = "INSERT INTO goods_pdf (goods_id, date_post_pdf, date_modified_pdf, url_pdf, hide_pdf)
                        VALUES ('".$_GET['mod']."', '$date', '$date', 'userfiles/pdf/".$pdf_name.".pdf', 'show')";
			$insert_pdf = mysql_query($insert_pdf); ?>
			<meta http-equiv="refresh" content="0; url=?shop=cat&category=<?=$goods_brandid?><?=$pg?>"> 
			<?php
			
		}

}		

		
		

?>
