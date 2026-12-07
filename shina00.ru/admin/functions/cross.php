<?php
/* ===Следующий порядковый id кросс-номера=== */
function num_cross($start_pos, $perpage){
    $query_num = mysql_query("SELECT * FROM goods_cross ORDER BY goods_cross_id DESC LIMIT 1");
    $nc = mysql_fetch_array($query_num);
    
    return $nc["goods_cross_id"]+1;
}
/* ===Каталог кросс-номера=== */

/* ===Каталог кросс-номера=== */
function count_cross(){
    $query = "SELECT COUNT(goods_cross_id) FROM goods_cross";
    $res = mysql_query($query);
    
    $count_cross = mysql_fetch_row($res);
    return $count_cross[0];
}
/* ===Каталог кросс-номера=== */

/* ===Каталог кросс-номера=== */
function get_crosses($start_pos, $perpage){
    $query = "SELECT * FROM goods_cross, manufacturer, goods WHERE goods_cross.goods_id = goods.goods_id AND goods_cross.manufacturer_id = manufacturer.manufacturer_id LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $crosses = array();
    while($row = mysql_fetch_assoc($res)){
        $crosses[] = $row;
    }
    return $crosses;
}
/* ===Каталог кросс-номера=== */

/* ===Каталог кросс-номера=== */
function get_cross($cross_id){
    $query = "SELECT * FROM goods_cross, manufacturer, goods WHERE goods_cross.goods_id = goods.goods_id AND goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_cross_id = '$cross_id'";
    $res = mysql_query($query);
    
    $cross = array();
    $cross = mysql_fetch_assoc($res);
    
    return $cross;
}
/* ===Каталог кросс-номера=== */

/* ===Редактирование кросс-номера=== */
function edit_cross($cross_id){
    $goods_cross_id = (int)$_POST['goods_cross_id'];
	$goods_id = (int)$_POST['goods_id'];
	$abbreviated_id = (int)$_POST['abbreviated_id'];
	$article = (int)$_POST['article'];
	$cross_name = trim($_POST['cross_name']);
	$cross_abbreviated_name = trim($_POST['cross_abbreviated_name']);
	$manufacturer_id = (int)$_POST['parent_id'];
	$tip_cross = (int)$_POST['tip_cross'];
	$equipment_manufacturer = (int)$_POST['equipment_manufacturer'];
	
	$sqlop = mysql_query("SELECT*FROM options WHERE tip = 'cross' AND alt_name = 'url_alting'");
    $resop = mysql_fetch_array($sqlop);
    $znachenie = $resop["znachenie"];
    if($znachenie == ""){ $znachenie = "cross"; }
	
	$sql = mysql_query("SELECT * FROM goods_cross WHERE goods_cross_id = $goods_cross_id");
    $row = mysql_fetch_array($sql);
	
	if($goods_cross_id == $row["goods_cross_id"]) {
        $query = "UPDATE goods_cross SET
		            goods_cross_id = '$goods_cross_id',
                    goods_id = '$goods_id',
					manufacturer_id = '$manufacturer_id',
					cross_name = '$cross_name',
                    cross_abbreviated_name = '$cross_abbreviated_name',
                    tip_cross = '$tip_cross',
					equipment_manufacturer = '$equipment_manufacturer'
                    WHERE goods_cross_id = $goods_cross_id";
		$res = mysql_query($query) or die(mysql_error());			
					
		$query2 = "UPDATE url_alias SET sef = '".$znachenie."-".$cross_abbreviated_name."' WHERE view = 'cross=".$goods_cross_id."'";
        $res = mysql_query($query2) or die(mysql_error());			
	}
	else {
		$query = "UPDATE goods_cross SET
		            goods_cross_id = '$goods_cross_id',
                    goods_id = '$goods_id',
					manufacturer_id = '$manufacturer_id',
					cross_name = '$cross_name',
                    cross_abbreviated_name = '$cross_abbreviated_name',
                    tip_cross = '$tip_cross',
					equipment_manufacturer = '$equipment_manufacturer'
                    WHERE cross_name = $cross_name";
		$res = mysql_query($query) or die(mysql_error());

		$query2 = "UPDATE url_alias SET sef = '".$znachenie."-".$cross_abbreviated_name."' WHERE view = 'cross=".$goods_cross_id."'";
        $res = mysql_query($query2) or die(mysql_error());
	}
    
    if($cross_abbreviated_name != $row["cross_abbreviated_name"]) { 
        $query3 = "UPDATE goods_abbreviated_name SET abbreviated_name = '".$cross_abbreviated_name."' WHERE abbreviated_id = '".$abbreviated_id."'";
        $res = mysql_query($query3) or die(mysql_error());

	}

        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Статья обновлена!</div></div>";
        return true;		
    
}
/* ===Редактирование кросс-номера=== */

/* ===Добавление кросса=== */
function add_cross(){
    $goods_cross_id = (int)$_POST['goods_cross_id'];
	$article = (int)$_POST['goods_id'];
	$cross_name = trim($_POST['cross_name']);
	$cross_abbreviated_name = trim($_POST['cross_abbreviated_name']);
	$manufacturer_id = (int)$_POST['parent_id'];
	$tip_cross = (int)$_POST['tip_cross'];
	$equipment_manufacturer = (int)$_POST['equipment_manufacturer'];
	
	$sql = mysql_query("SELECT * FROM goods WHERE article='$article'");
    $res = mysql_fetch_array($sql);
	$goods_id = $res['goods_id'];
	
	$sql2 = mysql_query("SELECT*FROM manufacturer WHERE manufacturer_id = '".$manufacturer_id."'");
    $rmnf = mysql_fetch_array($sql2);
    $manufacturer_name = $rmnf["manufacturer_name"];
	
	$sqlop = mysql_query("SELECT*FROM options WHERE tip = 'cross' AND alt_name = 'url_alting'");
    $resop = mysql_fetch_array($sqlop);
    $znachenie = $resop["znachenie"];
    if($znachenie == ""){ $znachenie = "cross"; }
	
	$name2=str_replace(",","",$manufacturer_name);
   		$name2=str_replace(".","",$name2);
		$name2=str_replace("/","",$name2);
		$name2=str_replace("*","",$name2);
    	$name2=str_replace("-","",$name2);
    	$name2=str_replace("+","",$name2);	
		$name2=str_replace(" ","",$name2);
		$name2=str_replace("  ","",$name2);

	
    if(empty($cross_name)){
        // если нет названия
      $_SESSION['add_cross']['res'] = "<div class='w_warning'><div class='wmsg'>Должно быть название кросс-номера!</div></div>";
        return false;
    }else{
        $cross_name = clear_admin($cross_name);
        
        $query = "INSERT INTO goods_cross (goods_cross_id, goods_id, manufacturer_id, cross_name, cross_abbreviated_name, tip_cross, equipment_manufacturer) VALUES ('$goods_cross_id', '$goods_id', '$manufacturer_id', '$cross_name', '$cross_abbreviated_name', '$tip_cross', '$equipment_manufacturer')";
        $res = mysql_query($query);
		
		$query4 = "INSERT INTO url_alias (sef, view) VALUES ('".$znachenie."-".$cross_abbreviated_name."', 'cross=".$goods_cross_id."')";
        $res4 = mysql_query($query4);
        
		$query5 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$name2."".$cross_abbreviated_name."')";        
        $res5 = mysql_query($query5) or die(mysql_error());
		$query6 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$cross_abbreviated_name."".$name2."')";        
        $res6 = mysql_query($query6) or die(mysql_error());
        
        $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Кросс-номер добавлен!</div></div>";
            return true;
        
    }
}
/* ===Добавление кросса=== */

function import_cross_xml() {

$url_file = $_POST["url_file"];
$xml = simplexml_load_file("$url_file");
if ( $_POST['url_file'])
{ 

foreach ( $xml->shop->offers->offer as $row )  
{

    $goods_cross_id = $row[id];
    $article = $row->goods;
	$manufacturer_name = $row->manufacturer;
	$cross_name = $row->name;
	$cross_abbreviated_name = $row->abbreviated;
	$tip_cross = $row->tip;
	$equipment_manufacturer = $row->equipment;
	
	$sql_cr2 = mysql_query("SELECT * FROM goods_cross WHERE goods_cross_id = '".$goods_cross_id."'");
    $rcr2 = mysql_fetch_array($sql_cr2);
    $crossis = $rcr2["cross_name"];
	
	$sqlop = mysql_query("SELECT*FROM options WHERE tip = 'cross' AND alt_name = 'url_alting'");
    $resop = mysql_fetch_array($sqlop);
    $znachenie = $resop["znachenie"];
    if($znachenie == ""){ $znachenie = "cross"; }
	
	$sql_cr = mysql_query("SELECT * FROM goods WHERE article = '".$article."'");
    $rcr = mysql_fetch_array($sql_cr);
    $goods_id = $rcr["goods_id"];
	
	$sql = mysql_query("SELECT*FROM manufacturer WHERE manufacturer_name = '".$manufacturer_name."'");
    $rmnf = mysql_fetch_array($sql);
    $manufacturer_id = $rmnf["manufacturer_id"];
	
	if($crossis){
		
		$query = "UPDATE goods_cross SET
		            goods_cross_id = '$goods_cross_id',
                    goods_id = '$goods_id',
					manufacturer_id = '$manufacturer_id',
					cross_name = '$cross_name',
                    cross_abbreviated_name = '$cross_abbreviated_name',
                    tip_cross = '$tip_cross',
					equipment_manufacturer = '$equipment_manufacturer'
                    WHERE goods_cross_id = '".$goods_cross_id."'";
		$res = mysql_query($query) or die(mysql_error());

		$query2 = "UPDATE url_alias SET sef = '".$znachenie."-".$cross_abbreviated_name."' WHERE view = 'cross=".$goods_cross_id."'";
        $res2 = mysql_query($query2) or die(mysql_error());
		
		$sqldel = mysql_query("DELETE FROM goods_abbreviated_name WHERE `goods_id` = '$goods_id'");
		
		$name2=str_replace(",","",$manufacturer_name);
   		$name2=str_replace(".","",$name2);
		$name2=str_replace("/","",$name2);
		$name2=str_replace("*","",$name2);
    	$name2=str_replace("-","",$name2);
    	$name2=str_replace("+","",$name2);	
		$name2=str_replace(" ","",$name2);
		$name2=str_replace("  ","",$name2);
        
		$query5 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$name2."".$cross_abbreviated_name."')";        
        $res5 = mysql_query($query5) or die(mysql_error());
		$query6 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$cross_abbreviated_name."".$name2."')";        
        $res6 = mysql_query($query6) or die(mysql_error());		
		
	} else {	
	
	$query = "INSERT INTO goods_cross (goods_cross_id, goods_id, manufacturer_id, cross_name, cross_abbreviated_name, tip_cross, equipment_manufacturer)
                    VALUES ('$goods_cross_id', '$goods_id', '$manufacturer_id', '$cross_name', '$cross_abbreviated_name', '$tip_cross', '$equipment_manufacturer')";        
        $res = mysql_query($query) or die(mysql_error());
		
		$query4 = "INSERT INTO url_alias (sef, view) VALUES ('".$znachenie."-".$cross_abbreviated_name."', 'cross=".$goods_cross_id."')";
        $res4 = mysql_query($query4);
		
		$name2=str_replace(",","",$manufacturer_name);
   		$name2=str_replace(".","",$name2);
		$name2=str_replace("/","",$name2);
		$name2=str_replace("*","",$name2);
    	$name2=str_replace("-","",$name2);
    	$name2=str_replace("+","",$name2);	
		$name2=str_replace(" ","",$name2);
		$name2=str_replace("  ","",$name2);
        
		$query5 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$name2."".$cross_abbreviated_name."')";        
        $res5 = mysql_query($query5) or die(mysql_error());
		$query6 = "INSERT INTO goods_abbreviated_name (goods_id, abbreviated_name) VALUES ('".$goods_id."', '".$cross_abbreviated_name."".$name2."')";        
        $res6 = mysql_query($query6) or die(mysql_error());
	}
	
}
$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Кросс номера импортированны!</div></div>";
return true;
}
}

function config_cross() {
	
}

?>