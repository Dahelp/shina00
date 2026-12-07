<?php

switch($shop){
	
    case('import_products'):
	
	    $format = $_POST["format"];
	    $category = $_POST["category"];
		
		if($_POST){
			if($format == "xml") {    
		
                    if(import_products_xml($category)) redirect('?shop=import_products');
                    else redirect();

			}
        }	
		
    break;

}

?>