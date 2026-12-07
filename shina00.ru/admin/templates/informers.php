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
 Файл: insormers.php
-----------------------------------------------------
 Назначение: админпанель -> Информеры
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Информеры</h1></div>
    <div class="admin_mn">
        <a href="?view=informers" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_informer" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>

<div class="cont_inform">
<?php foreach($informers as $informer): ?>
<div id="<?=$informer['informer_id'];?>" class="ss">
<div class="inf-down">
<p class="toggle"></p>
<h3><?=$informer[0]?></h3>
<p class="inf-link"><a href="?view=edit_informer&amp;informer_id=<?=$informer['informer_id']?>" class="bt_edit"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></a> <a href="?view=del_informer&amp;informer_id=<?=$informer['informer_id']?>" class="bt_del"><i class="fa fa-trash-o" aria-hidden="true"></i></a></a></p>
   </div> <!-- .inf-down -->
 <div class="inf-page">
	<table id="<?=$informer['informer_id'];?>" class="admin_td" >
	  <tr class="cont_td_name">
		<th>№</th>
		<th>Название страницы</th>
		<th>Ссылка</th>
		<th>Сортировка</th>
		<th>Редактировать</th>
        <th style="padding:0 10px">Удалить</th>
	  </tr>
<?php if($informer['sub']): ?>
<?php $i = 1; ?>
<?php foreach($informer['sub'] as $key => $value): ?>
	  <tr class="cont_td_znach">
		<td class="tdz_1"><?=$i?></td>
		<td class="tdz_2"><?=$value;?></td>
		<td class="tdz_2">[../<?php $sqlinf = mysql_query("SELECT * FROM links WHERE link_id = '".$key."'");
                                    $rinf = mysql_fetch_array($sqlinf); echo $rinf['url_alt']; ?>]</td>
		<td class="tdz_2"><?=$i?></td>
		<td class="tdz_1"><a href="?view=edit_link&amp;link_id=<?=$key?>" class="bt_edit"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></td>
        <td class="tdz_1"><a href="?view=del_link&amp;link_id=<?=$key?>" class="bt_del"><i class="fa fa-trash-o" aria-hidden="true"></i></a></td>
	  </tr>
<?php $i++; ?>
<?php endforeach; ?>
<?php else: ?>
    <tr id="td_main">
        <td colspan="6"><h3>В этом информере страниц нет</h3></td>
    </tr>
<?php endif; ?>
   </table><p class="bt_inf">
	<a href="?view=add_link&amp;informer_id=<?=$informer['informer_id']?>"><input type="submit" class="btn-success" value="Добавить страницу в информер"></a>
   </p>
</div> <!-- .inf-page -->
   
</div> <!-- .ss -->
<?php endforeach; ?>
</div> <!-- #cont_table -->
		</div> <!-- .content -->
<div class="load"></div> <!-- .load -->
<div class="res"></div> <!-- .res -->
