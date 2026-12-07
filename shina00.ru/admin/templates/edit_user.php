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
 Файл: edit_user.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование пользователя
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
if(isset($_SESSION['edit_user']['res'])){
    echo $_SESSION['edit_user']['res'];
    unset($_SESSION['edit_user']['res']);
}
?>
<form action="" method="post">
  <div class="cont_table">
    <div class="cont_th"><span>Управление пользователем ID <?=$get_user['customer_id']?></span></div>
        <div class="cont_tr">
		    <div class="cont_td_1">Имя:</div><div class="cont_td_2"><input class="form-control" type="text" name="name" value="<?=htmlspecialchars($get_user['name'])?>" /></div>
            <div class="cont_td_1">Логин:</div><div class="cont_td_2">
            <?php if($_SESSION['auth']['role'] == "3"): // если редактируется не свой профиль ?>
                    <input class="form-control" type="text" name="login" value="<?=htmlspecialchars($get_user['login'])?>" />
            <?php else: // если не админ ?>
                    <input class="form-control" type="text" name="login" value="<?=htmlspecialchars($get_user['login'])?>" disabled="" /> <span class="small">Собственный логин изменить нельзя</span>
            <?php endif; ?>
            </div>
            <div class="cont_td_1">Новый пароль:</div><div class="cont_td_2"><input class="form-control" type="text" name="password" /></div>
            <div class="cont_td_1">Email:</div><div class="cont_td_2"><input class="form-control" type="text" name="email" value="<?=htmlspecialchars($get_user['email'])?>" /></div>
			<div class="cont_td_1">Телефон:</div><div class="cont_td_2"><input class="form-control js-phone phonez" type="text" name="telefon" value="<?=htmlspecialchars($get_user['telefon'])?>" /></div>
            <div class="cont_td_1">Статус активности:</div><div class="cont_td_2">
			  <select name="subscription">
				<?php if($get_user['hide']=="show") { $hide = "Активный"; $hide_show = "show"; }
						if($get_user['hide']=="hide") { $hide = "Не активный"; $hide_show = "hide"; }
					?>
				 <option value="<?=$hide_show?>" /><?=$hide?></option>
				 <option value="" />------------</option>
			     <option value="show" />Активный</option>
				 <option value="hide" />Не активный</option>
			</select></div>
            
            <?php if($_SESSION['auth']['role'] == "3"): // если редактируется не свой профиль ?>   
            <div class="cont_td_1">Роль пользователя:</div><div class="cont_td_2">
            <?php if($roles): ?>
            <select name="id_role" class="select_role">
                <?php foreach($roles as $item): ?>
                    <option <?php if($item['id_role'] == $get_user['id_role']) echo "selected" ?> value="<?=$item['id_role']?>"><?=$item['name_role']?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>
            </div>        
           <?php endif; ?>
		</div>
    </div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>