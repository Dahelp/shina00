<?php

defined('BYPSHOP') or die('Access denied');

session_start();

// подключение модели
require_once MODEL;

// подключение библиотеки функций
require_once 'functions/functions.php';

// получение массива каталога
$cat = catalog();

// получение массива информеров
$informers = informer();

// получени массива страниц
$pages = pages();

// получение названия новостей
$news = get_title_news();

// получение названия новостей
$articles = get_title_articles();

// получение названия новостей
$brands = brands();

// получение названия категорий для поиска
$price_search = prices_search();

$decode = mb_ucfirst($decode);

if (isset($_GET["exit"]) == "korzina" )
{
    session_destroy( );
    session_unset( );
	redirect();
    exit( );
}

// регистрация
if($_POST['reg']){
    registration();
    redirect();
}

// авторизация
if($_POST['auth']){
    authorization();
    if($_SESSION['auth']['user']){
        // если пользователь авторизовался
        echo "<p>Добро пожаловать, {$_SESSION['auth']['user']}</p>";
        exit;
    }else{
        // если авторизация неудачна
        echo $_SESSION['auth']['error'];
        unset($_SESSION['auth']);
        exit;
    }
}

if($_POST['search_zayavka']){
	$your_name = clear($_POST["your_name"]);
	$your_email = clear($_POST["your_email"]);
	$your_zapros = clear($_POST["your_zapros"]);
	$politika = clear($_POST["politika"]);
    if($your_name != "" && $your_email !="" && $your_zapros !="") { 
	    if($politika == "pk"){
			    $zayavka = mail_zayavka($your_name, $your_email, $your_zapros);
				$_SESSION['answer'] = "<div class='info_okk2'><div class='info_okk_text'>Запрос отправлен! В ближайшее время наши специалиты ответят Вам.</div></div>";
		}
		else { $_SESSION['answer'] = "<div class='w_warning2'><div class='info_okk_text'>Запрос не обработан! Вы отказались принимать условия политики конфиденциальности на сайте. К сожалению, мы не сможем воспользоваться Вашим e-mail для ответа по запросу.</div></div>"; }
			redirect('/catalog.html');
	}
	else{	$_SESSION['answer'] = "<div class='w_warning2'><div class='info_okk_text'>Заполните все поля для отправки запроса.</div></div>"; 	
		}
}

if($_POST['zakaz_1click']) {
// Заказ обратного звонка

    $fio_click = clear($_POST["fio_click"]);
    $tell_click = clear($_POST["tell_click"]);
	$email_click = clear($_POST["email_click"]);
    $prim_click = clear($_POST["prim_click"]);
	$name_tovar = clear($_POST["name_tovar"]);
	
	$politika = clear($_POST["politika"]);
    if($tell_click != "" && $fio_click !="" && $email_click !="") {
        if($politika == "pk"){
			$first = substr($tell_click, "0",4);
				if($first != "+7(9") { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы робот? Если нет, попробуйте заполнить форму обратной связи еще раз!</div></div>"; } else {
					mail_zakaz_1click($name_tovar, $fio_click, $tell_click, $email_click, $prim_click);
        
					$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Запрос купить в 1 клик отправлен! В ближайшее время наши специалиты свяжутся с Вами.</div></div>";
					redirect();
				}
		}else { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы отказались принимать условия политики конфиденциальности на сайте. К сожалению, мы не сможем воспользоваться Вашими данными для ответа по запросу.</div></div>"; }
		redirect('');
	}
}

if($_POST['zakaz_tovar']) {
// Заказ обратного звонка

    $fio_click = clear($_POST["fio_click"]);
    $tell_click = clear($_POST["tell_click"]);
	$email_click = clear($_POST["email_click"]);
    $prim_click = clear($_POST["prim_click"]);
	$name_tovar = clear($_POST["name_tovar"]);
	
	$politika = clear($_POST["politika"]);
    if($tell_click != "" && $fio_click !="" && $email_click !="") {
        if($politika == "pk"){
			$first = substr($tell_click, "0",4);
				if($first != "+7(9") { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы робот? Если нет, попробуйте заполнить форму обратной связи еще раз!</div></div>"; } else {
					mail_podzakaz_tovar($name_tovar, $fio_click, $tell_click, $email_click, $prim_click);
        
					$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Запрос товара под заказ отправлен! В ближайшее время наши специалиты свяжутся с Вами.</div></div>";
					redirect();
				}
		}else { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы отказались принимать условия политики конфиденциальности на сайте. К сожалению, мы не сможем воспользоваться Вашими данными для ответа по запросу.</div></div>"; }
		redirect('');
	}
}

// выход пользователя
if($_GET['do'] == 'logout'){
    logout();
    redirect();
}

if($_POST['addtocart']) {
// добавление в корзину
        $goods_id = abs((int)$_POST['goods_id']);
		$qty = abs((int)$_POST['qty']);
        addtocart($goods_id, $qty);
        
        $_SESSION['total_sum'] = total_sum($_SESSION['cart']);
        
        //кол-во товара в корзине + защита от ввода несуществующего ID товара
        total_quantity();
        redirect();
}

if($_POST['zakaz_telefon']) {
// Заказ обратного звонка
$politika = clear($_POST["politika"]);
$zv_fio = clear($_POST['zv_fio']);
$zv_telefon = clear($_POST['zv_telefon']);
$zv_email = clear($_POST['zv_email']);
$zv_prim = clear($_POST['zv_prim']);

if($politika == "pk"){
	$first = substr($zv_telefon, "0",4);
            if($first != "+7(9") { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы робот? Если нет, попробуйте заполнить форму обратной связи еще раз!</div></div>"; } else {
				
                mail_zakaz_telefon($zv_fio, $zv_telefon, $zv_email, $zv_prim);
				$_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Запрос обратного звонка отправлен! В ближайшее время наши специалиты свяжутся с Вами.</div></div>";
                redirect();
			}
}else { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы отказались принимать условия политики конфиденциальности на сайте. К сожалению, мы не сможем воспользоваться Вашими данными для ответа по запросу.</div></div>"; }
		redirect();
}


// получение динамичной части шаблона #content
$view = empty($_GET['view']) ? 'mains' : $_GET['view'];

$route = $_GET['route'];

if ($route) {

   $sql_url = mysql_query("SELECT*FROM url_alias WHERE sef = '$route'");
   $r_url = mysql_fetch_array($sql_url);
   $views = $r_url["view"];
   
   if(!$views){ 
      header("Location: /404.html");
      exit;
   }
   else {
   $mod = explode("=", $views);
   
   $view = "".$mod[0]."";
   $mod_id = "".$mod[1]."";
   }
 }

switch($view){
	
	case('cross'):
        // товары кроссы
		$cross_id = $mod_id;
        
            $cross = get_cross($cross_id);
			if($cross) $brand_name = brand_name($cross['goods_brandid']); // хлебные крошки
            
    break;
	
	case('technics_vendor'):

    break;
	
	case('technics_type'):

    break;
	
	case('articles'):
        // отдельная статья
		$articles_text = get_articles_text($mod_id);
    break;
    
    case('articles_directory'):
        // все статьи
		$page_params = page_params($view);		
		
        // параметры для навигации
        $perpage = 10; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_articles(); // общее кол-во новостей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $all_articles = get_all_articles($start_pos, $perpage);
    break;
	
	case('prajs-list'):
	$get_page = get_page($mod_id);
	$page_params = page_params($view);
        // лидеры продаж
    break;
	
	case('regions'):
        // выбор региона

    break;
	
    case('hits'):
        // лидеры продаж
        $eyestoppers = eyestopper('hits');
    break;
	
	case('test'):
    break;
    
    case('sale'):
        // распродажа
        $eyestoppers = eyestopper('sale');
    break;
	
	case('tiposize'):
        $tiposize = $mod_id;

        if($tiposize) { $breadcrumbs = "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" href=\"".PATH."\"><meta itemprop=\"name\" content=\"Главная\"><i class=\"fa fa-home\"></i><meta itemprop=\"position\" content=\"1\"></a></span></li> / 
	    <li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" href=\"".PATH."tiposize".PREFIX."\"><span itemprop=\"name\">Типоразмер шин</span><meta itemprop=\"position\" content=\"2\"></a></span></li> /
		<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\">Размер шины $tiposize<meta itemprop=\"name\" content=\"Размер шины $tiposize\"><link itemprop=\"item\" href=\"".PATH."".$route."\"><meta itemprop=\"position\" content=\"3\"></span></li>"; }
        else { $breadcrumbs = "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" href=\"".PATH."\"><meta itemprop=\"name\" content=\"Главная\"><i class=\"fa fa-home\"></i><meta itemprop=\"position\" content=\"1\"></a></span></li> /
		<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\">Типоразмер шин<meta itemprop=\"name\" content=\"Типоразмер шин\"><link itemprop=\"item\" href=\"".PATH."".$route."\"><meta itemprop=\"position\" content=\"2\"></span></li>"; }		
    break;
	
	case('size'):
        
        /* =====Сортировка===== */
        // массив параметров сортировки
        // ключи - то, что передаем GET-параметром
        // значения - то, что показываем пользователю и часть SQL-запроса, который передаем в модель
        $order_p = array(
                        'pricea' => array('от дешевых к дорогим', 'price ASC'),
                        'priced' => array('от дорогих к дешевым', 'price DESC'),
                        'datea' => array('по дате добавления - к последним', 'date ASC'),
                        'dated' => array('по дате добавления - с последних', 'date DESC'),
                        'namea' => array('от А до Я', 'name ASC'),
                        'named' => array('от Я до А', 'name DESC')
                        );
        $order_get = clear($_GET['order']); // получаем возможный параметр сортировки
        if(array_key_exists($order_get, $order_p)){
            $order = $order_p[$order_get][0];
            $order_db = $order_p[$order_get][1];
        }else{
            // по умолчанию сортировка по первому элементу массива order_p
            $order = $order_p['pricea'][0];
            $order_db = $order_p['pricea'][1];
        }
        /* =====Сортировка===== */
        
        // параметры для навигации
        $perpage = PERPAGE; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
		$size = size($mod_id);
		$tipsize = count_tipsize($size);
		$minprice = minprice_tipsize($tipsize);  
		if(isset($_GET['value1'])) {
			$value1 = (int)$_GET['value1'];
			if(!$value1) {
				$value1 = $minprice;
			}
		}
		else {
			$value1 = $minprice;
		}
		$maxprice = maxprice_tipsize($tipsize);  
		if(isset($_GET['value2'])) {
			$value2 = (int)$_GET['value2'];
			if(!$value2) {
				$value2 = $maxprice;
			}
		}
		else {
			$value2 = $maxprice;
		}
		
        $count_rows_tipsize = count_rows_tipsize($tipsize, $value1, $value2); // общее кол-во товаров
        $pages_count = ceil($count_rows_tipsize / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $products = products_tipsize($tipsize, $order_db, $start_pos, $perpage, $value1, $value2); // получаем массив из модели
		
    break;
	
	case('marka'):
        // типоразмеры
        $marka_name = marka_name($mod_id);
		$marka = count_marka($mod_id);		
		
		$marka_name_title = "$marka_name";
		
		/* =====Сортировка===== */
        // массив параметров сортировки
        // ключи - то, что передаем GET-параметром
        // значения - то, что показываем пользователю и часть SQL-запроса, который передаем в модель
        $order_p = array(
                        'pricea' => array('от дешевых к дорогим', 'price ASC'),
                        'priced' => array('от дорогих к дешевым', 'price DESC'),
                        'datea' => array('по дате добавления - к последним', 'date ASC'),
                        'dated' => array('по дате добавления - с последних', 'date DESC'),
                        'namea' => array('от А до Я', 'name ASC'),
                        'named' => array('от Я до А', 'name DESC')
                        );
        $order_get = clear($_GET['order']); // получаем возможный параметр сортировки
        if(array_key_exists($order_get, $order_p)){
            $order = $order_p[$order_get][0];
            $order_db = $order_p[$order_get][1];
        }else{
            // по умолчанию сортировка по первому элементу массива order_p
            $order = $order_p['namea'][0];
            $order_db = $order_p['namea'][1];
        }
        /* =====Сортировка===== */
        
        // параметры для навигации
        $perpage = PERPAGE; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
		
		$minprice = minprice_tipsize($marka);  
		if(isset($_GET['value1'])) {
			$value1 = (int)$_GET['value1'];
			if(!$value1) {
				$value1 = $minprice;
			}
		}
		else {
			$value1 = $minprice;
		}
		$maxprice = maxprice_tipsize($marka);  
		if(isset($_GET['value2'])) {
			$value2 = (int)$_GET['value2'];
			if(!$value2) {
				$value2 = $maxprice;
			}
		}
		else {
			$value2 = $maxprice;
		}
		
        $count_rows_tipsize = count_rows_marka($marka, $value1, $value2); // общее кол-во товаров
        $pages_count = ceil($count_rows_tipsize / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $products = products_marka($marka, $order_db, $start_pos, $perpage, $value1, $value2); // получаем массив из модели
		
    break;
    
    case('page'):
        // отдельная страница
        $get_page = get_page($mod_id);
    break;
    
    case('new'):
        // отдельная новость
        $news_text = get_news_text($mod_id);
    break;
    
    case('news'):
        // все новости (архив новостей)
		$page_params = page_params($view);		
		
        // параметры для навигации
        $perpage = 10; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_news(); // общее кол-во новостей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $all_news = get_all_news($start_pos, $perpage);
    break;
    
    case('informer'):
        // текст информера
        $text_informer = get_text_informer($mod_id);
    break;
    
case('catalog'):

        $categories = get_cat();
		$alt_cat = $view;
		if($mod_id !="") {
		   $page_category = page_category($mod_id);
		}
		else {
           $page_params = page_params($view);
		}
        // ID дочерних категорий
	    $ids = cats_id($categories, $mod_id);
	    $ids = !$ids ? $mod_id : rtrim($ids, ",");
  
        // хлебные крошки
	    // return true (array not empty) || return false
	    $breadcrumbs_array = breadcrumbs($categories, $mod_id);	

		if($breadcrumbs_array){

		$breadcrumbs = "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a title=\"Главная\" itemprop=\"item\" href='".PATH."'><meta itemprop=\"name\" content=\"Главная\"><i class=\"fa fa-home\"></i><meta itemprop=\"position\" content=\"1\"></a></span></li> / <li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" href=\"".PATH."catalog".PREFIX."\"><span itemprop=\"name\">Каталог товаров</span></a><meta itemprop=\"position\" content=\"2\"></span></li> / ";
		$b=2;
		foreach($breadcrumbs_array as $alt_cat => $titles){
		  $b = $b+1;
          $breadcrumbs .= "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" title=\"{$titles}\" href='".PATH."{$alt_cat}".PREFIX."'><span itemprop=\"name\">{$titles}</span><meta itemprop=\"position\" content=\"$b\"></a></span></li> / ";
		}
		$breadcrumbs = rtrim($breadcrumbs, " / ");
		$breadcrumbs = preg_replace("#(.+)?<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a.+>(.+)</a></span></li>$#", "$1<li><span itemscope itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\">{$titles}<meta itemprop=\"name\" content=\"{$titles}\"><link itemprop=\"item\" href=\"".PATH."{$alt_cat}".PREFIX."\">$2</span></li>", $breadcrumbs);

	    }else{
		$breadcrumbs = "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" title=\"Главная\" href='".PATH."'><meta itemprop=\"name\" content=\"Главная\"><i class=\"fa fa-home\"></i><meta itemprop=\"position\" content=\"1\"></a></span></li> / <li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><span itemprop=\"name\">Каталог товаров</span><link itemprop=\"item\" href=\"".PATH."catalog".PREFIX."\"><meta itemprop=\"position\" content=\"2\"></span></li>";
	    }		
        
        /* =====Сортировка===== */
        // массив параметров сортировки
        // ключи - то, что передаем GET-параметром
        // значения - то, что показываем пользователю и часть SQL-запроса, который передаем в модель
        $order_p = array(
                        'pricea' => array('от дешевых к дорогим', 'price ASC'),
                        'priced' => array('от дорогих к дешевым', 'price DESC'),
                        'datea' => array('по дате добавления - к последним', 'date ASC'),
                        'dated' => array('по дате добавления - с последних', 'date DESC'),
                        'namea' => array('от А до Я', 'name ASC'),
                        'named' => array('от Я до А', 'name DESC')
                        );
        $order_get = clear($_GET['order']); // получаем возможный параметр сортировки
        if(array_key_exists($order_get, $order_p)){
            $order = $order_p[$order_get][0];
            $order_db = $order_p[$order_get][1];
        }else{
            // по умолчанию сортировка по первому элементу массива order_p
            $order = $order_p['namea'][0];
            $order_db = $order_p['namea'][1];
        }
        /* =====Сортировка===== */
        
        // параметры для навигации
        $perpage = PERPAGE; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
		
		$minprice = minprice($ids);  
		if(isset($_GET['value1'])) {
			$value1 = (int)$_GET['value1'];
			if(!$value1) {
				$value1 = $minprice;
			}
		}
		else {
			$value1 = $minprice;
		}
		$maxprice = maxprice($ids);  
		if(isset($_GET['value2'])) {
			$value2 = (int)$_GET['value2'];
			if(!$value2) {
				$value2 = $maxprice;
			}
		}
		else {
			$value2 = $maxprice;
		}
		
        $count_goods = count_goods($ids, $value1, $value2); // общее кол-во товаров
        
        $count_pages = ceil($count_goods / $perpage); // кол-во страниц
        if( !$count_pages ) $count_pages = 1; // минимум 1 страница
       if( $page > $count_pages ) $page = $count_pages; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $brand_name = brand_name($ids); // хлебные крохи
        $products = products($ids, $order_db, $start_pos, $perpage, $value1, $value2); // получаем массив из модели
        
		//$brand_menu = brand_menu();
		
		
    break;
	
	case('cat'):

        $categories = get_cat();
		$alt_cat = $view;
		if($mod_id !="") {
		   $page_category = page_category($mod_id);
		}
		else {
           $page_params = page_params($view);
		}
     
        // хлебные крошки
	    // return true (array not empty) || return false
	    $breadcrumbs_array = breadcrumbs($categories, $mod_id);
	
	    if($breadcrumbs_array){

		$breadcrumbs = "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a title=\"Главная\" itemprop=\"item\" href='".PATH."'><meta itemprop=\"name\" content=\"Главная\"><i class=\"fa fa-home\"></i><meta itemprop=\"position\" content=\"1\"></a></span></li> / <li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" href=\"".PATH."catalog".PREFIX."\"><span itemprop=\"name\">Каталог товаров</span></a><meta itemprop=\"position\" content=\"2\"></span></li> / ";
		$b=2;
		foreach($breadcrumbs_array as $alt_cat => $titles){
		  $b = $b+1;
          $breadcrumbs .= "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" title=\"{$titles}\" href='".PATH."{$alt_cat}".PREFIX."'><span itemprop=\"name\">{$titles}</span><meta itemprop=\"position\" content=\"$b\"></a></span></li> / ";
		}
		$breadcrumbs = rtrim($breadcrumbs, " / ");
		$breadcrumbs = preg_replace("#(.+)?<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a.+>(.+)</a></span></li>$#", "$1<li><span itemscope itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\">{$titles}<meta itemprop=\"name\" content=\"{$titles}\"><link itemprop=\"item\" href=\"".PATH."{$alt_cat}".PREFIX."\">$2</span></li>", $breadcrumbs);

	    }else{
		$breadcrumbs = "<li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><a itemprop=\"item\" title=\"Главная\" href='".PATH."'><meta itemprop=\"name\" content=\"Главная\"><i class=\"fa fa-home\"></i><meta itemprop=\"position\" content=\"1\"></a></span></li> / <li><span itemscope=\"\" itemprop=\"itemListElement\" itemtype=\"http://schema.org/ListItem\"><span itemprop=\"name\">Каталог товаров</span><link itemprop=\"item\" href=\"".PATH."catalog".PREFIX."\"><meta itemprop=\"position\" content=\"2\"></span></li>";
	    }       
	
    break;
    
    case('cart'):
        /* корзина */
        // получение способов доставки
        $dostavka = get_dostavka();
        
        // пересчет товаров в корзине
        if(isset($_GET['id'], $_GET['qty'])){
            $goods_id = abs((int)$_GET['id']);
            $qty = abs((int)$_GET['qty']);
			
			$qty = $qty - $_SESSION['cart'][$goods_id]['qty'];
			if($_GET['qty']==0){
				delete_from_cart($goods_id);
			}else{
            addtocart($goods_id, $qty);
            }
            $_SESSION['total_sum'] = total_sum($_SESSION['cart']); // сумма заказа
            
            total_quantity(); // кол-во товара в корзине + защита от ввода несуществующего ID товара
            redirect();
        }
        // удаление товара из корзины
        if(isset($_GET['delete'])){
            $id = abs((int)$_GET['delete']);
            if($id){
                delete_from_cart($id);
            }
            redirect();
        }
        
        $politika = clear($_POST["politika"]);
        if($_POST['order']){	

        if($politika == "pk"){
            add_order();
            redirect();
		}else { $_SESSION['answer'] = "<div class='w_warning'><div class='info_okk_text'>Запрос не обработан! Вы отказались принимать условия политики конфиденциальности на сайте. К сожалению, мы не сможем воспользоваться Вашими данными для обработки заказа.</div></div>"; }
		        redirect('');		
		}
    break;
    
    case('sitemap'):
        // регистрация
    break;
  
    case('mains'):
        // главная		
		$option_name = options('main', 'site_name');
		$option_desc = options('main', 'site_description');
		$option_key = options('main', 'site_keywords');
    break;
    
    case('search'):
        // параметры для навигации
        $perpage = 24; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
		
        // поиск
		if($_GET["search"]){
			
		    $count_search = count_search(); // общее кол-во товаров
			$count_rows = count($count_search); // общее кол-во товаров
            $pages_count = ceil($count_rows / $perpage); // кол-во страниц
            if(!$pages_count) $pages_count = 1; // минимум 1 страница
            if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
            $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
		
            $result_search = search($start_pos, $perpage);
        }
    break;
    
    case('filter'):
        // выбор по параметрам
        $startprice = (int)$_GET['startprice'];
        $endprice = (int)$_GET['endprice'];
        $brand = array();
        
        if($_GET['brand']){
            foreach($_GET['brand'] as $value){
                $value = (int)$value;
                $brand[$value] = $value;
            }
        }
        if($brand){
            $category = implode(',', $brand);
        }
        $products = filter($category, $startprice, $endprice);
    break;
    
    case('product'):
        // отдельный товар
        $goods_id = $mod_id;
        if($goods_id){
            $goods = get_goods($goods_id);
            if($goods) $brand_name = brand_name($goods['goods_brandid']); // хлебные крошки
			$count_otzyvy = count_otzyvy($goods_id);
        }
    break;
	
	case('sales_mail'):
    break;
  
    case('uslugi'):
    break;  
    case('usluga-shinomontazha'):
    break;  
    case('usluga-shipovki'):
    break;  
    case('usluga-dostavki'):
    break;  
    case('contacts'):
    break;
    case('site'):
    break;
    case('action_ajax_form'):
    break;	
    case('vsetipsize'):
    break;
    case('vsemarka'):
    break;
    case('catalogs'):
    break;
    case('technics'):
        $id_tech = $mod_id;
        $technics = get_technics($id_tech);
    break;
    case('tech'):
         $tech_id = $_GET['tech_id'];      
    break;
  
  
    case('razdel'):
    $categories = get_cat();
   
  // товары категории
        $alt = $_GET['alt'];
        $marka = $_GET['marka'];
        $sqlc = "SELECT*FROM brands WHERE alt_cat = '$alt'";
        $resc = mysql_query($sqlc);
        $rc = mysql_fetch_array($resc);
        $category = $rc["brand_id"];
        $tip = $rc["tip"];
  
         // ID дочерних категорий
	    $ids = cats_id($categories, $category);
	    $ids = !$ids ? $category : rtrim($ids, ",");
  
        // хлебные крошки
	    // return true (array not empty) || return false
	    $breadcrumbs_array = breadcrumbs($categories, $category);
	
	    if($breadcrumbs_array){

		$breadcrumbs = "<a href='/'>Главная</a> / ";
		foreach($breadcrumbs_array as $alt_cat => $titles){
          $breadcrumbs .= "<a href='/cat_{$alt_cat}.html'>{$titles} {$marka}</a> / ";
		}
		$breadcrumbs = rtrim($breadcrumbs, " / ");
		$breadcrumbs = preg_replace("#(.+)?<a.+>(.+)</a>$#", "$1<span>$2</span>", $breadcrumbs);

	    }else{
		$breadcrumbs = "<a href='/'>Главная</a> / Прайс товаров";
	    }
        
        /* =====Сортировка===== */
        // массив параметров сортировки
        // ключи - то, что передаем GET-параметром
        // значения - то, что показываем пользователю и часть SQL-запроса, который передаем в модель
        $order_p = array(
                        'pricea' => array('от дешевых к дорогим', 'price ASC'),
                        'priced' => array('от дорогих к дешевым', 'price DESC'),
                        'datea' => array('по дате добавления - к последним', 'date ASC'),
                        'dated' => array('по дате добавления - с последних', 'date DESC'),
                        'namea' => array('от А до Я', 'name ASC'),
                        'named' => array('от Я до А', 'name DESC')
                        );
        $order_get = clear($_GET['order']); // получаем возможный параметр сортировки
        if(array_key_exists($order_get, $order_p)){
            $order = $order_p[$order_get][0];
            $order_db = $order_p[$order_get][1];
        }else{
            // по умолчанию сортировка по первому элементу массива order_p
            $order = $order_p['namea'][0];
            $order_db = $order_p['namea'][1];
        }
        /* =====Сортировка===== */
        
        // параметры для навигации
        $perpage = PERPAGE; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_goods_razdel = count_goods_razdel($marka, $ids); // общее кол-во товаров
        $pages_count = ceil($count_goods_razdel / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $products = products_razdel($marka, $ids, $order_db, $start_pos, $perpage); // получаем массив из модели
    break;  
  
  
    default:
        // если из адресной строки получено имя несуществующего вида
        $view = 'mains';

}

// подключени вида
require_once TEMPLATE.'index.php';
