<?php
/*
=====================================================
 BYPCMS - Система управления сайтом
-----------------------------------------------------
 http://www.bypcms.ru/
-----------------------------------------------------
 Copyright (c) 2011
=====================================================
 Данный код защищен авторскими правами
=====================================================
 Файл: import_cross.php
-----------------------------------------------------
 Назначение: админпанель -> Импорт кросс номеров
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>

<div class="admin_options">
    <div class="admin_h1"><h1>Кроссы</h1></div>
    <div class="admin_mn">
	    <a href="?plag=config_cross" class="btn btn-conf" data-tooltip="Настройки"><i class="fa fa-cogs" aria-hidden="true"></i></a>
	    <a href="?plag=import_cross" class="btn btn-add-cat" data-tooltip="Импорт"><i class="fa fa-plus-square" aria-hidden="true"></i></a>
        <a href="?plag=cross" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_cross" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>		
	</div>
</div>

<?php

if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}

echo "<form action=\"\" method=\"post\" enctype=\"multipart/form-data\">
  <div class=\"cont_table\">
    <div class=\"cont_th\"><span>Параметры импорта:</span></div>
       <div class=\"cont_tr\">
	        <div class=\"cont_td_1\">URL-файл:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"text\" name=\"url_file\" placeholder=\"Укажите URL путь к файлу\"/></div>";
        

echo "</div></div>
        <div class=\"cont_btn\">	
	         <input type=\"submit\" name=\"imports\" class=\"btn-success\" value=\"Импортировать\">
        </div>

</form>";

?>