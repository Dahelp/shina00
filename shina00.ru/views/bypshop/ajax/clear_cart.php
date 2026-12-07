<?php session_start();

	// подключение контроллера
	require_once 'functions.php';
		
	unset($_SESSION['cart']);
	unset($_SESSION['cart.qty']);
	unset($_SESSION['cart.sum']);
	unset($_SESSION['total_weight']);
	unset($_SESSION['total_volume']);
	unset($_SESSION['total_skidka']);
	unset($_SESSION['cart.currency']);
	unset($_SESSION['total_quantity']);
	unset($_SESSION['total_sum']);
	
	if(isAjax()){
		loadView('cart_modal');
	}
	
	

?>