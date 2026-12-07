<?php

// запрет прямого обращения
define('BYPSHOP', TRUE);

session_start();

if($_GET['do'] == "logout"){
    unset($_SESSION['auth']);
}

if(!$_SESSION['auth']['admin']){
   // подключение авторизации
   include $_SERVER['DOCUMENT_ROOT'].'/admin/auth/index.php';
}

// подключение файла конфигурации
require_once '../config.php';

// подключение файла настроек
require_once '../setting.php';

// подключение файла функций пользовательской части
require_once '../functions/functions.php';


$files = scandir("".FUNCTIONS."");
foreach($files as $file) { 
  if(!is_dir('./' . $file)) {
	  include ("functions/".$file."");	  
  }
}

// загрузка картинок AjaxUpload
if($_POST['id']){
    $id = (int)$_POST['id'];
    upload_gallery_news_img($id);
}

// удаление картинок
if($_POST['img_article']){
    $res = del_img_article();
    exit($res);
}

// удаление картинок
if($_POST['img_news']){
    $res = del_img_news();
    exit($res);
}

// сортировка страниц
if($_POST['sortable']) {
	
	$result = sort_pages($_POST['sortable']);
	if(!$result) {
		exit(FALSE);
	}
	
	exit(json_encode($result));
}

//сортировка ссылок
if($_POST['sort_link']) {
	
	//проверяем есть ли идентификатор информера к которому принадлежат ссылки
	if(array_key_exists('parent',$_POST)) {
		$parent = $_POST['parent'];
		unset($_POST['parent']);
	}
	else {
		exit(FALSE);
	}
	
	$result = sort_links($_POST['sort_link'],$parent);
	if(!$result) {
		exit(FALSE);
	}
	exit(json_encode($result));
}

//сортировка информеров
if($_POST['sort_inf']) {
	
	$result = sort_informers($_POST['sort_inf'],$parent);
	if(!$result) {
		exit(FALSE);
	}
	exit(TRUE);
}

// получение динамичной части шаблона #content
$view = empty($_GET['view']) ? 'pages' : $_GET['view']; // basecms
$plag = empty($_GET['plag']) ? 'pages' : $_GET['plag']; // plugins
$shop = empty($_GET['shop']) ? 'pages' : $_GET['shop']; // shops



if($_GET['plag']!="") { 

$plugins = scandir("".PLUGINS."");
    foreach($plugins as $plugin) { 
    if(!is_dir('./' . $plugin)) {
	  include ("plugins/".$plugin."");
    }
    }

}

if($_GET['shop']!="") { 

$shops = scandir("".SHOPS."");
    foreach($shops as $shopl) { 
    if(!is_dir('./' . $shopl)) {
	  include ("shops/".$shopl."");
    }
    }

}

if($_GET['view']!="") { 
switch($view){
	
	case('update'):
	//обновление скрипта
	break;
	
	case('options'):
        // настройки
    break;		
	
	case('pages'):
        // страницы
        $pages_admin = pages_admin();        
    break;
    
    case('edit_page'):
        // редактирование страницы
        $page_id = (int)$_GET['page_id'];
        $get_page = get_page($page_id);
        
        if($_POST){
            if(edit_page($page_id)) redirect('?view=pages');
                else redirect();
        }
    break;
    
    case('add_page'):
        if($_POST){
            if(add_page()) redirect('?view=pages');
                else redirect();
        }
    break;
    
    case('news'):
        // все новости (архив новостей)
        // параметры для навигации
        $perpage = 20; // кол-во товаров на страницу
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
    
    case('add_news'):
        if($_POST){
            if(add_news()) redirect('?view=news');
                else redirect();
        }
    break;
    
    case('edit_news'):
        $news_id = (int)$_GET['news_id'];
        $get_news = get_news($news_id);
		
		// если есть базовая картинка
        if($get_news['img'] != ""){
            $baseimg = '<img class="delimg_news" rel="0" width="48" src="' .NEWSIMG.$get_news['img']. '" alt="' .$get_news['img']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
		
		// если есть картинки галереи
        $imgslide = "";
        if($get_news['img_slide']){
            $images = explode("|", $get_news['img_slide']);
            foreach($images as $img){
                $imgslide .= "<img class='delimg' rel='1' alt='{$img}' src='" .GALLERYNEWSIMG. "thumbs/{$img}'>";
            }
        }
		
        if($_POST){
            if(edit_news($news_id)) redirect('?view=news');
                else redirect();
        }
    break;
    
    case('add_link'):
        $informer_id = (int)$_GET['informer_id'];
        $informers = get_informers(); // список информеров
        if($_POST){
            if(add_link()) redirect('?view=informers');
                else redirect();
        }
    break;
    
    case('edit_link'):
        $link_id = (int)$_GET['link_id'];
        $informers = get_informers(); // список информеров
        $get_link = get_link($link_id);
        if($_POST){
            if(edit_link($link_id)) redirect('?view=informers');
                else redirect();
        }
    break;	
	    
    case('informers'):
        // информеры
        $informers = informer();
    break;
	
    
    case('del_link'): // Не удалять
        $link_id = (int)$_GET['link_id'];
        del_link($link_id);
        redirect();
    break;
    
    case('add_informer'):
        if($_POST){
            if(add_informer()) redirect('?view=informers');
                else redirect();
        }
    break;
    
    case('del_informer'): // Не удалять
        $informer_id = (int)$_GET['informer_id'];
        del_informer($informer_id);
        redirect();
    break;
    
    case('edit_informer'):
        $informer_id = (int)$_GET['informer_id'];
        $get_informer = get_informer($informer_id);
        if($_POST){
            if(edit_informer($informer_id)) redirect('?view=informers');
                else redirect();
        }
    break;    
    
    case('add_article'):
        // добавить статью
          if($_POST){
            if(add_article()) redirect('?view=articles');
                else redirect();
        }
    break;
  
    case('edit_article'):
        // редактирование статьи
        $article_id = (int)$_GET['article_id'];
        $articles = get_article($article_id);
		
		// если есть базовая картинка
        if($articles['img'] != ""){
            $baseimg = '<img class="delimg_article" rel="0" width="48" src="' .ARTICLESIMG.$articles['img']. '" alt="' .$articles['img']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
		
        if($_POST){
            if(edit_article($article_id)) redirect('?view=articles');
                else redirect();
        }
    break;
  
   case('articles'):
        // все статьи
        // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
		if($_SESSION['auth']['role'] == "3"){			
			$count_rows = count_articles($hide); // общее кол-во новостей
		}else{
			$hide = "show";
			$count_rows = count_articles($hide); // общее кол-во новостей
		}
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        if($_SESSION['auth']['role'] == "3"){			
			$articles = get_articles($hide, $start_pos, $perpage);
		}else{
			$hide = "show";
			$articles = get_articles($hide, $start_pos, $perpage);
		}
        
    break;    

	case('config_user'):
		if($_SESSION['auth']['role'] == "3"){}
		else { redirect('?view=users'); }
	break;
	
	case('users'):
        // параметры для навигации
        $perpage = 20; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_users(); // общее кол-во пользователей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $users = get_users($start_pos, $perpage);
    break;
    
    case('add_user'):
        $roles = get_roles();
        if($_POST){
            if(add_user()) redirect("?view=users");
                else redirect();
        }
    break;
    
    case('edit_user'):
        $user_id = (int)$_GET['user_id'];
        $get_user = get_user($user_id);
        $roles = get_roles();
        if($_POST){
            if(edit_user($user_id)) redirect("?view=users");
                else redirect();
        }
    break;
	
   
    default:
    // если из адресной строки получено имя несуществующего вида
    $view = 'pages';
    $pages = pages();  
}
}

// HEADER
include ADMIN_TEMPLATE.'header.php';

// CONTENT
if($_GET['view']!="") { include ADMIN_TEMPLATE.$view.'.php'; }
if($_GET['plag']!="") { include ADMIN_TEMPLATE.$plag.'.php'; }
if($_GET['shop']!="") { include ADMIN_TEMPLATE.$shop.'.php'; }

// FOOTER
include ADMIN_TEMPLATE.'footer.php';

?>