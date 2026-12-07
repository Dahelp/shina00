<?php defined('BYPSHOP') or die('Access denied');

/* ===Каталог кросс-номера=== */
function count_tiposizes(){
    $query = mysql_query("SELECT * FROM goods_attribute, attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND attribute.attribute_name = 'Размер шины' GROUP BY goods_attribute.attribute_text");
	$count_tiposizes = mysql_num_rows($query);
    return $count_tiposizes;
}
/* ===Каталог кросс-номера=== */

/* ===Протекторы=== */
function tiposizes($start_pos, $perpage){
    $query = "SELECT * FROM goods_attribute, attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND attribute.attribute_name = 'Размер шины' GROUP BY goods_attribute.attribute_text LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $tiposizes = array();
    while($row = mysql_fetch_assoc($res)){
        $tiposizes[] = $row;
    }
    return $tiposizes;
}
/* ===Протекторы=== */

/* ===Отдельный размер=== */
function get_tiposizes($size_id){
    $query = "SELECT * FROM tiposize WHERE size_id = $size_id";
    $res = mysql_query($query);
    
    $get_tiposizes = array();
    $get_tiposizes = mysql_fetch_assoc($res);
    
    return $get_tiposizes;
}
/* ===Отдельный размер=== */

/* ===Добавление размера=== */
function save_tiposize_alias($size_id, $size, $url_alt_size){
	$size = mysql_real_escape_string($size);
	$url_alt_size = mysql_real_escape_string($url_alt_size);
	$sql_alias = mysql_query("SELECT id_url FROM url_alias WHERE view = 'size=$size_id' OR view = 'size=$size' OR sef = '$url_alt_size' LIMIT 1");
	$alias = mysql_fetch_assoc($sql_alias);

	if($alias['id_url']){
		return mysql_query("UPDATE url_alias SET view = 'size=$size_id' WHERE view = 'size=$size_id' OR view = 'size=$size' OR sef = '$url_alt_size'");
	}

	return mysql_query("INSERT INTO url_alias (sef, view) VALUES ('$url_alt_size', 'size=$size_id')");
}

function add_tiposize(){
    $size = trim($_POST['size']);
    $text = $_POST['text'];
	$url_alt_size = $_POST['url_alt_size'];
	$title_size = $_POST['title_size'];
	$description_size = $_POST['description_size'];
	$keywords_size = $_POST['keywords_size'];
	
    if(empty($size)){
        // если нет названия
      $_SESSION['add_tiposize']['res'] = "<div class='w_warning'><div class='wmsg'>Не указан типоразмер!</div></div>";
        $_SESSION['add_tiposize']['text'] = $text;

        return false;
    }else{
        $text = clear_admin($text);
		if($url_alt_size == '') { $url_alt_size = "size-".$size."";}
        
        $query = "INSERT INTO `tiposize`(`size`, `text`, `url_alt_size`, `title_size`, `description_size`, `keywords_size`, `hide_size`) VALUES ('$size', '$text', '$url_alt_size', '$title_size', '$description_size', '$keywords_size', 'show')";
        $res = mysql_query($query);			
	
	    $id = mysql_insert_id(); // ID сохраненного товара
		if(!$id){
			$sql_size = mysql_query("SELECT size_id FROM tiposize WHERE size = '$size' LIMIT 1");
			$row_size = mysql_fetch_assoc($sql_size);
			$id = $row_size['size_id'];
		}
		if($id){
			$res2 = save_tiposize_alias($id, $size, $url_alt_size);
		}
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_tiposize', 'добавление типоразмера $size', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);
		
		$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Типоразмер добавлен!</div></div>";
            return true;        
    }
}
/* ===Добавление размера=== */

/* ===Редактирование размера=== */
function edit_tiposize($size_id){
    $size = trim($_POST['size']);
    $text = $_POST['text'];
	$url_alt_size = $_POST['url_alt_size'];
	$title_size = $_POST['title_size'];
	$description_size = $_POST['description_size'];
	$keywords_size = $_POST['keywords_size'];
	
    if(empty($size)){
        // если нет названия
      $_SESSION['edit_tiposize']['res'] = "<div class='w_warning'><div class='wmsg'>Не указан типоразмер!</div></div>";
        return false;
    }else{
		if($url_alt_size == '') { $url_alt_size = "size-".$size."";}	

        $query = "UPDATE tiposize SET
		            size = '$size',
                    text = '$text',
					url_alt_size = '$url_alt_size',
					title_size = '$title_size',
					description_size = '$description_size',
					keywords_size = '$keywords_size'
                        WHERE size_id = $size_id";
        $res = mysql_query($query) or die(mysql_error());
		
        $res = save_tiposize_alias($size_id, $size, $url_alt_size) or die(mysql_error());
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_tiposize', 'редактирование типоразмера $size', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);
        		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Типоразмер обновлен!</div></div>";
        return true;        	
    }
}
/* ===Редактирование размера=== */

?>
