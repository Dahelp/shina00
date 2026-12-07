<div class="shiny-shina"><div class="inf" style="display: flex;">
									<span class="tel-ss"><a href="tel:79251347734">8 (925) 134-77-34</a></span>
									<div class="wp-logo">
										<img src="../views/bypshop/images/max-logo.png" alt="max" title="max" />
									</div>
									<div class="wp-logo">
										<a href="https://t.me/shinastroysnab"><img src="../views/bypshop/images/tme.png" alt="telegram" title="telegram" /></a>
									</div>									
								</div>
								<div class="inf">
									<span class="tel-ss"><a href="tel:79250918626">8 (925) 091-86-26</a></span>
								</div>
</div>
<div class="menu">
                <div class="menu_icon">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
			    <div class="menu_links">
                    <a class="menu_links-item" href="/about<?=PREFIX?>" title="О компании">О компании</a>
			    	<a class="menu_links-item" href="/catalog<?=PREFIX?>" title="Каталог">Каталог</a>
			    	<a class="menu_links-item" href="/dostavka<?=PREFIX?>" title="Доставка">Доставка</a>
			    	<a class="menu_links-item" href="/uslugi<?=PREFIX?>" title="Услуги">Услуги</a>
			    	<a class="menu_links-item" href="/blog<?=PREFIX?>" title="Блог">Блог</a>
					<a class="menu_links-item" href="/tiposize<?=PREFIX?>" title="Блог">Типоразмеры шин</a>
				    <a class="menu_links-item" href="/kontakty<?=PREFIX?>" title="Контакты">Контакты</a>				
                </div>				
<div class="menu_table">
<div class="menu_r"></div>
<?php
$sqlm = mysql_query("SELECT*FROM pages WHERE hide !='hide' AND cat_page = '1' ORDER BY position");
$rm = mysql_num_rows($sqlm);
						for($s=0; $s<$rm; $s++) {
								  
								  $resm = mysql_fetch_array($sqlm);
								  $name_page = $resm["name"];
								  $url_alt_page = $resm["url_alt"];
							  
						          if($route == "$url_alt_page") { echo "<div class=\"menu_p_activ\">$name_page</div>"; } else { echo "<div class=\"menu_p\"><a href=\"$sites/$url_alt_page.html\" title=\"$name_page\">$name_page</a></div>"; }
						
						}
?>
<div class="menu_l"></div>
</div>
</div>