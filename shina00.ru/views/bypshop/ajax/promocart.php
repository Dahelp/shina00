<?php session_start();

	// запрет прямого обращения
	define('BYPSHOP', TRUE);	
	
	// подключение файла конфигурации
	require_once '../../../config.php';
	
	// подключение контроллера
	require_once 'functions.php';

	$val = !empty($_GET['val']) ? $_GET['val'] : null;
	
	if($val){
        promocartItem($val);			
    }
	if(isAjax()){
		loadView('cart_table');
	}
	
		
?>