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
 Файл: config_cross.php
-----------------------------------------------------
 Назначение: админпанель -> Настройки кросс-номеров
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

$option = $_POST['option'];

if($option) {

    foreach ($_POST['altname'] as $altname => $attribute) {  

	mysql_query("UPDATE options SET `znachenie` = '".$attribute[znachenie]."'  WHERE `alt_name` = '".$attribute[alt_name]."'");

    }
    echo "<div class='info_okk'><div class='info_okk_text'>Настройки сохранены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=config_cross\">"; 
} 

$sqlop = "SELECT*FROM options WHERE tip = 'cross'";
$resop = mysql_query($sqlop);
$op = mysql_num_rows($resop);

if($op > 0) {
  
  echo "<form action=\"?plag=config_cross\" method=\"post\">
  <div class=\"cont_table\">
    <div class=\"cont_th\"><span>Основные настройки:</span></div>
       <div class=\"cont_tr\">";
  
  for($i=0; $i < $op; $i++) {
    $p = mysql_fetch_array($resop);
    $name_op = $p["name_op"];
    $znachenie = $p["znachenie"];
	$placeholder = $p["placeholder"];
    $alt_name = $p["alt_name"]; 
    $option_id = $p["option_id"]; 
	    if($znachenie == "Да" or $znachenie == "Нет") {
			echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\">
			        <input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" />
				    <select name=\"altname[$option_id][znachenie]\">
					    <option value=\"$znachenie\">$znachenie</option>
						<option value=\"\">----</option>
					    <option value=\"Да\">Да</option>
						<option value=\"Нет\">Нет</option>
					</select>
				</div>";
		} else {
            echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\" /></div>";
        }
    }

        echo "</div></div>
        <div class=\"cont_btn2\">	
	         <input type=\"submit\" name=\"option\" class=\"btn-success\" value=\"Сохранить\">
        </div>
	
</form>";
} ?>