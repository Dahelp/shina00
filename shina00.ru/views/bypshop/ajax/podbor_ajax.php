<?php

	// запрет прямого обращения
	define('BYPSHOP', TRUE);	
	
	// подключение файла конфигурации
	require_once '../../../config.php';
	
	// подключение контроллера
	require_once 'functions.php';	
	
	$search = !empty(trim($_GET['search'])) ? trim($_GET['search']) : null;
	if($search){
		//$sqlgoods = mysql_query("SELECT goods_id, name FROM goods WHERE concat(name,article) LIKE '%{$query}%' AND hide = 'show' LIMIT 15");
		$sqlgoods = mysql_query("SELECT goods.goods_id, goods.name, goods.img, goods.price, goods.quantity, goods_description.url_alt FROM (SELECT goods.goods_id, goods.name, goods.img, goods.price, goods.quantity FROM goods, goods_cross WHERE goods.goods_id = goods_cross.goods_id AND concat(goods_cross.cross_name,goods_cross.cross_abbreviated_name) LIKE '%{$search}%') goods, goods_description WHERE goods.goods_id = goods_description.goods_id ORDER BY quantity DESC");
			
		// populate results
		$products = array();
		while($row = mysql_fetch_assoc($sqlgoods)) {
			$products[] = $row;
		}

		?>
		<div class="catalog__block psr page-block">
					<?php if($products): // если получены товары категории ?>
						<?php foreach($products as $product): ?>							
							<?php include("../includes/product_vid_tabl.php"); ?>						   
						<!-- Табличный вид продуктов -->
						<?php endforeach; ?>						
					<?php else: ?>
						<p>Здесь товаров пока нет!</p>
					<?php endif; ?>									
				</div>
				<div class="show-block">					
					<?php if($count_pages > 1) pagination($page, $count_pages); ?>								
				</div>
		
	<? }	   

?>