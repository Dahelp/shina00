<?php defined('BYPSHOP') or die('Access denied');

/* ===Отдельная страница производителя === */
function get_manufacturer($manufacturer_id){
    $query = "SELECT * FROM manufacturer WHERE manufacturer_id = $manufacturer_id";
    $res = mysql_query($query);
    
    $get_manufacturer = array();
    $get_manufacturer = mysql_fetch_assoc($res);
    
    return $get_manufacturer;
}
/* ===Отдельная страница производителя=== */

/* ===Производители=== */
function manufacturer(){
    $query = "SELECT manufacturer_id, manufacturer_name, manufacturer_text FROM manufacturer";
    $res = mysql_query($query);
    
    $manufacturer = array();
    while($row = mysql_fetch_assoc($res)){
        $manufacturer[] = $row;
    }
    return $manufacturer;
}
/* ===Производители=== */

/* ===Добавление производителя=== */
function add_manufacturer(){
    $manufacturer_name = clear_admin(trim($_POST['manufacturer_name']));	
	$manufacturer_text = clear_admin(trim($_POST['manufacturer_text']));
	if($url_alt == '') { $url_alt = encodestring($manufacturer_name);}
	
    if(empty($manufacturer_name)){
      $_SESSION['add_manufacturer']['res'] = "<div class='w_warning'><div class='wmsg'>Вы не указали название производителя</div></div>";
        return false;
    }else{
        // проверяем нет ли такого производителя
        $query = "SELECT manufacturer_id FROM manufacturer WHERE manufacturer_name = '$manufacturer_name'";
        $res = mysql_query($query);
        if(mysql_num_rows($res) > 0){
          $_SESSION['add_manufacturer']['res'] = "<div class='w_warning'><div class='wmsg'>Производитель с таким названием уже есть</div></div>";
            return false;
        }else{
            $query = "INSERT INTO manufacturer (manufacturer_name, manufacturer_text)
                        VALUES ('$manufacturer_name', '$manufacturer_text')";
            $res = mysql_query($query);            
			$id = mysql_insert_id(); // ID сохраненного товара
			
			$query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'manufacturer=$id')";
            $res2 = mysql_query($query2);
			
            $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Производитель добавлен!</div></div>";
                return true;
        }			
	}
}
/* ===Добавление производителя=== */

/* ===Редактирование производителя=== */
function edit_manufacturer($manufacturer_id){
    $manufacturer_name = clear_admin(trim($_POST['manufacturer_name']));
	$manufacturer_text = clear_admin(trim($_POST['manufacturer_text']));
	if($url_alt == '') { $url_alt = encodestring($manufacturer_name);}
	
    if(empty($manufacturer_name)){
      $_SESSION['edit_manufacturer']['res'] = "<div class='w_warning'><div class='wmsg'>Вы не указали название производителя</div></div>";
        return false;
    }else{
            $query = "UPDATE manufacturer SET
                        manufacturer_name = '$manufacturer_name', manufacturer_text = '$manufacturer_text'
                    WHERE manufacturer_id = $manufacturer_id";
            $res = mysql_query($query);
			
            mysql_query("DELETE FROM url_alias WHERE view = 'manufacturer=".$manufacturer_id."'");
				
			$query2 = "INSERT INTO url_alias (sef, view)
                    VALUES ('$url_alt', 'manufacturer=".$manufacturer_id."')";
            $res2 = mysql_query($query2);
				
            $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Производитель обновлен!</div></div>";
            return true;
            
        }
    }

/* ===Редактирование производителя=== */


?>