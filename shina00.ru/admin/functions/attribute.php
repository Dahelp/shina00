<?php defined('BYPSHOP') or die('Access denied');

$attribute = attributes();

/* ====Каталог - получение массива=== */
function attributes(){
    $query = "SELECT * FROM attribute ORDER BY attribute_group_id, attribute_name";
    $res = mysql_query($query) or die(mysql_query());
    
    //массив категорий
    $attribute = array();
    while($row = mysql_fetch_assoc($res)){
        if(!$row['attribute_group_id']){
            $attribute[$row['attribute_id']][] = $row['attribute_name'];
        }else{
            $attribute[$row['attribute_group_id']]['sub'][$row['attribute_id']] = $row['attribute_name'];
        }
    }
    return $attribute;
}
/* ====Каталог - получение массива=== */

/* ===Атрибуты=== */
function attributs(){
    $query = "SELECT * FROM attribute";
    $res = mysql_query($query);
    
    $attributs = array();
    while($row = mysql_fetch_assoc($res)){
        $attributs[] = $row;
    }
    return $attributs;
}
/* ===Атрибуты=== */

/* ===Отдельный атрибут=== */
function get_attribut($attribute_id){
    $query = "SELECT * FROM attribute WHERE attribute_id = $attribute_id";
    $res = mysql_query($query);
    
    $get_attribut = array();
    $get_attribut = mysql_fetch_assoc($res);
    
    return $get_attribut;
}
/* ===Отдельный атрибут=== */

/* ===Добавление атрибута=== */
function add_attribute(){
    $attribute_name = trim($_POST['attribute_name']);
	$attribute_group_id = (int)$_POST['category'];
	$attribute_position = (int)$_POST['attribute_position'];
	$attribute_hide = $_POST['attribute_hide'];
	
    if(empty($attribute_name)){
        // если нет названия
      $_SESSION['add_attribute']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название страницы!</div></div>";
        return false;
    }else{
        $attribute_name = clear_admin($attribute_name);
        
        $query = "INSERT INTO attribute (attribute_name, attribute_group_id, attribute_position, attribute_hide) VALUES ('$attribute_name', '$attribute_group_id', '$attribute_position', '$attribute_hide')";
        $res = mysql_query($query);
        

          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Атрибут добавлен!</div></div>";
            return true;

    }
}
/* ===Добавление атрибута=== */

/* ===Редактирование атрибута=== */
function edit_attribute($attribute_id){
	$attribute_name = trim($_POST['attribute_name']);
	$attribute_group_id = (int)$_POST['attribute_group_id'];
	$attribute_position = (int)$_POST['attribute_position'];
	$attribute_hide = $_POST['attribute_hide'];
	
    if(empty($attribute_name)){
        // если нет названия
      $_SESSION['edit_attribute']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название страницы!</div></div>";
        return false;
    }else{
        $attribute_name = clear_admin($attribute_name);
        
        $query = "UPDATE attribute SET
                    attribute_name = '$attribute_name',
					attribute_group_id = '$attribute_group_id',
					attribute_position = '$attribute_position',
					attribute_hide = '$attribute_hide'
                        WHERE attribute_id = $attribute_id";
        $res = mysql_query($query) or die(mysql_error());
        

          $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Атрибут обновлен!</div></div>";
            return true;

    }
}
/* ===Редактирование атрибута=== */

?>