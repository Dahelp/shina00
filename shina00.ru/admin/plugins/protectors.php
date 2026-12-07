<?php

switch($plag){
	case('protectors'):
        $protectors = protectors();	
    break;
	
	case('add_protector'):
	    if($_POST){
            if(add_protector()) redirect('?plag=protectors');
                else redirect();
        }	
    break;
	
	case('edit_protector'):
        // редактирование протектора
        $prot_id = (int)$_GET['prot_id'];
        $protectors = get_protectors($prot_id);
		
		// если есть базовая картинка
        if($protectors['prot_img'] != ""){
            $baseimg = '<img class="delimg_prot" rel="0" width="48" src="' .PROTECTORIMG.$protectors['prot_img']. '" alt="' .$protectors['prot_img']. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
		
        if($_POST){
            if(edit_protector($prot_id)) redirect('?plag=protectors');
                else redirect();
        }
    break;

}

?>