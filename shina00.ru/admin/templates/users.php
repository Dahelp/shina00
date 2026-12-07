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
 Файл: users.php
-----------------------------------------------------
 Назначение: админпанель -> Пользователи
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

$sumbit_vibr = $_POST['sumbit_vibr'];
$vibr_sumbit = $_POST['vibr_sumbit'];

if ($sumbit_vibr) {

    $checkbox  = $_POST["checkbox"]; 
    $col = 0;

    if ($vibr_sumbit == 1) {
		
        foreach  ($checkbox as $numbid) {            

        $col  = $col + 1;
		
        if($_SESSION['auth']['user_id'] == $numbid){
          $_SESSION['answer'] = "<div class='w_warning'><div class='wmsg'>Вы не можете удалить сами себя!</div></div>";
        }else{
 	    $sql = mysql_query("DELETE FROM customers WHERE `customer_id` = '$numbid'");	
	    }
	    }
	    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные пользователи удалены</div></div>";
        echo "<meta http-equiv=refresh content=2 url=\"?view=users\">";
		
    }	
}
?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Пользователи:</span></div>
  <div class="cont_tr">  
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
	    <th>Имя</th>	    
        <th>Логин</th>
	    <th>Email</th>
        <th>Статус</th>
	    <th>Ред.</th>
	</tr> 
    
<?php $i = 1; ?>
<?php foreach($users as $item): ?>
    <tr class="cont_td_znach">
        <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['customer_id']?>"></td>
    	<td class="tdz_1"><?=$i?></td>
    	<td class="tdz_2"><?=htmlspecialchars($item['familiya'])?> <?=htmlspecialchars($item['name'])?> <?=htmlspecialchars($item['otchestvo'])?></td>
        <td class="tdz_2"><?=htmlspecialchars($item['login'])?></td>
        <td class="tdz_2"><?=htmlspecialchars($item['email'])?></td>
    	<td class="tdz_2"><?=htmlspecialchars($item['name_role'])?></td>
    	<td class="tdz_1"><a href="?view=edit_user&amp;user_id=<?=$item['customer_id']?>" class="bt_edit">Изменить</a></td>
    </tr>
<?php $i++; ?>
<?php endforeach; ?>
    
	</table>
  </div>
  </div> <!-- .content -->
  <div class="cont_btn">
  <div class="vibr_admin"><div class="admin_imgvibr"><img src="<?=ADMIN_TEMPLATE?>images/str_up.png" width="30" height="20" border="0"></div>
      <div class="admin_vibr">
            <select name="vibr_sumbit">
               <option value="1">Удалить выбранных пользователей</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>


