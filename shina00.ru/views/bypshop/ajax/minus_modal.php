<?php session_start();
	
	// подключение контроллера
	require_once 'functions.php';

	$id = !empty($_GET['id']) ? $_GET['id'] : null;
	if(isset($_SESSION['cart'][$id])){
		minuscartItem($id);			
	}	
	if(isAjax()){
		loadView('cart_modal');
	}
	
		
?>