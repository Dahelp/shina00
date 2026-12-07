<?php defined('BYPSHOP') or die('Access denied');

function export_products_xml($actSelect, $category, $article, $vendor, $name_file){

	if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
		$protocol = 'https://'.$_SERVER[HTTP_HOST].'/';
	} else {
		$protocol = 'http://'.$_SERVER[HTTP_HOST].'/';
	}

    if($actSelect=="1") { $act = "WHERE goods_brandid = '$category'"; }
	if($actSelect=="2") { $act = "WHERE article = '$article'"; }
	if($actSelect=="3") { $act = "WHERE vendor = '$vendor'"; }
	if($actSelect=="4") { $act = "WHERE vendor = '$vendor' AND goods_brandid = '$category'"; }
	if($actSelect=="5") { $act = ""; }
	
	$sqlpr = mysql_query("SELECT*FROM goods $act");
	$epr = mysql_fetch_array($sqlpr);
	if($epr["article"]!="") {    

    $date = date("Y-m-d H:m");

    $fd = fopen("../userfiles/exportfiles/".$name_file.".xml", 'w+') or die("не удалось создать файл");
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
	
	if($actSelect=="4") { $goodsid = "AND goods.vendor = '".$vendor."' AND goods.goods_brandid = '".$category."'"; $brandid = "WHERE brand_id = '".$epr["goods_brandid"]."'"; }
	if($actSelect=="3") { $goodsid = "AND goods.vendor = '".$vendor."'"; $brandid = "WHERE brand_id = '".$epr["goods_brandid"]."'"; }
	if($actSelect=="2") { $goodsid = "AND goods.goods_id = '".$epr["goods_id"]."'"; $brandid = "WHERE brand_id = '".$epr["goods_brandid"]."'"; }
	if($actSelect=="1") { $goodsid = "AND goods.goods_brandid = '".$category."'"; $brandid = "WHERE brand_id = '".$epr["goods_brandid"]."'";  }
				
    $query = "SELECT*FROM brands ".$brandid." ORDER BY brand_id";
    $result = mysql_query($query);

while ($r = mysql_fetch_array($result)) {

$brand_id = $r['brand_id'];
$brand_name = $r['brand_name'];
$parent = " parentId=\"".$r['parent_id']."\"";             
$text.= "<category id=\"$brand_id\"$parent>$brand_name</category>";           

}

$text.= "</categories>				
				<offers>";

    $query2 = "SELECT*FROM brands, goods, goods_description WHERE brands.brand_id = goods.goods_brandid AND goods.goods_id = goods_description.goods_id ".$goodsid." ";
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
					  <description></description>";
					  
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

$text.= "</offers>
  </shop>
</yml_catalog>";
fwrite($fd, $text);
fclose($fd);

$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Товар экспортирован!</div></div>";
	}
else { 
    $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Артикул товара не существует, попробуйте ввести другой!</div></div>";
 }
}

function export_products_xls_ys($actSelect, $category, $article, $vendor, $name_file){

if($actSelect=="3") { $goodsid = "AND goods.vendor = '".$vendor."'"; }
if($actSelect=="2") { $goodsid = "AND goods.article = '".$article."'"; }
if($actSelect=="1") { $goodsid = "AND goods.goods_brandid = '".$category."'";  }	
if($actSelect=="4") { $act = "WHERE vendor = '$vendor' AND goods_brandid = '$category'"; }
if($actSelect=="5") { $act = ""; }
	
$sql = "SELECT brands.brand_name, goods.name, goods.price, goods.img, goods.hits, goods.stock_status_id, goods.content FROM brands, goods, goods_description WHERE brands.brand_id = goods.goods_brandid AND goods.goods_id = goods_description.goods_id ".$goodsid." AND goods.article != ''";
$result = mysql_query($sql);
 
 if(!$result) {
 exit(mysql_error());
 }
 
 $price_list = array();
 for($i = 0;$i < mysql_num_rows($result);$i++) {
    $price_list[] = mysql_fetch_assoc($result);
 }	
	
require_once "classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0);
$active_sheet = $objPHPExcel->getActiveSheet();
   
//Создаем шапку таблички данных
$active_sheet->setCellValue('A1','Категорий');
$active_sheet->setCellValue('B1','Название');
$active_sheet->setCellValue('C1','Описание');
$active_sheet->setCellValue('D1','Цена');
$active_sheet->setCellValue('E1','Фото');
$active_sheet->setCellValue('F1','Популярный товар');
$active_sheet->setCellValue('G1','В наличии');

$row_start = 2;
$i = 0;
foreach($price_list as $item) {
 $row_next = $row_start + $i;
 
	if($item['hits'] ==1){ $hit = "Да"; }
	if($item['hits'] ==0){ $hit = "Нет"; }
	if($item['stock_status_id'] ==1){ $stock = "Да"; }
	if($item['stock_status_id'] ==0){ $stock = "Нет"; }
 
 $active_sheet->setCellValue('A'.$row_next,$item['brand_name']);
 $active_sheet->setCellValue('B'.$row_next,$item['name']);
 $active_sheet->setCellValue('C'.$row_next,$item['content']);
 $active_sheet->setCellValue('D'.$row_next,$item['price']);
 $active_sheet->setCellValue('E'.$row_next, ''.PRODUCTIMG.''.$item['img'].'');
 $active_sheet->setCellValue('F'.$row_next,$hit);
 $active_sheet->setCellValue('G'.$row_next,$stock);
 
 $i++;
}
	
header("Content-Type:application/vnd.ms-excel");
header("Content-Disposition:attachment;filename=".$name_file.".xls");
 
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$path_files = "../userfiles/exportfiles/".$name_file.".xls";
$objWriter->save($path_files);
 

}

function export_products_xls_price_roznica($actSelect, $category, $article, $vendor, $name_file){
	
	if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
		$protocol = 'https://'.$_SERVER[HTTP_HOST].'/';
	} else {
		$protocol = 'http://'.$_SERVER[HTTP_HOST].'/';
	}
	
if($actSelect=="3") { $goodsid = " AND goods.vendor = '".$vendor."'"; }	
if($actSelect=="2") { $goodsid = " AND goods.article IN (".$article.")"; }
if($actSelect=="1") { $goodsid = " AND goods.goods_brandid = '".$category."'";  }	
if($actSelect=="4") { $goodsid = " AND goods.vendor = '$vendor' AND goods.goods_brandid = '$category'"; }
if($actSelect=="5") { $goodsid = ""; }
	
require_once "classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0);
$active_sheet = $objPHPExcel->getActiveSheet();
$active_sheet->getColumnDimension('A')->setWidth(3);
$active_sheet->getColumnDimension('B')->setWidth(25);
$active_sheet->getColumnDimension('C')->setAutoSize(true);
$active_sheet->getColumnDimension('D')->setWidth(15);
$active_sheet->getColumnDimension('E')->setWidth(20);
$active_sheet->getRowDimension(1)->setRowHeight(30);
$active_sheet->getStyle(1)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
$active_sheet->getStyle(1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$active_sheet->getStyle(1)->getFont()->setBold(true);
//Создаем шапку таблички данных
$active_sheet->setCellValue('A1','№');
$active_sheet->setCellValue('B1','Номенклатура (код)');
$active_sheet->setCellValue('C1','Номенклатура');
$active_sheet->setCellValue('D1','Остаток');
$active_sheet->setCellValue('E1','Цена, розница');

$styleArray = array(
  'font' => array(
    'underline' => PHPExcel_Style_Font::UNDERLINE_SINGLE,	
	'color' => array('rgb' => '0000FF')
  )
);

if($actSelect=="2") {
	
	$goodsql = mysql_query("SELECT goods.name, goods.goods_id, goods.price, goods.quantity, goods.article, goods_description.url_alt FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.hide = 'show'$goodsid ORDER BY FIELD(goods.article, ".$article.")");
	$resg = mysql_num_rows($goodsql);
	$n=2;
	for($j=0; $j<$resg; $j++) {
		$row_next = $n + $j;
		$rg = mysql_fetch_array($goodsql);
		$position = $j+1;
		$active_sheet->setCellValue('A'.($row_next),$position);
		$active_sheet->setCellValue('B'.($row_next),$rg['article']);
		$active_sheet->setCellValue('C'.($row_next),$rg['name']);

		$active_sheet->getCell('C'.$row_next)->getHyperlink()->setUrl(''.$protocol.'/'.$rg['url_alt'].''.PREFIX.'');
		$active_sheet->getCell('C'.$row_next)->getHyperlink()->setTooltip('Переход в карточку товара на сайт');

		// У текста нужно сделать синий цвет и подчеркивание

		$active_sheet->getStyle('C'.$row_next)->applyFromArray(

			array(
				'font' => array(
					'color' => array(
					'rgb' => '0000FF'
					), 
				'underline' => 'single'
				)
			)
		);
		$active_sheet->setCellValue('D'.($row_next),$rg['quantity']);		
		$active_sheet->setCellValue('E'.($row_next),$rg['price']);
		
	}
	
}
else {
	$querycat = mysql_query("SELECT brand_name, brand_id FROM brands WHERE brand_id = '7' AND hide = 'show' ORDER BY tip DESC");

$ncat = mysql_num_rows($querycat);

$n=2;
for($d=0; $d<$ncat; $d++) {
	$row_next = $n + $d;
	$rc = mysql_fetch_array($querycat);
	
	$active_sheet->mergeCells('A'.$row_next.':D'.$row_next.'');
	$active_sheet->setCellValue('A'.$row_next,$rc['brand_name']);
	
	$goodsql = mysql_query("SELECT goods.name, goods.goods_id, goods.price, goods.quantity, goods.article, goods_description.url_alt FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.hide = 'show' AND goods.goods_brandid = '".$rc['brand_id']."' ORDER BY goods.name DESC");
	$resg = mysql_num_rows($goodsql);
	
	for($j=0; $j<$resg; $j++) {
		$rg = mysql_fetch_array($goodsql);
		
		$active_sheet->setCellValue('A'.($row_next+$j+1),$rg['name']);
		$rn = $row_next+$j+1;
		$active_sheet->getCell('A'.$rn)->getHyperlink()->setUrl(''.$protocol.''.$rg['url_alt'].''.PREFIX.'');
		$active_sheet->getCell('A'.$rn)->getHyperlink()->setTooltip('Переход в карточку товара на сайт');

		// У текста нужно сделать синий цвет и подчеркивание

		$active_sheet->getStyle('A'.$rn)->applyFromArray(

			array(
				'font' => array(
					'color' => array(
					'rgb' => '0000FF'
					), 
				'underline' => 'single'
				)
			)
		);
		$active_sheet->setCellValue('B'.($row_next+$j+1),$rg['quantity']);
		$active_sheet->setCellValue('C'.($row_next+$j+1),$rg['article']);
		$active_sheet->setCellValue('D'.($row_next+$j+1),$rg['price']);
		
	}

}
} /**/
	
header("Content-Type:application/vnd.ms-excel");
header("Content-Disposition:attachment;filename=".$name_file.".xls");
 
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$path_files = "../userfiles/exportfiles/".$name_file.".xls";
$objWriter->save($path_files);
 

}

?>