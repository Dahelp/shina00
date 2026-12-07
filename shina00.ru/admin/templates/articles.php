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
 Файл: articles.php
-----------------------------------------------------
 Назначение: админпанель -> Статьи
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Статьи</h1></div>
    <div class="admin_mn">
        <a href="?view=articles" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?view=add_article" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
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
		
    $sqld="SELECT*FROM articles WHERE article_id = '$numbid'";
    $resultd= mysql_query($sqld); 
    $r = mysql_fetch_array($resultd);
	if( $r["img"]!="" ){ @unlink("../userfiles/articles/baseimg/".$r["img"]); } //Удаление картинки

 	$sql = mysql_query("DELETE FROM articles WHERE `article_id` = '$numbid'"); //Удаление статьи
    $sql4 = mysql_query("DELETE FROM url_alias WHERE `view` = 'articles=$numbid'"); //Удаление ссылки ЧПУ      
 
    }

  }
    $_SESSION['answer'] = "<div class='info_okk'><div class='info_okk_text'>Выбранные статьи удалены</div></div>";
	echo "<meta http-equiv=refresh content=2 url=\"?view=articles\">";
}
if($articles){
?>

<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Статьи:</span></div>
  <div class="cont_tr">
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
	    <th class="tdz_2">Изображение</th>
		<th class="tdz_3">Название статьи</th>
		<th class="tdz_3">Ссылка</th>
		<th class="tdz_2">Дата</th>
		<th class="tdz_2">Просмотр</th>
		<th class="tdz_1">Ред.</th>
	  </tr>
<?php $i = 1; ?>      
<?php foreach($articles as $item): ?>
<?php if($item['hide'] == "lock" AND $_SESSION['auth']['role'] == "3") { ?>
<tr class="cont_td_znach<?php if($item['hide']) { echo "_".$item['hide'].""; } ?>">
    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['article_id']?>"></td>
    <td class="tdz_2"><img src="<?php
		if($item['img'] != "") { echo "".ARTICLESIMG."".$item['img'].""; }
		else { echo "../userfiles/no_image.jpg"; }
		?>" alt="<?=$item['name']?>" width="50" /></td>
    <td class="tdz_3"><?=$item['name']?></td>
	<td class="tdz_3">[../<?=$item['url_alt']?>]</td>
    <td class="tdz_2"><?=$item['date']?></td>
	<td class="tdz_1"><a target="_blank" href="/<?=$item['url_alt']?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
    <td class="tdz_1"><a href="?view=edit_article&amp;article_id=<?=$item['article_id']?>" class="bt_edit">Изменить</a></td>
</tr>
<?php } 
if($item['hide'] != "lock") {  ?>
<tr class="cont_td_znach<?php if($item['hide']) { echo "_".$item['hide'].""; } ?>">
    <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item['article_id']?>"></td>
    <td class="tdz_2"><img src="<?php
		if($item['img'] != "") { echo "".ARTICLESIMG."".$item['img'].""; }
		else { echo "../userfiles/no_image.jpg"; }
		?>" alt="<?=$item['name']?>" width="50" /></td>
    <td class="tdz_3"><?=$item['name']?></td>
	<td class="tdz_3">[../<?=$item['url_alt']?>]</td>
    <td class="tdz_2"><?=$item['date']?></td>
	<td class="tdz_1"><a target="_blank" href="/<?=$item['url_alt']?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
    <td class="tdz_1"><a href="?view=edit_article&amp;article_id=<?=$item['article_id']?>" class="bt_edit">Изменить</a></td>
</tr>
<?php } ?>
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
<?php } ?>