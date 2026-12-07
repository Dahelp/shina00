<?php

switch($shop){
	
    case('export_products'):
	
	    $format = $_POST["format"];
		$actSelect = $_POST["actSelect"];
		$category = $_POST["category"];
        $article = $_POST["article"];
		$vendor = $_POST["vendor"];
		$name_file = $_POST["name_file"];
	    
		if($_POST){
				if($format == "xml") {				
                    if(export_products_xml($actSelect, $category, $article, $vendor, $name_file)) redirect('?shop=export_products');
                    else redirect();
				}
				if($format == "xls_ys") {
					if(export_products_xls_ys($actSelect, $category, $article, $vendor, $name_file)) redirect('?shop=export_products');
                    else redirect();					
				}
				if($format == "xls_price_opt") {
					if(export_products_xls_price_opt($actSelect, $category, $article, $vendor, $name_file)) redirect('?shop=export_products');
                    else redirect();					
				}
				if($format == "xls_price_roznica") {
					if(export_products_xls_price_roznica($actSelect, $category, $article, $vendor, $name_file)) redirect('?shop=export_products');
                    else redirect();					
				}
		}	
		
    break;

}

?>