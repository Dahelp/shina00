<?php defined('BYPSHOP') or die('Access denied');

/* ===Акции=== */
function actions(){
    $query = "SELECT * FROM goods WHERE sale ='1'";
    $res = mysql_query($query);
    
    $actions = array();
    while($row = mysql_fetch_assoc($res)){
        $actions[] = $row;
    }
    return $actions;
}
/* ===Акции=== */


?>