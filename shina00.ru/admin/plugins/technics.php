<?php

switch($plag){
	case('technics_category'):
		if($_GET["category"]) { $category = $_GET["category"]; }
		if($_GET["tip_technics"]) { $tip_technics = $_GET["tip_technics"]; }
		if($_GET["name_technics"]) { $name_technics = $_GET["name_technics"]; }
	    // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_technics($category, $tip_technics, $name_technics); // общее кол-во новостей
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса

		$technics = technics($category, $tip_technics, $name_technics, $start_pos, $perpage);

    break;
	
	case('technics'):
			
    break;
	
	case('add_technics'):
	    if($_POST){
            if(add_technics()) redirect('?plag=technics');
                else redirect();
        }	
    break;
	
	case('edit_technics'):
        // редактирование протектора
        $id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
		// если есть базовая картинка
        if($technics['img_tech'] != ""){
            $baseimg = '<img class="delimg_tech" rel="0" width="48" src="' .TECHNICSIMG.$technics['img_tech']. '" alt="' .$technics['img_tech']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
		
        if($_POST){
            if(edit_technics($id_tech)) redirect('?plag=technics');
                else redirect();
        }
    break;
	
	case('technics_shina'):
		$id_tech = (int)$_GET['id_tech'];
	    // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_technics_shina($id_tech); // общее кол-во
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
	
        $technics_shina = technics_shina($id_tech, $start_pos, $perpage);	
    break;
	
	case('technics_filter'):
		$id_tech = (int)$_GET['id_tech'];
	    // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_technics_filter($id_tech); // общее кол-во
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
	
        $technics_filter = technics_filter($id_tech, $start_pos, $perpage);	
    break;
	
	case('technics_disk'):
		$id_tech = (int)$_GET['id_tech'];
	    // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_technics_disk($id_tech); // общее кол-во
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
	
        $technics_disk = technics_disk($id_tech, $start_pos, $perpage);	
    break;
	
	case('technics_engine'):
		$id_tech = (int)$_GET['id_tech'];
	    // параметры для навигации
        $perpage = 20; // кол-во статей на страницу
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_technics_engine($id_tech); // общее кол-во
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
	
        $technics_engine = technics_engine($id_tech, $start_pos, $perpage);	
		
		$mod = $_GET["mod"];
		if($mod == "delete") {
			$id_engfil = $_GET["id_engfil"];	
			$sql = mysql_query("DELETE FROM technics_engine_filters WHERE `id_engfil` = '$id_engfil'");   
			redirect("?plag=technics_engine&id_tech=".$_GET['id_tech']."");   
		}
    break;
	
	case('add_technics_shina'):
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
	    if($_POST){
            if(add_technics_shina($id_tech)) redirect('?plag=technics');
                else redirect();
        }	
    break;
	
	case('add_technics_filter'):
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
	
	    if($_POST){
            if(add_technics_filter($id_tech)) redirect('?plag=technics');
                else redirect();
        }	
    break;
	
	case('add_technics_disk'):
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
	    if($_POST){
            if(add_technics_disk($id_tech)) redirect('?plag=technics');
                else redirect();
        }	
    break;
	
	case('add_technics_engine'):
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
	    if($_POST){
            if(add_technics_engine($id_tech)) redirect('?plag=technics');
                else redirect();
        }	
    break;
	
	case('edit_technics_shina'):
        // редактирование протектора
        $id_ts = (int)$_GET['id_ts'];
        $technics_shina = get_technics_shina($id_ts);
		
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
        if($_POST){
            if(edit_technics_shina($id_ts, $id_tech)) redirect("?plag=technics_shina&id_tech=".$id_tech."");
                else redirect();
        }
    break;
	
	case('edit_technics_filter'):
        // редактирование протектора
        $id_tf = (int)$_GET['id_tf'];
        $technics_filter = get_technics_filter($id_tf);
		
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
        if($_POST){
            if(edit_technics_filter($id_tf, $id_tech)) redirect("?plag=technics_filter&id_tech=".$id_tech."");
                else redirect();
        }
    break;
	
	case('edit_technics_disk'):
        // редактирование протектора
        $id_td = (int)$_GET['id_td'];
        $technics_disk = get_technics_disk($id_td);
		
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);

        if($_POST){
            if(edit_technics_disk($id_td, $id_tech)) redirect("?plag=technics_disk&id_tech=".$id_tech."");
                else redirect();
        }
    break;
	
	case('edit_technics_engine'):
        // редактирование протектора
        $id_eng = (int)$_GET['id_eng'];
        $technics_engine = get_technics_engine($id_eng);
		
		$id_tech = (int)$_GET['id_tech'];
        $technics = get_technics($id_tech);
		
        if($_POST){
            if(edit_technics_engine($id_eng, $id_tech)) redirect("?plag=technics_engine&id_tech=".$id_tech."");
                else redirect();
        }
    break;
}

?>