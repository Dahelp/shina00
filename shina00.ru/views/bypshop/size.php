<?php defined('BYPSHOP') or die('Access denied'); if(isset($_GET['move']) == 1) { ?>

<div class="products">
<?php if($products): // если получены товары категории ?>
<?php foreach($products as $product): ?>
<?php if(!isset($_COOKIE['display']) OR $_COOKIE['display'] == 'grid'): // если вид - сетка ?>
<!-- Табличный вид продуктов -->			
<div class="newprod4">
    <div class="newprod_img2"><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <img src="<?=PRODUCTIMG?>no_image.jpg" alt="" title="" />
      <?php } else { ?>
          <img src="<?=PRODUCTIMG?><?=$product['img']?>" alt="" />
      <?php } ?>
          </a></div>
    <div class="resiz_img">
	      <div  class="prod_xkt"><span>Код: <?=$product['article']?></span></div>
          <div class="newprod_name4"><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>"><?=$product['name']?></a></div>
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
      <a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <center><img src="<?=PRODUCTIMG?>no_image.jpg" height="48" alt="" title="" /></center>
      <?php } else { ?>  
           <img src="<?=PRODUCTIMG?><?=$product['img']?>" width="48" alt="" />
      <?php } ?></a>
	</div>
	<div class="product-line-price">
		<p>Цена :  <span><?=$product['price']?></span></p>
		<p class="cat-line-more"><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>">подробнее...</a></p>
	</div>	
	<div class="product-line-opis">
		<h2><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>"><?=$product['name']?></a></h2>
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

$querys = mysql_query("SELECT * FROM tiposize WHERE url_alt_size = '$route'");
$rows = mysql_fetch_assoc($querys);

$sqlmp = mysql_query("SELECT * FROM goods, goods_attribute, brands WHERE goods.goods_brandid = brands.brand_id AND goods.goods_id = goods_attribute.goods_id AND goods.hide !='hide' AND goods.price !='0' AND goods_attribute.attribute_text = '$size' AND brands.tip = 'Шины' ORDER BY price LIMIT 1");
$mp = mysql_fetch_array($sqlmp);
$minpriceseo=$mp["price"];
$minpaysysseo=$mp["paysys_action"];
$stock_status_id=$mp["stock_status_id"];

if($stock_status_id !="0"){
if($minpaysysseo !=""){$minprseo = $minpaysysseo;}
else {$minprseo = $minpriceseo;}
}else {$minprseo = $minpriceseo;}

$tipo = str_replace("-"," ", $size);
$tipo = str_replace("/"," ", $tipo);
$tipo = str_replace("*"," ", $tipo);
$tipo = str_replace("X"," ", $tipo);

$title="".$rows['title_size']."";
$description="".$rows['description_size']."";
$keywords="".$rows['keywords_size']."";

include("includes/header.php"); ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
		<?php include("includes/korzina_mobile.php");?>
	<?php endif; ?>

	    <div class="cont_index">
        <ul class="kroshka" itemscope="" itemtype="http://schema.org/BreadcrumbList">
            <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
	        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem">Шины <?=$size?><meta itemprop="name" content="Шины <?=$size?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
        </ul>
  <h1>Шины <?=$size?></h1>
  <script type="text/javascript">
		window.dataLayer = window.dataLayer || [];
		dataLayer.push({
			"ecommerce": {
				"detail": {
					"products": [
						{
							"id" : <?=$mod_id?>,
							"name" : "<?=$size?>",
							"category" : "Типоразмеры"

						}       ]
				}
			}
		});
	</script>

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
                $(".products")<?=PREFIX?>(html).hide().fadeIn(300);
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

		Вид: 
			<a href="#" id="grid" class="grid_list"><img src="../views/bypshop/images/vid-tabl.gif" alt="табличный вид" /></a> 
			<a href="#" id="list" class="grid_list"><img src="../views/bypshop/images/vid-line.gif" alt="линейный вид" /></a>  
			&nbsp;&nbsp;           
		Сортировать по:&nbsp;   
            <a id="param_order" class="sort-top"><?=$order?></a>
                <div class="sort-wrap">
                    <?php foreach($order_p as $key => $value): ?>
                        <?php if($value[0] == $order) continue; ?>
                                     <a href="<?=$sites?>/<?=$route?><?=PREFIX?>?order=<?=$key?>" class="sort-bot"><?=$value[0]?></a>                        
                    <?php endforeach; ?>
                </div>
</div>				
</div> <!-- .vid-sort -->
<div class="load"></div>
<div class="products">
<?php if($products): // если получены товары категории ?>
<?php foreach($products as $product): ?>
<?php if(!isset($_COOKIE['display']) OR $_COOKIE['display'] == 'grid'): // если вид - сетка ?>
<!-- Табличный вид продуктов -->			
<div class="newprod4">
    <div class="newprod_img2"><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <img src="<?=PRODUCTIMG?>no_image.jpg" alt="" title="" />
      <?php } else { ?>
          <img src="<?=PRODUCTIMG?><?=$product['img']?>" alt="" />
      <?php } ?>
          </a></div>
    <div class="resiz_img">
	      <div  class="prod_xkt"><span>Код: <?=$product['article']?></span></div>
          <div class="newprod_name4"><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>"><?=$product['name']?></a></div>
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
      <a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>">
      <?php if($product['img'] == "") { ?>
           <center><img src="<?=PRODUCTIMG?>no_image.jpg" height="48" alt="" title="" /></center>
      <?php } else { ?>  
           <img src="<?=PRODUCTIMG?><?=$product['img']?>" width="48" alt="" />
      <?php } ?></a>
	</div>
	<div class="product-line-price">
		<p>Цена :  <span><?=$product['price']?></span></p>
		<p class="cat-line-more"><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>">подробнее...</a></p>
	</div>	
	<div class="product-line-opis">
		<h2><a href="<?=$sites?>/<?=$product['url_alt']?><?=PREFIX?>" title="<?=$product['name']?>"><?=$product['name']?></a></h2>
		<p><?=$product['anons']?></p>
	</div>	
</div>
<!-- Линейный вид продуктов -->
<?php endif; // конец условия переключателя видов  ?>
<?php endforeach; ?>
<div class="clr"></div>
<?php if($pages_count > 1) pagination($page, $pages_count); ?>      
<?php else: ?>
    <p>Здесь товаров пока нет!</p>
<?php endif; ?>
<div class="brand_content">
      <?php $sql_brn=mysql_query("SELECT*FROM tiposize WHERE size = '$size'");
      $res_brn = mysql_fetch_array($sql_brn);
	  $text = $res_brn["text"];
      echo "$text"; ?>
	  </div>

</div>

        </div>
	</div>
</div>

<?php include("includes/footer.php"); ?>