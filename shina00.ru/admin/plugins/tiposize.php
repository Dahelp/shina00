<?php

switch($plag){
	case('tiposize'):
	    // параметры для навигации
        $perpage = 20; // кол-во на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_tiposizes(); // общее кол-во новостей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса		
        $tiposizes = tiposizes($start_pos, $perpage);
		
		if($page==1){$_SESSION['page'] = "";}else{$_SESSION['page'] = "$page";}		
    break;
	
	case('add_tiposize'):
	    if($_POST){
            if(add_tiposize()) redirect('?plag=tiposize');
                else redirect();
        }	
    break;
	
	case('edit_tiposize'):
        // редактирование протектора
        $size_id = (int)$_GET['size_id'];
        $tiposize = get_tiposizes($size_id);		

		if($_POST){
			if($_SESSION['page']!=""){ $pstr = "&page=".$_SESSION['page'].""; }
            if(edit_tiposize($size_id)) redirect("?plag=tiposize$pstr");
                else redirect();
		    unset($_SESSION['page']);
			session_unset();
        }
		
    break;
	
	case('config_tiposize'):
	break;
}

?>