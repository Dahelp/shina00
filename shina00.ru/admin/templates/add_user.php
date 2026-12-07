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
 Файл: add_user.php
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

<?php
if(isset($_SESSION['add_user']['res'])){
    echo $_SESSION['add_user']['res'];
}
?>
<form action="" method="post">	
<div class="cont_table">
    <div class="cont_th"><span>Добавление пользователя:</span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">*Имя:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" value="<?=htmlspecialchars($_SESSION['add_user']['name'])?>" /></div>
			<div class="cont_td_1">Фамилия:</div><div class="cont_td_2"><input class="form-control" type="text" name="familiya" value="<?=htmlspecialchars($_SESSION['add_user']['familiya'])?>" /></div>
            <div class="cont_td_1">*Логин:</div><div class="cont_td_2"><input class="form-control" type="text" name="login" value="<?=htmlspecialchars($_SESSION['add_user']['login'])?>" /></div>
            <div class="cont_td_1">*Пароль:</div><div class="cont_td_2"><input class="form-control" type="text" name="password" value="<?=htmlspecialchars($_SESSION['add_user']['password'])?>" /></div>
            <div class="cont_td_1">*Email:</div><div class="cont_td_2"><input class="form-control" type="text" name="email" value="<?=htmlspecialchars($_SESSION['add_user']['email'])?>" /></div>
			<div class="cont_td_1">Телефон:</div><div class="cont_td_2"><input class="form-control js-phone phonez" type="text" name="telefon" value="<?=htmlspecialchars($_SESSION['add_user']['telefon'])?>" /></div>
            <div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
              <select name="subscription">
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			  </select>
            </div>
			<div class="cont_td_1">Роль пользователя:</div><div class="cont_td_2">
            <?php if($roles): ?>
            <select name="id_role" class="select_role">
                <?php foreach($roles as $item): ?>
                    <option <?php if($item['id_role'] == $get_user['id_role']) echo "selected" ?> value="<?=$item['id_role']?>"><?=$item['name_role']?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>
            </div>
	    </div>
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Добавить">
      </div>

</form>
<?php unset($_SESSION['add_user']); ?>
