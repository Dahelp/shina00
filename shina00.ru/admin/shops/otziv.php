<?php

switch($shop){
    	case('otziv'):
	    // параметры для навигации
        $perpage = 20; // кол-во товаров на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_otziv(); // общее кол-во новостей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
		
        $otzivs = otzivs($start_pos, $perpage);	
    break;
	
	case('add_otziv'):
        if($_POST){
            if(add_otziv()) redirect('?shop=otziv');
                else redirect();
        }	
    break;
	
	case('edit_otziv'):
	    $otziv_id = (int)$_GET['otziv_id'];
        $get_otziv = get_otziv($otziv_id);

        if($_POST){
            if(edit_otziv($otziv_id)) redirect('?shop=otziv');
                else redirect();
        }		
    break;

}

?>