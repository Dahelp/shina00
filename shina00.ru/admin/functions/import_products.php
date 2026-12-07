<?php defined('BYPSHOP') or die('Access denied');

function import_products_xml($category){
	
$conn_id = @ftp_connect(''.FTP_SERVER.'', 21, 5); // коннектимся к серверу FTP
if($conn_id) // если соединение с сервером прошло удачно, продолжаем
{
$login_result = @ftp_login($conn_id, ''.FTP_LOGIN.'', ''.FTP_PASS.''); // вводим свои логин и пароль для FTP
if($login_result) // если сервер принял логин пароль, идем дальше
{
   // теперь нужно поиграть с пассивным режимом, включить его или выключить(TRUE, FALSE)
   // если дальнейшие функции ftp будут работать не правильно, пробуйте менять этот параметр (TRUE или FALE)
                   
   ftp_pasv ($conn_id, TRUE); // в данном случае пассивный режим включен  

$url_file = $_POST["url_file"];
$xml = simplexml_load_file("$url_file");
if ( $_POST['url_file'])
{ 

foreach ( $xml->shop->offers->offer as $row )  
{

    $article = $row[id];
    $price = $row->price;
    $goods_brandid = $row->categoryId;	
    $img = $row->picture;
    $name = $row->name;    
    $model = $row->model;
	$vendor = $row->vendor;
	$quantity = $row->quantity;
	$date = date("Y-m-d");
	$date_time = date("Y-m-d H:i:s");
    $url_alt = encodestring($name);	
	if($quantity>0) { $stock_status_id = "1"; } else { $stock_status_id = "0"; }
	
	$upsql = mysql_query("SELECT*FROM goods WHERE article = '$article'");
	$resup = mysql_num_rows($upsql);
	$sup = mysql_fetch_array($upsql);
	if($resup > 0) { 
	
	    $queryups = "UPDATE goods SET
                    name = '$name',
                    article = '$article',
                    goods_brandid = $category,
                    price = '$price',
					stock_status_id = '$stock_status_id',
					quantity = '$quantity',
					model = '$model',
                    vendor = '$vendor'
                    WHERE goods_id = '".$sup["goods_id"]."'";
        $resups = mysql_query($queryups) or die(mysql_error());
		
		mysql_query("DELETE FROM goods_attribute WHERE goods_id = '".$sup["goods_id"]."'");
		
		foreach ( $row->param as $params ) {

    	$param_name = $params[name];
	
		$query2 = mysql_query("SELECT*FROM attribute WHERE attribute_name = '$param_name'");
    	$rt2 = mysql_fetch_array($query2);

    	$attribute_group_id = $rt2["attribute_group_id"];
		$attribute_id = $rt2["attribute_id"];
    
		if($attribute_id) {
    	    $sql_att = "INSERT IGNORE INTO `goods_attribute`(`goods_id`, `attribute_id`, `attribute_group_id`, `attribute_text`) VALUES ('$id','$attribute_id','$attribute_group_id','$params')";        
   	        $res_att = mysql_query($sql_att) or die(mysql_error());
   	    }
	
		}
		
		mysql_query("DELETE FROM goods_abbreviated_name WHERE goods_id = '".$sup["goods_id"]."'");
		
		    $abb=str_replace(",","",$name);
            $abb=str_replace(".","",$abb);
			$abb=str_replace("/","",$abb);
			$abb=str_replace("*","",$abb);
    		$abb=str_replace("-","",$abb);	
			$abb=str_replace(" ","",$abb);
			$abb=str_replace("  ","",$abb);
			$query5 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name)
                    VALUES ('".$id."', '$abb')";        
            $res5 = mysql_query($query5) or die(mysql_error());
	
	} else {
	$query = "INSERT INTO goods (goods_brandid, article, date, name, model, vendor, manufacturers_id, price, paysys_action, position, stock_status_id, quantity, hide, new, hits, sale, img, content, img_slide, recomend, url_video)
                    VALUES ('$category', '$article', '$date', '$name', '$model', '$vendor', '', '$price', '', '', '$stock_status_id', '$quantity', 'show', '0', '0', '0', '', '', '', '', '')";        
    $res = mysql_query($query) or die(mysql_error());
	$id = mysql_insert_id(); // ID сохраненного товара
          
    if($img !="") {			
            $exp = explode("/", $img);
            $file_name = end($exp); //myimage.jpg
			$file_type = substr($file_name, -3);
	        $_FILES['fileprod']['name'] = mt_rand(1,100).rand(100,1054).mt_rand(10,150).".".$file_type;
            $path = "../userfiles/product_img/tmp/".$_FILES['fileprod']['name']."";
            if (!copy($img, $path)) { echo "не удалось скопировать $file_name...\n"; }        
            resize("../userfiles/product_img/tmp/".$_FILES['fileprod']['name']."", "../userfiles/product_img/baseimg/".$_FILES['fileprod']['name']."", 600, 450, $baseimgExt);
			resize("../userfiles/product_img/tmp/".$_FILES['fileprod']['name']."", "../userfiles/product_img/mini/".$_FILES['fileprod']['name']."", 250, 200, $baseimgExt);
            @unlink("../userfiles/product_img/tmp/".$_FILES['fileprod']['name']."");
            mysql_query("UPDATE goods SET img = '".$_FILES['fileprod']['name']."' WHERE goods_id = $id");

	}	
	
	$sql_desc = "INSERT INTO `goods_description`(`goods_id`, `url_alt`, `title`, `description`, `keywords`)
                 VALUES ('$id', '$url_alt', '', '', '')";        
    $res_desc = mysql_query($sql_desc) or die(mysql_error());
	
    foreach ( $row->param as $params ) {

    $param_name = $params[name];
	$param_group_id = $params[attribute_group_id];
	if($param_group_id == 1){ $group_id = "1"; }
	if($param_group_id == 2){ $group_id = "26"; }
	if($param_group_id == 3){ $group_id = "27"; }
	$query2 = mysql_query("SELECT*FROM attribute WHERE attribute_name = '$param_name' AND attribute_group_id = '$group_id'");
    $rt2 = mysql_fetch_array($query2);

    $attribute_group_id = $rt2["attribute_group_id"];
	$attribute_id = $rt2["attribute_id"];
    
	if($attribute_id) {
        $sql_att = "INSERT IGNORE INTO `goods_attribute`(`goods_id`, `attribute_id`, `attribute_group_id`, `attribute_text`) VALUES ('$id','$attribute_id','$attribute_group_id','$params')";        
        $res_att = mysql_query($sql_att) or die(mysql_error());
    }
	
	}
	
	$query4 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'product=$id')";
    $res4 = mysql_query($query4);
	
	        $abb=str_replace(",","",$name);
            $abb=str_replace(".","",$abb);
			$abb=str_replace("/","",$abb);
			$abb=str_replace("*","",$abb);
    		$abb=str_replace("-","",$abb);	
			$abb=str_replace(" ","",$abb);
			$abb=str_replace("  ","",$abb);
			$query5 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name)
                    VALUES ('".$id."', '$abb')";        
            $res5 = mysql_query($query5) or die(mysql_error());
	}		
    }
}
    }
    else { echo "пароль или логин не подошли!"; }
}
else { echo "не подключились!"; }
ftp_close($conn_id); // и закрываем коннект с FTP 
$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Товар импортирован!</div></div>";	
}

?>