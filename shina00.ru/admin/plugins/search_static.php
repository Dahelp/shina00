<?php

switch($plag){
	case('search_static'):
	    $search_static = search_static();
    break;
	
	case('search_static_vse'):
	    $search_static = search_static_vse();
    break;
	
	case('search_info'):
	    $search_name = $_GET['search_name'];
	    $search_info = search_info($search_name);
    break;

}

?>