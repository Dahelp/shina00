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
 Файл: edit_technics_engine.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование двигателя к технике
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Двигатели к технике</h1></div>
    <div class="admin_mn">
        <a href="?plag=technics" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['edit_technics_engine']['res'])){
    echo $_SESSION['edit_technics_engine']['res'];
    unset($_SESSION['edit_technics_engine']);
}


?>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование двигателя к технике: <font style="color:#01b6af"><?=$technics["tip_technics"]?> <?=$technics["name_technics"]?> <?=$technics["model_technics"]?></font></span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Тип техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="tip_technics" value="<?=$technics["tip_technics"]?>" placeholder="Минипогрузчик" disabled="" /></div>
			<div class="cont_td_1">Марка техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_technics" value="<?=$technics["name_technics"]?>" placeholder="Bobcat" disabled="" /></div>
			<div class="cont_td_1">Модель техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="model_technics" value="<?=$technics["model_technics"]?>" placeholder="S130" disabled="" /></div>
			<div class="cont_td_1">Двигатель:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_engine" placeholder="10-16.5" value="<?=$technics_engine["name_engine"]?>" /></div>
        </div>
</div>
      <div class="cont_btn">	
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>