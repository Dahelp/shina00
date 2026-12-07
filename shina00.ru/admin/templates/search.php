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
 Файл: search.php
-----------------------------------------------------
 Назначение: админпанель -> Поиск товаров
=====================================================
*/

defined('BYPSHOP') or die('Access denied');
?>
<div class="admin_options">
    <div class="admin_h1"><h1>Поиск</h1></div>
    <div class="admin_mn">
        <a href="?shop=price" class="btn btn-vse" data-tooltip="Список"><i class="fa fa-bars" aria-hidden="true"></i></a>
        <a href="?shop=add_product" class="btn btn-add" data-tooltip="Добавить"><i class="fa fa-plus" aria-hidden="true"></i></a>
	</div>
</div>
<?php include("includes/search_blok.php");?>

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}

$sumbit_vibr = $_POST['sumbit_vibr'];
$vibr_sumbit = $_POST['vibr_sumbit'];
$category = $_GET['catagory'];  

if ($sumbit_vibr) {

    $checkbox  = $_POST["checkbox"]; 
    $col = 0;

       foreach  ($checkbox as $numbid) {            

       $col  = $col + 1;

    if ($vibr_sumbit == 1) {

       $sqld="SELECT*FROM goods WHERE goods_id = '$numbid'";
       $resultd= mysql_query($sqld); 
       $r = mysql_fetch_array($resultd);
      
       if( $r["img"]!="" ){ @unlink("../userfiles/product_img/baseimg/".$r["img"]); @unlink("../userfiles/product_img/mini/".$r["img"]); }
	   
	   $images = explode("|", $r['img_slide']);
        foreach($images as $item){

	    if( $r["img_slide"]!="" ){ @unlink("../userfiles/product_img/thumbs/".$item); @unlink("../userfiles/product_img/photos/".$item); }
		
        }

 	    $sql = mysql_query("DELETE FROM goods WHERE `goods_id` = '$numbid'"); //Удаление товара
	    $sql2 = mysql_query("DELETE FROM goods_attribute WHERE `goods_id` = '$numbid'"); //Удаление аттрибутов
	    $sql3 = mysql_query("DELETE FROM goods_description WHERE `goods_id` = '$numbid'"); //Удаление описания
        $sql4 = mysql_query("DELETE FROM url_alias WHERE `view` = 'product=$numbid'"); //Удаление ссылки ЧПУ
        $sql5 = mysql_query("DELETE FROM tags WHERE `goods_tg` = '$numbid'"); //Удаление тегов
		$sql6 = mysql_query("DELETE FROM goods_pdf WHERE `goods_id` = '$numbid'"); $pdf_name = "".$numbid.".pdf"; //Удаление pdf товара 
		@unlink("../userfiles/pdf/".$pdf_name);
    }
	if ($vibr_sumbit == 2) {
		$query = "UPDATE goods SET hide = 'hide' WHERE goods_id = '".$numbid."'";
	    $res = mysql_query($query) or die(mysql_error());

	}
	if ($vibr_sumbit == 3) {
		$query = "UPDATE goods SET hide = 'show' WHERE goods_id = '".$numbid."'";
	    $res = mysql_query($query) or die(mysql_error());

	}
	if ($vibr_sumbit == 4) {
		$query = "UPDATE goods SET stock_status_id = '1' WHERE goods_id = '".$numbid."'";
	    $res = mysql_query($query) or die(mysql_error());

	}
	if ($vibr_sumbit == 5) {
		$query = "UPDATE goods SET stock_status_id = '2' WHERE goods_id = '".$numbid."'";
	    $res = mysql_query($query) or die(mysql_error());

	}
	if ($vibr_sumbit == 6) {
		$query = "UPDATE goods SET stock_status_id = '3' WHERE goods_id = '".$numbid."'";
	    $res = mysql_query($query) or die(mysql_error());

	}
	if ($vibr_sumbit == 7) {
		$query = "UPDATE goods SET stock_status_id = '4' WHERE goods_id = '".$numbid."'";
	    $res = mysql_query($query) or die(mysql_error());		
	}
	if ($vibr_sumbit == 8) {
		$sql6 = mysql_query("DELETE FROM goods_pdf WHERE `goods_id` = '$numbid'"); //Удаление pdf товара
		@unlink("../userfiles/pdf/".$numbid.".pdf");		
	}
  }
  echo "<div class='info_okk'><div class='info_okk_text'>Выбранные товары удалены</div></div>";
  echo "<meta http-equiv=refresh content=2 url=\"?shop=cat&category=$category\">";
}
$search_name = clear($_POST['search_name']);

$query = "select * from goods, goods_description where goods.goods_id = goods_description.goods_id AND concat(name,article) like '%$search_name%'";
$res = mysql_query($query) or die(mysql_error());

?>

<form action="" method="post">
<div class="cont_table">
<div class="cont_th"><span>Результаты поиска</span></div>
  <div class="cont_tr">  
    <table>
	  <tr class="cont_td_name">
	    <th class="tdz_1"><input type="checkbox" id="selall" value="1"  class="checkbox"></th>
           <th class="tdz_1">Изображение</th>		
	       <th class="tdz_2">Артикул</th>
           <th class="tdz_2">Модель</th>		   
           <th class="tdz_2">Название</th>
		   <th class="tdz_2">Цена</th>
		   <th class="tdz_2">SEO</th>
		   <th class="tdz_2">Аттрибут </th>

			<th class="tdz_2">PDF</th>
           <th class="tdz_2">Просмотр</th>
	       <th class="tdz_1">Ред.</th>
	   </tr>

<?php if(mysql_num_rows($res) > 0){
    while($row_search = mysql_fetch_assoc($res)) { 
	
	$img = $row_search['img'];
	$goods_id = $row_search['goods_id'];
	$name = $row_search['name'];
	$article = $row_search['article'];
	$model = $row_search['model'];
	$url_alt = $row_search['url_alt'];
	$price = $row_search['price'];
	$img_slide = $row_search['img_slide'];
	$tip = $tip['img_slide'];
	
	?>
<?php 

$sql_cnatt=mysql_query("SELECT*FROM goods_attribute WHERE goods_id = '".$goods_id."'");
$n_att = mysql_num_rows($sql_cnatt);

?>
<tr class="cont_td_znach<?php if($row_search['hide']) { echo "_".$row_search['hide'].""; } ?>">
		  <td class="tdz_1"><input type=checkbox class="checkbox" name='checkbox[]' value="<?=$goods_id?>"></td>
          <td class="tdz_2"><div class="img_post">
			    <img src="<?php if($img == "" OR $img == "no_image.jpg") { echo "../userfiles/no_image.jpg"; }
		            else { echo "".PRODUCTIMGMINI."".$img.""; }
		            ?>" alt="<?=$name?>" width="50" />
		    
			<div class="img_edit">
			    <table>
				    <tr>
					    <td>
			                <img src="<?php if($img == "" OR $img == "no_image.jpg") { echo "../userfiles/no_image.jpg"; }
		                    else { echo "".PRODUCTIMGMINI."".$img.""; }
		                    ?>" alt="<?=$name?>" />
					    </td>
						<td>
						    <a data-fancybox="" data-src="#edit_img-<?=$goods_id?>" href="javascript:;"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> редактировать</a>
						</td>
					</tr>
				</table>
				<div class="clr"></div>
		        
			
			</div>
			</div></td>		  
          <td class="tdz_2"><?=$article?></td>
          <td class="tdz_2"><?=$model?></td>		  
		  <td class="tdz_2"><?=$name?></td>
		  <td class="tdz_2"><?=$price?></td>
		  <td class="tdz_2"><?php 
		      $sql_seo=mysql_query("SELECT*FROM `goods_description` WHERE `goods_id` = '".$goods_id."'");
		      $rseo = mysql_fetch_assoc($sql_seo);
		      if($rseo['url_alt']=="") { $seo1 = ""; }else{$seo1=20;}
		  	  if($rseo['title']=="") { $seo2 = ""; }else{$seo2=20;}
			  if($rseo['description']=="") { $seo3 = ""; }else{$seo3=20;}
			  if($rseo['keywords']=="") { $seo4 = ""; }else{$seo4=20;}
			  
			  $sqltg = mysql_query("SELECT*FROM tags WHERE goods_tg = '".$goods_id."'");
			  $n_tg = mysql_num_rows($sqltg);
			  if($n_tg > 0) { $seo5 = "20"; }
			  elseif($n_tg =="0") {$seo5 = "0";}
			  
			  $itog_seo = $seo1+$seo2+$seo3+$seo4+$seo5;
			  
			  if($itog_seo == 20){ $st_ok = "ok1"; }
			  if($itog_seo == 40){ $st_ok = "ok1"; }
			  if($itog_seo == 60){ $st_ok = "ok2"; }
			  if($itog_seo == 80){ $st_ok = "ok3"; }
			  if($itog_seo == 100){ $st_ok = "ok3"; }
			  
			  echo "<span class=\"itog_seo_$st_ok\">$itog_seo %</span>";
		  ?></td>
		  <td class="tdz_2"><?php if($n_att>0){ echo "<span class=\"span_ok\">$n_att</span>"; } else { echo "<span class=\"span_no\">$n_att</span>"; } ?></td>
		  <td class="tdz_2">
			<?php
				$sql_pdf = mysql_query("SELECT*FROM goods_pdf WHERE goods_id ='".$goods_id."'");
				$n_pdf = mysql_num_rows($sql_pdf);
				if($n_pdf>0) {								
					echo "<i class=\"fa fa-file-pdf-o\" aria-hidden=\"true\"></i>";							
				}else {	
					echo "<a href=\"?view=pdf&mod=".$goods_id."\">Создать</a>";
				}
						
					
			?>
		  </td>
          <td class="tdz_1"><a target="_blank" href="/<?=$url_alt?><?=PREFIX?>" class="bt_edit">Просмотр</a></td>
		  <td class="tdz_1"><a href="?shop=edit_product&amp;goods_id=<?=$goods_id?>" class="bt_edit">Изменить</a></td>
</tr>

<?php } } ?>

</table>
  </div>
  </div> <!-- .content -->
  <div class="cont_btn">
  <div class="vibr_admin"><div class="admin_imgvibr"><img src="<?=ADMIN_TEMPLATE?>images/str_up.png" width="30" height="20" border="0"></div>
      <div class="admin_vibr">
            <select name="vibr_sumbit">
               <option value="">Выберите действие</option>
			   <option value="1">Удалить выбранные позиции</option>
			   <option value="2">Статус "Не активный"</option>
			   <option value="3">Статус "Активный"</option>
			   <option value="4">Статус "В наличии"</option>
			   <option value="5">Статус "Нет в наличии"</option>
			   <option value="6">Статус "Под заказ"</option>
			   <option value="7">Статус "Ожидается поступление"</option>
			   <option value="8">Удалить PDF</option>
            </select>
     </div>
     <div class="admin_sumbit_vibr">
        <input type="submit" name="sumbit_vibr" class="btn-success" value="Выполнить">
     </div></div>
  </div><!-- .bottom -->
  </form>
  
<?php 
$query2 = "select * from goods, goods_description where goods.goods_id = goods_description.goods_id AND concat(name,article) like '%$search_name%' GROUP BY goods.name";
$res2 = mysql_query($query2) or die(mysql_error());
if(mysql_num_rows($res2) > 0){
    while($row_search2 = mysql_fetch_assoc($res2)) {
		
		$img2 = $row_search2['img'];
		$goods_id2 = $row_search2['goods_id'];
		$name2 = $row_search2['name'];
		$article2 = $row_search2['article'];
		$model2 = $row_search2['model'];
		$url_alt2 = $row_search2['url_alt'];
		$price2 = $row_search2['price'];
		$img_slide2 = $row_search2['img_slide'];
		
		// если есть базовая картинка
        if($img2 != ""){
            $baseimg = '<img width="250" src="' .PRODUCTIMG.$img2. '" alt="' .$img2. '">';
        }else{
            $baseimg = '<input type="file" name="baseimg" />';
        }
        // если есть картинки галереи
        $imgslide2 = "";
        if($img_slide2){
            $images = explode("|", $img_slide2);
            foreach($images as $img2){
                $imgslide2 .= "<img class='delimg' rel='1' alt='{$img2}' src='" .GALLERYIMG. "photos/{$img2}'>";
            }
        }
?>

<form id="edit_img-<?=$goods_id2?>" action="" method="post" enctype="multipart/form-data" class="editimages">
				    <div id="goods_id" style="display: none;"><?=$goods_id2?></div>
				    <div class="click_view"><h2>Редактировать изображение</h2></div>
					<div class="form_1click">
					    <div class="fc-3"><?=$name2?><input type="hidden" name="goods_id" value="<?=$goods_id2?>"><input type="hidden" name="goods_name" value="<?=$name2?>"></div>
					    <div class="fc-1">
						    <div class="fc_name">Текущее фото:<br /></div>
							<div class="fc_input">
							    <div class="baseimg"><?=$baseimg?></div>
							</div>
						</div>
						<div class="fc-1">
						    <div class="fc_name">Загрузить новое фото:<br /></div>
							<div class="fc_input">
							    <input type="file" name="baseimg" />
							</div>
						</div>
						<div class="fc-2">
						    <input class="clickButton" name="edit_images" type="submit" value="Сохранить" />
						</div>
					</div>
    					
	</form>
<?php } } ?>	
<?php if($pages_count > 1) page_admin($page, $pages_count); ?>