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
 Файл: edit_technics_filter.php
-----------------------------------------------------
 Назначение: админпанель -> Редактирование фильтра на технику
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
if(isset($_SESSION['edit_technics_filter']['res'])){
    echo $_SESSION['edit_technics_filter']['res'];
    unset($_SESSION['edit_technics_filter']);
}


?>
<?php if($technics_filter["id_cross"] !="0") { $checked_b1 = " checked"; $display_b1 = "block"; }else{ $checked_b1 = ""; $display_b1 = "none";} ?>
<?php if($technics_filter["name_cross"] !="") { $checked_b2 = " checked"; $display_b2 = "block"; }else{ $checked_b2 = ""; $display_b2 = "none";} ?>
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
            document.getElementById("Block1").style.display="<?=$display_b1?>";
            document.getElementById("Block2").style.display='<?=$display_b2?>';
        }
         
}
</script>
<form action="" method="post">
<div class="cont_table">
    <div class="cont_th"><span>Редактирование фильтра на технику: <font style="color:#01b6af"><?=$technics["tip_technics"]?> <?=$technics["name_technics"]?> <?=$technics["model_technics"]?></font></span></div>
        <div class="cont_tr">
			<div class="cont_td_1">Тип техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="tip_technics" value="<?=$technics["tip_technics"]?>" placeholder="Минипогрузчик" disabled="" /></div>
			<div class="cont_td_1">Марка техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_technics" value="<?=$technics["name_technics"]?>" placeholder="Bobcat" disabled="" /></div>
			<div class="cont_td_1">Модель техники:</div><div class="cont_td_2"><input class="form-control" type="text" name="model_technics" value="<?=$technics["model_technics"]?>" placeholder="S130" disabled="" /></div>
			<div class="cont_td_1">Настройки:</div>
			<div class="cont_td_2">
				<input id="actSelect" type="radio" name="actSelect" value="1"<?=$checked_b1?> aria-required="true" onChange="Selected(this)" /> ID фильтра
				<input id="actSelect" type="radio" name="actSelect" value="2"<?=$checked_b2?> aria-required="true" onChange="Selected(this)" /> Номер Фильтра
			</div>		
			<div id='Block1' style='display: <?=$display_b1?>;'>			
				<div class="cont_td_1">ID фильтра:</div><div class="cont_td_2"><input class="form-control" type="text" name="id_cross" placeholder="ID фильтра" value= "<?=$technics_filter["id_cross"]?>" /></div>
			</div>
			<div id='Block2' style='display: <?=$display_b2?>;'>			
				<div class="cont_td_1">Номер Фильтра:</div><div class="cont_td_2"><input class="form-control" type="text" name="name_cross" placeholder="Номер Фильтра" value= "<?=$technics_filter["name_cross"]?>" /></div>
				<div class="cont_td_1">Категория Фильтра:</div>
				<div class="cont_td_2">
					<select name="id_brand">
						<?php
							$sqlbr = mysql_query("SELECT brand_name, brand_id FROM brands WHERE brand_id = '".$technics_filter["id_brand"]."'"); 
							$rbr = mysql_fetch_array($sqlbr);
							echo "<option value=\"".$rbr["brand_id"]."\">".$rbr["brand_name"]."</option>";
						?>
						<option value="">-------------------</option>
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
	         <input type="submit" class="btn-success" value="Сохранить">
      </div>

</form>