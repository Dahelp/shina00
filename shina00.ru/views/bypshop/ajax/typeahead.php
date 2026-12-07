<?php

	// запрет прямого обращения
	define('BYPSHOP', TRUE);	
	
	// подключение файла конфигурации
	require_once '../../../config.php';
	
	// подключение контроллера
	require_once 'functions.php';	
	
	$query = !empty(trim($_GET['query'])) ? trim($_GET['query']) : null;
	if($query){
		//$sqlgoods = mysql_query("SELECT goods_id, name FROM goods WHERE concat(name,article) LIKE '%{$query}%' AND hide = 'show' LIMIT 15");
		$sqlgoods = mysql_query("SELECT goods.goods_id, goods.name, goods.img, goods.price, goods.quantity, goods_description.url_alt FROM (SELECT goods_id, name, img, price, quantity FROM goods WHERE hide = 'show' AND concat(name,article) LIKE '%{$query}%' UNION SELECT goods.goods_id, goods.name, goods.img, goods.price, goods.quantity FROM goods, goods_cross WHERE goods.goods_id = goods_cross.goods_id AND concat(goods_cross.cross_name,goods_cross.cross_abbreviated_name) LIKE '%{$query}%') goods, goods_description WHERE goods.goods_id = goods_description.goods_id ORDER BY quantity DESC LIMIT 8");
			
		// populate results
		$goods = array();
		while($row = mysql_fetch_assoc($sqlgoods)) {
			$goods[] = $row;
		}

		// and return to typeahead
		echo json_encode($goods);
		
	}	   

?>