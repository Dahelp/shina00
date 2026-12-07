<?php defined('BYPSHOP') or die('Access denied');

// удаление картинок
if($_POST['img_tech']){
    $res = del_img_technics();
    exit($res);
}

/* ===Каталог техники=== */
function count_technics($category, $tip_technics, $name_technics){
    $query = "SELECT COUNT(id_tech) FROM technics WHERE id_tech = '$category'";
	
	if($category) {
		$query = "SELECT COUNT(id_tech) FROM technics WHERE id_tech = '$category'";
	}
	if($tip_technics){
		$query = "SELECT COUNT(id_tech) FROM technics WHERE type_name = '$tip_technics'";
	}
	if($name_technics && $tip_technics){
		$query = "SELECT COUNT(id_tech) FROM technics WHERE name_technics = '$name_technics' AND tip_technics = '$tip_technics'";
	}
    $res = mysql_query($query);
    
    $count_technics = mysql_fetch_row($res);
    return $count_technics[0];
}
/* ===Каталог техники=== */

/* ===Техника=== */
function technics($category, $tip_technics, $name_technics, $start_pos, $perpage){
	if($category) {
		$query = "SELECT * FROM technics WHERE id_tech = '$category' LIMIT $start_pos, $perpage";
	}
	if($tip_technics){
		$query = "SELECT * FROM technics WHERE tip_technics = '$tip_technics' LIMIT $start_pos, $perpage";
	}
	if($name_technics && $tip_technics){
		$query = "SELECT * FROM technics WHERE name_technics = '$name_technics' AND tip_technics = '$tip_technics' LIMIT $start_pos, $perpage";
	}
    $res = mysql_query($query);
    
    $technics = array();
    while($row = mysql_fetch_assoc($res)){
        $technics[] = $row;
    }
    return $technics;
}
/* ===Техника=== */

/* ===Отдельная техника=== */
function get_technics($id_tech){
    $query = "SELECT * FROM technics WHERE id_tech = $id_tech";
    $res = mysql_query($query);
    
    $get_technics = array();
    $get_technics = mysql_fetch_assoc($res);
    
    return $get_technics;
}
/* ===Отдельная техника=== */

/* ===Добавление техники=== */
function add_technics(){
    $tip_technics = trim($_POST['tip_technics']);
    $model_technics = $_POST['model_technics'];	
	$name_technics = trim($_POST['name_technics']);
	$info_technics = trim($_POST['info_technics']);
	$position_technics = trim($_POST['position_technics']);
	$title = trim($_POST['title']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
	$hide = trim($_POST['hide']);
	$url_alt = $_POST['url_alt'];
    $url = "technics-".$name_technics."-".$model_technics."";
    if($url_alt == '') { $url_alt = encodestring($url);}

	
    if(empty($model_technics)){
        // если нет названия
      $_SESSION['add_technics']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название модели!</div></div>";
        $_SESSION['add_technics']['tip_technics'] = $tip_technics;
        $_SESSION['add_technics']['name_technics'] = $name_technics;
        $_SESSION['add_technics']['info_technics'] = $info_technics;
		$_SESSION['add_technics']['position_technics'] = $position_technics;
		$_SESSION['add_technics']['url_alt'] = $url_alt;
		$_SESSION['add_technics']['title'] = $title;
		$_SESSION['add_technics']['keywords'] = $keywords;
		$_SESSION['add_technics']['description'] = $description;
		$_SESSION['add_technics']['hide'] = $hide;

        return false;
    }else{
        $title = clear_admin($title);
		$url_alt = clear_admin($url_alt);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
		$model_technics = clear_admin($model_technics);
		$name_technics = clear_admin($name_technics);
		$tip_technics = clear_admin($tip_technics);
		$info_technics = clear_admin($info_technics);
		$position_technics = clear_admin($position_technics);
		$hide = clear_admin($hide);
        
        $query = "INSERT INTO `technics`(`tip_technics`, `name_technics`, `model_technics`, `info_technics`, `position_technics`, `title_technics`, `keywords_technics`, `description_technics`, `hide_technics`, `url_alt_technics`, `img_tech`) VALUES ('$tip_technics', '$name_technics', '$model_technics', '$info_technics', '$position_technics', '$title', '$keywords', '$description', '$hide', '$url_alt', '')";
        $res = mysql_query($query);
			
		$id = mysql_insert_id(); // ID сохраненного товара
          $query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'technics=$id')";
          $res2 = mysql_query($query2);
		  
          $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
            /* базовая картинка */
            if($_FILES['baseimg']['name']){
                $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
                $baseimgName = "{$id}.{$baseimgExt}"; // новое имя картинки
                $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
                $baseimgSize = $_FILES['baseimg']['size']; // вес файла
                $baseimgType = $_FILES['baseimg']['type']; // тип файла
                $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
                $error = "";
                
                if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
                if($baseimgSize > SIZE) $error .= "Максимальный вес файла указан в конфигурационном файле";
                if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
                
              if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки для статьи! <br /> {$error}</div></div>";
                
                // если нет ошибок
                if(empty($error)){
                    if(@move_uploaded_file($baseimgTmpName, "../userfiles/technics/tmp/$baseimgName")){
                        resize("../userfiles/technics/tmp/$baseimgName", "../userfiles/technics/baseimg/$baseimgName", 600, 450, $baseimgExt);
                        @unlink("../userfiles/technics/tmp/$baseimgName");
                        mysql_query("UPDATE technics SET img_tech = '$baseimgName' WHERE id_tech = $id");
                    }else{
                      $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/technics/</div></div>";
                    }
                }
            }
            /* базовая картинка */
			
			$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_technics', 'добавление техники №$id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
			$res_history = mysql_query($sql_history);
			
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Техника добавлена!</div></div>";
            return true;        
    }
}
/* ===Добавление техники=== */

/* ===Редактирование техники=== */
function edit_technics($id_tech){
    $tip_technics = trim($_POST['tip_technics']);
    $model_technics = $_POST['model_technics'];	
	$name_technics = trim($_POST['name_technics']);
	$info_technics = trim($_POST['info_technics']);
	$position_technics = trim($_POST['position_technics']);
	$title = trim($_POST['title']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
	$hide = trim($_POST['hide']);
	$url_alt = $_POST['url_alt'];
    $url = "technics-".$name_technics."-".$model_technics."";
    if($url_alt == '') { $url_alt = encodestring($url);}
	
    if(empty($model_technics)){
        // если нет названия
      $_SESSION['edit_technics']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название модели!</div></div>";
        return false;
    }else{
        
        $query = "UPDATE technics SET
		            tip_technics = '$tip_technics',
                    name_technics = '$name_technics',
					model_technics = '$model_technics',
                    info_technics = '$info_technics',
					position_technics = '$position_technics',
					title_technics = '$title',               
					keywords_technics = '$keywords',
					description_technics = '$description',
					hide_technics = '$hide',
					url_alt_technics = '$url_alt'					
                        WHERE id_tech = $id_tech";
        $res = mysql_query($query) or die(mysql_error());
		
		/* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            $baseimgName = "{$id_tech}.{$baseimgExt}"; // новое имя картинки
            $baseimgTmpName = $_FILES['baseimg']['tmp_name']; // временное имя файла
            $baseimgSize = $_FILES['baseimg']['size']; // вес файла
            $baseimgType = $_FILES['baseimg']['type']; // тип файла
            $baseimgError = $_FILES['baseimg']['error']; // 0 - OK, иначе - ошибка
            
            $error = "";
            if(!in_array($baseimgType, $types)) $error .= "Допустимые расширения - .gif, .jpg, .png <br />";
            if($baseimgSize > SIZE) $error .= "Максимальный вес файла - 1 Мб";
            if($baseimgError) $error .= "Ошибка при загрузке файла. Возможно, файл слишком большой";
            
          if(!empty($error)) $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка при загрузке картинки для статьи! <br /> {$error}</div></div>";
            
            // если нет ошибок
            if(empty($error)){
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/technics/tmp/$baseimgName")){
                    resize("../userfiles/technics/tmp/$baseimgName", "../userfiles/technics/baseimg/$baseimgName", 600, 450, $baseimgExt);
                    @unlink("../userfiles/technics/tmp/$baseimgName");
                    mysql_query("UPDATE technics SET img_tech = '$baseimgName' WHERE id_tech = '$id_tech'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/technics/</div></div>";
                }
            }
        }

        $query2 = "UPDATE url_alias SET sef = '$url_alt' WHERE view = 'technics=$id_tech'";
        $res = mysql_query($query2) or die(mysql_error());
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_technics', 'редактирование техники №$id_tech', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
			$res_history = mysql_query($sql_history);
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Техника обновлена!</div></div>";
        return true;
        

		
    }
}
/* ===Редактирование техники=== */

/* ===Удаление картинок техники=== */
function del_img_technics(){
    $id_tech = $_POST['id_tech'];
    $img_tech = clear_admin($_POST['img_tech']);
    $rel = (int)$_POST['rel'];
    
    if(!$rel){
        // если удаляется базовая картинка
        $query = "UPDATE technics SET img_tech = '' WHERE id_tech = '$id_tech'";
        mysql_query($query);

			@unlink("../userfiles/technics/baseimg/$img_tech");
            return '<input type="file" name="baseimg" />';

    }
}
/* ===Удаление картинок техники=== */

/* ===Техника размер шин=== */
function technics_shina($id_tech, $start_pos, $perpage){
    $query = "SELECT * FROM technics_shina WHERE id_tech = '$id_tech' LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $technics_shina = array();
    while($row = mysql_fetch_assoc($res)){
        $technics_shina[] = $row;
    }
    return $technics_shina;
}
/* ===Техника размер шин=== */

/* ===Техника фильтры=== */
function technics_filter($id_tech, $start_pos, $perpage){
    $query = "SELECT * FROM technics_filter WHERE id_tech = '$id_tech' LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $technics_filter = array();
    while($row = mysql_fetch_assoc($res)){
        $technics_filter[] = $row;
    }
    return $technics_filter;
}
/* ===Техника фильтры=== */

/* ===Техника диски=== */
function technics_disk($id_tech, $start_pos, $perpage){
    $query = "SELECT * FROM technics_disk WHERE id_tech = '$id_tech' LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $technics_disk = array();
    while($row = mysql_fetch_assoc($res)){
        $technics_disk[] = $row;
    }
    return $technics_disk;
}
/* ===Техника диски === */

/* ===Техника размер шин=== */
function technics_engine($id_tech, $start_pos, $perpage){
    $query = "SELECT * FROM technics_engine WHERE id_tech = '$id_tech' LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $technics_engine = array();
    while($row = mysql_fetch_assoc($res)){
        $technics_engine[] = $row;
    }
    return $technics_engine;
}
/* ===Техника размер шин=== */

/* ===Каталог размеров шин техники=== */
function count_technics_shina($id_tech){
    $query = "SELECT COUNT(id_ts) FROM technics_shina WHERE id_tech = '$id_tech'";
    $res = mysql_query($query);
    
    $count_technics_shina = mysql_fetch_row($res);
    return $count_technics_shina[0];
}
/* ===Каталог размеров шин техники=== */

/* ===Каталог фильтров техники=== */
function count_technics_filter($id_tech){
    $query = "SELECT COUNT(id_tf) FROM technics_filter WHERE id_tech = '$id_tech'";
    $res = mysql_query($query);
    
    $count_technics_filter = mysql_fetch_row($res);
    return $count_technics_filter[0];
}
/* ===Каталог фильтров техники=== */

/* ===Каталог дисков техники=== */
function count_technics_disk($id_tech){
    $query = "SELECT COUNT(id_td) FROM technics_disk WHERE id_tech = '$id_tech'";
    $res = mysql_query($query);
    
    $count_technics_disk = mysql_fetch_row($res);
    return $count_technics_disk[0];
}
/* ===Каталог дисков техники=== */

/* ===Каталог размеров шин техники=== */
function count_technics_engine($id_tech){
    $query = "SELECT COUNT(id_eng) FROM technics_engine WHERE id_tech = '$id_tech'";
    $res = mysql_query($query);
    
    $count_technics_engine = mysql_fetch_row($res);
    return $count_technics_engine[0];
}
/* ===Каталог размеров шин техники=== */

/* === Отдельный размер шины под технику === */
function get_technics_shina($id_ts){
    $query = "SELECT * FROM technics_shina WHERE id_ts = $id_ts";
    $res = mysql_query($query);
    
    $get_technics_shina = array();
    $get_technics_shina = mysql_fetch_assoc($res);
    
    return $get_technics_shina;
}
/* ===Отдельный размер шины под технику === */

/* === Отдельный фильтр под технику === */
function get_technics_filter($id_tf){
    $query = "SELECT * FROM technics_filter WHERE id_tf = $id_tf";
    $res = mysql_query($query);
    
    $get_technics_filter = array();
    $get_technics_filter = mysql_fetch_assoc($res);
    
    return $get_technics_filter;
}
/* ===Отдельный фильтр под технику === */

/* === Отдельный диск под технику === */
function get_technics_disk($id_td){
    $query = "SELECT * FROM technics_disk WHERE id_td = $id_td";
    $res = mysql_query($query);
    
    $get_technics_disk = array();
    $get_technics_disk = mysql_fetch_assoc($res);
    
    return $get_technics_disk;
}
/* ===Отдельный диск под технику === */

/* === Отдельный размер шины под технику === */
function get_technics_engine($id_eng){
    $query = "SELECT * FROM technics_engine WHERE id_eng = $id_eng";
    $res = mysql_query($query);
    
    $get_technics_engine = array();
    $get_technics_engine = mysql_fetch_assoc($res);
    
    return $get_technics_engine;
}
/* ===Отдельный размер шины под технику === */

/* ===Добавление размера шин техники=== */
function add_technics_shina($id_tech){
    $size = $_POST['size'];
	$size_back = $_POST['size_back'];
	$size_alt = $_POST['size_alt'];
	$size_alt_back = $_POST['size_alt_back'];
	
    if(empty($size)){
        // если нет названия
      $_SESSION['add_technics_shina']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть размер шины!</div></div>";
        return false;
    }else{
		$id_tech = clear_admin($id_tech);
        
        $query = "INSERT INTO `technics_shina`(`size`, `size_back`, `size_alt`, `size_alt_back`, `id_tech`) VALUES ('$size', '$size_back', '$size_alt', '$size_alt_back', '$id_tech')";
        $res = mysql_query($query);		
			
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Размер шины для техники добавлен!</div></div>";
            return true;        
    }
}
/* ===Добавление размера шин техники=== */

/* ===Добавление фильтра техники=== */
function add_technics_filter($id_tech){
    $id_cross = $_POST['id_cross'];
	$id_brand = $_POST['id_brand'];
	$name_cross = $_POST['name_cross'];
	
	if(empty($id_eng)){
        // если нет названия
      $_SESSION['add_technics_filter']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть выбран двигатель!</div></div>";
        return false;
    }else{
	
	$queryd = mysql_query("SELECT goods.goods_brandid, goods.article  FROM goods, goods_cross WHERE goods.goods_id = goods_cross.goods_id AND goods_cross.goods_cross_id = '$id_cross'");
    $resd = mysql_fetch_array($queryd);
    $article = $resd['article'];
	if($id_brand == "") { $id_brand = $resd['goods_brandid']; }

    $article = clear_admin($article);
	$id_tech = clear_admin($id_tech);
        
    $query = "INSERT INTO `technics_filter`(`id_cross`, `name_cross`, `article`, `id_brand`, `id_tech`) VALUES ('$id_cross', '$name_cross', '$article', '$id_brand', '$id_tech')";
    $res = mysql_query($query);		
			
    $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Фильтр для техники добавлен!</div></div>";
    return true; 
	}	
}
/* ===Добавление фильтра техники=== */

/* ===Добавление диска техники=== */
function add_technics_disk($id_tech){
    $rim = $_POST['rim'];
	$article = $_POST['article'];
	
    if(empty($rim)){
        // если нет названия
      $_SESSION['add_technics_disk']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть размер диска шины!</div></div>";
        return false;
    }else{
        $article = clear_admin($article);
		$id_tech = clear_admin($id_tech);
        
        $query = "INSERT INTO `technics_disk`(`rim`, `article`, `id_tech`) VALUES ('$rim', '$article', '$id_tech')";
        $res = mysql_query($query);		
			
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Размер диска добавлен!</div></div>";
            return true;        
    }
}
/* ===Добавление диска техники=== */

/* ===Добавление размера шин техники=== */
function add_technics_engine($id_tech){
    $name_engine = $_POST['name_engine'];
	
    if(empty($name_engine)){
        // если нет названия
      $_SESSION['add_technics_engine']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть номер двигателя!</div></div>";
        return false;
    }else{
		$id_tech = clear_admin($id_tech);
        
        $query = "INSERT INTO `technics_engine`(`name_engine`, `id_tech`) VALUES ('$name_engine', '$id_tech')";
        $res = mysql_query($query);		
			
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Двигатель к технике добавлен!</div></div>";
            return true;        
    }
}
/* ===Добавление размера шин техники=== */

/* ===Редактирование размера шины для техники=== */
function edit_technics_shina($id_ts, $id_tech){
    $size = $_POST['size'];
	$size_back = $_POST['size_back'];
	$size_alt = $_POST['size_alt'];
	$size_alt_back = $_POST['size_alt_back'];
	
    if(empty($size)){
        // если нет названия
      $_SESSION['edit_technics_shina']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть размер шины для техники!</div></div>";
        return false;
    }else{
        
        $query = "UPDATE technics_shina SET
		            size = '$size',
					size_back = '$size_back',
					size_alt = '$size_alt',
					size_alt_back = '$size_alt_back',
					id_tech = '$id_tech'					
                        WHERE id_ts = $id_ts";
        $res = mysql_query($query) or die(mysql_error());		
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Размер шины для техники обновлен!</div></div>";
        return true;		
    }
}
/* ===Редактирование размера шины для техники=== */

/* ===Редактирование фильтра для техники=== */
function edit_technics_filter($id_tf, $id_tech){
    $id_cross = $_POST['id_cross'];
	$id_brand = $_POST['id_brand'];
	$name_cross = $_POST['name_cross'];
	
	$queryd = mysql_query("SELECT goods.goods_brandid, goods.article FROM goods, goods_cross WHERE goods.goods_id = goods_cross.goods_id AND goods_cross.goods_cross_id = '$id_cross'");
    $resd = mysql_fetch_array($queryd);
    $article = $resd['article'];
	if($id_brand == "") { $id_brand = $resd['goods_brandid']; }
        
    $query = "UPDATE technics_filter SET
		            id_cross = '$id_cross',
					name_cross = '$name_cross',
                    article = '$article',
					id_brand = '$id_brand',
					id_tech = '$id_tech'
                        WHERE id_tf = $id_tf";
    $res = mysql_query($query) or die(mysql_error());		
        		
    $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Фильтр для техники обновлен!</div></div>";
    return true;
	    
}
/* ===Редактирование фильтра для техники=== */

/* ===Редактирование размера диска для техники=== */
function edit_technics_disk($id_td, $id_tech){
    $rim = $_POST['rim'];
	$article = $_POST['article'];
	
    if(empty($rim)){
        // если нет названия
      $_SESSION['edit_technics_disk']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть размер диска для техники!</div></div>";
        return false;
    }else{
        
        $query = "UPDATE technics_disk SET
		            rim = '$rim',
					article = '$article',
					id_tech = '$id_tech'					
                        WHERE id_td = $id_td";
        $res = mysql_query($query) or die(mysql_error());		
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Размер диска для техники обновлен!</div></div>";
        return true;		
    }
}
/* ===Редактирование размера диска для техники=== */

/* ===Редактирование размера шины для техники=== */
function edit_technics_engine($id_eng, $id_tech){
    $name_engine = $_POST['name_engine'];
	
    if(empty($name_engine)){
        // если нет названия
      $_SESSION['edit_technics_engine']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть номер к технике!</div></div>";
        return false;
    }else{
        
        $query = "UPDATE technics_engine SET
		            name_engine = '$name_engine',
					id_tech = '$id_tech'					
                        WHERE id_eng = $id_eng";
        $res = mysql_query($query) or die(mysql_error());		
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Номер двигателя к технике обновлен!</div></div>";
        return true;		
    }
}
/* ===Редактирование размера шины для техники=== */

?>