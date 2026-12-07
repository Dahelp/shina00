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
 Файл: add_technics_filter.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить фильтр на технику
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Фильтры для техники</h1></div>
    <div class="admin_mn">
        <a href="?plag=technics" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['add_technics_filter']['res'])){
    echo $_SESSION['add_technics_filter']['res'];
    unset($_SESSION['add_technics_filter']);
}
?>
<script>
function Selected(a) {
        var label = a.value;
        if (label==1) {
            document.getElementById("Block1").style.display='block';
            document.getElementById("Block2").style.display='none';             
        } else if (label==2) {
            document.getElementById("Block1").style.display='none';
            document.getElementById("Block2").style.display='block';   
        } else {
            document.getElementById("Block1").style.display='none';
            document.getElementById("Block2").style.display='none';
        }
         
}
</script>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Добавление фильтра на технику: <font style="color:#01b6af"><?=$technics["tip_technics"]?> <?=$technics["name_technics"]?> <?=$technics["model_technics"]?></font></span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Тип техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="tip_technics" value="<?=$technics["tip_technics"]?>" placeholder="Минипогрузчик" disabled="" /></div>
			<div class="cont_td_1">Марка техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_technics" value="<?=$technics["name_technics"]?>" placeholder="Bobcat" disabled="" /></div>
			<div class="cont_td_1">Модель техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="model_technics" value="<?=$technics["model_technics"]?>" placeholder="S130" disabled="" /></div>
			<div class="cont_td_1">Настройки:</div>
			<div class="cont_td_2">
				<input id="actSelect" type="radio" name="actSelect" value="1" aria-required="true" onChange="Selected(this)" /> ID фильтра
				<input id="actSelect" type="radio" name="actSelect" value="2" aria-required="true" onChange="Selected(this)" /> Номер Фильтра
			</div>
		
			<div id='Block1' style='display: none;'>			
				<div class="cont_td_1">ID фильтра:</div><div class="cont_td_2"><input class="form-control" type="text" name="id_cross" placeholder="ID фильтра" /></div>
			</div>
			<div id='Block2' style='display: none;'>			
				<div class="cont_td_1">Номер Фильтра:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_cross" placeholder="Номер Фильтра" /></div>
				<div class="cont_td_1">Категория Фильтра:</div>
				<div class="cont_td_2">
					<select name="id_brand">
						<option value="">Выбрать категорию</option>
						<option value="11">Воздушный фильтр</option>
						<option value="12">Гидравлический фильтр</option>
						<option value="13">Масляный фильтр</option>
						<option value="14">Фильтр охлаждающей жидкости</option>
						<option value="15">Топливный фильтр</option>
						<option value="16">Фильтр кабины</option>
						<option value="17">Фильтр сапуна</option>						
					</select>
				</div>
			</div>
        </div>
</div>
<div class="cont_btn">	
	<input type="submit" class="btn-success" value="Добавить">
</div>

</form>
