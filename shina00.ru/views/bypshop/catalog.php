<?php defined('BYPSHOP') or die('Access denied'); if(isset($_GET['move']) == 1) { ?>

<div class="products">
<?php if($products): // если получены товары категории ?>
<?php foreach($products as $product): ?>
<?php if(!isset($_COOKIE['display']) OR $_COOKIE['display'] == 'grid'): // если вид - сетка ?>
<!-- Табличный вид продуктов -->			
<div class="newprod4">
    <div class="newprod_img2"><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <img src="<?=PRODUCTIMG?>no_image.jpg" alt="" title="" />
      <?php } else { ?>
          <img src="<?=PRODUCTIMGMINI?><?=$product['img']?>" alt="" />
      <?php } ?>
          </a></div>
    <div class="resiz_img">
	      <div  class="prod_xkt"><span>Код: <?=$product['article']?></span></div>
          <div class="newprod_name4"><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>"><?=$product['name']?></a></div>
          <div  class="prod_xkt"><span><?php 
  if($product["paysys_action"] !="") { echo "<font style=\"text-decoration:line-through\">".$product['price']."</font><br /><font style=\"color:#ff0000\">".$product["paysys_action"]."</font>"; }
                          else { echo "<span>".$product['price']."</span>"; } ?> руб.</span></div>
          
    </div>
</div>      
<!-- Табличный вид продуктов -->
<?php else: // если линейный вид ?>
<!-- Линейный вид продуктов -->
<div class="product-line">					
	<div class="product-line-img">
      <a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <center><img src="<?=PRODUCTIMG?>no_image.jpg" height="48" alt="" title="" /></center>
      <?php } else { ?>  
           <img src="<?=PRODUCTIMGMINI?><?=$product['img']?>" width="48" alt="" />
      <?php } ?></a>
	</div>
	<div class="product-line-price">
		<p>Цена :  <span><?=$product['price']?></span></p>
		<p class="cat-line-more"><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>">подробнее...</a></p>
	</div>	
	<div class="product-line-opis">
		<h2><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>"><?=$product['name']?></a></h2>
		<p><?=$product['anons']?></p>
	</div>	
</div>
<!-- Линейный вид продуктов -->
<?php endif; // конец условия переключателя видов  ?>
<?php endforeach; ?>
<div class="clr"></div>
<?php if($pages_count > 1) pagination($page, $pages_count); ?>
      <div class="brand_content">
      <?php $sql_brn=mysql_query("SELECT*FROM brands WHERE alt_cat = '$route'");
      $res_brn = mysql_fetch_array($sql_brn);
	  $brand_content = $res_brn["brand_content"];
      echo "$brand_content"; ?>
	  </div>
<?php else: ?>
    <p>Здесь товаров пока нет!</p>
<?php endif; ?>	
<a name="nav"></a>
</div>

<?php exit();                           
}

if(!empty($titles)) { $title="$titles"; $description="$titles, купить, цена"; $keywords = str_replace(" ",", ",$titles); }
else{ $title="Каталог товаров"; $description="Каталог товаров"; $keywords = "Каталог товаров"; }

include("includes/header.php"); ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>
	    <div class="cont_index">

    
<ul class="kroshka"><?=$breadcrumbs;?></ul> <!-- .kroshka -->
<script type="text/javascript">
		window.dataLayer = window.dataLayer || [];
		dataLayer.push({
			"ecommerce": {
				"detail": {
					"products": [
						{
							"id" : <?=$page_category['brand_id']?>,
							"name" : "<?=$page_category['brand_name']?>",
							"category" : "Категория/<?=$page_category['tip']?>"

						}       ]
				}
			}
		});
</script>

<span itemscope itemtype="http://schema.org/Product">
  <h1 itemprop="name"><?=$titles?></h1>
<!-- Меню корневых категорий -->
<?php

$numcols=4;

$queryw="SELECT * FROM brands 
            WHERE parent_id = '$mod_id' AND hide = 'show'"; 
$resultw=mysql_query($queryw); 
$total=mysql_num_rows($resultw); 
if($total>0){
echo "<div class=\"menu2\">";
while ($row=mysql_fetch_array($resultw)) {  
                
                $filename[] = $row['brand_id'];
  } 

// Вычисляем число строк
  $number = (int)($total/$numcols);
  if((float)($total/$numcols) - $number != 0) $number++;

  // Формируем промежуточный двумерный массив
  for($k = 0; $k < $number; $k++)
  {
    for($j = 0; $j < $numcols; $j++)
    {
      $arr[$k][$j] = $filename[$j*$number + $k];
    }
  } 

  // Выводим таблицу
echo "<table cellpadding=\"0\" cellspacing=\"0\" style=\"width:100%;height:20px;padding:20px 0 10px 10px\">";
  for($k = 0; $k < $number; $k++)
  {
    echo "<tr>";
    for($j = 0; $j < $numcols; $j++)
    {
      
      $dir="SELECT * FROM `brands` WHERE brand_id = '".$arr[$k][$j]." AND hide = 'show''
                ORDER BY brand_id ASC";                          
      $subdir=mysql_query($dir);
      $comp=mysql_fetch_array($subdir);
      $alt_cat=$comp['alt_cat'];
      $brand_name=$comp['brand_name']; 

if($arr[$k][$j] !="") {

  echo "<td valign=\"top\"><div class=\"brand_name\"><a href=\"$sites/$alt_cat.html\">$brand_name</a></div></td>";

}
    }
    echo "</tr>";
  } 
echo "</table></div>";
}
?>
<div class="clr"></div>
<div class="sort">
<div class="vid-sort">
<div class="form_slider">
                  <script>
  jQuery(document).ready(function(){

$(".load").hide();
/* слайдер цен */

jQuery(".slider").slider({
	min: <?=$minprice?>,
	max: <?=$maxprice?>,
	values: [<?=$minprice?>,<?=$maxprice?>],
	range: true,
	stop: function(event, ui) {
		jQuery("input#minCost").val(jQuery(".slider").slider("values",0));
		jQuery("input#maxCost").val(jQuery(".slider").slider("values",1));
       $(".load").fadeIn(300,function() {
       $.ajax({
            type: "GET",
            url: "<?=$sites?><?=$_SERVER['REQUEST_URI']?>",
            data: "value1="+ui.values[0]+"&value2="+ui.values[1]+"&move=1",
            success: function(html){
              $(".load").fadeOut(300,function() {
                $(".products").html(html).hide().fadeIn(300);
              });  
            }
        });
      });
    },
    slide: function(event, ui){
		jQuery("input#minCost").val(jQuery(".slider").slider("values",0));
		jQuery("input#maxCost").val(jQuery(".slider").slider("values",1));
    }
});

jQuery("input#minCost").change(function(event, ui){

	var value1=jQuery("input#minCost").val();
	var value2=jQuery("input#maxCost").val();

    if(parseInt(value1) > parseInt(value2)){
		value1 = value2;
		jQuery("input#minCost").val(value1);
	}
  jQuery(".slider").slider("values",0,value1);


});

	
jQuery("input#maxCost").change(function(){
		
	var value1=jQuery("input#minCost").val();
	var value2=jQuery("input#maxCost").val();
	
	if (value2 > <?=$maxprice?>) { value2 = <?=$maxprice?>; jQuery("input#maxCost").val(<?=$maxprice?>)}

	if(parseInt(value1) > parseInt(value2)){
		value2 = value1;
		jQuery("input#maxCost").val(value2);
	}
	jQuery(".slider").slider("values",1,value2);
});

// фильтрация ввода в поля 
//	jQuery('input').keypress(function(event){
//		var key, keyChar;
//		if(!event) var event = window.event;
		
//		if (event.keyCode) key = event.keyCode;
//		else if(event.which) key = event.which;
	
//		if(key==null || key==0 || key==8 || key==13 || key==9 || key==46 || key==37 || key==39 ) return true;
//		keyChar=String.fromCharCode(key);
		
//		if(!/\d/.test(keyChar))	return false;
	
//	});

});     

  </script>
  <form action="#" method="post">
			<div class="formCost">
				<label for="minCost">Цена: от</label> <input type="text" id="minCost" value="<?=$minprice?>" disabled="disabled" />
				<label for="maxCost">до</label> <input type="text" id="maxCost" value="<?=$maxprice?>" disabled="disabled" />
			</div>
			<div class="sliderCont">
					<div class="slider"></div>
			</div>
  </form>                  

</div>
<div class="form_display"> 
    <div class="sort_1">
		Вид: 
			<a href="/<?=$page_category['alt_cat']?><?=PREFIX?>" id="grid" class="grid_list"><img src="../views/bypshop/images/vid-tabl.gif" alt="табличный вид" /></a> 
			<a href="/<?=$page_category['alt_cat']?><?=PREFIX?>" id="list" class="grid_list"><img src="../views/bypshop/images/vid-line.gif" alt="линейный вид" /></a>  
	</div>
    <div class="sort_2"> 	
		Сортировать по:&nbsp;   
            <a id="param_order" class="sort-top"><?=$order?></a>
                <div class="sort-wrap">
                    <?php foreach($order_p as $key => $value): ?>
                        <?php if($value[0] == $order) continue; ?>
                                     <a href="<?=$sites?>/<?=$route?>.html?order=<?=$key?>" class="sort-bot"><?=$value[0]?></a>                        
                    <?php endforeach; ?>
                </div>
	</div>
</div>				
</div> <!-- .vid-sort -->
</div> <!-- .sort -->
<div class="load"></div>

<div class="products" itemtype="http://schema.org/AggregateOffer" itemscope="" itemprop="offers">
<?php if($products): // если получены товары категории ?>
<meta content="<?=$count_goods?>" itemprop="offerCount">
<meta content="<?=$minprice?>" itemprop="lowPrice">
<meta content="<?=$maxprice?>" itemprop="highPrice">
<meta content="RUB" itemprop="priceCurrency">
<?php foreach($products as $product): ?>
<?php if(!isset($_COOKIE['display']) OR $_COOKIE['display'] == 'grid'): // если вид - сетка ?>
<!-- Табличный вид продуктов -->			
<div class="newprod4">
    <div class="newprod_img2"><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <img src="<?=PRODUCTIMG?>no_image.jpg" alt="" title="" />
      <?php } else { ?>
          <img src="<?=PRODUCTIMGMINI?><?=$product['img']?>" alt="" />
      <?php } ?>
          </a></div>
    <div class="resiz_img">
	      <div  class="prod_xkt"><span>Код: <?=$product['article']?></span></div>
          <div class="newprod_name4"><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>"><?=$product['name']?></a></div>
          <div  class="prod_xkt"><?php 
  if($product["paysys_action"] !="") { echo "<font style=\"text-decoration:line-through\">".$product['price']."</font><br /><font style=\"color:#ff0000\">".$product["paysys_action"]."</font>"; }
                          else { echo "<span style=\"color:#fff;font-size:20px\">".$product['price']."</span>"; } ?> руб.</div>
          
    </div>
</div>      
<!-- Табличный вид продуктов -->
<?php else: // если линейный вид ?>
<!-- Линейный вид продуктов -->
<div class="product-line">					
	<div class="product-line-img">
      <a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <center><img src="<?=PRODUCTIMG?>no_image.jpg" height="48" alt="" title="" /></center>
      <?php } else { ?>  
           <img src="<?=PRODUCTIMGMINI?><?=$product['img']?>" width="48" alt="" />
      <?php } ?></a>
	</div>
	<div class="product-line-price">
		<p>Цена :  <span><?=$product['price']?></span></p>
		<p class="cat-line-more"><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>">подробнее...</a></p>
	</div>	
	<div class="product-line-opis">
		<h2><a href="<?=$sites?>/<?=$product['url_alt']?>.html" title="<?=$product['name']?>"><?=$product['name']?></a></h2>
		<p><?=$product['anons']?></p>
	</div>	
</div>
<!-- Линейный вид продуктов -->
<?php endif; // конец условия переключателя видов  ?>
<?php endforeach; ?>
<div class="clr"></div>
<?php if($count_pages > 1) pagination($page, $count_pages); ?>
      <div class="brand_content">
      <?php $sql_brn=mysql_query("SELECT*FROM brands WHERE alt_cat = '$route'");
      $res_brn = mysql_fetch_array($sql_brn);
	  $brand_content = $res_brn["brand_content"];
      echo "$brand_content"; ?>
	  </div>
<?php else: ?>
    <p>Здесь товаров пока нет!</p>
<?php endif; ?>	

</div>
</span>
        </div>
	</div>
</div>

<?php include("includes/footer.php"); ?>