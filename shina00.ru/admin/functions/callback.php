<?php defined('BYPSHOP') or die('Access denied');
/* ===Получение заказов обратного звонка=== */
function callback($status, $start_pos, $perpage){
	if($_GET['status']=="show"){$stat = "WHERE hide = 'show'";}
	if($_GET['status']=="hide"){$stat = "WHERE hide = 'hide'";}
	if($_GET['status']=="lock"){$stat = "WHERE hide = 'lock'";}
	
    $query = "SELECT * FROM callback $stat ORDER BY date_zakaz DESC LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    $callback = array();
    while($row = mysql_fetch_assoc($res)){
        $callback[] = $row;
    }
    return $callback;
}
/* ===Получение заказов обратного звонка=== */

/* ===Количество заказов обратного звонка=== */
function count_callback($status){
    if($_GET['status']=="show"){$stat = "WHERE hide = 'show'";}
	if($_GET['status']=="hide"){$stat = "WHERE hide = 'hide'";}
	if($_GET['status']=="lock"){$stat = "WHERE hide = 'lock'";}
	
    $query = "SELECT COUNT(callback_id) FROM callback $stat";
    $res = mysql_query($query);
    
    $count_callback = mysql_fetch_row($res);
    return $count_callback[0];
}
/* ===Количество заказов обратного звонка=== */

/* ===Количество заказов обратного звонка=== */
function count_callback_new(){
    $query = "SELECT COUNT(callback_id) FROM callback WHERE hide = 'show'";
    $res = mysql_query($query);
    
    $count_callback = mysql_fetch_row($res);
    return $count_callback[0];
}
/* ===Количество заказов обратного звонка=== */
?>