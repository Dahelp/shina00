<?php defined('BYPSHOP') or die('Access denied');

/* ===Фильтрация входящих данных из админки=== */
function clear_admin($var){
    $var = mysql_real_escape_string($var);
    return $var;
}
/* ===Фильтрация входящих данных из админки=== */

/* ===Подсвечивание активного пункта меню=== */
function active_url($str = 'view=pages'){
    $uri = $_SERVER['QUERY_STRING']; // получаем параметры
    if(!$uri) $uri = "view=pages"; // параметр по умолчанию
    $uri = explode("&", $uri); // разбиваем строку по разделителю
    if(preg_match("#page=#", end($uri))) array_pop($uri); // если есть параметр пагинации (page) - удаляем его
    if(in_array($str, $uri)){
        // если в массиве параметров есть строка - это активный пункт меню
        return "id='nav-activ'";
    }
}
/* ===Подсвечивание активного пункта меню=== */

/* ===Получение названий для хлебных крох=== */

/**
* Хлебные крошки
**/
function breadcrumbs($array, $id){
	if(!$id) return false;

	$count = count($array);
	$breadcrumbs_array = array();
	for($i = 0; $i < $count; $i++){
		if($array[$id]){
			$breadcrumbs_array[$array[$id]['brand_id']] = $array[$id]['brand_name'];
			$id = $array[$id]['parent_id'];
		}else break;
	}
	return array_reverse($breadcrumbs_array, true);
}

/**
* Хлебные крошки
**/

/* ===Страницы=== */
function pages_admin(){
    $query = "SELECT page_id, name, url_alt, position, cat_page FROM pages ORDER BY position";
    $res = mysql_query($query);
    
    $pages_admin = array();
    while($row = mysql_fetch_assoc($res)){
        $pages_admin[] = $row;
    }
    return $pages_admin;
}
/* ===Страницы=== */

/* ===Отдельная страница=== */
function get_page($page_id){
    $query = "SELECT * FROM pages WHERE page_id = $page_id";
    $res = mysql_query($query);
    
    $page = array();
    $page = mysql_fetch_assoc($res);
    
    return $page;
}
/* ===Отдельная страница=== */

/* ===Редактирование страницы=== */
function edit_page($page_id){
	$name = trim($_POST['name']);
    $title = trim($_POST['title']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $text = trim($_POST['text']);
	$hide = trim($_POST['hide']);
	$url_alt = trim($_POST['url_alt']);
	$position = (int)$_POST['position'];
	$cat_page = (int)$_POST['cat_page'];
	$parent_id = (int)$_POST['parent_id'];
    if($url_alt == '') { $url_alt = encodestring($title);}
	if($position == '') { $position = "0";}
	
    if(empty($name)){
        // если нет названия
      $_SESSION['edit_page']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название страницы!</div></div>";
        return false;
    }else{
        $title = clear_admin($title);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
        $text = clear_admin($text);
		$url_alt = clear_admin($url_alt);
		$name = clear_admin($name);
		$hide = clear_admin($hide);
		$position = clear_admin($position);
        $cat_page = clear_admin($cat_page);
		
        $query = "UPDATE pages SET
		            parent_id = '$parent_id',
		            cat_page = '$cat_page',
                    title = '$title',
                    keywords = '$keywords',
                    description = '$description',
					url_alt = '$url_alt',
                    position = '$position',
					hide = '$hide',
					name = '$name',
                    text = '$text'
                        WHERE page_id = $page_id";
        $res = mysql_query($query) or die(mysql_error());
		
		$query2 = "UPDATE url_alias SET                    
					sef = '$url_alt'
                        WHERE view = 'page=$page_id'";
        $res2 = mysql_query($query2) or die(mysql_error());
        
        
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Страница обновлена!</div></div>";
        return true;
        
    }
}
/* ===Редактирование страницы=== */

/* ===Добавление страницы=== */
function add_page(){
    $title = trim($_POST['title']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $position = (int)$_POST['position'];
	$cat_page = (int)$_POST['cat_page'];
	$parent_id = (int)$_POST['parent_id'];
    $text = trim($_POST['text']);
	$url_alt = trim($_POST['url_alt']);
	$name = trim($_POST['name']);
	$hide = trim($_POST['hide']);
	if($url_alt == '') { $url_alt = encodestring($name);}
    if($position == '') { $position = "0";}
	
    if(empty($name)){
        // если нет названия
      $_SESSION['add_page']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название страницы!</div></div>";
        $_SESSION['add_page']['keywords'] = $keywords;
        $_SESSION['add_page']['description'] = $description;
        $_SESSION['add_page']['position'] = $position;
        $_SESSION['add_page']['text'] = $text;
		$_SESSION['add_page']['url_alt'] = $url_alt;
		$_SESSION['add_page']['title'] = $title;
		$_SESSION['add_page']['hide'] = $hide;
        return false;
    }else{
        $title = clear_admin($title);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
        $text = clear_admin($text);
		$url_alt = clear_admin($url_alt);
		$name = clear_admin($name);
		$hide = clear_admin($hide);
        $cat_page = clear_admin($cat_page);
        
        $query = "INSERT INTO pages (parent_id, cat_page, name, title, keywords, description, url_alt, position, text, hide)
                    VALUES ('$parent_id', '$cat_page', '$name', '$title', '$keywords', '$description', '$url_alt', '$position', '$text', '$hide')";
        $res = mysql_query($query);
        
    	  $id = mysql_insert_id(); // ID сохраненного товара
          $query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'page=$id')";
          $res2 = mysql_query($query2);  
			
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Страница добавлена!</div></div>";
            return true;

    }
}
/* ===Добавление страницы=== */

/* ===Количество статей=== */
function count_articles($hide){
	if($hide) {
		$query = "SELECT COUNT(article_id) FROM articles WHERE hide = 'show'";
	}else{
		$query = "SELECT COUNT(article_id) FROM articles";
	}
    $res = mysql_query($query);
    
    $count_articles = mysql_fetch_row($res);
    return $count_articles[0];
}
/* ===Количество статей=== */

/* ===Каталог статей=== */
function get_articles($hide, $start_pos, $perpage){
	if($hide) {
		$query = "SELECT article_id, name, url_alt, date, img, hide FROM articles WHERE hide = 'show' ORDER BY date DESC LIMIT $start_pos, $perpage";
	}else{
		$query = "SELECT article_id, name, url_alt, date, img, hide FROM articles ORDER BY date DESC LIMIT $start_pos, $perpage";
	}
    $res = mysql_query($query);
    
    $articles = array();
    while($row = mysql_fetch_assoc($res)){
        $articles[] = $row;
    }
    return $articles;
}
/* ===Каталог статей=== */


/* ===Отдельная статья=== */
function get_article($article_id){
    $query = "SELECT * FROM articles WHERE article_id = $article_id";
    $res = mysql_query($query);
    
    $articles = array();
    $articles = mysql_fetch_assoc($res);
    
    return $articles;
}
/* ===Отдельная статья=== */

/* ===Добавление статьи=== */
function add_article(){
    $title = trim($_POST['title']);
	$name = trim($_POST['name']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $text = $_POST['text'];
	$anons = $_POST['anons'];
	$hide = trim($_POST['hide']);
	$url_alt = $_POST['url_alt'];
	$position = (int)$_POST['position'];
	$tiposize = $_POST['tiposize'];
    if($url_alt == '') { $url_alt = encodestring($name);}
	if($position == '') { $position = "0";}
	
    if(empty($name)){
        // если нет названия
      $_SESSION['add_article']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название статьи!</div></div>";
        $_SESSION['add_article']['keywords'] = $keywords;
        $_SESSION['add_article']['description'] = $description;
        $_SESSION['add_article']['text'] = $text;
		$_SESSION['add_article']['anons'] = $anons;
		$_SESSION['add_article']['url_alt'] = $url_alt;
		$_SESSION['add_article']['title'] = $title;
		$_SESSION['add_article']['hide'] = $hide;
		$_SESSION['add_article']['position'] = $position;
		$_SESSION['add_article']['tiposize'] = $tiposize;
        return false;
    }else{
        $title = clear_admin($title);
		$url_alt = clear_admin($url_alt);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
		$name = clear_admin($name);
        $date = date("Y-m-d");
        
        $query = "INSERT INTO articles (name, title, url_alt, position, keywords, description, anons, text, tiposize, date, hide, img)
                    VALUES ('$name', '$title', '$url_alt', '$position', '$keywords', '$description', '$anons', '$text', '$tiposize', '$date', '$hide', '')";
        $res = mysql_query($query);
			
		$id = mysql_insert_id(); // ID сохраненного товара
          $query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'articles=$id')";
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
                    if(@move_uploaded_file($baseimgTmpName, "../userfiles/articles/tmp/$baseimgName")){
                        resize("../userfiles/articles/tmp/$baseimgName", "../userfiles/articles/baseimg/$baseimgName", 600, 450, $baseimgExt);
                        resize("../userfiles/articles/tmp/$baseimgName", "../userfiles/articles/mini/$baseimgName", 300, 200, $baseimgExt);
                        @unlink("../userfiles/articles/tmp/$baseimgName");
                        mysql_query("UPDATE articles SET img = '$baseimgName' WHERE article_id = $id");
                    }else{
                      $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/articles/</div></div>";
                    }
                }
            }
            /* базовая картинка */
			
			$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_article', 'добавление статьи №$id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
			$res_history = mysql_query($sql_history);
			
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Статья добавлена!</div></div>";
            return true;        
    }
}
/* ===Добавление статьи=== */

/* ===Редактирование статьи=== */
function edit_article($article_id){
    $title = trim($_POST['title']);
	$name = trim($_POST['name']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $date = trim($_POST['date']);
    $text = $_POST['text'];
	$anons = trim($_POST['anons']);
	$url_alt = trim($_POST['url_alt']);
	$position = (int)$_POST['position'];
	$tiposize = $_POST['tiposize'];
	$hide = trim($_POST['hide']);
    if($url_alt == '') { $url_alt = encodestring($name);}
	if($position == '') { $position = "0";}
	
    if(empty($name)){
        // если нет названия
      $_SESSION['edit_article']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название статьи!</div></div>";
        return false;
    }else{
        
        $query = "UPDATE articles SET
		            name = '$name',
                    title = '$title',
					url_alt = '$url_alt',
					position = '$position',
                    keywords = '$keywords',
                    description = '$description',
					anons = '$anons',
					text = '$text',
					tiposize = '$tiposize',
                    date = '$date',                    
					hide = '$hide'
                        WHERE article_id = $article_id";
        $res = mysql_query($query) or die(mysql_error());
		
		/* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            $baseimgName = "{$article_id}.{$baseimgExt}"; // новое имя картинки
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
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/articles/tmp/$baseimgName")){
                  resize("../userfiles/articles/tmp/$baseimgName", "../userfiles/articles/baseimg/$baseimgName", 600, 450, $baseimgExt);
                    resize("../userfiles/articles/tmp/$baseimgName", "../userfiles/articles/mini/$baseimgName",300, 200, $baseimgExt);
                    @unlink("../userfiles/articles/tmp/$baseimgName");
                    mysql_query("UPDATE articles SET img = '$baseimgName' WHERE article_id = '$article_id'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/articles/</div></div>";
                }
            }
        }

        $query2 = "UPDATE url_alias SET sef = '$url_alt' WHERE view = 'articles=$article_id'";
        $res = mysql_query($query2) or die(mysql_error());
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_article', 'редактирование статьи №$article_id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
		$res_history = mysql_query($sql_history);
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Статья обновлена!</div></div>";
        return true;		
    }
}
/* ===Редактирование статьи=== */

/* ===Количество новостей=== */
function count_news(){
    $query = "SELECT COUNT(news_id) FROM news";
    $res = mysql_query($query);
    
    $count_news = mysql_fetch_row($res);
    return $count_news[0];
}
/* ===Количество новостей=== */

/* ===Архив новостей=== */
function get_all_news($start_pos, $perpage){
    $query = "SELECT news_id, name, url_alt, date, keywords, description, title, img FROM news ORDER BY date DESC LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $all_news = array();
    while($row = mysql_fetch_assoc($res)){
        $all_news[] = $row;
    }
    return $all_news;
}
/* ===Архив новостей=== */

/* ===Добавление новости=== */
function add_news(){
	$name = trim($_POST['name']);
    $title = trim($_POST['title']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $anons = trim($_POST['anons']);
    $text = trim($_POST['text']);
	$hide = trim($_POST['hide']);
	$url_alt = trim($_POST['url_alt']);
	if($url_alt == '') { $url_alt = encodestring($name);}
    
    if(empty($name)){
        // если нет названия
      $_SESSION['add_news']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название новости!</div></div>";
        $_SESSION['add_news']['keywords'] = $keywords;
        $_SESSION['add_news']['description'] = $description;
        $_SESSION['add_news']['anons'] = $anons;
        $_SESSION['add_news']['text'] = $text;
		$_SESSION['add_news']['url_alt'] = $url_alt;
		$_SESSION['add_news']['title'] = $title;
		$_SESSION['add_news']['hide'] = $hide;
        return false;
    }else{
        $title = clear_admin($title);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
        $anons = clear_admin($anons);
        $text = clear_admin($text);
		$url_alt = clear_admin($url_alt);
		$name = clear_admin($name);
		$hide = clear_admin($hide);
        $date = date("Y-m-d");
        
        $query = "INSERT INTO news (name, title, url_alt, keywords, description, anons, text, date, img, hide)
                    VALUES ('$name', '$title', '$url_alt', '$keywords', '$description', '$anons', '$text', '$date', '', '$hide')";
        $res = mysql_query($query) or die(mysql_error());
        $id = mysql_insert_id(); // ID сохраненного товара
          
		  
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
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/news/tmp/$baseimgName")){
                    resize("../userfiles/news/tmp/$baseimgName", "../userfiles/news/baseimg/$baseimgName", 200, 200, $baseimgExt);
                    @unlink("../userfiles/news/tmp/$baseimgName");
                    mysql_query("UPDATE news SET img = '$baseimgName' WHERE news_id = '$id'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/news/</div></div>";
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
                        $galleryimgName = "{$id}_{$i}.{$galleryimgExt}"; // новое имя картинки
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
                            if(@move_uploaded_file($galleryimgTmpName, "../userfiles/news/slide/$galleryimgName")){
                                resize("../userfiles/news/slide/$galleryimgName", "../userfiles/news/thumbs/$galleryimgName", 600, 450, $galleryimgExt);
								resize("../userfiles/news/slide/$galleryimgName", "../userfiles/news/photos/$galleryimgName", 100, 75, $galleryimgExt);
								@unlink("../userfiles/news/slide/$baseimgName");
                                if(!isset($galleryfiles)){
                                    $galleryfiles = $galleryimgName;
                                }else{
                                    $galleryfiles .= "|{$galleryimgName}";
                                }
                            }else{
                              $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/news/</div></div>";
                            }
                        }
                    }
                }
                if(isset($galleryfiles)){
                    mysql_query("UPDATE news SET img_slide = '$galleryfiles' WHERE news_id = $id");
                }
            }
			
		$query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'new=$id')";
        $res2 = mysql_query($query2) or die(mysql_error());
            /* базовая картинка */
			
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_news', 'добавление новости №$id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
		$res_history = mysql_query($sql_history);
			
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Новость добавлена!</div></div>";
        return true;

    }
}
/* ===Добавление новости=== */

/* ===Отдельная новость=== */
function get_news($news_id){
    $query = "SELECT * FROM news WHERE news_id = $news_id";
    $res = mysql_query($query);
    
    $news = array();
    $news = mysql_fetch_assoc($res);
    
    return $news;
}
/* ===Отдельная новость=== */

/* ===Редактирование новости=== */
function edit_news($news_id){
    $name = trim($_POST['name']);
	$title = trim($_POST['title']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $date = trim($_POST['date']);
    $anons = trim($_POST['anons']);
    $text = trim($_POST['text']);
	$url_alt = trim($_POST['url_alt']);
	$hide = trim($_POST['hide']);
    if($url_alt == '') { $url_alt = encodestring($name);}
	
    if(empty($name)){
        // если нет названия
      $_SESSION['edit_news']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название новости!</div></div>";
        return false;
    }else{
        $title = clear_admin($title);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
        $date = clear_admin($date);
        $anons = clear_admin($anons);
        $text = clear_admin($text);
		$url_alt = clear_admin($url_alt);
		$name = clear_admin($name);
		$hide = clear_admin($hide);
        
        $query = "UPDATE news SET
		            name = '$name',
                    title = '$title',
					url_alt = '$url_alt',
                    keywords = '$keywords',
                    description = '$description',
                    date = '$date',
                    anons = '$anons',
					hide = '$hide',
                    text = '$text'
                        WHERE news_id = '$news_id'";
        $res = mysql_query($query) or die(mysql_error());
		
		$query2 = "UPDATE url_alias SET                    
					sef = '$url_alt'
                        WHERE view = 'new=$news_id'";
        $res2 = mysql_query($query2) or die(mysql_error());
		
		/* базовая картинка */
        $types = array("image/gif", "image/png", "image/jpeg", "image/pjpeg", "image/x-png"); // массив допустимых расширений
        if($_FILES['baseimg']['name']){
            $baseimgExt = strtolower(preg_replace("#.+\.([a-z]+)$#i", "$1", $_FILES['baseimg']['name'])); // расширение картинки
            $baseimgName = "{$news_id}.{$baseimgExt}"; // новое имя картинки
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
                if(@move_uploaded_file($baseimgTmpName, "../userfiles/news/tmp/$baseimgName")){
                    resize("../userfiles/news/tmp/$baseimgName", "../userfiles/news/baseimg/$baseimgName", 200, 200, $baseimgExt);
                    @unlink("../userfiles/news/tmp/$baseimgName");
                    mysql_query("UPDATE news SET img = '$baseimgName' WHERE news_id = '$news_id'");
                }else{
                  $_SESSION['answer'] .= "<div class='w_warning'><div class='wmsg'>Не удалось переместить загруженную картинку. Проверьте права на папки в каталоге /userfiles/news/</div></div>";
                }
            }
        }
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_news', 'редактирование новости №$id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
		$res_history = mysql_query($sql_history);
        
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Новость обновлена!</div></div>";
            return true;
    }
}
/* ===Редактирование новости=== */

/* ===Информеры - получение массива=== */
function informer(){
    $query = "SELECT * FROM links
                RIGHT JOIN informers ON
                    links.parent_informer = informers.informer_id
                        ORDER BY informer_position, links_position";
    $res = mysql_query($query) or die(mysql_query());
    
    $informers = array();
    $name = ''; // флаг имени информера
    while($row = mysql_fetch_assoc($res)){
        if($row['informer_name'] != $name){ // если такого информера в массиве еще нет
            $informers[$row['informer_id']][] = $row['informer_name']; // добавляем информер в массив
            $informers[$row['informer_id']]['position'] = $row['informer_position'];
            $informers[$row['informer_id']]['informer_id'] = $row['informer_id'];
			$informers[$row['informer_id']]['url_alt'] = $row['url_alt'];
            $name = $row['informer_name'];			
        }
        if($informers[$row['parent_informer']])
        $informers[$row['parent_informer']]['sub'][$row['link_id']] = $row['link_name']; // заносим страницы в информер
    }
    return $informers;
}
/* ===Информеры - получение массива=== */

/* ===Массив информеров для списка=== */
function get_informers(){
    $query = "SELECT * FROM informers";
    $res = mysql_query($query);
    
    $informers = array();
    while($row = mysql_fetch_assoc($res)){
        $informers[] = $row; 
    }
    
    return $informers;
}
/* ===Массив информеров для списка=== */

/* ===Добавление страницы информера=== */
function add_link(){
    $link_name = trim($_POST['link_name']);
	$title = trim($_POST['title']);
	$hide = trim($_POST['hide']);
	$url_alt = trim($_POST['url_alt']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $parent_informer = (int)$_POST['parent_informer'];
    $links_position = (int)$_POST['links_position'];
    $text = trim($_POST['text']);
	if($url_alt == '') { $url_alt = encodestring($link_name);}
    
    if(empty($link_name)){
        // если нет названия
      $_SESSION['add_link']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название страницы!</div></div>";
        $_SESSION['add_link']['keywords'] = $keywords;
        $_SESSION['add_link']['description'] = $description;
        $_SESSION['add_link']['links_position'] = $links_position;
		$_SESSION['add_link']['url_alt'] = $url_alt;
        $_SESSION['add_link']['text'] = $text;
		$_SESSION['add_link']['hide'] = $hide;
		$_SESSION['add_link']['title'] = $title;
        return false;
    }else{
        $link_name = clear_admin($link_name);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
        $text = clear_admin($text);
		$url_alt = clear_admin($url_alt);
		$hide = clear_admin($hide);
		$title = clear_admin($title);
        
        $query = "INSERT INTO links (link_name, title, url_alt, keywords, description, parent_informer, links_position, text, hide)
                    VALUES ('$link_name', '$title', '$url_alt', '$keywords', '$description', $parent_informer, $links_position, '$text', '$hide')";
        $res = mysql_query($query) or die(mysql_error());
			
		  $id = mysql_insert_id(); // ID сохраненного товара
          $query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'informer=$id')";
          $res2 = mysql_query($query2);
			
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Страница информера добавлена!</div></div>";
            return true;
        
    }
}
/* ===Добавление страницы информера=== */

/* ===Получение данных страницы информера=== */
function get_link($link_id){
    $query = "SELECT * FROM links WHERE link_id = $link_id";
    $res = mysql_query($query);
    
    $link = array();
    $link = mysql_fetch_assoc($res);
    return $link;
}
/* ===Получение данных страницы информера=== */

/* ===Редактирование страницы информера=== */
function edit_link($link_id){
    $link_name = trim($_POST['link_name']);
	$title = trim($_POST['title']);
	$hide = trim($_POST['hide']);
    $keywords = trim($_POST['keywords']);
    $description = trim($_POST['description']);
    $parent_informer = (int)$_POST['parent_informer'];
    $links_position = (int)$_POST['links_position'];
    $text = trim($_POST['text']);
	$url_alt = trim($_POST['url_alt']);
    if($url_alt == '') { $url_alt = encodestring($link_name);}
	
    if(empty($link_name)){
        // если нет названия
      $_SESSION['edit_link']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название страницы!</div></div>";
        return false;
    }else{
        $link_name = clear_admin($link_name);
		$title = clear_admin($title);
		$hide = clear_admin($hide);
        $keywords = clear_admin($keywords);
        $description = clear_admin($description);
        $text = clear_admin($text);
		$url_alt = clear_admin($url_alt);

        
        $query = "UPDATE links SET
                    link_name = '$link_name',
					title = '$title',
					url_alt = '$url_alt',
                    keywords = '$keywords',
                    description = '$description',
                    parent_informer = $parent_informer,
                    links_position = $links_position,
                    text = '$text',
					hide = '$hide'
                        WHERE link_id = $link_id";
        $res = mysql_query($query) or die(mysql_error());
		
		$query2 = "UPDATE url_alias SET                    
					sef = '$url_alt'
                        WHERE view = 'informer=$link_id'";
        $res2 = mysql_query($query2) or die(mysql_error());
		
          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Страница информера обновлена!</div></div>";
            return true;

    }
}
/* ===Редактирование страницы информера=== */

/* ===Удаление страницы информера=== */  // Не удалять
function del_link($link_id){
	$sql = "DELETE FROM url_alias WHERE view = 'informer=$link_id'";
    $res = mysql_query($sql);
    $query = "DELETE FROM links WHERE link_id = $link_id";
    $res = mysql_query($query);
    if(mysql_affected_rows() > 0){
      $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Страница информера удалена!</div></div>";
    }else{
      $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка!</div></div>";
    }
}
/* ===Удаление страницы информера=== */

/* ===Добавление информера=== */
function add_informer(){
    $informer_name = clear_admin(trim($_POST['informer_name']));
	$hide = clear_admin(trim($_POST['hide']));
    $informer_position = (int)$_POST['informer_position'];
    
    if(empty($informer_name)){
      $_SESSION['add_informer']['res'] = "<div class='w_warning'><div class='wmsg'>У информера должно быть название</div></div>";
        return false;
    }else{
        $query = "INSERT INTO informers (informer_name, informer_position, hide)
                    VALUES ('$informer_name', '$informer_position', '$hide')";
        $res = mysql_query($query);

        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Информер добавлен!</div></div>";
        return true;

    }
}
/* ===Добавление информера=== */

/* ===Получение данных информера=== */
function get_informer($informer_id){
    $query = "SELECT * FROM informers WHERE informer_id = $informer_id";
    $res = mysql_query($query);
    
    $informers = array();
    $informers = mysql_fetch_assoc($res);
    return $informers;
}
/* ===Получение данных информера=== */

/* ===Редактирование информера=== */
function edit_informer($informer_id){
    $informer_name = clear_admin(trim($_POST['informer_name']));
	$hide = clear_admin(trim($_POST['hide']));
    $informer_position = (int)$_POST['informer_position'];
    
    if(empty($informer_name)){
      $_SESSION['edit_informer']['res'] = "<div class='w_warning'><div class='wmsg'>У информера должно быть название</div></div>";
        return false;
    }else{
        $query = "UPDATE informers SET
                    informer_name = '$informer_name',
					hide = '$hide',
                    informer_position = $informer_position
                        WHERE informer_id = $informer_id";
        $res = mysql_query($query);

          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Информер обновлен!</div></div>";
            return true;

    }
}
/* ===Редактирование информера=== */

/* ===Удаление информера=== */  // Не удалять
function del_informer($informer_id){
	$sql = "DELETE FROM url_alias WHERE view = 'informer=$informer_id'";
    $res = mysql_query($sql);
	
	$query2 = mysql_query("SELECT * FROM links WHERE parent_informer = '$informer_id'");
    $r = mysql_num_rows($query2);
	for($i=0; $i<$r; $i++) {
		$res2 = mysql_fetch_array($query2);
	    $link_id = $res2["link_id"];
	
	    $sql2 = "DELETE FROM url_alias WHERE view = 'informer=$link_id'";
        $res3 = mysql_query($sql2);
	}
    // удаляем страницы информера
    mysql_query("DELETE FROM links WHERE parent_informer = $informer_id");    
    // удаляем информер
    $query = "DELETE FROM informers WHERE informer_id = $informer_id";
    $res = mysql_query($query);
    if(mysql_affected_rows() > 0){
      $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Информер удален!</div></div>";
    }else{
      $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Ошибка!</div></div>";
    } 
}
/* ===Удаление информера=== */

/* ===Удаление картинок статей=== */
function del_img_article(){
    $article_id = (int)$_POST['article_id'];
    $img = clear_admin($_POST['img_article']);
    $rel = (int)$_POST['rel'];
    
    if(!$rel){
        // если удаляется базовая картинка
        $query = "UPDATE articles SET img = '' WHERE article_id = $article_id";
        mysql_query($query);

			@unlink("../userfiles/articles/baseimg/$img");
            @unlink("../userfiles/articles/mini/$img");
            return '<input type="file" name="baseimg" />';

    }
}
/* ===Удаление картинок=== */

/* ===AjaxUpload - загрузка картинок галереи=== */
function upload_gallery_news_img($id){
    $uploaddir = '../userfiles/news/photos/';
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
    
    $query = "SELECT img_slide FROM news WHERE news_id = $id";
    $res = mysql_query($query);
    $row = mysql_fetch_assoc($res);
    if($row['img_slide']){
        // если есть картинки в галерее
        $images = explode("|", $row['img_slide']);
        $lastimg = end($images);
        // получаем номер последней картинки
        $lastnum = preg_replace("#\d+_(\d+)\.\w+#", "$1", $lastimg); // 1_1.ext
        $lastnum += 1;
        $newimg = "{$id}_{$lastnum}.{$ext}"; // имя новой картинки
        $images = "{$row['img_slide']}|{$newimg}"; // строка для записи в БД
    }else{
        $newimg = "{$id}_0.{$ext}"; // имя новой картинки
        $images = $newimg; // строка для записи в БД
    }
    
    $uploadfile = $uploaddir.$newimg;
    if(@move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadfile)){
        resize($uploadfile, "../userfiles/news/thumbs/$newimg", 150, 150, $ext);
        mysql_query("UPDATE news SET img_slide = '$images' WHERE news_id = $id");
        $res = array("answer" => "OK", "file" => $newimg);
        exit(json_encode($res));
    }
}
/* ===AjaxUpload - загрузка картинок галереи=== */

/* ===Удаление картинок новостей === */
function del_img_news(){
    $news_id = $_POST['news_id'];
    $img = $_POST['img_news'];
    $rel = $_POST['rel'];
    
    if($rel==0){
        // если удаляется базовая картинка
        $query = "UPDATE news SET img = '' WHERE news_id = $news_id";
        mysql_query($query);

			@unlink("../userfiles/news/baseimg/$img");
            return '<input type="file" name="baseimg" />';

    }else{
        // если удаляется картинка галереи
        $query = "SELECT img_slide FROM news WHERE news_id = $news_id";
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
        mysql_query("UPDATE news SET img_slide = '$galleryfiles' WHERE news_id = $news_id");
        @unlink("../userfiles/news/photos/$img");
		@unlink("../userfiles/news/slide/$img");
		@unlink("../userfiles/news/thumbs/$img");
            return true;

    }
}
/* ===Удаление картинок новостей === */

/* ===Количество пользователей=== */
function count_users(){
    $query = "SELECT COUNT(login) FROM customers";
    $res = mysql_query($query);
    
    $count_users = mysql_fetch_row($res);
    return $count_users[0];
}
/* ===Количество пользователей=== */

/* ===Получение списка пользователей=== */
function get_users($start_pos, $perpage){
    $query = "SELECT customer_id, name, login, email, name_role
                FROM customers
                LEFT JOIN roles
                    ON customers.id_role = roles.id_role
                WHERE hide = 'show' AND login IS NOT NULL LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    $users = array();
    while($row = mysql_fetch_assoc($res)){
        $users[] = $row;
    }
    return $users;
}
/* ===Получение списка пользователей=== */

/* ===Получение списка ролей пользователей=== */
function get_roles(){
    $query = "SELECT id_role, name_role FROM roles";
    $res = mysql_query($query);
    $roles = array();
    while($row = mysql_fetch_assoc($res)){
        $roles[] = $row;
    }
    return $roles;
}
/* ===Получение списка ролей пользователей=== */

/* ===Добавление пользователя=== */
function add_user(){
    $error = ''; // флаг проверки пустых полей
    
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
	$name = trim($_POST['name']);
    $hide = trim($_POST['hide']);
	$email = trim($_POST['email']);
	$subscription = trim($_POST['subscription']);
    $id_role = (int)$_POST['id_role'];
    
    if(empty($login)) $error .= '<li>Не указан логин</li>';
    if(empty($password)) $error .= '<li>Не указан пароль</li>';
    if(empty($name)) $error .= '<li>Не указано Имя</li>';
    if(empty($email)) $error .= '<li>Не указан Email</li>';
    
    if(empty($error)){
        // если все поля заполнены
        // проверяем нет ли такого юзера в БД
        $query = "SELECT customer_id FROM customers WHERE login = '" .clear($login). "' LIMIT 1";
        $res = mysql_query($query) or die(mysql_error());
        $row = mysql_num_rows($res); // 1 - такой юзер есть, 0 - нет
        if($row){
            // если такой логин уже есть
            $_SESSION['add_user']['res'] = "<div class='w_warning'><div class='wmsg'>Пользователь с таким логином уже зарегистрирован на сайте. Введите другой логин.</div></div>";
            $_SESSION['add_user']['name'] = $name;
            $_SESSION['add_user']['email'] = $email;
            $_SESSION['add_user']['password'] = $password;
            return false;
        }else{
            // если все ок - регистрируем
            $login = clear($login);
            $name = clear($name);
            $email = clear($email);
			$hide = clear($hide);
			$subscription = clear($subscription);
			$id_role = clear($id_role);
            $pass = md5($password);
            $uxeh = md5($email.''.$login);
            $query = "INSERT INTO customers (name, email, login, password, hide, id_role, subscription, avatar, uxeh)
                        VALUES ('$name', '$email', '$login', '$pass', '$hide', '$id_role', '$subscription', '', '$uxeh')";
            $res = mysql_query($query) or die(mysql_error());
            if($res){
                // если запись добавлена
              $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Пользователь добавлен.</div></div>";
                return true;
            }else{
              $_SESSION['add_user']['res'] = "<div class='w_warning'><div class='wmsg'>Ошибка!</div></div>";
                $_SESSION['add_user']['login'] = $login;
				$_SESSION['add_user']['name'] = $name;
                $_SESSION['add_user']['email'] = $email;
                $_SESSION['add_user']['password'] = $password;

                return false;
            }
        }
    }else{
        // если не заполнены обязательные поля
      $_SESSION['add_user']['res'] = "<div class='w_warning'><div class='wmsg'>Не заполнены обязательные поля: <ul> $error </ul></div></div>";
        $_SESSION['add_user']['login'] = $login;
        $_SESSION['add_user']['name'] = $name;
        $_SESSION['add_user']['email'] = $email;
        $_SESSION['add_user']['password'] = $password;
        return false;
    }
}
/* ===Добавление пользователя=== */

/* ===Сортировка страниц=== */
function sort_pages($post) {

	$position = 1;
	foreach($post as $item){
		$res = mysql_query("UPDATE pages SET position = $position WHERE page_id = $item");
		if(!$res ||(mysql_affected_rows() == -1)) {
			return FALSE;
		}
		$position++;
	}
	
	$result = mysql_query("SELECT page_id, position FROM pages");
	if(!$result) {
		return FALSE;
	}
	$row = array();
	for($i = 0;$i < mysql_num_rows($result);$i++) {
		$row[] = mysql_fetch_assoc($result);
	}
	
	return $row;
}
/* ===Сортировка страниц=== */

/* ===Сортировка ссылок=== */
function sort_links($post,$parent) {

	$position = 1;
	foreach($post as $item){
		$res = mysql_query("UPDATE `links` SET `links_position`='{$position}' WHERE `link_id`='{$item}' AND `parent_informer` = '{$parent}'");
		if(!$res ||(mysql_affected_rows() == -1)) {
			return FALSE;
		}
		$position++;
	}
	
	$result = mysql_query("SELECT link_id,links_position FROM links WHERE `parent_informer` = '{$parent}' ORDER BY `links_position`");
	if(!$result) {
		return FALSE;
	}
	$row = array();
	for($i = 0;$i < mysql_num_rows($result);$i++) {
		$row[] = mysql_fetch_assoc($result);
	}
	return $row;
}
/* ===Сортировка ссылок=== */
/* ===Сортировка информеров=== */
function sort_informers($post) {

	$position = 1;
	foreach($post as $item){
		$res = mysql_query("UPDATE `informers` SET `informer_position`='{$position}' WHERE `informer_id`='{$item}'");
		if(!$res ||(mysql_affected_rows() == -1)) {
			return FALSE;
		}
		$position++;
	}
	return TRUE;
}
/* ===Сортировка информеров=== */

/* ===Получение данных пользователя=== */
function get_user($user_id){
    $query = "SELECT customer_id, name, email, login, password, hide, id_role, subscription, avatar, telefon FROM customers WHERE customer_id = $user_id";
    $res = mysql_query($query);
    $user = array();
    $user = mysql_fetch_assoc($res);
    return $user;
}
/* ===Получение данных пользователя=== */

/* ===Редактирование пользователя=== */
function edit_user($user_id){
    foreach($_POST as $key => $val){
        if($key == "x" OR $key == "y") continue;
        if($key == "password"){
            $val = trim($val);
            if(!empty($val)){
                $val = md5($val);
            }else{
                continue;
            }
        }else{
            $val = clear($val);
        }
        $data[$key] = $val;
    }
    
    $fields = array_keys($data);
    $values = array_values($data);
    
    for($i = 0; $i < count($fields); $i++){
        $str .= "{$fields[$i]} = '{$values[$i]}',";
    }
    $str = substr($str, 0, -1);
    $query = "UPDATE customers SET {$str} WHERE customer_id = $user_id";
    $res = mysql_query($query);

      $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Данные обновлены</div></div>";
        if($user_id == $_SESSION['auth']['user_id']){
            $_SESSION['auth']['admin'] = htmlspecialchars($_POST['name']);
        }
        return true;
}
/* ===Редактирование пользователя=== */

/* ===Постраничная навигация=== */
function page_admin($page, $count_pages , $modrew = true){

$uri = "?";
	if(!$modrew){
		// если есть параметры в запросе
		if( $_SERVER['QUERY_STRING'] ){
			foreach ($_GET as $key => $value) {
                
				if( $key != 'page' ) $uri .= "{$key}=$value&amp;";
                
			}
		}
	}else{
		// получаем URI
		$url = $_SERVER['REQUEST_URI'];
		// отделяем параметры от имени скрипта
		$url = explode("?", $url);
		// если есть параметры - пройдемся по ним в цикле
		if(isset($url[1]) && $url[1] != ''){
			// разбивараем параметры по одному
			$params = explode("&", $url[1]);
			// проходимся в цикле
			foreach($params as $param){
				// собираем строку, исключая параметр page
              if(!preg_match("#move=#", $param) AND !preg_match("#page=#", $param)) $uri .= "{$param}&amp;";
			}

		}
	}
    
    // формирование ссылок
    $back = ''; // ссылка НАЗАД
    $forward = ''; // ссылка ВПЕРЕД
    $startpage = ''; // ссылка В НАЧАЛО
    $endpage = ''; // ссылка В КОНЕЦ
    $page2left = ''; // вторая страница слева
    $page1left = ''; // первая страница слева
    $page2right = ''; // вторая страница справа
    $page1right = ''; // первая страница справа
    
    if($page > 1){
      $back = "<a class='nav_link' href='{$uri}page=" .($page-1). "'>Пред.</a>";
    }
    if($page < $count_pages){
      $forward = "<a class='nav_link' href='{$uri}page=" .($page+1). "'>След.</a>";
    }
    if($page > 3){
      $startpage = "<a class='nav_link' href='{$uri}page=1'>1</a> ... ";
    }
    if($page < ($count_pages - 2)){
      $endpage = " ... <a class='nav_link' href='{$uri}page={$count_pages}'>$count_pages</a>";
    }
    if($page - 2 > 0){
      $page2left = "<a class='nav_link' href='{$uri}page=" .($page-2). "'>" .($page-2). "</a>";
    }
    if($page - 1 > 0){
      $page1left = "<a class='nav_link' href='{$uri}page=" .($page-1). "'>" .($page-1). "</a>";
    }
    if($page + 2 <= $count_pages){
      $page2right = "<a class='nav_link' href='{$uri}page=" .($page+2). "'>" .($page+2). "</a>";
    }
    if($page + 1 <= $count_pages){
      $page1right = "<a class='nav_link' href='{$uri}page=" .($page+1). "'>" .($page+1). "</a>";
    }
    
    // формируем вывод навигации
    echo '<div class="pagination">' .$startpage.$back.$page2left.$page1left.'<a class="nav_active">'.$page.'</a>'.$page1right.$page2right.$forward.$endpage. '</div>';
}
/* ===Постраничная навигация=== */

function encodestring($string) 
  { 
    $table = array( 
                'А' => 'a', 
                'Б' => 'b', 
                'В' => 'v', 
                'Г' => 'g', 
                'Д' => 'd', 
                'Е' => 'e', 
                'Ё' => 'yo', 
                'Ж' => 'zh', 
                'З' => 'z', 
                'И' => 'i', 
                'Й' => 'j', 
                'К' => 'k', 
                'Л' => 'l', 
                'М' => 'm', 
                'Н' => 'n', 
                'О' => 'o', 
                'П' => 'p', 
                'Р' => 'r', 
                'С' => 's', 
                'Т' => 't', 
                'У' => 'u', 
                'Ф' => 'f', 
                'Х' => 'h', 
                'Ц' => 'c', 
                'Ч' => 'ch', 
                'Ш' => 'sh', 
                'Щ' => 'csh', 
                'Ь' => '', 
                'Ы' => 'y', 
                'Ъ' => '', 
                'Э' => 'e', 
                'Ю' => 'yu', 
                'Я' => 'yu', 

                'а' => 'a', 
                'б' => 'b', 
                'в' => 'v', 
                'г' => 'g', 
                'д' => 'd', 
                'е' => 'e', 
                'ё' => 'yo', 
                'ж' => 'zh', 
                'з' => 'z', 
                'и' => 'i', 
                'й' => 'j', 
                'к' => 'k', 
                'л' => 'l', 
                'м' => 'm', 
                'н' => 'n', 
                'о' => 'o', 
                'п' => 'p', 
                'р' => 'r', 
                'с' => 's', 
                'т' => 't', 
                'у' => 'u', 
                'ф' => 'f', 
                'х' => 'h', 
                'ц' => 'c', 
                'ч' => 'ch', 
                'ш' => 'sh', 
                'щ' => 'csh', 
                'ь' => '', 
                'ы' => 'y', 
                'ъ' => '', 
                'э' => 'e', 
                'ю' => 'yu', 
                'я' => 'ya',
				' / ' => '-',
				'/ ' => '-',
				' /' => '-',
                ' ' => '-', 
                //'`' => '',
				' *** ' => '-',
                ' ** ' => '-',
                ' * ' => '-',				
                '*' => '-',
                '%' => '', 
                '\\' => '-',
                '/' => '-', 
                '~' => '', 
                '^' => '',
                '?' => '',
                '&#33;' => '',
                'amp;' => 'and', 
                '&#39;' => '',
                '#' => '',
                '&quot;' => '',
                '&' => '',
				'&#44;' => '-',
                ',' => '',
				'.' => '',
				':' => '',
				'«' => '',
				'»' => '',
				'(' => '',
				')' => '',
				'"' => '',
    ); 

$output = str_replace(array_keys($table), array_values($table),$string); 
return $output; 
}

/* ===Ресайз картинок=== */
function resize($target, $dest, $wmax, $hmax, $ext){
    /*
    $target - путь к оригинальному файлу
    $dest - путь сохранения обработанного файла
    $wmax - максимальная ширина
    $hmax - максимальная высота
    $ext - расширение файла
    */
    list($w_orig, $h_orig) = getimagesize($target);
    $ratio = $w_orig / $h_orig; // =1 - квадрат, <1 - альбомная, >1 - книжная

    if(($wmax / $hmax) > $ratio){
        $wmax = $hmax * $ratio;
    }else{
        $hmax = $wmax / $ratio;
    }
    
    $img = "";
    // imagecreatefromjpeg | imagecreatefromgif | imagecreatefrompng
    switch($ext){
        case("gif"):
            $img = imagecreatefromgif($target);
            break;
        case("png"):
            $img = imagecreatefrompng($target);
            break;
        default:
            $img = imagecreatefromjpeg($target);    
    }
    $newImg = imagecreatetruecolor($wmax, $hmax); // создаем оболочку для новой картинки
    
    if($ext == "png"){
        imagesavealpha($newImg, true); // сохранение альфа канала
        $transPng = imagecolorallocatealpha($newImg,0,0,0,127); // добавляем прозрачность
        imagefill($newImg, 0, 0, $transPng); // заливка  
    }
    
    imagecopyresampled($newImg, $img, 0, 0, 0, 0, $wmax, $hmax, $w_orig, $h_orig); // копируем и ресайзим изображение
    switch($ext){
        case("gif"):
            imagegif($newImg, $dest);
            break;
        case("png"):
            imagepng($newImg, $dest);
            break;
        default:
            imagejpeg($newImg, $dest);    
    }
    imagedestroy($newImg);
}
/* ===Ресайз картинок=== */
?>