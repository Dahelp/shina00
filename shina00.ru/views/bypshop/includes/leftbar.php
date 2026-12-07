<?php defined('BYPSHOP') or die('Access denied'); ?>
<div id="left-bar">
<div class="left-bar-cont">
<?php if(!empty($_SESSION['total_quantity'])): ?>
<div class="korz_leftbar">

    <div class="korz_img2"></div>
					<div class="korz_info">
				        Товаров: <span class="simpleCart_qty" id="cart-total">
						
							<?php if(!empty($_SESSION['total_quantity'])): ?><?=$_SESSION['total_quantity']?><?php else: ?>0<?php endif; ?>	
						
					</span> шт.<br /> на сумму: <span class="simpleCart_total"><?=$_SESSION['total_sum']?></span> руб.</li> 
	                    <div id="korz"><a href="/cart.html">В корзину</a></div>
					</div>
</div>
<?php endif; ?>
	<div class="left-bar-menu">

        <!-- Меню категорий -->
            <div class="menu_group">
                <h2>Каталог</h2>
                <div class="suckerdiv">
				    <ul id="suckertree1">		

                    <?php $msql = mysql_query("SELECT alt_cat, brand_name, brand_id FROM brands WHERE parent_id = '0' AND hide !='hide' ORDER BY position");
					      $m = mysql_num_rows($msql);
						  for($k=0; $k<$m; $k++) {
							  $mr = mysql_fetch_array($msql);
							  $alt_cat = $mr["alt_cat"];
							  $brand_name11 = $mr["brand_name"];
							  $brand_id = $mr["brand_id"];
							  
							  $msql2 = mysql_query("SELECT alt_cat, brand_name, brand_id FROM brands WHERE parent_id = '$brand_id' AND hide !='hide' ORDER BY position");
					          $m2 = mysql_num_rows($msql2);
					?>
						<li class='cat_norm_1<?php if($brand_id=="190" OR $brand_id=="191" OR $brand_id=="195"){ echo "_big"; } ?><?php if($alt_cat == $route) { echo "_activ"; } ?>'><?php if($alt_cat == $route) { echo "<noindex>"; } ?><a class='cat_norm<?php if($brand_id=="190" OR $brand_id=="191"){ echo "_big"; } ?><?php if($alt_cat == $route) { echo " activ"; } ?>' href='<?=$sites?>/<?=$alt_cat?><?=PREFIX?>' <?php if($alt_cat == $route) { echo "rel=\"nofollow\""; } ?>><span><?=$brand_name11?></span><?php if($m2>0) { ?><span style="color:#b50000;float:right;padding:0 10px 0 0">&nbsp;&raquo;</span><?php } ?></a><?php if($alt_cat == $route) { echo "</noindex>"; } ?>					
                    <?php	if($m2>0) {
								
							echo "<ul>";
							
						    for($k2=0; $k2<$m2; $k2++) {
							    $mr2 = mysql_fetch_array($msql2);
							    $alt_cat2 = $mr2["alt_cat"];
							    $brand_name2 = $mr2["brand_name"];
								$brand_id2 = $mr2["brand_id"];
								
								$msql3 = mysql_query("SELECT alt_cat, brand_name FROM brands WHERE parent_id = '$brand_id2' AND hide !='hide' ORDER BY position");
					            $m3 = mysql_num_rows($msql3);
					?>
                        <li class='cat_norm_1<?php if($alt_cat2 == $route) { echo "_activ"; } ?>'><?php if($alt_cat2 == $route) { echo "<noindex>"; } ?><a class='cat_norm<?php if($alt_cat3 == $route) { echo " activ"; } ?>' href='<?=$sites?>/<?=$alt_cat2?><?=PREFIX?>' <?php if($alt_cat2 == $route) { echo "rel=\"nofollow\""; } ?>><span><?=$brand_name2?></span><?php if($m3>0) { ?><span style="color:#b50000;float:right;padding:0 10px 0 0">&nbsp;&raquo;</span><?php } ?></a><?php if($alt_cat2 == $route) { echo "</noindex>"; } ?>
						
						<?php	if($m3>0) {
								
							echo "<ul>";
							
						    for($k3=0; $k3<$m3; $k3++) {
							    $mr3 = mysql_fetch_array($msql3);
							    $alt_cat3 = $mr3["alt_cat"];
							    $brand_name3 = $mr3["brand_name"];
                        ?>
						<li class='cat_norm_1<?php if($alt_cat3 == $route) { echo "_activ"; } ?>'><?php if($alt_cat3 == $route) { echo "<noindex>"; } ?><a class='cat_norm<?php if($alt_cat2 == $route) { echo " activ"; } ?>' href='<?=$sites?>/<?=$alt_cat3?><?=PREFIX?>' <?php if($alt_cat3 == $route) { echo "rel=\"nofollow\""; } ?>><span><?=$brand_name3?></span></a><?php if($alt_cat3 == $route) { echo "</noindex>"; } ?>	
						<?php	}
							echo "</ul>";
						} echo "</li>"; ?>
						
						
                    <?php	} ?>

					<?php echo "</ul>"; } echo "</li>"; } ?>
					<li class='cat_norm_1_big<?php if($route == "montazh-napresovka-tcelnolitih-shin-na-diski") { echo "_activ"; } ?>'><?php if($route == "montazh-napresovka-tcelnolitih-shin-na-diski") { echo "<noindex>"; } ?><a class='cat_norm_big<?php if($route == "montazh-napresovka-tcelnolitih-shin-na-diski") { echo " activ"; } ?>' href='<?=$sites?>/montazh-napresovka-tcelnolitih-shin-na-diski<?=PREFIX?>' <?php if($route=="montazh-napresovka-tcelnolitih-shin-na-diski") { echo "rel=\"nofollow\""; } ?>><span>Монтаж (напрессовка) цельнолитых шин на диски</span></a><?php if($route=="montazh-napresovka-tcelnolitih-shin-na-diski") { echo "</noindex>"; } ?></li>

					</ul>
				</div>
            </div>	

        <!-- Меню категорий -->
		<!-- news -->
        <div class="news_arhive">
            <h2>Новости</h2>
			<?php if($news): ?>
                <?php foreach($news as $item): ?>
                    <div class="news_block">
					    <img src="/userfiles/news/baseimg/<?=$item['img']?>" title="" alt="" />
					    <span><?=$item['date']?></span><br />
                        <a href="/<?=$item['url_alt']?><?=PREFIX?>" title="<?=$item['title']?>"><?=$item['title']?></a>        			    
					</div>
                <?php endforeach; ?>
                <a href="/news<?=PREFIX?>" class="news-arh" title="Все новости">Архив новостей</a>
                <?php else: ?>
                    <p>Новостей пока нет.</p>
            <?php endif; ?>	
		</div>
        <!-- news -->		
	</div>		
</div>

</div>
