<?php session_start();
	
	// запрет прямого обращения
	define('BYPSHOP', TRUE);	
	
	// подключение файла конфигурации
	require_once '../../../config.php';
	
	// подключение контроллера
	require_once 'functions.php';
	
	$id = !empty($_GET['id']) ? (int)$_GET['id'] : null;
	$qty = !empty($_GET['qty']) ? (int)$_GET['qty'] : null;
	$max = !empty($_GET['max']) ? (int)$_GET['max'] : null;
	
	addtocart($id, $qty, $max);		

	$_SESSION['total_sum'] = total_sum($_SESSION['cart']);
	
	//кол-во товара в корзине + защита от ввода несуществующего ID товара
	total_quantity();		
	
	if(isAjax()){
		loadView('cart_modal');
	}
		
		
?>