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
 Файл: protectors.php
-----------------------------------------------------
 Назначение: админпанель -> Модуль протекторы
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Протекторы</h1></div>
    <div class="admin_mn">
        <a href="?plag=protectors" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?plag=add_protector" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}

$sumbit_vibr = $_POST['sumbit_vibr'];
$vibr_sumbit = $_POST['vibr_sumbit'];

if ($sumbit_vibr) {

    $checkbox  = $_POST["checkbox"]; 
    $col = 0;

       foreach  ($checkbox as $numbid) {            

       $col  = $col + 1;

    if ($vibr_sumbit == 1) {
		
	$sqld="SELECT*FROM protector WHERE prot_id = '$numbid'";
    $resultd= mysql_query($sqld); 
    $r = mysql_fetch_array($resultd);
	if( $r["prot_img"]!="" ){ @unlink("../userfiles/protector/baseimg/".$r["prot_img"]); } //Удаление картинки

 	$sql = mysql_query("DELETE FROM protector WHERE `prot_id` = '$numbid'");
	$sql2 = mysql_query("DELETE FROM url_alias WHERE `view` = 'protect=$numbid'"); //Удаление ссылки ЧПУ

	}
    echo "<div class='info_okk'><div class='info_okk_text'>Выбранные протектора удалены</div></div>";
    echo "<meta http-equiv=refresh content=2 url=\"?plag=protectors\">";    

  }
}

?>
<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span><?=$pluglng["PLAGINSNAME"]?>:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th>№</th>
		<th class="tdz_2">Изображение</th>
		<th class="tdz_3">Наименование</th>
		<th class="tdz_3">Ссылка</th>
		<th>Просмотр</th>
		<th>Ред.</th>
	  </tr>
<?php $i = 1; ?>
<?php foreach($protectors as $item): ?>
<tr class="cont_td_znach">
  	<td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['prot_id'];?>"></td>
	<td class="tdz_1"><?=$i?></td>
	<td class="tdz_2"><img src="<?php
		if($item['prot_img'] != "") { echo "../userfiles/protector/mini/".$item['prot_img'].""; }
		else { echo "../userfiles/no_image.jpg"; }
		?>" alt="<?=$item['name']?>" width="50" /></td>
	<td class="tdz_3"><?=$item['prot_name']?></td>
	<td class="tdz_3">[../<?=$item['url_alt']?>]</td>
	<td class="tdz_2"><a target="_blank" href="/<?=$item['url_alt']?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
	<td class="tdz_1"><a href="?plag=edit_protector&amp;prot_id=<?=$item['prot_id']?>" class="bt_edit">Изменить</a></td>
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
               <option value="1">Удалить выбранные позиции</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>
