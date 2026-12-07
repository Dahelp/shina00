<?php defined('BYPSHOP') or die('Access denied');

/* ===Количество отзывов=== */
function count_otziv(){
    $query = "SELECT COUNT(otz_id) FROM otziv";
    $res = mysql_query($query);
    
    $count_otziv = mysql_fetch_row($res);
    return $count_otziv[0];
}
/* ===Количество отзывов=== */

/* ===Акции=== */
function otzivs($start_pos, $perpage){
    $query = "SELECT * FROM goods, otziv, goods_description WHERE goods.goods_id = otziv.goods_id AND goods.goods_id = goods_description.goods_id ORDER BY otz_date DESC LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $otzivs = array();
    while($row = mysql_fetch_assoc($res)){
        $otzivs[] = $row;
    }
    return $otzivs;
}
/* ===Акции=== */

/* ===Отдельный отзыв === */
function get_otziv($otziv_id){
    $query = "SELECT * FROM goods, otziv, goods_description WHERE goods.goods_id = otziv.goods_id AND goods.goods_id = goods_description.goods_id AND otziv.otz_id = $otziv_id";
    $res = mysql_query($query);
    
    $otziv = array();
    $otziv = mysql_fetch_assoc($res);
    
    return $otziv;
}
/* ===Отдельный отзыв=== */

/* ===Редактирование отзыва=== */
function edit_otziv($otziv_id){
	$goods_id = trim($_POST['goods_id']);
    $otz_date = trim($_POST['otz_date']);
    $otz_imya = trim($_POST['otz_imya']);
    $otz_text = trim($_POST['otz_text']);
    $otz_sity = trim($_POST['otz_sity']);
	$otz_bal = trim($_POST['otz_bal']);
	$otz_hide = trim($_POST['otz_hide']);
	
    if(empty($goods_id)){
        // если нет названия
      $_SESSION['edit_otziv']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть артикул товара!</div></div>";
        return false;
    }else{
        $goods_id = clear_admin($goods_id);
        $otz_date = clear_admin($otz_date);
        $otz_imya = clear_admin($otz_imya);
        $otz_text = clear_admin($otz_text);
		$otz_sity = clear_admin($otz_sity);
		$otz_bal = clear_admin($otz_bal);
		$hide = clear_admin($hide);
		$position = clear_admin($position);
        $cat_page = clear_admin($cat_page);
		
		$sql_id = mysql_query("SELECT*FROM goods WHERE article = '$goods_id'");
		$resid = mysql_fetch_array($sql_id);
		
        $query = "UPDATE otziv SET
		            goods_id = '".$resid["goods_id"]."',
                    otz_date = '$otz_date',
                    otz_imya = '$otz_imya',
                    otz_text = '$otz_text',
					otz_sity = '$otz_sity',
                    otz_bal = '$otz_bal',
					otz_hide = '$otz_hide'
                        WHERE otz_id = '$otziv_id'";
        $res = mysql_query($query) or die(mysql_error());
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('edit_otziv', 'редактирование отзыва №$otziv_id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);
		
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Отзыв обновлен!</div></div>";
        return true;
        
    }
}
/* ===Редактирование отзыва=== */

/* ===Добавление отзыва=== */
function add_otziv(){
    $goods_id = trim($_POST['goods_id']);
    $otz_imya = trim($_POST['otz_imya']);
    $otz_text = trim($_POST['otz_text']);
    $otz_sity = trim($_POST['otz_sity']);
	$otz_bal = trim($_POST['otz_bal']);
	$otz_hide = trim($_POST['otz_hide']);
	$date = date("Y-m-d");
	
    if(empty($goods_id)){
        // если нет названия
      $_SESSION['add_otziv']['res'] = "<div class='w_warning'><div class='wmsg'>Должен быть артикул товара!</div></div>";
        $_SESSION['add_otziv']['goods_id'] = $goods_id;
        $_SESSION['add_otziv']['otz_imya'] = $otz_imya;
        $_SESSION['add_otziv']['otz_text'] = $otz_text;
        $_SESSION['add_otziv']['otz_sity'] = $otz_sity;
		$_SESSION['add_otziv']['otz_bal'] = $otz_bal;
		$_SESSION['add_otziv']['otz_hide'] = $otz_hide;
        return false;
    }else{
        $goods_id = clear_admin($goods_id);
        $otz_imya = clear_admin($otz_imya);
        $otz_text = clear_admin($otz_text);
        $otz_sity = clear_admin($otz_sity);
		$otz_bal = clear_admin($otz_bal);
		$otz_hide = clear_admin($otz_hide);
		
		$sql_id = mysql_query("SELECT*FROM goods WHERE article = '".$goods_id."'");
		$resid = mysql_fetch_array($sql_id);

        
        $query = "INSERT INTO otziv (`goods_id`, `otz_date`, `otz_bal`, `otz_text`, `otz_imya`, `otz_sity`, `otz_hide`, `finger_up`, `finger_down`)
                    VALUES ('".$resid["goods_id"]."', '$date', '$otz_bal', '$otz_text', '$otz_imya', '$otz_sity', '$otz_hide', '0', '0')";
        $res = mysql_query($query);
		$otz_id = mysql_insert_id(); // ID сохраненного товара
		
		$sql_history = "INSERT INTO `admin_last_history`(`site_razdel`, `name_site`, `date_modified`, `customer_id`) VALUES ('add_otziv', 'добавление отзыва №$otz_id', '".date("Y-m-d H:i:s")."', '".$_SESSION['auth']['user_id']."')";
        $res_history = mysql_query($sql_history);
			
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Страница добавлена!</div></div>";
            return true;
		
    }
}
/* ===Добавление отзыва=== */


?>