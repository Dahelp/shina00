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
 Файл: config_user.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить пользователя
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Пользователи</h1></div>
    <div class="admin_mn">
		<?php if($_SESSION['auth']['role'] == "3"): // доступно только для старшего админа ?>
			<a href="?view=config_user" class="btn btn-conf" data-tooltip="Настройки"><i class="fa fa-cogs" aria-hidden="true"></i></a>
		<?php endif; ?>
        <a href="?view=users" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_user" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>