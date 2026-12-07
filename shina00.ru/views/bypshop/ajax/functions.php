<?php 

/*Podbor tyre*/

function products_tyre($order_db, $start_pos, $perpage, $filter, $ihaving){
	if($filter) {
		
			$query = "SELECT goods.*, goods_description.* FROM goods, goods_description, goods_attribute WHERE goods.goods_id = goods_attribute.goods_id AND goods.goods_id = goods_description.goods_id AND goods_attribute.attribute_id IN (".$filter.") AND goods.hide = 'show' GROUP BY goods_attribute.goods_id having count(*)=".$ihaving." ORDER BY $order_db DESC LIMIT $start_pos, $perpage";				
		
	}
	else {	    
	    	    	
	    	$query = "SELECT * FROM goods, goods_description, brands WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = brands.brand_id AND goods.hide !='hide' ORDER BY stock_status_id DESC, $order_db LIMIT $start_pos, $perpage";
	    
	}
	$res = mysql_query($query);
	$products = array();
	while($row = mysql_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

function get_podbor_tyre(){	

	$query = "SELECT goods.goods_id FROM goods, brands, goods_attribute WHERE goods.goods_id = goods_attribute.goods_id AND brands.brand_id = goods.goods_brandid AND goods.hide = 'show' AND brands.tip = 'Шины' GROUP BY goods_attribute.goods_id ORDER BY goods_attribute.attribute_text";	
	
	$res = mysql_query($query);
	$filters = array();
	while($row = mysql_fetch_assoc($res)){
		$filters[] = $row;
	}
	return $filters;
}

function get_podbor_filters($filter, $ihaving){	
	$query = "SELECT goods.goods_id FROM goods, brands, goods_attribute WHERE goods.goods_id = goods_attribute.goods_id AND brands.brand_id = goods.goods_brandid AND goods_attribute.attribute_id IN (".$filter.") AND goods.hide = 'show' GROUP BY goods_attribute.goods_id having count(*)=".$ihaving." ORDER BY goods_attribute.attribute_text";	

	$res = mysql_query($query);
	$filters = array();
	while($row = mysql_fetch_assoc($res)){
		$filters[] = $row;
	}
	return $filters;
}

function getCountGroupsPodbor($filter){

	$filters = explode(',', $filter);        
	$attrs = getAttrsPodbor();
	
	$data = [];
	foreach($attrs as $key => $item){
		foreach($item as $k => $v){
			if(in_array($k, $filters)){
				$data[] = $key;
				break;
			}
		}
	}
	return count($data);
}

function getAttrsPodbor(){
	$sqlopt = mysql_query('SELECT attribute_value.id, attribute_value.value, attribute_value.attr_group_id FROM attribute_value, attribute_product WHERE attribute_value.id = attribute_product.attr_id GROUP BY attribute_value.value ORDER BY attribute_value.value');	
	
	$attrs = array();
	
	while($row = mysql_fetch_assoc($sqlopt)){					
		$attrs[$row['attr_group_id']][$row['id']] = $row['value'];
	}
	return $attrs;
}

/*Podbor*/

/* ===Добавление в корзину=== */
function addtocart($id, $qty = 1, $max){
	if(isset($_SESSION['cart'][$id])){
		// если в массиве cart уже есть добавляемый товар
		$_SESSION['cart'][$id]['qty'] += $qty;
		$_SESSION['cart'][$id]['max'] = $max;
		return $_SESSION['cart'];
	}else{
		// если товар кладется в корзину впервые
		$_SESSION['cart'][$id]['qty'] = $qty;
		$_SESSION['cart'][$id]['max'] = $max;
		return $_SESSION['cart'];
	}
}

/* ===Сумма заказа в корзине + атрибуты товара===*/
function total_sum($goods){
	$total_sum = 0;
	$str_goods = implode(',',array_keys($goods));
	
	$query = "SELECT goods.goods_id, goods.name, goods.price, goods.img, goods.paysys_action, goods.article, goods.quantity, brands.tip
				FROM goods, brands
					WHERE goods.goods_brandid = brands.brand_id AND goods.goods_id IN ($str_goods)";
	$res = mysql_query($query) or die(mysql_error());	
	$_SESSION['total_weight'] = 0;
	$_SESSION['total_volume'] = 0;
	$_SESSION['total_skidka'] = 0;

	while($row = mysql_fetch_assoc($res)){
		$_SESSION['cart'][$row['goods_id']]['name'] = $row['name'];
		if($row['paysys_action']) { 
			$_SESSION['cart'][$row['goods_id']]['price'] = $row['paysys_action']; $_SESSION['cart'][$row['goods_id']]['oldprice'] = $row['price'];
			$_SESSION['cart'][$row['goods_id']]['total_skidka'] = ($_SESSION['cart'][$row['goods_id']]['oldprice'] * $_SESSION['cart'][$row['goods_id']]['qty']) - ($_SESSION['cart'][$row['goods_id']]['price'] * $_SESSION['cart'][$row['goods_id']]['qty']);
			$_SESSION['cart'][$row['goods_id']]['goods_skidka'] = $_SESSION['cart'][$row['goods_id']]['oldprice'] - $_SESSION['cart'][$row['goods_id']]['price'];
		}
		else {
		if($_SESSION['prim_skidku']){
			$plus_price = $row['price'] / 1.02;
			$plus_price = explode('.', $plus_price);  
			$plus_price = $plus_price[0];
			$plus_price = round($plus_price, -1);

			$_SESSION['cart'][$row['goods_id']]['price'] = $plus_price; $_SESSION['cart'][$row['goods_id']]['oldprice'] = $row['price'];
			$_SESSION['cart'][$row['goods_id']]['total_skidka'] = ($_SESSION['cart'][$row['goods_id']]['oldprice'] * $_SESSION['cart'][$row['goods_id']]['qty']) - ($_SESSION['cart'][$row['goods_id']]['price'] * $_SESSION['cart'][$row['goods_id']]['qty']);
			$_SESSION['cart'][$row['goods_id']]['goods_skidka'] = $_SESSION['cart'][$row['goods_id']]['oldprice'] - $_SESSION['cart'][$row['goods_id']]['price'];
		} else {
			$_SESSION['cart'][$row['goods_id']]['price'] = $row['price']; 
		}	
			}
		$_SESSION['cart'][$row['goods_id']]['img'] = $row['img'];
		$_SESSION['cart'][$row['goods_id']]['article'] = $row['article'];
		$_SESSION['cart'][$row['goods_id']]['quantity'] = $row['quantity'];
		$sqlat = mysql_query("SELECT*FROM goods_description WHERE goods_id = '".$row['goods_id']."'");
		$r = mysql_fetch_array($sqlat);
		
		$_SESSION['cart'][$row['goods_id']]['url_alt'] = $r['url_alt'];
		
		$sqlat = mysql_query("SELECT*FROM goods_attribute WHERE goods_id = '".$row['goods_id']."' AND attribute_id = '32'");
		$r14 = mysql_fetch_array($sqlat);
		$total_weight = $r14['attribute_text'];
		$total_weight=str_replace(",",".",$total_weight);
		$_SESSION['cart'][$row['goods_id']]['weight'] = $total_weight;
		
		$sqlat = mysql_query("SELECT*FROM goods_attribute WHERE goods_id = '".$row['goods_id']."' AND attribute_id = '46'");
		$r15 = mysql_fetch_array($sqlat);
		$total_volume = $r15['attribute_text'];
		$total_volume=str_replace(",",".",$total_volume);
		$_SESSION['cart'][$row['goods_id']]['volume'] = $total_volume;
		
		$_SESSION['total_weight'] += $_SESSION['cart'][$row['goods_id']]['qty'] * $total_weight;
		$_SESSION['total_volume'] += $_SESSION['cart'][$row['goods_id']]['qty'] * $total_volume;
		$_SESSION['total_skidka'] += $_SESSION['cart'][$row['goods_id']]['total_skidka'];
		
		$_SESSION['cart'][$row['goods_id']]['tip'] = $row['tip'];	
		
		
		if($row['paysys_action']) { 
			$total_sum += $_SESSION['cart'][$row['goods_id']]['qty'] * $row['paysys_action'];			
		}
		else { 
		if($_SESSION['prim_skidku']){
			$total_sum += $_SESSION['cart'][$row['goods_id']]['qty'] * $plus_price;
		} else {
			$total_sum += $_SESSION['cart'][$row['goods_id']]['qty'] * $row['price']; 
		}
		}
	}
	return $total_sum;
}
		
/* ===кол-во товара в корзине + защита от ввода несуществующего ID товара=== */
function total_quantity(){
	$_SESSION['total_quantity'] = 0;
	foreach($_SESSION['cart'] as $key => $value){
		if(isset($value['price'])){
			// если получена цена товара из БД - суммируем кол-во
			$_SESSION['total_quantity'] += $value['qty'];
		}else{
			// иначе - удаляем такой ID из сессиии (корзины)
			unset($_SESSION['cart'][$key]);
		}
	}
}

/* ====Каталог - получение массива=== */

function get_cat_filters(){
	$query = "SELECT * FROM brands";
	$res = mysql_query($query);

	$arr_cat = array();
	while($row = mysql_fetch_assoc($res)){
	$arr_cat[$row['brand_id']] = $row;
	}
	return $arr_cat;
}

/**
* Получение ID дочерних категорий
**/
function cats_id_filters($array, $id){
	if(!$id) return false;

	foreach($array as $item){
		if($item['parent_id'] == $id){
			$data .= $item['brand_id'] . ",";
			$data .= cats_id_filters($array, $item['brand_id']);
		}
	}
	return $data;
}

function getFilter(){
	$filter = null;
	if(!empty($_GET['filter'])){
		//$filter = preg_replace("#[^\d,]+#", '', $_GET['filter']);
		$filter=rawurldecode($_GET['filter']);
		$filter = trim($filter, ',');
	}
	return $filter;
}

function getCountGroups_filters($filter,$ids){
	$filters = explode(',', $filter);        
	$attrs = getAttrs_filters($ids);
	
	$data = [];
	foreach($attrs as $key => $item){
		foreach($item as $k => $v){
			if(in_array($k, $filters)){
				$data[] = $key;
				break;
			}
		}
	}
	return count($data);
}

function getAttrs_filters($ids = null){
	if(!empty($ids)){
		$sqlopt = mysql_query('SELECT attribute_value.id, attribute_value.value, attribute_value.attr_group_id FROM attribute_value, goods_attribute, goods WHERE attribute_value.value = goods_attribute.attribute_text AND goods.goods_id = goods_attribute.goods_id AND goods.goods_brandid IN ('.$ids.') GROUP BY attribute_value.value ORDER BY attribute_value.value');
	}else{
		$sqlopt = mysql_query('SELECT attribute_value.id, attribute_value.value, attribute_value.attr_group_id FROM attribute_value, goods_attribute WHERE attribute_value.value = goods_attribute.attribute_text GROUP BY attribute_value.value ORDER BY attribute_value.value');	
	}	
	$attrs = array();
	
	while($row = mysql_fetch_assoc($sqlopt)){					
		$attrs[$row['attr_group_id']][$row['id']] = $row['value'];
	}
	return $attrs;
}

/* ===Фильтрация входящих данных=== */
function clear_filters($var){
    $var = mysql_real_escape_string(strip_tags($var));
    return $var;
}

/* ===Получение кол-ва товаров для навигации=== */
function count_goods_filters($ids, $filter, $ihaving){	
	if($filter) {		
		if($ids){
			$query = "SELECT COUNT(goods.goods_id) FROM goods, goods_attribute, attribute_value WHERE goods_attribute.attribute_text = attribute_value.value AND goods.goods_id = goods_attribute.goods_id AND attribute_value.id IN (".$filter.") AND goods.goods_brandid IN($ids) AND goods.hide = 'show' GROUP BY goods_attribute.goods_id having count(*)=".$ihaving."";	
		}else{
			$query = "SELECT COUNT(goods.goods_id) FROM goods, goods_attribute, attribute_value WHERE goods_attribute.attribute_text = attribute_value.value AND goods.goods_id = goods_attribute.goods_id AND attribute_value.id IN (".$filter.") AND goods.hide = 'show' GROUP BY goods_attribute.goods_id having count(*)=".$ihaving."";	
		}
	}
	else {		
		if( !$ids ){		
			$query = "SELECT COUNT(goods_id) FROM goods WHERE goods.hide !='hide' GROUP BY goods_id";
		}else{		
			$query = "SELECT COUNT(goods_id) FROM goods WHERE goods.hide !='hide' AND goods.goods_brandid IN($ids) GROUP BY goods_id";
		}
	}
	$res = mysql_query($query);
	$count_goods = mysql_num_rows($res);
	return $count_goods;
}

/**
* Получение товаров
**/
function products_filters($ids, $order_db, $start_pos, $perpage, $filter, $ihaving){
	if($filter) {
		if($ids){
			$query = "SELECT goods.*, goods_description.* FROM goods, goods_description, goods_attribute, attribute_value WHERE goods_attribute.attribute_text = attribute_value.value AND goods.goods_id = goods_attribute.goods_id AND goods.goods_id = goods_description.goods_id AND attribute_value.id IN (".$filter.") AND goods.goods_brandid IN($ids) AND goods.hide = 'show' GROUP BY goods_attribute.goods_id having count(*)=".$ihaving." ORDER BY $order_db DESC LIMIT $start_pos, $perpage";	
		}else{
			$query = "SELECT goods.*, goods_description.* FROM goods, goods_description, goods_attribute, attribute_value WHERE goods_attribute.attribute_text = attribute_value.value AND goods.goods_id = goods_attribute.goods_id AND goods.goods_id = goods_description.goods_id AND attribute_value.id IN (".$filter.") AND goods.hide = 'show' GROUP BY goods_attribute.goods_id having count(*)=".$ihaving." ORDER BY $order_db DESC LIMIT $start_pos, $perpage";				
		}
	}
	else {	    
	    if($ids){	    	
	    	$query = "SELECT * FROM goods, goods_description, brands WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = brands.brand_id AND goods.goods_brandid IN($ids) AND goods.hide !='hide' ORDER BY stock_status_id DESC, $order_db LIMIT $start_pos, $perpage";
	    }else{	    	
	    	$query = "SELECT * FROM goods, goods_description, brands WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = brands.brand_id AND goods.hide !='hide' ORDER BY stock_status_id DESC, $order_db LIMIT $start_pos, $perpage";
	    }
	}
	$res = mysql_query($query);
	$products = array();
	while($row = mysql_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

/* ===Редирект=== */
function redirect($http = false){
	
	if($http) $redirect = $http;
		else    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : PATH;
	header("Location: $redirect");
	exit;
}

function isAjax() {
	return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
}

function loadView($view, $vars = []){
	extract($vars);
	require "{$view}.php";
	die;
}

function minuscartItem($id){
	$qtyMinus = $_SESSION['cart'][$id]['qty'];
	$sumMinus = $_SESSION['cart'][$id]['price'];
	$weightMinus = $_SESSION['cart'][$id]['weight'];
	$volumeMinus = $_SESSION['cart'][$id]['volume'];
	$_SESSION['total_quantity'] = $_SESSION['total_quantity'] - 1;
	$_SESSION['total_sum'] -= $sumMinus;
	$_SESSION['total_weight'] -= $weightMinus;
	$_SESSION['total_volume'] -= $volumeMinus;
	$_SESSION['cart'][$id]['qty'] = $_SESSION['cart'][$id]['qty'] - 1;		
}

function pluscartItem($id){
	$qtyPlus = $_SESSION['cart'][$id]['qty'];
	$sumPlus = $_SESSION['cart'][$id]['price'];
	$weightPlus = $_SESSION['cart'][$id]['weight'];
	$volumePlus = $_SESSION['cart'][$id]['volume'];
	$_SESSION['total_quantity'] = $_SESSION['total_quantity'] + 1;
	$_SESSION['total_sum'] += $sumPlus;
	$_SESSION['total_weight'] += $weightPlus;
	$_SESSION['total_volume'] += $volumePlus;
	$_SESSION['cart'][$id]['qty'] = $_SESSION['cart'][$id]['qty'] + 1;
	
}

function deletecartItem($id){
        $qtyMinus = $_SESSION['cart'][$id]['qty'];
		$sumWeight = $_SESSION['cart'][$id]['weight'];
		$sumVolume = $_SESSION['cart'][$id]['volume'];
        $sumMinus = $_SESSION['cart'][$id]['qty'] * $_SESSION['cart'][$id]['price'];
        $_SESSION['total_quantity'] -= $qtyMinus;
        $_SESSION['total_sum'] -= $sumMinus;
		$_SESSION['total_weight'] -= $sumWeight;
		$_SESSION['total_volume'] -= $sumVolume;
        unset($_SESSION['cart'][$id]);
    }

function promocartItem($val){
		$query = mysql_query("SELECT id FROM plagins_promocode WHERE promocode = '".$val."'");
		
		$promo = mysql_fetch_array($query);
	
		if($promo['id']){
			foreach($_SESSION['cart'] as $k => $v) {
				$_SESSION['cart'][$k]['price'] = round($_SESSION['cart'][$k]['price'] - (($_SESSION['cart'][$k]['price']/100)*2));
				$qty[$k] = $_SESSION['cart'][$k]['qty'];
				$sum[$k] = round($_SESSION['cart'][$k]['price'] * $_SESSION['cart'][$k]["qty"]);
						
			}
			$_SESSION['total_quantity'] = array_sum($qty);
			$_SESSION['total_sum'] = array_sum($sum);
			$_SESSION['promocart'] = $val;
		}
    }
	
function clearpromoItem(){
	
		foreach($_SESSION['cart'] as $k => $v) {
			
			$query = mysql_query("SELECT * FROM goods WHERE goods_id = '".$k."'");
			$prods = mysql_fetch_array($query);
			$_SESSION['cart'][$k]['price'] = $prods['price'];
			$qty[$k] = $_SESSION['cart'][$k]['qty'];
			$sum[$k] = $_SESSION['cart'][$k]['price'] * $_SESSION['cart'][$k]["qty"];
					
		}
		$_SESSION['total_quantity'] = array_sum($qty);
		$_SESSION['total_sum'] = array_sum($sum);
		
}
	
/* ===Постраничная навигация=== */
function pagination($page, $pages_count, $modrew = true){
	
    $url_alt = $_SERVER['REQUEST_URI'];
	if(!$modrew){
		// если есть параметры в запросе
		if( $_SERVER['QUERY_STRING'] ){
			foreach ($_GET as $key => $value) {
                
				if( $key != 'page' ) $uri .= "&amp;{$key}=$value";
                
			}
		}
	}else{
		// получаем URI
		$url = $_SERVER['REQUEST_URI'];	

		// отделяем параметры от имени скрипта
		$url = explode("?", $url);
		$exp = explode("?", $url_alt);
		$url_alt = current($exp);
		// если есть параметры - пройдемся по ним в цикле
		if(isset($url[1]) && $url[1] != ''){
			// разбивараем параметры по одному
			$params = explode("&", $url[1]);
			// проходимся в цикле
			foreach($params as $param){
				// собираем строку, исключая параметр page
              if(!preg_match("#move=#", $param) AND !preg_match("#page=#", $param)) $uri .= "&amp;{$param}";
			}

		}
	}
	
/*		$uri = "".$_SERVER['REQUEST_URI']."";
        $exp = explode("?", $uri);
        $uri = current($exp); //myimage.jpg
		*/
    
    // формирование ссылок
    $back = ''; // ссылка НАЗАД
    $forward = ''; // ссылка ВПЕРЕД
    $startpage = ''; // ссылка В НАЧАЛО
    $endpage = ''; // ссылка В КОНЕЦ
    $page2left = ''; // вторая страница слева
    $page1left = ''; // первая страница слева
    $page2right = ''; // вторая страница справа
    $page1right = ''; // первая страница справа
    if($_SESSION['perpage']){ $perpag = "perpage=".$_SESSION['perpage']."&"; }
    if($page > 1){
	$back = "<a class='prev page-numbers' href='{$url_alt}?{$perpag}page=" .($page-1). "{$uri}'>&lt;</a>";
    }
    if($page < $pages_count){
      $forward = "<a class='next page-numbers' href='{$url_alt}?{$perpag}page=" .($page+1). "{$uri}'>&gt;</a>";
    }
    if($page > 3){
      $startpage = "<a class='page-numbers' href='{$url_alt}?{$perpag}page=1{$uri}'>&laquo;</a>";
    }
    if($page < ($pages_count - 2)){
      $endpage = "<a class='page-numbers' href='{$url_alt}?{$perpag}page={$pages_count}{$uri}'>&raquo;</a>";
    }
    if($page - 2 > 0){
      $page2left = "<a class='page-numbers' href='{$url_alt}?{$perpag}page=" .($page-2). "{$uri}'>" .($page-2). "</a>";
    }
    if($page - 1 > 0){
      $page1left = "<a class='page-numbers' href='{$url_alt}?{$perpag}page=" .($page-1). "{$uri}'>" .($page-1). "</a>";
    }
    if($page + 2 <= $pages_count){
      $page2right = "<a class='page-numbers' href='{$url_alt}?{$perpag}page=" .($page+2). "{$uri}'>" .($page+2). "</a>";
    }
    if($page + 1 <= $pages_count){
      $page1right = "<a class='page-numbers' href='{$url_alt}?{$perpag}page=" .($page+1). "{$uri}'>" .($page+1). "</a>";
    }
    
    // формируем вывод навигации
    echo '<nav class="navigation pagination" role="navigation">' .$startpage. $back. $page2left. $page1left.' <span aria-current="page" class="page-numbers current">'.$page.'</span> '.$page1right. $page2right. $forward. $endpage. '</nav>';
}
/* ===Постраничная навигация=== */
?>