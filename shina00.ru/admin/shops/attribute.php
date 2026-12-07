<?php

switch($shop){
case('add_attribute'):
	        if($_POST){
            if(add_attribute()) redirect('?shop=attribute');
                else redirect();
        }
    break;
	
	case('edit_attribute'):
	  // редактирование атрибута
        $attribute_id = (int)$_GET['attribute_id'];
        $get_attribut = get_attribut($attribute_id);

        if($_POST){
            if(edit_attribute($attribute_id)) redirect('?shop=attribute');
                else redirect();
        }
    break;
	
	case('attribute'):
	   $attributs = attributs();	   
    break;

}

?>