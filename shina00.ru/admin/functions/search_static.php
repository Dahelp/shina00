<?php defined('BYPSHOP') or die('Access denied');
/* ===Получение заказов обратного звонка=== */
function search_static(){
	
    $query = "SELECT COUNT(search_name) as kolvo, search_name FROM search WHERE hide != 'hide' GROUP BY search_name";
    $res = mysql_query($query);
    $search_static = array();
    while($row = mysql_fetch_assoc($res)){
        $search_static[] = $row;
    }
    return $search_static;
}
/* ===Получение заказов обратного звонка=== */

/* ===Получение заказов обратного звонка=== */
function search_static_vse(){
	
    $query = "SELECT COUNT(search_name) as kolvo, search_name FROM search GROUP BY search_name";
    $res = mysql_query($query);
    $search_static = array();
    while($row = mysql_fetch_assoc($res)){
        $search_static[] = $row;
    }
    return $search_static;
}
/* ===Получение заказов обратного звонка=== */


/* ===Получение заказов обратного звонка=== */
function search_info($search_name){
	
    $query = "SELECT COUNT(ip_search) as kolvo, ip_search, search_name FROM search WHERE search_name = '".$search_name."' AND hide != 'hide' GROUP BY ip_search";
    $res = mysql_query($query);
    $search_info = array();
    while($row = mysql_fetch_assoc($res)){
        $search_info[] = $row;
    }
    return $search_info;
}
/* ===Получение заказов обратного звонка=== */
?>