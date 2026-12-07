<?php

if($_SERVER['REQUEST_URI'] == "/index.php") {
	header( "Location: /", TRUE, 301 );
	exit();
}
$ind = substr($_SERVER['REQUEST_URI'], "0",11);
if($ind == "/index.php/"){
	header( "Location: /", TRUE, 301 );
	exit();
}

// запрет прямого обращения
define('BYPSHOP', TRUE);

// подключение файла конфигурации
require_once 'config.php';

// подключение файла конфигурации
require_once 'setting.php';

// подключение контроллера
require_once CONTROLLER;
