<?php

switch($shop){
    case('brands'):
	    $cat = catalog();
    break;
    
    case('add_brand'):
        if($_POST){
            if(add_brand()) redirect('?shop=brands');
                else redirect();
        }
    break;
    
    case('edit_brand'):
                // редактирование страницы
        $brand_id = (int)$_GET['brand_id'];
        $brand = get_brand($brand_id);
        // если есть базовая картинка
        if($brand['img_cat'] != ""){
            $baseimg = '<img class="delimg_brands" rel="0" width="100" src="'.BRANDIMG.$brand['img_cat']. '" alt="' .$brand['img_cat']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
        if($_POST){
            if(edit_brand($brand_id)) redirect('?shop=brands');
                else redirect();
        }
    break;

}

?>