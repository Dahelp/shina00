<?php

switch($plag){
	
	case('search_cross'):
    break;
	
	case('add_cross'):
	    $num_cross = num_cross();
	    if($_POST){
            if(add_cross()) redirect('?plag=cross');
                else redirect();
        }
    break;
	
	case('cross'):
	
	// все статьи
        // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_cross(); // общее кол-во новостей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        
        $crosses = get_crosses($start_pos, $perpage);		
	    
    break;
	
	case('edit_cross'):
	
	// редактирование кросс номера
        $cross_id = (int)$_GET['cross_id'];
        $cross = get_cross($cross_id);
		
        if($_POST){
            if(edit_cross($cross_id)) redirect('?plag=cross');
                else redirect();
        }
	    
    break;
	
	case('import_cross'):
		
		if($_POST){		
                if(import_cross_xml()) redirect('?plag=cross');
                else redirect();
        }
    break;
	
	case('config_cross'):		
        $config_cross = config_cross();
    break;
	
}

?>