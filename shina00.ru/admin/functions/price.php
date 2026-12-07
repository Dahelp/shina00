<?php defined('BYPSHOP') or die('Access denied');

// загрузка картинок AjaxUpload
if($_POST['edit_images']){
    $goods_id = (int)$_POST['goods_id'];
	$goods_name = $_POST['goods_name'];
    upload_img($goods_id, $goods_name);	
}

// загрузка картинок AjaxUpload
if($_POST['id']){
    $id = (int)$_POST['id'];
    upload_gallery_img($id);
}

// удаление картинок
if($_POST['img']){
    $res = del_img();
    exit($res);
}

/* ====Каталог - получение массива=== */
function prices(){
    $query = "SELECT * FROM brands ORDER BY parent_id, brand_name";
    $res = mysql_query($query) or die(mysql_query());
    
    //массив категорий
    $price = array();
    while($row = mysql_fetch_assoc($res)){
        if(!$row['parent_id']){
            $price[$row['brand_id']][] = $row['brand_name'];
        }else{
            $price[$row['parent_id']]['sub'][$row['brand_id']] = $row['brand_name'];
        }
    }
    return $price;
}
/* ====Каталог - получение массива=== */

/* ===Поиск=== */
function search_prod(){
    $search_name = clear($_POST['search_name']); 
    $search_prod = array(); //результат поиска
  
    if(mb_strlen($search_prod, 'UTF-8') < 2){
        $search_prod['notfound'] = "<div class=\"w_warning2\"><div class=\"info_okk_text\">Поисковый запрос должен содержать не менее 2-х символов</div></div>";
    }else{
        $query = "select * from goods, goods_description, goods_cross where goods.goods_id = goods_cross.goods_id AND goods.goods_id = goods_description.goods_id AND concat(name,cross_name,cross_abbreviated_name) like '%$search_name%' GROUP BY goods.name";
        $res = mysql_query($query) or die(mysql_error());
        
        if(mysql_num_rows($res) > 0){
            while($row_search = mysql_fetch_assoc($res)){
                $search_prod[] = $row_search;
            }
        }else{
		    $search_prod['notfound'] = "<div class=\"w_warning2\"><div class=\"info_okk_text\">По Вашему запросу ничего не найдено<br />Вы искали: <strong>$search_prod</strong></div></div>";
        }
    }
    
    return $search_prod;
}
/* ===Поиск=== */

/* ===Получение массива товаров по категории=== */
function products($category, $start_pos, $perpage){
    $query = "(SELECT goods.goods_id, goods.name, goods.model, goods.article, goods.img, goods.price, goods.date, goods_description.url_alt, goods_description.title, goods_description.description, goods_description.keywords, goods.hide as ghide
                 FROM goods, goods_description
                     WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = $category)
               UNION      
               (SELECT goods.goods_id, goods.name, goods.model, goods.article, goods.img, goods.price, goods.date, goods_description.url_alt, goods_description.title, goods_description.description, goods_description.keywords, goods.hide as ghide
                 FROM goods, goods_description
                     WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid IN 
                (
                    SELECT brand_id FROM brands WHERE parent_id = $category
                )
               ) LIMIT $start_pos, $perpage";
    $res = mysql_query($query) or die(mysql_error());
    
    $products = array();
    while($row = mysql_fetch_assoc($res)){
        $products[] = $row;

    }
    
    return $products;
}
/* ===Получение массива товаров по категории=== */

/* ===Редактирование товара=== */
function edit_product($id){
    $name = trim($_POST['name']);
    $price = round(floatval(preg_replace("#,#", ".", $_POST['price'])),2);
	$paysys_action = $_POST['paysys_action'];
    $goods_brandid = (int)$_POST['category'];
    $content = trim($_POST['content']);
    $hide = trim($_POST['hide']);
	$new = $_POST['new'];
	$hits = $_POST['hits'];
	$sale = $_POST['sale'];
    $article = trim($_POST['article']);
    $model = $_POST['model'];
	$vendor = $_POST['vendor'];
	$stock_status_id = $_POST['stock_status_id'];
	$quantity = $_POST['quantity'];
    $url_alt = $_POST['url_alt'];
	$title = $_POST['title'];
	$description = $_POST['description'];
	$keywords = $_POST['keywords'];
	$name_tag = trim($_POST['name_tag']);
	$abbreviated_name = trim($_POST['abbreviated_name']);
	$recomend = trim($_POST['recomend']);
	$url_video = $_POST['url_video'];
    if($url_alt == '') { $url_alt = encodestring($name);}
	if($new == ''){ $new = "0"; }
	if($hits == ''){ $hits = "0"; }
	if($sale == ''){ $sale = "0"; }
	
    if(empty($name)){
      $_SESSION['edit_product']['res'] = "<div class='w_warning'><div class='wmsg'>У товара должно быть название</div></div>";
        return false;
    }else{
        $name = clear_admin($name);
        $anons = clear_admin($anons);
        $content = clear_admin($content);
        $article = clear_admin($article);
      
        $query = "UPDATE goods SET
                    name = '$name',
                    article = '$article',
                    goods_brandid = $goods_brandid,
                    content = '$content',
                    price = '$price',
					paysys_action = '$paysys_action',
					stock_status_id = '$stock_status_id',
					quantity = '$quantity',
                    hide = '$hide',
					new = '$new',
					hits = '$hits',
					sale = '$sale',
					model = '$model',
                    vendor = '$vendor',
					recomend = '$recomend',
					url_video = '$url_video'
                        WHERE goods_id = $id";
        $res = mysql_query($query) or die(mysql_error());
		
        /* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            // $baseimgName = "".mt_rand(1,100).rand(100,1054).mt_rand(10,150).".{$baseimgExt}"; // новое имя картинки (генерация цифр)
			$baseimgName = encodestring($name); // имя латинецей
			$baseimgName = "".$baseimgName.".{$baseimgExt}";
            $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
            $baseimgSize = $_FILES['baseimg']['size']; // вес файла
            $baseimgType = $_FILES['baseimg']['type']; // тип файла
            $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
            
            $error = "";
            if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
            if($baseimgSize > SIZE) { $maxsize = SIZE/1048576; $error .= "Максимальный вес файла - '".$maxsize." Мб"; }
            if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
            
          if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки товара! <br /> {$error}</div></div>";
            
            // если нет ошибок
            if(empty($error)){
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/product_img/tmp/$baseimgName")){
                    resize("../userfiles/product_img/tmp/$baseimgName", "../userfiles/product_img/baseimg/$baseimgName", 600, 450, $baseimgExt);
					resize("../userfiles/product_img/tmp/$baseimgName", "../userfiles/product_img/mini/$baseimgName", 250, 200, $baseimgExt);
                    @unlink("../userfiles/product_img/tmp/$baseimgName");
                    mysql_query("UPDATE goods SET img = '$baseimgName' WHERE goods_id = $id");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/product_img/</div></div>";
                }
            }
        }
		
		if (isset($_POST['product_attribute'])) {
			
			    mysql_query("DELETE FROM goods_attribute WHERE goods_id = '".$id."'");
			
			    foreach ($_POST['product_attribute'] as $product_attribute => $attribute) {

				if($attribute[text] == '') { }
				else {
					
					$sql_att=mysql_query("SELECT*FROM attribute WHERE `attribute_id` = '".$attribute[attribute_id]."'");
					$ra=mysql_fetch_array($sql_att);
					
					$text = htmlspecialchars_decode("".$attribute[text]."");
					
				    $query2 = "INSERT IGNORE INTO `goods_attribute` SET `goods_id` = '".$id."', `attribute_id` = '".$attribute[attribute_id]."', `attribute_group_id` = '".$ra[attribute_group_id]."', `attribute_text` = '$text'";			
                    $res = mysql_query($query2) or die(mysql_error());
				}

			    }			
        }
		
		$sql = mysql_query("SELECT*FROM goods_description WHERE goods_id = $id");
		$r = mysql_num_rows($sql);
		
		if($r > 0) {
		    $query3 = "UPDATE goods_description SET
                    url_alt = '$url_alt',
                    title = '$title',
                    description = '$description',
                    keywords = '$keywords'
                   WHERE goods_id = $id";
	        $res = mysql_query($query3) or die(mysql_error());
			
            if($hide == "show") {
				mysql_query("DELETE FROM url_alias WHERE view = 'product=".$id."'");
				
				$query6 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'product=$id')";
                $res6 = mysql_query($query6);
				
		    }
			elseif($hide == "lock") {
				mysql_query("DELETE FROM url_alias WHERE view = 'product=".$id."'");
				
				$query6 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'product=$id')";
                $res6 = mysql_query($query6);				
			}
		    else {
			    mysql_query("DELETE FROM url_alias WHERE view = 'product=".$id."'");
		    }
        }
		else {
			$query4 = "INSERT INTO goods_description (goods_id, url_alt, title, description, keywords)
                    VALUES ('".$id."', '$url_alt', '$title', '$description', '$keywords')";        
            $res = mysql_query($query4) or die(mysql_error());
			
			$query5 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'product=$id')";
            $res5 = mysql_query($query5);
		}
		
		
		
		if($name_tag != "") {
			
			mysql_query("DELETE FROM tags WHERE goods_tg = '".$id."'");
		    $nametags = explode(", ", $name_tag); 
                for($k= 0; $k < count($nametags); $k++)
                {

                    $string = $nametags[$k];
                    $alt_tag = encodestring($string);
                    $alt_tag = mysql_escape_string($alt_tag);

                    $tags[$k] = "INSERT IGNORE INTO tags (`goods_tg`, `name_tg`, `alt_tg`) VALUES ('$id', '$nametags[$k]', '$alt_tag')";
                 $res = mysql_query($tags[$k]) or die(mysql_error());
   
                }
		} else {
			mysql_query("DELETE FROM tags WHERE goods_tg = '".$id."'");			
		}
		
		if($abbreviated_name != "") {
			
			mysql_query("DELETE FROM goods_abbreviated_name WHERE goods_id = '".$id."'");
		    $abbreviatedname = explode(", ", $abbreviated_name); 
                for($b= 0; $b < count($abbreviatedname); $b++)
                {

                    $abbs[$b] = "INSERT IGNORE INTO goods_abbreviated_name (`goods_id`, `abbreviated_name`) VALUES ('$id', '$abbreviatedname[$b]')";
					$res_abb = mysql_query($abbs[$b]) or die(mysql_error());
   
                }
		} else {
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
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_product', 'редактирование товара id:$id (Артикул:$article)', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);
		
        /* базовая картинка */
      $_SESSION['answer'] .= "<div class='info_okk'><div class='info_okk_text'>Товар обновлен ".$_FILES['baseimg']['name']."</div></div>";
        return true;
    }
}
/* ===Редактирование товара=== */

/* ===Добавление товара=== */
function add_product(){
    $name = $_POST['name'];	
    $category = $_POST['category'];
    $article = $_POST['article'];
	$price = $_POST['price'];
    $paysys_action = $_POST['paysys_action'];
    $model = $_POST['model'];
	$vendor = $_POST['vendor'];
	$stock_status_id = $_POST['stock_status_id'];
	$quantity = $_POST['quantity'];
    $hide = $_POST['hide'];
	$new = $_POST['new'];
	$hits = $_POST['hits'];
	$sale = $_POST['sale'];
    $img = $_POST['img'];	
    $img_slide = $_POST['img_slide'];	
    $date = date("Y-m-d");
    $content = $_POST['content'];	
	$url_alt = $_POST['url_alt'];
	$title = $_POST['title'];
	$description = $_POST['description'];
	$keywords = $_POST['keywords'];
	$name_tag = trim($_POST['name_tag']);
	$abbreviated_name = trim($_POST['abbreviated_name']);
	$recomend = trim($_POST['recomend']);
	$url_video = $_POST['url_video'];
    if($url_alt == '') { $url_alt = encodestring($name);}
	if($new == ''){ $new = "0"; }
	if($hits == ''){ $hits = "0"; }
	if($sale == ''){ $sale = "0"; }
    
    if(empty($name)){
      $_SESSION['add_product']['res'] = "<div class='w_warning'><div class='wmsg'>У товара должно быть название</div></div>";
        $_SESSION['add_product']['price'] = $price;
        $_SESSION['add_product']['content'] = $content;
        $_SESSION['add_product']['article'] = $article;
		$_SESSION['add_product']['model'] = $model;
		$_SESSION['add_product']['vendor'] = $vendor;
		$_SESSION['add_product']['paysys_action'] = $paysys_action;
        return false;
    }else{
        $name = clear_admin($name);
        $content = clear_admin($content);
        $article = clear_admin($article);
		$price = clear_admin($price);
		$paysys_action = clear_admin($paysys_action);
		$vendor = clear_admin($vendor);
		$model = clear_admin($model);
		if($vendor == 'EKKA') {$position = "1";}
		else{$position = "2";}
      
        $query = "INSERT INTO goods (goods_brandid, article, date, name, model, vendor, price, paysys_action, position, stock_status_id, quantity, hide, new, hits, sale, img, content, img_slide, recomend, url_video)
                    VALUES ('$category', '$article', '$date', '$name', '$model', '$vendor', '$price', '$paysys_action', '$position', '$stock_status_id', '$quantity', '$hide', '$new', '$hits', '$sale', '$img', '$content', '$img_slide', '$recomend', '$url_video')";        
        $res = mysql_query($query) or die(mysql_error());
        
            $id = mysql_insert_id(); // ID сохраненного товара
            $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
            /* базовая картинка */
            if($_FILES['baseimg']['name']){
                $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
                // $baseimgName = "".mt_rand(1,100).rand(100,1054).mt_rand(10,150).".{$baseimgExt}"; // новое имя картинки (генерация цифр)
				$baseimgName = encodestring($name); // имя латинецей
				$baseimgName = "".$baseimgName.".{$baseimgExt}";
                $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
                $baseimgSize = $_FILES['baseimg']['size']; // вес файла
                $baseimgType = $_FILES['baseimg']['type']; // тип файла
                $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
                $error = "";
                
                if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
                if($baseimgSize > SIZE) { $maxsize = SIZE/1048576; $error .= "Максимальный вес файла - '".$maxsize." Мб"; }
                if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
                
              if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки товара! <br /> {$error}</div></div>";
                
                // если нет ошибок
                if(empty($error)){
                    if(@move_uploaded_file($baseimgTmpName, "../userfiles/product_img/tmp/$baseimgName")){
                        resize("../userfiles/product_img/tmp/$baseimgName", "../userfiles/product_img/baseimg/$baseimgName", 600, 450, $baseimgExt);
						resize("../userfiles/product_img/tmp/$baseimgName", "../userfiles/product_img/mini/$baseimgName", 250, 200, $baseimgExt);
                        @unlink("../userfiles/product_img/tmp/$baseimgName");
                        mysql_query("UPDATE goods SET img = '$baseimgName' WHERE goods_id = $id");
                    }else{
                      $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/product_img/</div></div>";
                    }
                }
            }
            /* базовая картинка */
            ///////////////////////// 
            /* картинки галереи */
            if($_FILES['galleryimg']['name'][0]){
                for($i = 0; $i < count($_FILES['galleryimg']['name']); $i++){
                    $error = "";
                    if($_FILES['galleryimg']['name'][$i]){
                        // если есть файл
                        $galleryimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['galleryimg']['name'][$i])); // расширение картинки
                        //$galleryimgName = "{".mt_rand(1,100).rand(100,1054).mt_rand(10,150)."}_{$i}.{$galleryimgExt}"; // новое имя картинки
						$galleryimgName = encodestring($name); // имя латинецей
						$galleryimgName = "".$galleryimgName."_".$i.".".$galleryimgExt."";
                        $galleryimgTmpName = $_FILES['galleryimg']['tmp_name'][$i]; // временное имя файла
                        $galleryimgSize = $_FILES['galleryimg']['size'][$i]; // вес файла
                        $galleryimgType = $_FILES['galleryimg']['type'][$i]; // тип файла
                        $galleryimgError = $_FILES['galleryimg']['error'][$i]; // 0 - OK, иначе - ошибка
                        
                        if(!in_array($galleryimgType, $types)){
                            $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
                          $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки {$_FILES['galleryimg']['name'][$i]} <br /> {$error}</div></div>";
                            continue;  
                        }
                        
                        if($galleryimgSize > SIZE){
                            $error .= "Максимальный вес файла - 1 Мб";
                          $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки {$_FILES['galleryimg']['name'][$i]} <br /> {$error}</div></div>";
                            continue;   
                        }
                        
                        if($galleryimgError){
                            $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
                          $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки {$_FILES['galleryimg']['name'][$i]} <br /> {$error}</div></div>";
                            continue;   
                        }
                        
                        // если нет ошибок
                        if(empty($error)){
                            if(@move_uploaded_file($galleryimgTmpName, "../userfiles/product_img/slide/$galleryimgName")){
                                resize("../userfiles/product_img/slide/$galleryimgName", "../userfiles/product_img/thumbs/$galleryimgName", 600, 450, $galleryimgExt);
								resize("../userfiles/product_img/slide/$galleryimgName", "../userfiles/product_img/photos/$galleryimgName", 100, 75, $galleryimgExt);
								@unlink("../userfiles/product_img/slide/$baseimgName");
                                if(!isset($galleryfiles)){
                                    $galleryfiles = $galleryimgName;
                                }else{
                                    $galleryfiles .= "|".$galleryimgName."";
                                }
                            }else{
                              $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/product_img/</div></div>";
                            }
                        }
                    }
                }
                if(isset($galleryfiles)){
                    mysql_query("UPDATE goods SET img_slide = '$galleryfiles' WHERE goods_id = $id");
                }
            }
			
			if (isset($_POST['product_attribute'])) {
			    foreach ($_POST['product_attribute'] as $product_attribute => $attribute) {

				if($attribute[text] == '') { }
				else {
				
                $text = htmlspecialchars_decode("".$attribute[text]."");
                $sql_att=mysql_query("SELECT*FROM attribute WHERE `attribute_id` = '".$attribute[attribute_id]."'");
			    $ra=mysql_fetch_array($sql_att);				
					
			    $query2 = "INSERT INTO `goods_attribute` SET `goods_id` = '".$id."', `attribute_id` = '".$attribute[attribute_id]."', `attribute_group_id` = '".$ra[attribute_group_id]."', `attribute_text` = '".$text."'";			

                $res = mysql_query($query2) or die(mysql_error());
				}
			    }			
            }
			
			$query3 = "INSERT INTO goods_description (goods_id, url_alt, title, description, keywords)
                    VALUES ('".$id."', '$url_alt', '$title', '$description', '$keywords')";        
            $res3 = mysql_query($query3) or die(mysql_error());
			
			$query4 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'product=$id')";
            $res4 = mysql_query($query4);
			
			
			if($name_tag !=""){
			$nametags = explode(", ", $name_tag); 
            for($k=0; $k < count($nametags); $k++)
             {

                $string = $nametags[$k];
                $alt_tag = encodestring($string);
                $alt_tag = mysql_escape_string($alt_tag);

                $tags[$k] = "INSERT INTO tags (`goods_tg`, `name_tg`, `alt_tg`) VALUES ('$id', '$nametags[$k]', '$alt_tag')";
                mysql_query($tags[$k]) or die(mysql_error());
   
             }
			}
			
			if($abbreviated_name !=""){
			$abbreviatedname = explode(", ", $abbreviated_name); 
            for($b=0; $b < count($abbreviatedname); $b++)
             {
                $abbs[$b] = "INSERT INTO goods_abbreviated_name (`goods_id`, `abbreviated_name`) VALUES ('$id', '$abbreviatedname[$b]')";
                mysql_query($abbs[$b]) or die(mysql_error());
   
             }
			}else{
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
			
			$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_product', 'добавление товара id:$id (Артикул:$article)', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
			$res_history = mysql_query($sql_history);
		
            /* картинки галереи */
          $_SESSION['answer'] .= "<div class='info_okk'><div class='info_okk_text'>Товар добавлен</div></div>";
            return true;

    }
}
/* ===Добавление товара=== */

/* ===Добавление товара=== */
function add_copy_product(){
	$goods_id = $_GET['goods_id'];
    $name = $_POST['name'];	
    $category = $_POST['category'];
    $article = $_POST['article'];
	$price = $_POST['price'];
    $paysys_action = $_POST['paysys_action'];
    $model = $_POST['model'];
	$vendor = $_POST['vendor'];
	$stock_status_id = $_POST['stock_status_id'];
	$quantity = $_POST['quantity'];
    $hide = $_POST['hide'];
	$new = $_POST['new'];
	$hits = $_POST['hits'];
	$sale = $_POST['sale'];
    $img = $_POST['img'];	
    $img_slide = $_POST['img_slide'];
	$img_copy = $_POST['img_copy'];	
    $date = date("Y-m-d");
    $content = $_POST['content'];	
	$url_alt = $_POST['url_alt'];
	$title = $_POST['title'];
	$description = $_POST['description'];
	$keywords = $_POST['keywords'];
	$name_tag = trim($_POST['name_tag']);
	$abbreviated_name = trim($_POST['abbreviated_name']);
	$recomend = trim($_POST['recomend']);
	$url_video = $_POST['url_video'];
    if($url_alt == '') { $url_alt = encodestring($name);}
	if($new == ''){ $new = "0"; }
	if($hits == ''){ $hits = "0"; }
	if($sale == ''){ $sale = "0"; }
    
    if(empty($name)){
      $_SESSION['add_product']['res'] = "<div class='w_warning'><div class='wmsg'>У товара должно быть название</div></div>";
        $_SESSION['add_product']['price'] = $price;
        $_SESSION['add_product']['content'] = $content;
        $_SESSION['add_product']['article'] = $article;
		$_SESSION['add_product']['model'] = $model;
		$_SESSION['add_product']['vendor'] = $vendor;
		$_SESSION['add_product']['paysys_action'] = $paysys_action;
        return false;
    }else{
        $name = clear_admin($name);
        $content = clear_admin($content);
        $article = clear_admin($article);
		$price = clear_admin($price);
		$paysys_action = clear_admin($paysys_action);
		$vendor = clear_admin($vendor);
		$model = clear_admin($model);
		if($vendor == 'EKKA') {$position = "1";}
		else{$position = "2";}
      
        $query = "INSERT INTO goods (goods_brandid, article, date, name, model, vendor, price, paysys_action, position, stock_status_id, quantity, hide, new, hits, sale, img, content, img_slide, recomend, url_video)
                    VALUES ('$category', '$article', '$date', '$name', '$model', '$vendor', '$price', '$paysys_action', '$position', '$stock_status_id', '$quantity', '$hide', '$new', '$hits', '$sale', '$img', '$content', '$img_slide', '$recomend', '$url_video')";        
        $res = mysql_query($query) or die(mysql_error());
        
            $id = mysql_insert_id(); // ID сохраненного товара
            $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
            /* базовая картинка */
            if($id){
				$baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $img_copy)); // расширение картинки
				$baseimgName = encodestring($name); // имя латинецей
				$baseimgName = "".$baseimgName.".{$baseimgExt}";
                resize("../userfiles/product_img/baseimg/$img_copy", "../userfiles/product_img/baseimg/$baseimgName", 600, 450, $baseimgExt);
				resize("../userfiles/product_img/mini/$img_copy", "../userfiles/product_img/mini/$baseimgName", 250, 200, $baseimgExt);
				mysql_query("UPDATE goods SET img = '$baseimgName' WHERE goods_id = $id");                
            }
            /* базовая картинка */
            			
			if (isset($_POST['product_attribute'])) {
			    foreach ($_POST['product_attribute'] as $product_attribute => $attribute) {

				if($attribute[text] == '') { }
				else {
				
                $text = htmlspecialchars_decode("".$attribute[text]."");
                $sql_att=mysql_query("SELECT*FROM attribute WHERE `attribute_id` = '".$attribute[attribute_id]."'");
			    $ra=mysql_fetch_array($sql_att);				
					
			    $query2 = "INSERT INTO `goods_attribute` SET `goods_id` = '".$id."', `attribute_id` = '".$attribute[attribute_id]."', `attribute_group_id` = '".$ra[attribute_group_id]."', `attribute_text` = '".$text."'";			

                $res = mysql_query($query2) or die(mysql_error());
				}
			    }			
            }
			
			$query3 = "INSERT INTO goods_description (goods_id, url_alt, title, description, keywords)
                    VALUES ('".$id."', '$url_alt', '$title', '$description', '$keywords')";        
            $res3 = mysql_query($query3) or die(mysql_error());
			
			$query4 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'product=$id')";
            $res4 = mysql_query($query4);
			
			
			if($name_tag !=""){
			$nametags = explode(", ", $name_tag); 
            for($k=0; $k < count($nametags); $k++)
             {

                $string = $nametags[$k];
                $alt_tag = encodestring($string);
                $alt_tag = mysql_escape_string($alt_tag);

                $tags[$k] = "INSERT INTO tags (`goods_tg`, `name_tg`, `alt_tg`) VALUES ('$id', '$nametags[$k]', '$alt_tag')";
                mysql_query($tags[$k]) or die(mysql_error());
   
             }
			}
			
			if($abbreviated_name !=""){
			$abbreviatedname = explode(", ", $abbreviated_name); 
            for($b=0; $b < count($abbreviatedname); $b++)
             {
                $abbs[$b] = "INSERT INTO goods_abbreviated_name (`goods_id`, `abbreviated_name`) VALUES ('$id', '$abbreviatedname[$b]')";
                mysql_query($abbs[$b]) or die(mysql_error());
   
             }
			}else{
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
			
			$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_copy_product', 'добавление товара id:$id (Артикул:$article)', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
			$res_history = mysql_query($sql_history);
			
            /* картинки галереи */
          $_SESSION['answer'] .= "<div class='info_okk'><div class='info_okk_text'>Товар добавлен</div></div>";
            return true;

    }
}
/* ===Добавление товара=== */

/* ===Получение данных товара=== */
function get_product($goods_id){
    $query = "SELECT goods.goods_brandid, goods.name, goods.goods_id, goods.article, goods.price, goods.paysys_action, goods.model, goods.vendor, goods.content, goods.hide as ghide, goods.stock_status_id, goods.quantity, goods.img, goods.img_slide, goods.new, goods.hits, goods.sale, goods.recomend, goods.url_video
	          FROM goods, goods_description, brands 
			  WHERE goods.goods_brandid = brands.brand_id AND goods.goods_id = goods_description.goods_id AND goods.goods_id = $goods_id";
    $res = mysql_query($query);
    
    $product = array();
    $product = mysql_fetch_assoc($res);
    return $product;
}
/* ===Получение данных товара=== */

/* ===Получение данных товара=== */
function get_prod_desc($goods_id){
    $query = "SELECT * FROM goods_description WHERE goods_id = $goods_id";
    $res = mysql_query($query);
    
    $prod_desc = array();
    $prod_desc = mysql_fetch_assoc($res);
    return $prod_desc;
}
/* ===Получение данных товара=== */

/* ===AjaxUpload - загрузка картинок галереи=== */
function upload_gallery_img($id){
    $uploaddir = '../userfiles/product_img/slide/';
    $file = $_FILES['userfile']['name'];
    $ext = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $file)); // расширение картинки
    $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
    
    if($_FILES['userfile']['size'] > SIZE){
        $res = array("answer" => "Ошибка! Максимальный вес файла - 1 Мб!");
        exit(json_encode($res));
    }
    
    if($_FILES['userfile']['error']){
        $res = array("answer" => "Ошибка! Возможно, файл слишком большой.");
        exit(json_encode($res));
    }
    
    if(!in_array($_FILES['userfile']['type'], $types)){
        $res = array("answer" => "Допустимые расширения - .gif, .jpg, .png");
        exit(json_encode($res));
    }
    
    $query = "SELECT img_slide, name FROM goods WHERE goods_id = $id";
    $res = mysql_query($query);
    $row = mysql_fetch_assoc($res);
	$name = encodestring($row['name']);
    if($row['img_slide']){
        // если есть картинки в галерее
        $images = explode("|", $row['img_slide']);
        $lastimg = end($images);
        // получаем номер последней картинки
        //$lastnum = preg_replace("#\d+_(\d+)\.\w+#", "$1", $lastimg); // 1_1.ext
		$lastimg = preg_replace('/\.\w+$/', '', $lastimg);
        list($a, $b) = explode("_", $lastimg);
        $lastnum = $b+1;
		
        $newimg = "{$name}_{$lastnum}.{$ext}"; // имя новой картинки
        $images = "{$row['img_slide']}|{$newimg}"; // строка для записи в БД
    }else{
        $newimg = "{$name}_0.{$ext}"; // имя новой картинки
        $images = $newimg; // строка для записи в БД photos
    }
    
    $uploadfile = $uploaddir.$newimg;
    if(@move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadfile)){
        resize($uploadfile, "../userfiles/product_img/thumbs/$newimg", 600, 450, $ext);
		resize($uploadfile, "../userfiles/product_img/photos/$newimg", 100, 75, $ext);
        mysql_query("UPDATE goods SET img_slide = '$images' WHERE goods_id = $id");
        $res = array("answer" => "OK", "file" => $newimg);
        exit(json_encode($res));
    }
}
/* ===AjaxUpload - загрузка картинок галереи=== */

function upload_img($goods_id, $goods_name){
	/* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            // $baseimgName = "".mt_rand(1,100).rand(100,1054).mt_rand(10,150).".{$baseimgExt}"; // новое имя картинки
			$baseimgName = encodestring($goods_name); // имя латинецей
			$baseimgName = "".$baseimgName.".{$baseimgExt}";
            $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
            $baseimgSize = $_FILES['baseimg']['size']; // вес файла
            $baseimgType = $_FILES['baseimg']['type']; // тип файла
            $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
            
            $error = "";
            if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
            if($baseimgSize > SIZE) $error .= "Максимальный вес файла - 1 Мб";
            if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
            
          if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки товара! <br /> {$error}</div></div>";
            
            // если нет ошибок
            if(empty($error)){
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/product_img/tmp/$baseimgName")){
                    resize("../userfiles/product_img/tmp/$baseimgName", "../userfiles/product_img/baseimg/$baseimgName", 600, 450, $baseimgExt);
					resize("../userfiles/product_img/tmp/$baseimgName", "../userfiles/product_img/mini/$baseimgName", 250, 200, $baseimgExt);
                    @unlink("../userfiles/product_img/tmp/$baseimgName");
                    mysql_query("UPDATE goods SET img = '$baseimgName' WHERE goods_id = $goods_id");
					
					$_SESSION['answer'] .= "<div class='info_okk'><div class='info_okk_text'>Фото ".$goods_name." загружена</div></div>";
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/product_img/</div></div>";
                }
            }
        }
}

/* ===Удаление картинок=== */
function del_img(){
    $goods_id = (int)$_POST['goods_id'];
    $img = clear_admin($_POST['img']);
    $rel = (int)$_POST['rel'];
    
    if($rel==0){

        // если удаляется базовая картинка
        $query = "UPDATE goods SET img = 'no_image.jpg' WHERE goods_id = $goods_id";
        mysql_query($query);
            @unlink("../userfiles/product_img/baseimg/$img");
			@unlink("../userfiles/product_img/mini/$img");
            return '<input type="file" name="baseimg" />';
        
    }else{
        // если удаляется картинка галереи
        $query = "SELECT img_slide FROM goods WHERE goods_id = $goods_id";
        $res = mysql_query($query);
        $row = mysql_fetch_assoc($res);
        // получаем картинки в массив
        $images = explode("|", $row['img_slide']);
        foreach($images as $item){
            // пропускаем удаляемую картинку
            if($item == $img) continue;
            // формируем строку с картинками
            if(!isset($galleryfiles)){
                $galleryfiles = $item;
            }else{
                $galleryfiles .= "|$item";
            }
        }
        mysql_query("UPDATE goods SET img_slide = '$galleryfiles' WHERE goods_id = $goods_id");
        @unlink("../userfiles/product_img/photos/$img");
		@unlink("../userfiles/product_img/thumbs/$img");
            return true;

    }
}
/* ===Удаление картинок=== */

?>