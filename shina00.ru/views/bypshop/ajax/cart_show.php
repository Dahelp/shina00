<?php session_start();
	// подключение контроллера
	require_once 'functions.php';	
	
	if(isAjax()){
		loadView('cart_modal');
	}
	redirect();
?>