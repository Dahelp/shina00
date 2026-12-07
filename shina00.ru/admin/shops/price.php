<?php

$price = prices();

switch($shop){	
	
    case('price'):	
	    // получение массива каталога    
        		
    break;
	
	case('cat'):
        $category = (int)$_GET['category'];
        
        /*pagination*/
        $perpage = 20;
        if(isset($_GET['page'])){
            $page = (int)$_GET['page'];
            if($page < 1) $page = 1;
        }else{
            $page = 1;
        }
        $count_rows = count_rows($category); // общее кол-во товаров
        $pages_count = ceil($count_rows / $perpage); // кол-во страниц
        if(!$pages_count) $pages_count = 1; // минимум 1 страница
        if($page > $pages_count) $page = $pages_count; // если запрошенная страница больше максимума
        $start_pos = ($page - 1) * $perpage; // начальная позиция для запроса
        /*pagination*/
        
        $brand_name = brand_name($category); // хлебные крохи
        $products = products($category, $start_pos, $perpage); // получаем массив из модели
		
		if($page==1){$_SESSION['page'] = "";}else{$_SESSION['page'] = "$page";}
		
    break;
    
    case('add_product'):
       
       $category = (int)$_POST['category'];	   
	   
        if($_POST){
            if(add_product()) redirect("?shop=cat&category=$category");
                else redirect(); 
        }

    break;
  
     case('edit_product'):
        $goods_id = (int)$_GET['goods_id'];
        $get_product = get_product($goods_id);
        $brand_id = $get_product['goods_brandid'];
		$get_prod_desc = get_prod_desc($goods_id);
        $brands_name = brand_name($brand_id); // хлебные крохи
        // если есть базовая картинка
        if($get_product['img'] != ""){
            $baseimg = '<img class="delimg" rel="0" width="48" src="' .PRODUCTIMG.$get_product['img']. '" alt="' .$get_product['img']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
        // если есть картинки галереи
        $imgslide = "";
        if($get_product['img_slide']){
            $images = explode("|", $get_product['img_slide']);
            foreach($images as $img){
                $imgslide .= "<img class='delimg' rel='1' alt='{$img}' src='" .GALLERYIMG. "photos/{$img}'>";
            }
        }

        if($_POST){
			if($_SESSION['page']!=""){ $pstr = "&page=".$_SESSION['page'].""; }
            if(edit_product($goods_id)) redirect("?shop=cat&category=$brand_id$pstr");
                else redirect();
		    unset($_SESSION['page']);
			session_unset();
        } 
    break;
	
	case('add_copy_product'):
		$goods_id = (int)$_GET['goods_id'];
        $get_product = get_product($goods_id);
        $brand_id = $get_product['goods_brandid'];
		$get_prod_desc = get_prod_desc($goods_id);
        $brands_name = brand_name($brand_id); // хлебные крохи
        // если есть базовая картинка
        if($get_product['img'] != ""){
            $baseimg = '<img class="delimg" rel="0" width="48" src="' .PRODUCTIMG.$get_product['img']. '" alt="' .$get_product['img']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
        // если есть картинки галереи
        $imgslide = "";
        if($get_product['img_slide']){
            $images = explode("|", $get_product['img_slide']);
            foreach($images as $img){
                $imgslide .= "<img class='delimg' rel='1' alt='{$img}' src='" .GALLERYIMG. "photos/{$img}'>";
            }
        }

        if($_POST){
			if($_SESSION['page']!=""){ $pstr = "&page=".$_SESSION['page'].""; }
            if(add_copy_product()) redirect("?shop=cat&category=$brand_id$pstr");
                else redirect();
		    unset($_SESSION['page']);
			session_unset();
        }
	break;
	
	case('search'):
	    $search_prod = search_prod();	
    break;

}

?>