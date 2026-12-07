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
 Файл: search_static_vse.php
-----------------------------------------------------
 Назначение: админпанель -> Все поисковые запросы
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Поисковые запросы</h1></div>
    <div class="admin_mn">
        <a href="?plag=search_static" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
	</div>
</div>
<div class="admin_options"><a href="?plag=search_static_vse">Все поисковые запросы</a></div>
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

       $sql = mysql_query("DELETE FROM search WHERE `search_name` = '$numbid'");	   
 
    }	
	if ($vibr_sumbit == 2) {
		$query2 = "UPDATE search SET hide = 'hide' WHERE `search_name` = '$numbid'";
        $res2 = mysql_query($query2) or die(mysql_error());
	}

  }
  echo "<div class='info_okk'><div class='info_okk_text'>Выполнено!</div></div>";
  echo "<meta http-equiv=refresh content=2 url=\"?plag=cat&category=$category\">";
}

?>

<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Результаты поиска </span></div>
  <div class="cont_tr">  
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
           <th class="tdz_2">Поисковый запрос</th>
		   <th class="tdz_2">Количество запросов</th>
		   <th class="tdz_2">Просмотр</th>
	   </tr>

<?php $i = 1; ?>
<?php foreach($search_static as $item): ?>

<tr class="cont_td_znach">
		  <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$item["search_name"]?>"></td>
          <td class="tdz_2"><?=$item["search_name"]?></td>
		  <td class="tdz_2"><?=$item['kolvo']?></td>
		  <td class="tdz_2"><a href="?plag=search_info&amp;search_name=<?=$item["search_name"]?>" class="bt_edit">Просмотр</a></a></td>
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
			    <option value="2">Скрыть выбранные позиции</option>
                <option value="1">Удалить выбранные позиции</option>
			   
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>

<?php if($pages_count > 1) page_admin($page, $pages_count); ?>