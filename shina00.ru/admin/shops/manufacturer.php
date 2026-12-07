<?php

switch($shop){
    case('add_manufacturer'):
	    if($_POST){
            if(add_manufacturer()) redirect('?shop=manufacturer');
                else redirect();
        }
    break;
	
	case('manufacturer'):
	    $manufacturer = manufacturer();
    break;
	
	case('edit_manufacturer'):
	    // редактирование страницы
        $manufacturer_id = (int)$_GET['manufacturer_id'];
        $get_manufacturer = get_manufacturer($manufacturer_id);
        // если есть базовая картинка        
        if($_POST){
            if(edit_manufacturer($manufacturer_id)) redirect('?shop=manufacturer');
                else redirect();
        }
	break;

}

?>