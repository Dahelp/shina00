<?php defined('BYPSHOP') or die('Access denied');

// удаление картинок
if($_POST['prot_img']){
    $res = del_img_protector();
    exit($res);
}

/* ===Протекторы=== */
function protectors(){
    $query = "SELECT * FROM protector";
    $res = mysql_query($query);
    
    $protectors = array();
    while($row = mysql_fetch_assoc($res)){
        $protectors[] = $row;
    }
    return $protectors;
}
/* ===Протекторы=== */

/* ===Отдельный протектор=== */
function get_protectors($prot_id){
    $query = "SELECT * FROM protector WHERE prot_id = $prot_id";
    $res = mysql_query($query);
    
    $get_protectors = array();
    $get_protectors = mysql_fetch_assoc($res);
    
    return $get_protectors;
}
/* ===Отдельный протектор=== */

/* ===Добавление протектора=== */
function add_protector(){
    $title = trim($_POST['prot_title']);
	$name = trim($_POST['prot_name']);
    $keywords = trim($_POST['prot_keywords']);
    $description = trim($_POST['prot_description']);
    $text = $_POST['prot_text'];
	$hide = trim($_POST['prot_hide']);
	$url_alt = $_POST['url_alt'];

    if($url_alt == '') { $url_alt = encodestring($name);}

	
    if(empty($name)){
        // если нет названия
      $_SESSION['add_protector']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название протектора!</div></div>";
        $_SESSION['add_protector']['keywords'] = $keywords;
        $_SESSION['add_protector']['description'] = $description;
        $_SESSION['add_protector']['text'] = $text;
		$_SESSION['add_protector']['url_alt'] = $url_alt;
		$_SESSION['add_protector']['title'] = $title;
		$_SESSION['add_protector']['hide'] = $hide;

        return false;
    }else{
        $title = clear_admin($title);
		$url_alt = clear_admin($url_alt);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
		$name = clear_admin($name);
        
        $query = "INSERT INTO `protector`(`prot_name`, `url_alt`, `prot_hide`, `prot_text`, `prot_img`, `prot_title`, `prot_keywords`, `prot_description`) VALUES ('$name', '$url_alt', '$hide', '$text', '', '$title', '$keywords', '$description')";
        $res = mysql_query($query);
			
		$id = mysql_insert_id(); // ID сохраненного товара
          $query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'protect=$id')";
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
                    if(@move_uploaded_file($baseimgTmpName, "../userfiles/protector/tmp/$baseimgName")){
                        resize("../userfiles/protector/tmp/$baseimgName", "../userfiles/protector/baseimg/$baseimgName", 600, 450, $baseimgExt);
						resize("../userfiles/protector/tmp/$baseimgName", "../userfiles/protector/mini/$baseimgName", 200, 200, $baseimgExt);
                        @unlink("../userfiles/protector/tmp/$baseimgName");
                        mysql_query("UPDATE protector SET prot_img = '$baseimgName' WHERE prot_id = $id");
                    }else{
                      $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/protector/</div></div>";
                    }
                }
            }
            /* базовая картинка */
			
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Протектор добавлен!</div></div>";
            return true;        
    }
}
/* ===Добавление протектора=== */

/* ===Редактирование протектора=== */
function edit_protector($prot_id){
    $title = trim($_POST['prot_title']);
	$name = trim($_POST['prot_name']);
    $keywords = trim($_POST['prot_keywords']);
    $description = trim($_POST['prot_description']);
    $text = $_POST['prot_text'];
	$url_alt = trim($_POST['url_alt']);
	$hide = trim($_POST['prot_hide']);
    if($url_alt == '') { $url_alt = encodestring($title);}
	
    if(empty($name)){
        // если нет названия
      $_SESSION['edit_protector']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название протектора!</div></div>";
        return false;
    }else{
        
        $query = "UPDATE protector SET
		            prot_name = '$name',
                    prot_title = '$title',
					url_alt = '$url_alt',
                    prot_keywords = '$keywords',
                    prot_description = '$description',
					prot_text = '$text',               
					prot_hide = '$hide'
                        WHERE prot_id = $prot_id";
        $res = mysql_query($query) or die(mysql_error());
		
		/* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            $baseimgName = "{$prot_id}.{$baseimgExt}"; // новое имя картинки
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
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/protector/tmp/$baseimgName")){
                    resize("../userfiles/protector/tmp/$baseimgName", "../userfiles/protector/baseimg/$baseimgName", 600, 450, $baseimgExt);
					resize("../userfiles/protector/tmp/$baseimgName", "../userfiles/protector/mini/$baseimgName", 200, 200, $baseimgExt);
                    @unlink("../userfiles/protector/tmp/$baseimgName");
                    mysql_query("UPDATE protector SET prot_img = '$baseimgName' WHERE prot_id = '$prot_id'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/protector/</div></div>";
                }
            }
        }

        $query2 = "UPDATE url_alias SET sef = '$url_alt' WHERE view = 'protect=$prot_id'";
        $res = mysql_query($query2) or die(mysql_error());
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Протектор обновлен!</div></div>";
        return true;
        

		
    }
}
/* ===Редактирование протектора=== */

/* ===Удаление картинок статей=== */
function del_img_protector(){
    $prot_id = (int)$_POST['prot_id'];
    $prot_img = clear_admin($_POST['prot_img']);
    $rel = (int)$_POST['rel'];
    
    if(!$rel){
        // если удаляется базовая картинка
        $query = "UPDATE protector SET prot_img = '' WHERE prot_id = $prot_id";
        mysql_query($query);

			@unlink("../userfiles/protector/baseimg/$prot_img");
			@unlink("../userfiles/protector/mini/$prot_img");
            return '<input type="file" name="baseimg" />';

    }
}
/* ===Удаление картинок=== */
?>