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
 Файл: nalichie.php
-----------------------------------------------------
 Назначение: админпанель -> Добавить товар на склад
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>

<div class="admin_options">
    <div class="admin_h1"><h1>Основные настройки</h1></div>
    <div class="admin_mn">
        <a href="?view=options" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>

<?php
$option = $_POST['option'];

if($option) {

    foreach ($_POST['altname'] as $altname => $attribute) {  

	mysql_query("UPDATE options SET `znachenie` = '".$attribute[znachenie]."'  WHERE `alt_name` = '".$attribute[alt_name]."'");

    }
    echo "<div class='info_okk'><div class='info_okk_text'>Настройки сохранены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?view=options\">"; 
} 

?>
<form action="?view=options" method="post" enctype="multipart/form-data">
  <div class="cont_table">
    <div class="cont_th"><span>Настройки сайта:</span></div>
	    <div class="prod_tab">
	        <input class="prod_input" id="tab_1" type="radio" name="tab" checked="checked" />
		  	<input class="prod_input" id="tab_2" type="radio" name="tab" />
		  	<input class="prod_input" id="tab_3" type="radio" name="tab" />			
		  	<label for="tab_1" id="tab_l1">Основное настройки</label>
		  	<label for="tab_2" id="tab_l2">Оформление сайта</label>
		  	<label for="tab_3" id="tab_l3">SEO-параметры</label>			
        <div class="cont_tr_add">
			<div id="tab_c1">

<?php $sqlop = "SELECT*FROM options WHERE tip = 'main'";
$resop = mysql_query($sqlop);
$op = mysql_num_rows($resop);

if($op > 0) {
  
  echo "";
  
  for($i=0; $i < $op; $i++) {
    $p = mysql_fetch_array($resop);
    $name_op = $p["name_op"];
    $znachenie = $p["znachenie"]; 
    $alt_name = $p["alt_name"]; 
    $option_id = $p["option_id"];
	$placeholder = $p["placeholder"];
		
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
	}
    elseif($alt_name == "site_telefon"){ 
	    echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control js-phone phonez\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\" /></div>";
	}
	elseif($alt_name == "site_name") { ?>
		<div class="cont_td_1"><?=$name_op?>:</div><div class="cont_td_2"><input class="form-control" type="hidden" name="altname[<?=$option_id?>][alt_name]" value="<?=$alt_name?>" /><input class="form-control form-name <?php $namesimvol = strlen(utf8_decode($znachenie)); if($namesimvol>=5 && $namesimvol<= 71) { echo "brd-green"; } if($namesimvol<=5 OR $namesimvol>= 70) { echo "brd-red"; } ?>" type="text" name="altname[<?=$option_id?>][znachenie]" value="<?=$znachenie?>" /><div data-field="target" class="form-simvol">
			<?php echo strlen(utf8_decode($znachenie)); ?>
		</div></div>
	<?php }
	elseif($alt_name == "site_description") { ?>
		<div class="cont_td_1"><?=$name_op?>:</div><div class="cont_td_2"><input class="form-control" type="hidden" name="altname[<?=$option_id?>][alt_name]" value="<?=$alt_name?>" /><input class="form-control form-name <?php $descriptionsimvol = strlen(utf8_decode($znachenie)); if($descriptionsimvol>=5 && $descriptionsimvol<= 171) { echo "brd-green"; } if($descriptionsimvol<=5 OR $descriptionsimvol>= 170) { echo "brd-red"; } ?>" type="text" name="altname[<?=$option_id?>][znachenie]" value="<?=$znachenie?>" /><div data-field="target" class="form-simvol">
			<?php echo strlen(utf8_decode($znachenie)); ?>
		</div></div>
	<?php }
	else {
        echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\"/></div>";
    }
    }
}
?>
</div> <!-- form-1 -->
		
<div id="tab_c2">
<?php $sqlop = "SELECT*FROM options WHERE tip = 'color_site'";
$resop = mysql_query($sqlop);
$op = mysql_num_rows($resop);

if($op > 0) {
  
  echo "";
  
  for($i=0; $i < $op; $i++) {
    $p = mysql_fetch_array($resop);
    $name_op = $p["name_op"];
    $znachenie = $p["znachenie"]; 
    $alt_name = $p["alt_name"]; 
    $option_id = $p["option_id"];
	$placeholder = $p["placeholder"];
		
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
	}
    elseif($alt_name == "site_telefon"){ 
	    echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control js-phone phonez\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\" /></div>";
	}
	elseif($alt_name == "site_name") { ?>
		<div class="cont_td_1"><?=$name_op?>:</div><div class="cont_td_2"><input class="form-control" type="hidden" name="altname[<?=$option_id?>][alt_name]" value="<?=$alt_name?>" /><input class="form-control form-name <?php $namesimvol = strlen(utf8_decode($znachenie)); if($namesimvol>=5 && $namesimvol<= 71) { echo "brd-green"; } if($namesimvol<=5 OR $namesimvol>= 70) { echo "brd-red"; } ?>" type="text" name="altname[<?=$option_id?>][znachenie]" value="<?=$znachenie?>" /><div data-field="target" class="form-simvol">
			<?php echo strlen(utf8_decode($znachenie)); ?>
		</div></div>
	<?php }
	elseif($alt_name == "site_description") { ?>
		<div class="cont_td_1"><?=$name_op?>:</div><div class="cont_td_2"><input class="form-control" type="hidden" name="altname[<?=$option_id?>][alt_name]" value="<?=$alt_name?>" /><input class="form-control form-name <?php $descriptionsimvol = strlen(utf8_decode($znachenie)); if($descriptionsimvol>=5 && $descriptionsimvol<= 171) { echo "brd-green"; } if($descriptionsimvol<=5 OR $descriptionsimvol>= 170) { echo "brd-red"; } ?>" type="text" name="altname[<?=$option_id?>][znachenie]" value="<?=$znachenie?>" /><div data-field="target" class="form-simvol">
			<?php echo strlen(utf8_decode($znachenie)); ?>
		</div></div>
	<?php }
	else {
        echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\"/></div>";
    }
    }
}
?>
</div><!-- form-2 -->
<div id="tab_c3">
<?php $sqlop = "SELECT*FROM options WHERE tip = 'seo'";
$resop = mysql_query($sqlop);
$op = mysql_num_rows($resop);

if($op > 0) {
  
  echo "";
  
  for($i=0; $i < $op; $i++) {
    $p = mysql_fetch_array($resop);
    $name_op = $p["name_op"];
    $znachenie = $p["znachenie"]; 
    $alt_name = $p["alt_name"]; 
    $option_id = $p["option_id"];
	$placeholder = $p["placeholder"];
		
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
	}
    elseif($alt_name == "site_telefon"){ 
	    echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control js-phone phonez\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\" /></div>";
	}
	elseif($alt_name == "site_name") { ?>
		<div class="cont_td_1"><?=$name_op?>:</div><div class="cont_td_2"><input class="form-control" type="hidden" name="altname[<?=$option_id?>][alt_name]" value="<?=$alt_name?>" /><input class="form-control form-name <?php $namesimvol = strlen(utf8_decode($znachenie)); if($namesimvol>=5 && $namesimvol<= 71) { echo "brd-green"; } if($namesimvol<=5 OR $namesimvol>= 70) { echo "brd-red"; } ?>" type="text" name="altname[<?=$option_id?>][znachenie]" value="<?=$znachenie?>" /><div data-field="target" class="form-simvol">
			<?php echo strlen(utf8_decode($znachenie)); ?>
		</div></div>
	<?php }
	elseif($alt_name == "site_description") { ?>
		<div class="cont_td_1"><?=$name_op?>:</div><div class="cont_td_2"><input class="form-control" type="hidden" name="altname[<?=$option_id?>][alt_name]" value="<?=$alt_name?>" /><input class="form-control form-name <?php $descriptionsimvol = strlen(utf8_decode($znachenie)); if($descriptionsimvol>=5 && $descriptionsimvol<= 171) { echo "brd-green"; } if($descriptionsimvol<=5 OR $descriptionsimvol>= 170) { echo "brd-red"; } ?>" type="text" name="altname[<?=$option_id?>][znachenie]" value="<?=$znachenie?>" /><div data-field="target" class="form-simvol">
			<?php echo strlen(utf8_decode($znachenie)); ?>
		</div></div>
	<?php }
	else {
        echo "<div class=\"cont_td_1\">$name_op:</div><div class=\"cont_td_2\"><input class=\"form-control\" type=\"hidden\" name=\"altname[$option_id][alt_name]\" value=\"$alt_name\" /><input class=\"form-control\" type=\"text\" name=\"altname[$option_id][znachenie]\" value=\"$znachenie\" placeholder=\"$placeholder\"/></div>";
    }
    }
}
?>
</div><!-- form-3 -->
		</div>
	</div>
</div>
<div class="cont_btn">	
	         <input type="submit" name="option" class="btn-success" value="Сохранить">
</div>

</form>