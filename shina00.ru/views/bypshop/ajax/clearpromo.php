<?php session_start();

	// запрет прямого обращения
	define('BYPSHOP', TRUE);	
	
	// подключение файла конфигурации
	require_once '../../../config.php';

	// подключение контроллера
	require_once 'functions.php';
	
	unset($_SESSION['promocart']);
		
	clearpromoItem();
	
    if(isAjax()){
		loadView('cart_table');
	}
	
	?>