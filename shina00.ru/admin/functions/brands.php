<?php defined('BYPSHOP') or die('Access denied');

// удаление картинок
if($_POST['img_cat']){
    $res = del_img_brands();
    exit($res);
}

/* ====Каталог - получение массива=== */

function get_cat(){
$query = "SELECT * FROM brands";
$res = mysql_query($query);

$arr_cat = array();
while($row = mysql_fetch_assoc($res)){
$arr_cat[$row['brand_id']] = $row;
}
return $arr_cat;
}

/* ====Каталог - получение массива=== */
function catalog(){
    $query = "SELECT * FROM brands ORDER BY parent_id, brand_name";
    $res = mysql_query($query) or die(mysql_query());
    
    //массив категорий
    $cat = array();
    while($row = mysql_fetch_assoc($res)){
        $cat[] = $row;
    }
    return $cat;
}
/* ====Каталог - получение массива=== */

/* ===Добавление категории=== */
function add_brand(){
    $brand_menu = clear_admin(trim($_POST['brand_menu']));
	$brand_name = clear_admin(trim($_POST['brand_name']));
	$alt_cat = clear_admin(trim($_POST['alt_cat']));
	$title = clear_admin(trim($_POST['title']));
	$tip = clear_admin(trim($_POST['tip']));
	$brand_content = clear_admin(trim($_POST['brand_content']));
	$description = clear_admin(trim($_POST['description']));
	$keywords = clear_admin(trim($_POST['keywords']));
	$hide = clear_admin(trim($_POST['hide']));
    $parent_id = (int)$_POST['parent_id'];
	$position = (int)$_POST['position'];
	if($alt_cat == '') { $alt_cat = encodestring($brand_name);}
	if($position == '') { $position = "0";}
    
    if(empty($brand_name)){
      $_SESSION['add_brand']['res'] = "<div class='w_warning'><div class='wmsg'>Вы не указали название категории</div></div>";
        return false;
    }else{
        // проверяем нет ли такой категории на одном уровне
        $query = "SELECT brand_id FROM brands WHERE brand_name = '$brand_name' AND parent_id = $parent_id";
        $res = mysql_query($query);
        if(mysql_num_rows($res) > 0){
          $_SESSION['add_brand']['res'] = "<div class='w_warning'><div class='wmsg'>Категория с таким названием уже есть</div></div>";
            return false;
        }else{
            $query = "INSERT INTO brands (brand_name, brand_menu, parent_id, tip, alt_cat, position, hide, title, brand_content, description, keywords, img_cat)
                        VALUES ('$brand_name', '$brand_menu', '$parent_id', '$tip', '$alt_cat', '$position', 'show', '$title', '$brand_content', '$description', '$keywords', '')";
            $res = mysql_query($query);

				$id = mysql_insert_id(); // ID сохраненного товара
                    $query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$alt_cat', 'catalog=$id')";
                    $res2 = mysql_query($query2);
			
            /* базовая картинка */
            $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
            if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            $baseimgName = "{$id}.{$baseimgExt}"; // новое имя картинки
            $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
            $baseimgSize = $_FILES['baseimg']['size']; // вес файла
            $baseimgType = $_FILES['baseimg']['type']; // тип файла
            $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
            
            $error = "";
            if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
            if($baseimgSize > SIZE) $error .= "Максимальный вес файла - 1 Мб";
            if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
            
          if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки для новости! <br /> {$error}</div></div>";
            
            // если нет ошибок
            if(empty($error)){
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/brands/tmp/$baseimgName")){
                    resize("../userfiles/brands/tmp/$baseimgName", "../userfiles/brands/baseimg/$baseimgName", 300, 450, $baseimgExt);
                    @unlink("../userfiles/brands/tmp/$baseimgName");
                    mysql_query("UPDATE brands SET img_cat = '$baseimgName' WHERE brand_id = '$id'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/brands/</div></div>";
                }
            }
        }

		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_brand', 'добавление раздела $brand_name', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);
				
              $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Категория добавлена!</div></div>";
                return true;
                       
        }
    }
}
/* ===Добавление категории=== */

/* ===Редактирования бренда=== */
function edit_brand($brand_id){
    $brand_menu = clear_admin(trim($_POST['brand_menu']));
	$brand_name = clear_admin(trim($_POST['brand_name']));
	$alt_cat = clear_admin(trim($_POST['alt_cat']));
	$title = clear_admin(trim($_POST['title']));
	$tip = clear_admin(trim($_POST['tip']));
	$brand_content = clear_admin(trim($_POST['brand_content']));
	$description = clear_admin(trim($_POST['description']));
	$keywords = clear_admin(trim($_POST['keywords']));
	$hide = clear_admin(trim($_POST['hide']));
    $parent_id = (int)$_POST['parent_id'];
	$position = (int)$_POST['position'];
	if($alt_cat == '') { $alt_cat = encodestring($brand_name);}
    if($position == '') { $position = "0";}
	
    if(empty($brand_name)){
      $_SESSION['edit_brand']['res'] = "<div class='w_warning'><div class='wmsg'>Вы не указали название категории</div></div>";
        return false;
    }else{
                    $query = "UPDATE brands SET
                        brand_name = '$brand_name',
                        brand_menu = '$brand_menu',						
                        parent_id = '$parent_id',
						tip = '$tip',
						alt_cat = '$alt_cat',
						position = '$position',
						title = '$title',
						brand_content = '$brand_content',
						description = '$description',
						keywords = '$keywords',
						hide = '$hide'
                            WHERE brand_id = $brand_id";
            $res = mysql_query($query);
			
			$query2 = "UPDATE url_alias SET                    
					sef = '$alt_cat'
                        WHERE view = 'catalog=$brand_id'";
        $res2 = mysql_query($query2) or die(mysql_error());
			
		/* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            $baseimgName = "{$brand_id}.{$baseimgExt}"; // новое имя картинки
            $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
            $baseimgSize = $_FILES['baseimg']['size']; // вес файла
            $baseimgType = $_FILES['baseimg']['type']; // тип файла
            $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
            
            $error = "";
            if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
            if($baseimgSize > SIZE) $error .= "Максимальный вес файла - 1 Мб";
            if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
            
          if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки для новости! <br /> {$error}</div></div>";
            
            // если нет ошибок
            if(empty($error)){
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/brands/tmp/$baseimgName")){
                    resize("../userfiles/brands/tmp/$baseimgName", "../userfiles/brands/baseimg/$baseimgName", 300, 450, $baseimgExt);
                    @unlink("../userfiles/brands/tmp/$baseimgName");
                    mysql_query("UPDATE brands SET img_cat = '$baseimgName' WHERE brand_id = '$brand_id'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/brands/</div></div>";
                }
            }
        }

		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_brand', 'редактирование раздела $brand_name', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);

              $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Категория обновлена!</div></div>";
                return true;

        }
    }

/* ===Редактирования бренда=== */

/* ===Получение кол-ва товаров для навигации=== */
function count_rows($category){
    $query = "(SELECT COUNT(goods_id) as count_rows
                 FROM goods
                     WHERE goods_brandid = $category)
               UNION      
               (SELECT COUNT(goods_id) as count_rows
                 FROM goods 
                     WHERE goods_brandid IN 
                (
                    SELECT brand_id FROM brands WHERE parent_id = $category
                ))";
    $res = mysql_query($query) or die(mysql_error());
    
    while($row = mysql_fetch_assoc($res)){
        if($row['count_rows']) $count_rows = $row['count_rows'];
    }
    return $count_rows;
}
/* ===Получение кол-ва товаров для навигации=== */

/* ===Получение названий для хлебных крох=== */
function brand_name($category){
    $query = "(SELECT brand_id, brand_name, tip FROM brands
                WHERE brand_id = 
                    (SELECT parent_id FROM brands WHERE brand_id = $category)
                )
                UNION
                    (SELECT brand_id, brand_name, tip FROM brands WHERE brand_id = $category)";
    $res = mysql_query($query);
    $brand_name = array();
    while($row = mysql_fetch_assoc($res)){
        $brand_name[] = $row;
    }
    return $brand_name;
}
/* ===Получение названий для хлебных крох=== */

/* ===Отдельная категория === */
function get_brand($brand_id){
    $query = "SELECT * FROM brands WHERE brand_id = $brand_id";
    $res = mysql_query($query);
    
    $brand = array();
    $brand = mysql_fetch_assoc($res);
    
    return $brand;
}
/* ===Отдельная страница=== */


/* ===Удаление картинок категорий=== */
function del_img_brands(){
    $brand_id = (int)$_POST['brand_id'];
    $img = $_POST['img_cat'];
    $rel = (int)$_POST['rel'];
    
    if(!$rel){
        // если удаляется базовая картинка
        $query = "UPDATE brands SET img_cat = '' WHERE brand_id = $brand_id";
        mysql_query($query);

			@unlink("../userfiles/brands/baseimg/$img");
            return '<input type="file" name="baseimg" />';

    }
}
/* ===Удаление категорий=== */

?>