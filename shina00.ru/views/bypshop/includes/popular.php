<div class="main_cat">
<div class="ptech"><span>Популярные</span></div>
	<div class="tech_1">

<?php 
    $sql_rec=mysql_query("SELECT*FROM goods, goods_description, brands WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = brands.brand_id AND goods.price !='0' AND goods.hits ='1' LIMIT 4");
	$res_rec=mysql_num_rows($sql_rec);
					
	if($res_rec>0) { ?>
					
			<?php for($t=0;$t<$res_rec;$t++){	
			    $product=mysql_fetch_array($sql_rec);
			?>
			    <div class="col-4">                        
					<!-- Табличный вид продуктов -->			
<div class="newprod4 populartb">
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
          <div  class="prod_price"><span><?php 
  if($product["paysys_action"] !="") { echo "<font style=\"text-decoration:line-through\">".$product['price']."</font><br /><font style=\"color:#ff0000\">".$product["paysys_action"]."</font>"; }
                          else { echo "".$product['price'].""; } ?> руб.</span></div>
          
    </div>
</div>      
<!-- Табличный вид продуктов -->						
			    </div>
			<?php } ?>
<?php } ?>	    
		
	</div>
<div class="clr"></div>
</div>
