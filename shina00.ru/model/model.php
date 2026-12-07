<?php

defined('BYPSHOP') or die('Access denied');

/* ===Отдельная техника=== */
function get_technics($id_tech){
    $query = "SELECT * FROM technics WHERE id_tech = '$id_tech'";
    $res = mysql_query($query);
    
    $technics = array();
    $technics = mysql_fetch_assoc($res);
    
    return $technics;
}
/* ===Отдельная техника=== */

function options($tip, $alt_name){
	$query = "SELECT znachenie FROM options WHERE tip = '$tip' AND alt_name = '$alt_name'";
    $res = mysql_query($query);
    
    $options = array();
    $options = mysql_fetch_assoc($res);
    return $options;
}

/* ===Отдельный товар=== */
function get_cross($cross_id){
    $query = "SELECT manufacturer.manufacturer_name, goods_cross.cross_name, goods_cross.cross_abbreviated_name, goods.goods_brandid, goods.goods_id, goods_description.url_alt as urlek, goods.paysys_action, goods.price, goods.model, goods.vendor, goods.name, goods.img, goods.img_slide, goods.article, goods.quantity, goods.stock_status_id, goods.content
			FROM goods, goods_description, goods_cross, manufacturer WHERE goods_cross.goods_id = goods.goods_id AND goods.goods_id = goods_description.goods_id AND goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_cross_id = '$cross_id'";
    $res = mysql_query($query);
    
    $cross = array();
    $cross = mysql_fetch_assoc($res);
    if($cross['img_slide']){
        $cross['img_slide'] = explode("|", $cross['img_slide']);
    }
    
    return $cross;
}
/* ===Отдельный товар=== */

/* ====Каталог - получение массива=== */

function get_cat(){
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
function cats_id($array, $id){
	if(!$id) return false;

	foreach($array as $item){
		if($item['parent_id'] == $id){
			$data .= $item['brand_id'] . ",";
			$data .= cats_id($array, $item['brand_id']);
		}
	}
	return $data;
}

/* ====Каталог - получение массива=== */

function brands(){
$query = "SELECT * FROM brands";
$res = mysql_query($query);

$brands = array();
while($row = mysql_fetch_assoc($res)){
$brands[] = $row;
}
return $brands;
}


/* ====Каталог - получение массива=== */
function prices_search(){
    $query = "SELECT * FROM brands ORDER BY parent_id, brand_name";
    $res = mysql_query($query) or die(mysql_query());
    
    //массив категорий
    $price_search = array();
    while($row = mysql_fetch_assoc($res)){
        if(!$row['parent_id']){
            $price_search[$row['brand_id']][] = $row['brand_name'];
        }else{
            $price_search[$row['parent_id']]['sub'][$row['brand_id']] = $row['brand_name'];
        }
    }
    return $price_search;
}
/* ====Каталог - получение массива=== */


/* ====Каталог - получение массива=== */
function catalog(){
    $query = "SELECT * FROM brands ORDER BY parent_id, brand_name";
    $res = mysql_query($query) or die(mysql_query());
    
    //массив категорий
    $cat = array();
    while($row = mysql_fetch_assoc($res)){
        if(!$row['parent_id']){
            $cat[$row['brand_id']][] = $row['brand_name'];
        }else{
            $cat[$row['parent_id']]['sub'][$row['brand_id']] = $row['brand_name'];
        }
    }
    return $cat;
}
/* ====Каталог - получение массива=== */

/* ===Страницы=== */
function pages(){
    $query = "SELECT page_id, title FROM pages ORDER BY position";
    $res = mysql_query($query);
    
    $pages = array();
    while($row = mysql_fetch_assoc($res)){
        $pages[] = $row;
    }
    return $pages;
}
/* ===Страницы=== */

/* ===Отдельная страница=== */
function get_page($page_id){
    $query = "SELECT title, keywords, description, name, text FROM pages WHERE page_id = $page_id";
    $res = mysql_query($query);
    
    $get_page = array();
    $get_page = mysql_fetch_assoc($res);
    return $get_page;
}
/* ===Отдельная страница=== */

/* ===info page=== */
function page_params($url_alt){
    $query = "SELECT * FROM pages WHERE url_alt = '$url_alt'";
    $res = mysql_query($query);
    
    $page_params = array();
    $page_params = mysql_fetch_assoc($res);
    return $page_params;
}
/* ===info page=== */

/* ===info category=== */
function page_category($mod_id){
    $query = "SELECT * FROM brands WHERE brand_id = '$mod_id'";
    $res = mysql_query($query);
    
    $page_category = array();
    $page_category = mysql_fetch_assoc($res);
    return $page_category;
}
/* ===info category=== */

/* ===Названия статей=== */
function get_title_articles(){
    $query = "SELECT url_alt, title, date FROM articles ORDER BY date DESC LIMIT 2";
    $res = mysql_query($query);
    
    $articles = array();
    while($row = mysql_fetch_assoc($res)){
        $articles[] = $row;
    }
    return $articles;
}
/* ===Названия статей=== */

/* ===Отдельная новость=== */
function get_articles_text($mod_id){
    $query = "SELECT title, text, date, name, description, keywords, img FROM articles WHERE article_id = $mod_id";
    $res = mysql_query($query);
    
    $articles_text = array();
    $articles_text = mysql_fetch_assoc($res);
    return $articles_text;
}
/* ===Отдельная новость=== */

/* ===Архив статей=== */
function get_all_articles($start_pos, $perpage){
    $query = "SELECT article_id, title, name, text, date, url_alt, img, anons FROM articles WHERE hide ='show' ORDER BY date DESC LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $all_articles = array();
    while($row = mysql_fetch_assoc($res)){
        $all_articles[] = $row;
    }
    return $all_articles;
}
/* ===Архив статей=== */


/* ===Количество статей=== */
function count_articles(){
    $query = "SELECT COUNT(article_id) FROM articles";
    $res = mysql_query($query);
    
    $count_articles = mysql_fetch_row($res);
    return $count_articles[0];
}
/* ===Количество статей=== */

/* ===Названия новостей=== */
function get_title_news(){
    $query = "SELECT news_id, title, date, img, url_alt FROM news ORDER BY date DESC LIMIT 3";
    $res = mysql_query($query);
    
    $news = array();
    while($row = mysql_fetch_assoc($res)){
        $news[] = $row;
    }
    return $news;
}
/* ===Названия новостей=== */

/* ===Отдельная новость=== */
function get_news_text($news_id){
    $query = "SELECT title, text, date, img FROM news WHERE news_id = $news_id";
    $res = mysql_query($query);
    
    $news_text = array();
    $news_text = mysql_fetch_assoc($res);
    return $news_text;
}
/* ===Отдельная новость=== */

/* ===Архив новостей=== */
function get_all_news($start_pos, $perpage){
    $query = "SELECT news_id, title, name, anons, date, url_alt, img FROM news ORDER BY date DESC LIMIT $start_pos, $perpage";
    $res = mysql_query($query);
    
    $all_news = array();
    while($row = mysql_fetch_assoc($res)){
        $all_news[] = $row;
    }
    return $all_news;
}
/* ===Архив новостей=== */


/* ===Количество новостей=== */
function count_news(){
    $query = "SELECT COUNT(news_id) FROM news";
    $res = mysql_query($query);
    
    $count_news = mysql_fetch_row($res);
    return $count_news[0];
}
/* ===Количество новостей=== */

/* ===Информеры - получение массива=== */
function informer(){
    $query = "SELECT * FROM links
                INNER JOIN informers ON
                    links.parent_informer = informers.informer_id
                        ORDER BY informer_position, links_position";
    $res = mysql_query($query) or die(mysql_query());
    
    $informers = array();
    $name = ''; // флаг имени информера
    while($row = mysql_fetch_assoc($res)){
        if($row['informer_name'] != $name){ // если такого информера в массиве еще нет
            $informers[$row['informer_id']][] = $row['informer_name']; // добавляем информер в массив
            $name = $row['informer_name'];
        }
        $informers[$row['parent_informer']]['sub'][$row['link_id']] = $row['link_name']; // заносим страницы в информер
    }
    return $informers;
}
/* ===Информеры - получение массива=== */

/* ===Получение текста информера=== */
function get_text_informer($mod_id){
    $query = "SELECT link_id, link_name, text, informers.informer_id, informers.informer_name
                FROM links
                    LEFT JOIN informers ON informers.informer_id = links.parent_informer
                        WHERE link_id = '$mod_id'";
    $res = mysql_query($query);
    
    $text_informer = array();
    $text_informer = mysql_fetch_assoc($res);
    return $text_informer;
}
/* ===Получение текста информера=== */

/* ===Айстопперы - новинки, лидеры продаж, распродажа=== */
function eyestopper($eyestopper){
    $query = "SELECT goods_id, name, img, price, tipsize, tip_protect FROM goods
                WHERE visible='1' AND $eyestopper='1'";
    $res = mysql_query($query) or die(mysql_error());
    
    $eyestoppers = array();
    while($row = mysql_fetch_assoc($res)){
        $eyestoppers[] = $row;
    }
    
    return $eyestoppers;
}
/* ===Айстопперы - новинки, лидеры продаж, распродажа=== */

/* ===Получение кол-ва товаров для навигации=== */
function count_goods($ids, $value1, $value2){

	if( !$ids ){
        $vprice = " AND price >= '$value1' AND price <= '$value2'";
		$query = "SELECT COUNT(*) FROM goods WHERE hide !='hide'$vprice";
	}else{
        $vprice = " AND price >= '$value1' AND price <= '$value2'";
		$query = "SELECT COUNT(*) FROM goods WHERE hide !='hide' AND goods_brandid IN($ids)$vprice";
	}
	$res = mysql_query( $query);
	$count_goods = mysql_fetch_row($res);
	return $count_goods[0];
}


/* ===Получение кол-ва товаров для навигации=== */
function count_rows($category){
    $query = "(SELECT COUNT(goods_id) as count_rows
                 FROM goods
                     WHERE goods_brandid = '$category' AND hide='show')
               UNION      
               (SELECT COUNT(goods_id) as count_rows
                 FROM goods 
                     WHERE goods_brandid IN 
                (
                    SELECT brand_id FROM brands WHERE parent_id = '$category'
                ) AND hide='show')";
    $res = mysql_query($query) or die(mysql_error());
    
    while($row = mysql_fetch_assoc($res)){
        if($row['count_rows']) $count_rows = $row['count_rows'];
    }
    return $count_rows;
}
/* ===Получение кол-ва товаров для навигации=== */

function count_otzyvy($goods_id){
	$query_ot = mysql_query("SELECT * FROM otziv WHERE goods_id = '$goods_id'");
    $count_otzyvy = mysql_num_rows($query_ot);
    return $count_otzyvy;
}

/**
* Получение товаров
**/
function products($ids, $order_db, $start_pos, $perpage, $value1, $value2){
	if($ids){
		$vprice = " AND goods.price >= '$value1' AND goods.price <= '$value2'";
		$query = "SELECT * FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.hide !='hide' AND goods.goods_brandid IN($ids)$vprice ORDER BY stock_status_id DESC, $order_db LIMIT $start_pos, $perpage";
	}else{
		$vprice = " AND goods.price >= '$value1' AND goods.price <= '$value2'";
		$query = "SELECT * FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.hide !='hide'$vprice ORDER BY stock_status_id DESC, $order_db LIMIT $start_pos, $perpage";
	}
	$res = mysql_query($query);
	$products = array();
	while($row = mysql_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

/**
* Получение максимальной цены товаров
**/
function maxprice($ids) {
	if($ids){
		$query = "SELECT * FROM goods WHERE hide !='hide' AND goods_brandid IN($ids) ORDER BY price DESC LIMIT 1";
	}else{
		$query = "SELECT * FROM goods WHERE hide !='hide' ORDER BY price DESC LIMIT 1";
	} 
    $resc = mysql_query($query);
    $rowc = mysql_fetch_assoc($resc);
    $maxprice = $rowc["price"];
    return $maxprice;
}

/**
* Получение минимальной цены товаров
**/
function minprice($ids) {
	if($ids){
		$query = "SELECT * FROM goods WHERE hide !='hide' AND goods_brandid IN($ids) ORDER BY price ASC LIMIT 1";
	}else{
		$query = "SELECT * FROM goods WHERE hide !='hide' ORDER BY price ASC LIMIT 1";
	} 
    $resm = mysql_query($query);
    $rowm = mysql_fetch_assoc($resm);
    $minprice = $rowm["price"];
    return $minprice;
}

/**
* Получение типоразмера шины
**/
function size($mod_id) {

	$query_sz = "SELECT * FROM tiposize WHERE size_id = '$mod_id'";

    $resz = mysql_query($query_sz);
    $rowz = mysql_fetch_array($resz);
    $size = $rowz["size"];

    return $size;
}

/* ===Страницы=== */
function count_tipsize($size){
    $query = "SELECT * FROM goods_attribute WHERE attribute_text = '$size'";
    $res = mysql_query($query);
    
    $goods_tipsize = array();
    while($row = mysql_fetch_assoc($res)){
        $goods_tipsize[] = $row['goods_id'];
    }
    foreach($goods_tipsize as $item){
		$tipsize .= "$item,";
	}
	$tipsize = trim($tipsize,',');
	return $tipsize;
}
/* ===Страницы=== */

/**
* Получение максимальной цены товаров
**/
function maxprice_tipsize($ids) {

	if($ids){
		$query = "SELECT * FROM goods WHERE hide !='hide' AND goods_id IN($ids) ORDER BY price DESC LIMIT 1";
	}else{
		$query = "SELECT * FROM goods WHERE hide !='hide' ORDER BY price DESC LIMIT 1";
	} 
    $resc = mysql_query($query);
    $rowc = mysql_fetch_assoc($resc);
    $maxprice = $rowc["price"];
    return $maxprice;
}

/**
* Получение минимальной цены товаров
**/
function minprice_tipsize($ids) {

	if($ids){
		$query = "SELECT * FROM goods WHERE hide !='hide' AND goods_id IN($ids) ORDER BY price ASC LIMIT 1";
	}else{
		$query = "SELECT * FROM goods WHERE hide !='hide' ORDER BY price ASC LIMIT 1";
	} 
    $resm = mysql_query($query);
    $rowm = mysql_fetch_assoc($resm);
    $minprice = $rowm["price"];
    return $minprice;
}


/**
* Хлебные крошки
**/
function breadcrumbs($array, $category){
	if(!$category) return false;

	$count = count($array);
	$breadcrumbs_array = array();
	for($i = 0; $i < $count; $i++){
		if($array[$category]){
			$breadcrumbs_array[$array[$category]['alt_cat']] = $array[$category]['brand_name'];
			$category = $array[$category]['parent_id'];
		}else break;
	}
	return array_reverse($breadcrumbs_array, true);
}

/* ===Получение названий для хлебных крох=== */
function brand_name($category){
    $query = "(SELECT brand_id, brand_name, alt_cat FROM brands
                WHERE brand_id = 
                    (SELECT parent_id FROM brands WHERE brand_id = $category)
                )
                UNION
                    (SELECT brand_id, brand_name, alt_cat FROM brands WHERE brand_id = $category)";
    $res = mysql_query($query);
    $brand_name = array();
    while($row = mysql_fetch_assoc($res)){
        $brand_name[] = $row;
    }
    return $brand_name;
}
/* ===Получение названий для хлебных крох=== */

/* ===Выбор по параметрам=== */
function filter($category, $startprice, $endprice){
    $products = array();
    if($category OR $endprice){
        $predicat1 = "visible='show'";
        if($category){
            $predicat1 .= " AND goods_brandid IN($category)";
            $predicat2 = "UNION
                        (SELECT goods_id, name, img, price, hits, new, sale
                        FROM goods
                            WHERE goods_brandid IN
                            (
                                SELECT brand_id FROM brands WHERE parent_id IN($category)
                            ) AND hide='show'";
            if($endprice) $predicat2 .= " AND price BETWEEN $startprice AND $endprice";
            $predicat2 .= ")";
        }
        if($endprice){
            $predicat1 .= " AND price BETWEEN $startprice AND $endprice";
        }
        
        $query = "(SELECT goods_id, name, img, price, hits, new, sale
                    FROM goods
                        WHERE $predicat1)
                         $predicat2 ORDER BY name";
        $res = mysql_query($query) or die(mysql_error());
        if(mysql_num_rows($res) > 0){
            while($row = mysql_fetch_assoc($res)){
                $products[] = $row;
            }
        }else{
            $products['notfound'] = "<div class='error'>По указанным параметрам ничего не найдено</div>";
        }       
    }else{
        $products['notfound'] = "<div class='error'>Вы не указали параметры подбора</div>";
    }
    return $products;
}
/* ===Выбор по параметрам=== */

/* ===Сумма заказа в корзине + атрибуты товара===*/
function total_sum($goods){
    $total_sum = 0;
    
    $str_goods = implode(',',array_keys($goods));
    
    $query = "SELECT goods_id, name, price, img
                FROM goods
                    WHERE goods_id IN ($str_goods)";
    $res = mysql_query($query) or die(mysql_error());	
    $_SESSION['total_weight'] = 0;
	$_SESSION['total_volume'] = 0;
    while($row = mysql_fetch_assoc($res)){
        $_SESSION['cart'][$row['goods_id']]['name'] = $row['name'];
        $_SESSION['cart'][$row['goods_id']]['price'] = $row['price'];
        $_SESSION['cart'][$row['goods_id']]['img'] = $row['img'];
		
		$sqlat = mysql_query("SELECT*FROM goods_description WHERE goods_id = '".$row['goods_id']."'");
	    $r = mysql_fetch_array($sqlat);
		
		$_SESSION['cart'][$row['goods_id']]['url_alt'] = $r['url_alt'];
		
		$sqlat = mysql_query("SELECT*FROM goods_attribute WHERE goods_id = '".$row['goods_id']."' AND attribute_id = '14'");
	    $r14 = mysql_fetch_array($sqlat);
	
	    $sqlat = mysql_query("SELECT*FROM goods_attribute WHERE goods_id = '".$row['goods_id']."' AND attribute_id = '15'");
	    $r15 = mysql_fetch_array($sqlat);
	    
		$_SESSION['total_weight'] += $_SESSION['cart'][$row['goods_id']]['qty'] * $r14['attribute_text'];
		$_SESSION['total_volume'] += $_SESSION['cart'][$row['goods_id']]['qty'] * $r15['attribute_text'];
		
        $total_sum += $_SESSION['cart'][$row['goods_id']]['qty'] * $row['price'];
    }
    return $total_sum;
}
/* ===Сумма заказа в корзине + атрибуты товара===*/

/* ===Регистрация=== */
function registration(){
    $error = ''; // флаг проверки пустых полей
    
    $login = trim($_POST['login']);
    $pass = trim($_POST['pass']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    if(empty($login)) $error .= '<li>Не указан логин</li>';
    if(empty($pass)) $error .= '<li>Не указан пароль</li>';
    if(empty($name)) $error .= '<li>Не указано ФИО</li>';
    if(empty($email)) $error .= '<li>Не указан Email</li>';
    if(empty($phone)) $error .= '<li>Не указан телефон</li>';
    if(empty($address)) $error .= '<li>Не указан адрес</li>';
    
    if(empty($error)){
        // если все поля заполнены
        // проверяем нет ли такого юзера в БД
        $query = "SELECT customer_id FROM customers WHERE login = '" .clear($login). "' LIMIT 1";
        $res = mysql_query($query) or die(mysql_error());
        $row = mysql_num_rows($res); // 1 - такой юзер есть, 0 - нет
        if($row){
            // если такой логин уже есть
            $_SESSION['reg']['res'] = "<div class='error'>Пользователь с таким логином уже зарегистрирован на сайте. Введите другой логин.</div>";
            $_SESSION['reg']['name'] = $name;
            $_SESSION['reg']['email'] = $email;
            $_SESSION['reg']['phone'] = $phone;
            $_SESSION['reg']['addres'] = $address;
        }else{
            // если все ок - регистрируем
            $login = clear($login);
            $name = clear($name);
            $email = clear($email);
            $phone = clear($phone);
            $address = clear($address);
            $pass = md5($pass);
            $query = "INSERT INTO customers (name, email, phone, address, login, password)
                        VALUES ('$name', '$email', '$phone', '$address', '$login', '$pass')";
            $res = mysql_query($query) or die(mysql_error());
            if(mysql_affected_rows() > 0){
                // если запись добавлена
                $_SESSION['reg']['res'] = "<div class='success'>Регистрация прошла успешно.</div>";
                $_SESSION['auth']['user'] = $_POST['name'];
                $_SESSION['auth']['customer_id'] = mysql_insert_id();
                $_SESSION['auth']['email'] = $email;
            }else{
                $_SESSION['reg']['res'] = "<div class='error'>Ошибка!</div>";
                $_SESSION['reg']['login'] = $login;
                $_SESSION['reg']['name'] = $name;
                $_SESSION['reg']['email'] = $email;
                $_SESSION['reg']['phone'] = $phone;
                $_SESSION['reg']['addres'] = $address;
            }
        }
    }else{
        // если не заполнены обязательные поля
        $_SESSION['reg']['res'] = "<div class='error'>Не заполнены обязательные поля: <ul> $error </ul></div>";
        $_SESSION['reg']['login'] = $login;
        $_SESSION['reg']['name'] = $name;
        $_SESSION['reg']['email'] = $email;
        $_SESSION['reg']['phone'] = $phone;
        $_SESSION['reg']['addres'] = $address;
    }
}
/* ===Регистрация=== */

/* ===Авторизация=== */
function authorization(){
    $login = mysql_real_escape_string(trim($_POST['login']));
    $pass = trim($_POST['pass']);
    
    if(empty($login) OR empty($pass)){
        // если пусты поля логин/пароль
        $_SESSION['auth']['error'] = "Поля логин/пароль должны быть заполнены!";
    }else{
        // если получены данные из полей логин/пароль
        $pass = md5($pass);
        
        $query = "SELECT customer_id, name, email FROM customers WHERE login = '$login' AND password = '$pass' LIMIT 1";
        $res = mysql_query($query) or die(mysql_error());
        if(mysql_num_rows($res) == 1){
            // если авторизация успешна
            $row = mysql_fetch_row($res);
            $_SESSION['auth']['customer_id'] = $row[0];
            $_SESSION['auth']['user'] = $row[1];
            $_SESSION['auth']['email'] = $row[2];
        }else{
            // если неверен логин/пароль
            $_SESSION['auth']['error'] = "Логин/пароль введены неверно!";
        }
    }
}
/* ===Авторизация=== */

/* ===Способы доставки=== */
function get_dostavka(){
    $query = "SELECT * FROM dostavka";
    $res = mysql_query($query);
    
    $dostavka = array();
    while($row = mysql_fetch_assoc($res)){
        $dostavka[] = $row;
    }
    
    return $dostavka;
}
/* ===Способы доставки=== */

/* ===Добавление заказа=== */
function add_order(){
    // получаем общие данные для всех (авторизованные и не очень)
    $dostavka_id = (int)$_POST['dostavka'];
    if(!$dostavka_id) $dostavka_id = 1;
    if($_POST['prim']) {$prim = trim($_POST['prim']);}
	if($_POST['prim_mob']) {$prim = trim($_POST['prim_mob']);}
    if($_SESSION['auth']['user']) $customer_id = $_SESSION['auth']['customer_id'];
    
    if(!$_SESSION['auth']['user']){
        $error = ''; // флаг проверки пустых полей
    
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
		$telefon = trim($_POST['telefon']);
        
        if(empty($name)) $error .= '<li>Не указано ФИО</li>';
        if(empty($email)) $error .= '<li>Не указан Email</li>';
        if(empty($telefon)) $error .= '<li>Не указан Телефон</li>';
		
        if(empty($error)){
            // добавляем гостя в заказчики (но без данных авторизации)
            $customer_id = add_customer($name, $email, $telefon);
            if(!$customer_id) return false; // прекращаем выполнение в случае возникновения ошибки добавления гостя-заказчика
        }else{
            // если не заполнены обязательные поля
            $_SESSION['order']['res'] = "<div class='error'>Не заполнены обязательные поля: <ul> $error </ul></div>";
            $_SESSION['order']['name'] = $name;
            $_SESSION['order']['email'] = $email;
			$_SESSION['order']['telefon'] = $telefon;
            $_SESSION['order']['prim'] = $prim;
            return false;
        }
    }
    $_SESSION['order']['email'] = $email;
    save_order($customer_id, $dostavka_id, $prim);
}
/* ===Добавление заказа=== */

/* ===Добавление заказчика-гостя=== */
function add_customer($name, $email, $telefon){
    $name = clear($_POST['name']);
    $email = clear($_POST['email']);
	$telefon = clear($_POST['telefon']);
	
    $query = "INSERT INTO customers (name, email, telefon)
                VALUES ('$name', '$email', '$telefon')";
    $res = mysql_query($query);
    if(mysql_affected_rows() > 0){
        // если гость добавлен в заказчики - получаем его ID
        return mysql_insert_id();
    }else{
        // если произошла ошибка при добавлении
        $_SESSION['order']['res'] = "<div class='error'>Произошла ошибка при регистрации заказа</div>";
        $_SESSION['order']['name'] = $name;
        $_SESSION['order']['email'] = $email;
		$_SESSION['order']['telefon'] = $telefon;
        $_SESSION['order']['prim'] = $prim;
        return false;
    }
}
/* ===Добавление заказчика-гостя=== */

/* ===Сохранение заказа=== */
function save_order($customer_id, $dostavka_id, $prim){
    $prim = clear($prim);
    $query = "INSERT INTO orders (`customer_id`, `date`, `dostavka_id`, `prim`)
                VALUES ($customer_id, NOW(), $dostavka_id, '$prim')";
    mysql_query($query) or die(mysql_error());
    if(mysql_affected_rows() == -1){
        // если не получилось сохранить заказ - удаляем заказчика
        mysql_query("DELETE FROM customers
                        WHERE customer_id = $customer_id AND login = ''");
        return false;
    }
    $order_id = mysql_insert_id(); // ID сохраненного заказа
    
    foreach($_SESSION['cart'] as $goods_id => $value){
        $val .= "($order_id, $goods_id, {$value['qty']}, '{$value['name']}', {$value['price']}),";    
    }
    $val = substr($val, 0, -1); // удаляем последнюю запятую
    
    $query = "INSERT INTO zakaz_tovar (orders_id, goods_id, quantity, name, price)
                VALUES $val";
    mysql_query($query) or die(mysql_error());
    if(mysql_affected_rows() == -1){
        // если не выгрузился заказа - удаляем заказчика (customers) и заказ (orders)
        mysql_query("DELETE FROM orders WHERE order_id = $order_id");
        mysql_query("DELETE FROM customers
                        WHERE customer_id = $customer_id AND login = ''");
        return false;
    }
    
    if($_SESSION['auth']['email']) $email = $_SESSION['auth']['email'];
        else $email = $_SESSION['order']['email'];
    mail_order($order_id, $email);
    
    // если заказ выгрузился
    unset($_SESSION['cart']);
    unset($_SESSION['total_sum']);
    unset($_SESSION['total_quantity']);
    $_SESSION['order']['res'] = "<div class='success'>Спасибо за Ваш заказ. В ближайшее время с Вами свяжется менеджер для согласования заказа.</div>";
    return true;
}
/* ===Сохранение заказа=== */

/* ===Отправка уведомлений о заказе на email=== */
function mail_zakaz_telefon($zv_fio, $zv_telefon, $zv_email, $zv_prim){
	//mail(to, subject, body, header);
    // тема письма
    $subject = "Заказ обратного звонка на сайте SHINA00.RU";
    // заголовки
    $headers = "MIME-Version: 1.0\r\n";
	$headers = 'From: shina00.ru <support@shina00.ru>'."\r\n"
	.'Content-Type: text/html; charset=utf-8'."\r\n";

    // тело письма
	
	$mail_body = "<html>
                           <head>
                           <meta http-equiv=\"Content-Type\" content=\"text/html; charset=windows-1251\">                           
                           <title></title>
                           </head>
                           <body>
                            <table style=\"width:740px;background-color:#46524c;font-family:Tahoma, Helvetica, sans-serif;color:#fff;font-size:13px\">
                              <tr>             
                                  <td style=\"padding:20px;width:300px\"><img src=\"".PATH."/views/bypshop/images/logo-email.png\" alt=\"shina00.ru\" style=\"width:170px;height:61px\"></td>
                                  <td style=\"padding:20px;width:440px;font-weight:bold\" align=\"right\"> <a href=\"".PATH."\" style=\"color:#fff\">Главная</a> | <a href=\"".PATH."prajs-list".PREFIX."\" style=\"color:#fff\">Прайс товаров</a> | <a href=\"".PATH."dostavka".PREFIX."\" style=\"color:#fff\">Доставка</a> | <a href=\"".PATH."kontakty".PREFIX."\" style=\"color:#fff\">Контакты</a></td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\">
                                   <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:700px;background: none repeat scroll 0% 0% rgb(255, 255, 255);font-size:13px\" align=\"center\">
                                      <tr>
                                        <td>
                                          <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:660px;padding:20px;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\" align=\"center\">
                                            <tr>
                                                 <td colspan=\"4\" style=\"padding:20px 0 20px 0\">На сайт shina00.ru поступил заказ обратного звонка.<br><br>
												 <b>Имя:</b> {$zv_fio}<br>
												 <b>Номер телефона:</b> № {$zv_telefon}<br>
												 <b>E-mail:</b> {$zv_email}<br>
												 <b>Комментарий:</b> {$zv_prim}<br>                                                 
												 <b>Время заказа:</b> ".date("Y-m-j H:i:s")."</td>
                                            </tr>
                                          </table>
                                        </td>
                                      </tr>
                                   </table>
                                 </td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\" style=\"padding:20px\"><font style=\"font-size:10px;color:#fff\">SUPPORT SHINA00.RU.</font></td>
                              </tr>
                            </table>";
    
    // отправка писем
    mail(ADMIN_EMAIL_2, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
	mail(ADMIN_EMAIL, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
	
}
/* ===Отправка уведомлений о заказе на email=== */

/* ===Отправка уведомлений о заказе на email=== */
function mail_order($order_id, $email){
    //mail(to, subject, body, header);
    // тема письма
    $subject = "Заказ №{$order_id} на сайте shina00.ru";
    // заголовки
    $headers = "MIME-Version: 1.0\r\n";
	$headers = 'From: shina00.ru <support@shina00.ru>'."\r\n"
	.'Content-Type: text/html; charset=utf-8'."\r\n";
    // тело письма
$sqlt = "SELECT * FROM customers, orders WHERE customers.customer_id = orders.customer_id AND customers.email = '$email' ORDER BY orders.order_id DESC";
$resultt = mysql_query($sqlt);
$t = mysql_fetch_array($resultt);
$name2 = $t["name"];
$article = $t["article"];
$prim2 = $t["prim"];
$dostavka_id = $t["dostavka_id"];
if($dostavka_id == 1) { $dostavka = "Самовывоз (со склада)";}
elseif($dostavka_id == 2) { $dostavka = "Доставка транспортной компанией";}
               $mail_body = "<html>
                           <head>
                           <meta http-equiv=\"Content-Type\" content=\"text/html; charset=windows-1251\">                           
                           <title></title>
                           </head>
                           <body>
                            <table style=\"width:740px;background-color:#46524c;font-family:Tahoma, Helvetica, sans-serif;color:#fff;font-size:13px\">
                              <tr>             
                                  <td style=\"padding:20px;width:300px\"><img src=\"".PATH."/views/bypshop/images/logo-email.png\" alt=\"shina00.ru\" style=\"width:170px;height:61px\"></td>
                                  <td style=\"padding:20px;width:440px;font-weight:bold\" align=\"right\"> <a href=\"".PATH."\" style=\"color:#fff\">Главная</a> | <a href=\"".PATH."prajs-list".PREFIX."\" style=\"color:#fff\">Прайс товаров</a> | <a href=\"".PATH."dostavka".PREFIX."\" style=\"color:#fff\">Доставка</a> | <a href=\"".PATH."kontakty".PREFIX."\" style=\"color:#fff\">Контакты</a></td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\">
                                   <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:700px;background: none repeat scroll 0% 0% rgb(255, 255, 255);font-size:13px\" align=\"center\">
                                      <tr>
                                        <td>
                                          <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:660px;padding:20px;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\" align=\"center\">
                                            <tr>
                                                 <td colspan=\"4\" style=\"padding:20px 0 20px 0\">Здравствуйте {$name2}. <br><br>Благодарим Вас за заказ!<br>Ваш заказ на сайте shina00.ru оформлен. В ближайшее время с вами свяжутся для подтверждения заказа по email. <br><br>
                                                 <b>Ваш заказ: № {$order_id} от ".date("Y-m-j H:i:s")."</b></td>
                                            </tr>                                   
                                            <tr style=\"background:#46524c;font-weight:bold\">
                                                 <td style=\"padding:4px 10px 4px 10px;height:32px;color:#fff\">Наименование</td>
                                                 <td style=\"padding:4px 10px 4px 10px;height:32px;color:#fff\">Артикул</td>
                                                 <td style=\"padding:4px 10px 4px 10px;height:32px;color:#fff\">Количество</td>
                                                 <td style=\"padding:4px 10px 4px 10px;height:32px;color:#fff\">Цена</td>
                                            </tr>";


    foreach($_SESSION['cart'] as $goods_id => $value){
      
     
               $mail_body .= "<tr>
                              <td align=\"left\" style=\"border-bottom:1px solid #ccc;padding:4px 10px 4px 10px\">{$value['name']}</td>
                              <td align=\"left\" style=\"border-bottom:1px solid #ccc;padding:4px 10px 4px 10px\">{$value['article']}</td>
                              <td align=\"left\" style=\"border-bottom:1px solid #ccc;padding:4px 10px 4px 10px\">{$value['qty']}</td>
                              <td align=\"left\" style=\"border-bottom:1px solid #ccc;padding:4px 10px 4px 10px\">{$value['price']}</td>
                              </tr>";
      
   }

            $mail_body .= "<tr>
                              <td colspan=\"4\" style=\"height:40px;padding:20px 0 20px 0;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\"><b>Общее количество товаров:</b> {$_SESSION['total_quantity']} шт. <br>	
                              <b>Общая сумма покупки:</b> {$_SESSION['total_sum']} руб.<br>
							  <b>Доставка:</b> {$dostavka}<br><br>
                              <b>ФИО:</b> {$name2} <br>
                              <b>E-mail:</b> {$email}<br>
                              <b>Примечание:</b> {$prim2}<br><br><br>
                              С уважением, SHINA00.RU <br>
                              <b>Телефон:</b> 8 925 1347734, 8 925 0918626</td>
                            </tr>
                         </table>
                         </td>
                         </tr>
                         </table>
                         </td>
                      </tr>
                      <tr>
                         <td colspan=\"2\" style=\"padding:20px\"><font style=\"font-size:10px;color:#fff\">Вы получили данное письмо, т.к. сделали заказ на сайте SHINA00.RU.</font>
                         </td>
                      </tr>
                    </table>";
    
    // отправка писем

	mail($email, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
    mail(ADMIN_EMAIL_2, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
	mail(ADMIN_EMAIL, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
}
/* ===Отправка уведомлений о заказе на email=== */

function mail_zayavka($your_name, $your_email, $your_zapros){

//mail(to, subject, body, header);
    // тема письма
    $subject = "Запрос подбора товаров на сайте shina00.ru";
    // заголовки
    $headers = "MIME-Version: 1.0\r\n";
	$headers = 'From: shina00.ru <support@shina00.ru>'."\r\n"
	.'Content-Type: text/html; charset=utf-8'."\r\n";
    // тело письма
               $mail_body = "<html>
                           <head>
                           <meta http-equiv=\"Content-Type\" content=\"text/html; charset=windows-1251\">                           
                           <title></title>
                           </head>
                           <body>
                            <table style=\"width:740px;background-color:#46524c;font-family:Tahoma, Helvetica, sans-serif;color:#fff;font-size:13px\">
                              <tr>             
                                  <td style=\"padding:20px;width:300px\"><img src=\"".PATH."/views/bypshop/images/logo-email.png\" alt=\"shina00.ru\" style=\"width:170px;height:61px\"></td>
                                  <td style=\"padding:20px;width:440px;font-weight:bold\" align=\"right\"> <a href=\"".PATH."\" style=\"color:#fff\">Главная</a> | <a href=\"".PATH."prajs-list".PREFIX."\" style=\"color:#fff\">Прайс товаров</a> | <a href=\"".PATH."dostavka".PREFIX."\" style=\"color:#fff\">Доставка</a> | <a href=\"".PATH."kontakty".PREFIX."\" style=\"color:#fff\">Контакты</a></td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\">
                                   <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:700px;background: none repeat scroll 0% 0% rgb(255, 255, 255);font-size:13px\" align=\"center\">
                                      <tr>
                                        <td>
                                          <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:660px;padding:20px;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\" align=\"center\">
                                            <tr>
                                                 <td colspan=\"4\" style=\"padding:20px 0 20px 0\">На сайте shina00.ru новый запрос на подбор товаров.<br><br>
                                                 <b>Дата:</b> ".date("Y-m-j H:i:s")."<br>
												 <b>Имя:</b> {$your_name}<br>
												 <b>E-mail:</b> {$your_email}<br>
												 <b>Запрос:</b> {$your_zapros}<br></td>
                                            </tr>
											<tr>
                              <td colspan=\"4\" style=\"height:40px;padding:20px 0 20px 0;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\"><br><br><br>
                              С уважением, SHINA00.RU <br>
                              <b>Телефон:</b> 8 925 1347734, 8 925 0918626</td>
                            </tr>
                         </table>
                         </td>
                         </tr>
                         </table>
                         </td>
                      </tr>
                      <tr>
                         <td colspan=\"2\" style=\"padding:20px\"><font style=\"font-size:10px;color:#fff\">Вы получили данное письмо, т.к. поступил запрос на подбор товара на сайте SHINA00.RU.</font>
                         </td>
                      </tr>
                    </table>";
    
    // отправка писем
    mail(ADMIN_EMAIL_2, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
	mail(ADMIN_EMAIL, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);

}

function mail_zakaz_1click($name_tovar, $fio_click, $tell_click, $email_click, $prim_click) {
	$subject = "Заказ товара в 1 клик на сайте SHINA00.RU";
    // заголовки
    $headers = "MIME-Version: 1.0\r\n";
	$headers = 'From: shina00.ru <support@shina00.ru>'."\r\n"
	.'Content-Type: text/html; charset=utf-8'."\r\n";
    // тело письма
	$mail_body = "<html>
                           <head>
                           <meta http-equiv=\"Content-Type\" content=\"text/html; charset=windows-1251\">                           
                           <title></title>
                           </head>
                           <body>
                            <table style=\"width:740px;background-color:#46524c;font-family:Tahoma, Helvetica, sans-serif;color:#fff;font-size:13px\">
                              <tr>             
                                  <td style=\"padding:20px;width:300px\"><img src=\"".PATH."/views/bypshop/images/logo-email.png\" alt=\"shina00.ru\" style=\"width:170px;height:61px\"></td>
                                  <td style=\"padding:20px;width:440px;font-weight:bold\" align=\"right\"> <a href=\"".PATH."\" style=\"color:#fff\">Главная</a> | <a href=\"".PATH."prajs-list".PREFIX."\" style=\"color:#fff\">Прайс товаров</a> | <a href=\"".PATH."dostavka".PREFIX."\" style=\"color:#fff\">Доставка</a> | <a href=\"".PATH."kontakty".PREFIX."\" style=\"color:#fff\">Контакты</a></td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\">
                                   <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:700px;background: none repeat scroll 0% 0% rgb(255, 255, 255);font-size:13px\" align=\"center\">
                                      <tr>
                                        <td>
                                          <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:660px;padding:20px;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\" align=\"center\">
                                            <tr>
                                                 <td colspan=\"4\" style=\"padding:20px 0 20px 0\">На сайт SHINA00.RU поступил заказ товара в 1 клик.<br><br>
												 <b>Название товара:</b> {$name_tovar}<br>
												 <b>Ф.И.О.:</b> {$fio_click}<br>
                                                 <b>Номер телефона:</b> {$tell_click}<br>
												 <b>E-mail:</b> {$email_click}<br>
												 <b>Коментарий:</b> {$prim_click}<br>
												 <b>Время заказа:</b> ".date("Y-m-j H:i:s")."</td>
                                            </tr>
											<tr>
                              <td colspan=\"4\" style=\"height:40px;padding:20px 0 20px 0;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\"><br><br><br>
                              С уважением, SHINA00.RU <br>
                              <b>Телефон:</b> 8 925 1347734, 8 925 0918626</td>
                            </tr>
                         </table>
                         </td>
                         </tr>
                         </table>
                         </td>
                      </tr>
                              <tr>
                                 <td colspan=\"2\" style=\"padding:20px\"><font style=\"font-size:10px;color:#fff\">SUPPORT SHINA00.RU.</font></td>
                              </tr>
                            </table>";
							
    // отправка писем
	mail(ADMIN_EMAIL_2, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
	mail(ADMIN_EMAIL, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
    
}

function mail_podzakaz_tovar($name_tovar, $fio_click, $tell_click, $email_click, $prim_click) {
	$subject = "Запрос товара под заказ на сайте SHINA00.RU";
    // заголовки
    $headers = "MIME-Version: 1.0\r\n";
	$headers = 'From: shina00.ru <support@shina00.ru>'."\r\n"
	.'Content-Type: text/html; charset=utf-8'."\r\n";
    // тело письма
	$mail_body = "<html>
                           <head>
                           <meta http-equiv=\"Content-Type\" content=\"text/html; charset=windows-1251\">                           
                           <title></title>
                           </head>
                           <body>
                            <table style=\"width:740px;background-color:#46524c;font-family:Tahoma, Helvetica, sans-serif;color:#fff;font-size:13px\">
                              <tr>             
                                  <td style=\"padding:20px;width:300px\"><img src=\"".PATH."/views/bypshop/images/logo-email.png\" alt=\"shina00.ru\" style=\"width:170px;height:61px\"></td>
                                  <td style=\"padding:20px;width:440px;font-weight:bold\" align=\"right\"> <a href=\"".PATH."\" style=\"color:#fff\">Главная</a> | <a href=\"".PATH."prajs-list".PREFIX."\" style=\"color:#fff\">Прайс товаров</a> | <a href=\"".PATH."dostavka".PREFIX."\" style=\"color:#fff\">Доставка</a> | <a href=\"".PATH."kontakty".PREFIX."\" style=\"color:#fff\">Контакты</a></td>
                              </tr>
                              <tr>
                                 <td colspan=\"2\">
                                   <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:700px;background: none repeat scroll 0% 0% rgb(255, 255, 255);font-size:13px\" align=\"center\">
                                      <tr>
                                        <td>
                                          <table cellspacing=\"0\" cellpadding=\"0\" style=\"width:660px;padding:20px;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\" align=\"center\">
                                            <tr>
                                                 <td colspan=\"4\" style=\"padding:20px 0 20px 0\">На сайт SHINA00.RU поступил запрос товара под заказ, которого нет в наличии.<br><br>
												 <b>Название товара:</b> {$name_tovar}<br>
												 <b>Ф.И.О.:</b> {$fio_click}<br>
                                                 <b>Номер телефона:</b> {$tell_click}<br>
												 <b>E-mail:</b> {$email_click}<br>
												 <b>Коментарий:</b> {$prim_click}<br>
												 <b>Время заказа:</b> ".date("Y-m-j H:i:s")."</td>
                                            </tr>
											<tr>
                              <td colspan=\"4\" style=\"height:40px;padding:20px 0 20px 0;font-family:Tahoma, Helvetica, sans-serif;color:#555555;font-size:13px\"><br><br><br>
                              С уважением, SHINA00.RU <br>
                              <b>Телефон:</b> 8 925 1347734, 8 925 0918626</td>
                            </tr>
                         </table>
                         </td>
                         </tr>
                         </table>
                         </td>
                      </tr>
                              <tr>
                                 <td colspan=\"2\" style=\"padding:20px\"><font style=\"font-size:10px;color:#fff\">SUPPORT SHINA00.RU.</font></td>
                              </tr>
                            </table>";
							
    // отправка писем
	mail(ADMIN_EMAIL_2, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
	mail(ADMIN_EMAIL, '=?utf-8?B?'.base64_encode($subject).'?=', $mail_body, $headers);
    
}

/* === Количество товаров Поиск=== */

function count_search(){
    $search = clear($_GET['search']);
    $str = clear($_GET['search']);
    $search=str_replace(",","",$search);
    $search=str_replace(".","",$search);
	$search=str_replace("/","",$search);
	$search=str_replace("*","",$search);
    $search=str_replace("-","",$search);	
	$search=str_replace(" ","",$search);
	$search=str_replace("  ","",$search);
	
    $result_search = array(); //результат поиска
  
    if(mb_strlen($search, 'UTF-8') < 2){
        $result_search['notfound'] = "<div class=\"w_warning\"><div class=\"info_okk_text\">Поисковый запрос должен содержать не менее 2-х символов</div></div>";
    }else{	
		
		$query = "select * from goods, goods_description, goods_abbreviated_name where goods.goods_id = goods_description.goods_id AND goods.goods_id = goods_abbreviated_name.goods_id AND goods.hide='show' AND concat(goods_abbreviated_name.abbreviated_name,goods.article) like '%$search%' GROUP BY goods.name";
		$res = mysql_query($query) or die(mysql_error());
		if(mysql_num_rows($res) > 0){
		    while($row_search = mysql_fetch_assoc($res)){
                $result_search[] = $row_search;
            }
		}
		  
		return $result_search;
    }
    
    
}

/* ===Поиск=== */

function search($start_pos, $perpage){
    $search = clear($_GET['search']);
    $str = clear($_GET['search']);
    $search=str_replace(",","",$search);
    $search=str_replace(".","",$search);
	$search=str_replace("/","",$search);
	$search=str_replace("*","",$search);
    $search=str_replace("-","",$search);	
	$search=str_replace(" ","",$search);
	$search=str_replace("  ","",$search);
	
    $result_search = array(); //результат поиска
  
    if(mb_strlen($search, 'UTF-8') < 2){
        $result_search['notfound'] = "<div class=\"w_warning\"><div class=\"info_okk_text\">Поисковый запрос должен содержать не менее 2-х символов</div></div>";
    }else{	
		
		$query = "select * from goods, goods_description, goods_abbreviated_name where goods.goods_id = goods_description.goods_id AND goods.goods_id = goods_abbreviated_name.goods_id AND goods.hide='show' AND concat(goods_abbreviated_name.abbreviated_name,goods.article) like '%$search%' GROUP BY goods.quantity DESC, goods.name ORDER BY goods.goods_brandid LIMIT $start_pos, $perpage";
		$res = mysql_query($query) or die(mysql_error());
		if(mysql_num_rows($res) > 0){
		    while($row_search = mysql_fetch_assoc($res)){
                $result_search[] = $row_search;
            }
		}else { 
            $result_search['notfound'] = "<div class=\"w_warning\"><div class=\"info_okk_text\">По Вашему запросу ничего не найдено<br />Вы искали: <strong>$search</strong>.</div></div>
			                              <h3 class=\"zayav\">Возможно не вся информация добавлена на сайт и у нас есть товар который вы ищите. Оставьте свои данные в форме обратного звонка и мы Вам перезвоним</h3>";
		}
		  
		return $result_search;
    }
    
    
}
/* ===Поиск=== */

/* ===Поиск=== 

function search(){
    $search = clear($_GET['search']);
    $result_search = array(); //результат поиска  
    if(mb_strlen($search, 'UTF-8') < 2){
        $result_search['notfound'] = "<div class=\"w_warning2\"><div class=\"info_okk_text\">Поисковый запрос должен содержать не менее 2-х символов<br />Вы искали: <strong>$search</strong></div></div>";
    }else{
        $query = "select * from goods, goods_description where goods.goods_id = goods_description.goods_id AND goods.hide='show' AND goods.name like '%$search%' GROUP BY goods.name";
        $res = mysql_query($query) or die(mysql_error());
        
        if(mysql_num_rows($res) > 0){
            while($row_search = mysql_fetch_assoc($res)){
                $result_search[] = $row_search;
            }
        }else{
		  	$result_search['notfound'] = "<div class=\"w_warning2\"><div class=\"info_okk_text\">По Вашему запросу ничего не найдено<br />Вы искали: <strong>$search</strong></div></div>";
        }
    }
    
    return $result_search;
}
/* ===Поиск=== */


/* ===Отдельный товар=== */
function get_goods($goods_id){
    $query = "SELECT goods.goods_id, goods.goods_brandid, goods.article, goods.name, goods.model, goods.vendor, goods.price, goods.paysys_action, goods.stock_status_id, goods.quantity, goods.hide as ghide, goods.img, goods.content, goods.img_slide, goods.recomend, brands.brand_id, brands.tip, brands.brand_menu, goods.url_video
	          FROM goods, goods_description, brands 
			  WHERE goods.goods_brandid = brands.brand_id AND goods.goods_id = goods_description.goods_id AND goods.goods_id = '$goods_id' AND goods.hide != 'hide'";
    $res = mysql_query($query);
    
    $goods = array();
    $goods = mysql_fetch_assoc($res);
    if($goods['img_slide']){
        $goods['img_slide'] = explode("|", $goods['img_slide']);
    }
    
    return $goods;
}
/* ===Отдельный товар=== */

/**
* Получение товаров по фильтру
**/
function products_tipsize($tipsize, $order_db, $start_pos, $perpage, $value1, $value2){

	if($tipsize){
		$vprice = " AND goods.price >= '$value1' AND goods.price <= '$value2'";
		$query = "SELECT * FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.hide !='hide' AND goods.goods_id IN($tipsize)$vprice ORDER BY stock_status_id DESC LIMIT $start_pos, $perpage";
	}else{
		$vprice = " AND goods.price >= '$value1' AND goods.price <= '$value2'";
		$query = "SELECT * FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.hide !='hide'$vprice ORDER BY stock_status_id DESC LIMIT $start_pos, $perpage";
	}
	$res = mysql_query($query);
	$products = array();
	while($row = mysql_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

/* ===Получение кол-ва товаров для навигации по фильтру=== */
function count_rows_tipsize($tipsize, $value1, $value2){
	
	if( !$tipsize ){
        $vprice = " AND price >= '$value1' AND price <= '$value2'";
		$query = "SELECT COUNT(*) FROM goods WHERE hide !='hide'$vprice";
	}else{
        $vprice = " AND price >= '$value1' AND price <= '$value2'";
		$query = "SELECT COUNT(*) FROM goods WHERE hide !='hide' AND goods_id IN($tipsize)$vprice";
	}
	$res = mysql_query( $query);
	$count_goods = mysql_fetch_row($res);
	return $count_goods[0];
}


/* ====Каталог - получение массива=== */
function marka_name($mod_id){
$query = mysql_query("SELECT * FROM manufacturer WHERE manufacturer_id = '$mod_id'");
$row = mysql_fetch_assoc($query);
$marka_name = $row["manufacturer_name"];
return $marka_name;
}

/* ===Страницы=== */
function count_marka($mod_id){
    $query = "SELECT * FROM goods WHERE manufacturers_id = '$mod_id'";
    $res = mysql_query($query);
    
    $goods_marka = array();
    while($row = mysql_fetch_assoc($res)){
        $goods_marka[] = $row['goods_id'];
    }
    foreach($goods_marka as $item){
		$marka .= "$item,";
	}
	$marka = trim($marka,',');
	return $marka;
}
/* ===Страницы=== */

/**
* Получение товаров по фильтру
**/
function products_marka($marka, $order_db, $start_pos, $perpage, $value1, $value2){

	if($marka){
		$vprice = " AND goods.price >= '$value1' AND goods.price <= '$value2'";
		$query = "SELECT * FROM goods, goods_description, goods_attribute WHERE goods.vendor = goods_attribute.attribute_text AND goods.goods_id = goods_description.goods_id AND goods.hide !='hide' AND goods.goods_id IN($marka)$vprice GROUP BY goods.goods_id ORDER BY $order_db LIMIT $start_pos, $perpage";
	}else{
		
	}
	$res = mysql_query($query);
	$products = array();
	while($row = mysql_fetch_assoc($res)){
		$products[] = $row;
	}
	return $products;
}

/* ===Получение кол-ва товаров для навигации по фильтру=== */
function count_rows_marka($marka, $value1, $value2){
	
	if( !$marka ){
        $vprice = " AND price >= '$value1' AND price <= '$value2'";
		$query = "SELECT COUNT(*) FROM goods WHERE hide !='hide'$vprice";
	}else{
        $vprice = " AND price >= '$value1' AND price <= '$value2'";
		$query = "SELECT COUNT(*) FROM goods WHERE hide !='hide' AND goods_id IN($marka)$vprice";
	}
	$res = mysql_query( $query);
	$count_goods = mysql_fetch_row($res);
	return $count_goods[0];
}

/**
* Получение товаров по фильтру
**/
function products_razdel($marka, $ids, $order_db, $start_pos, $perpage){

    $query = "SELECT * FROM goods, brands WHERE goods.goods_brandid = brands.brand_id AND goods.hide !='hide' AND goods.marka = '$marka' AND goods.goods_brandid IN($ids) ORDER BY $order_db LIMIT $start_pos, $perpage";
	$res = mysql_query($query);
	$products_razdel = array();
	while($row = mysql_fetch_assoc($res)){
		$products_razdel[] = $row;
	}
	return $products_razdel;
}

/* ===Получение кол-ва товаров для навигации по фильтру=== */
function count_rows_razdel($marka, $alt){
    $query = "SELECT COUNT(*) FROM goods, brands WHERE goods.goods_brandid = brands.brand_id AND goods.hide !='hide' AND goods.marka = '$marka' AND brands.alt_cat = '$alt'";
	$res = mysql_query( $query);
	$count_goods_razdel = mysql_fetch_row($res);
	return $count_goods_razdel[0];
}

function mb_ucfirst($str, $encoding='UTF-8')
	{
		$str = mb_ereg_replace('^[\ ]+', '', $str);
		$str = mb_strtoupper(mb_substr($str, 0, 1, $encoding), $encoding).
			   mb_substr($str, 1, mb_strlen($str), $encoding);
		return $str;
	}
