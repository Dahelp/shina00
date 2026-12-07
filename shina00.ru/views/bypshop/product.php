<?php defined('BYPSHOP') or die('Access denied'); session_start();

$sqltit = mysql_query("SELECT*FROM goods_description WHERE url_alt = '$route'");
$tu=mysql_fetch_array($sqltit);
if($goods['price'] !="0") { $dop_title = "Цена ".$goods['price']." руб."; }
$title="".$tu['title']."";
if($title == '') {$title = "".$goods['name']."";}
$description = "".$tu['description']." ".$dop_title."";
$keywords = "".$tu['keywords']."";

include("includes/header.php");   ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>

	    <div class="cont_index" itemscope itemtype="http://schema.org/Product">
            <?php if($goods): // если есть запрошенный товар ?>
  
                <ul itemscope="" itemtype="http://schema.org/BreadcrumbList" class="kroshka">
<?php if(count($brand_name) > 1): // если подкатегория (слайдер, моноблок...) ?>
            <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>catalog<?=PREFIX?>"><span itemprop="name">Каталог</span><meta itemprop="position" content="2"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?><?=$brand_name[0]['alt_cat']?><?=PREFIX?>"><span itemprop="name"><?=$brand_name[0]['brand_name']?></span><meta itemprop="position" content="3"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?><?=$brand_name[1]['alt_cat']?><?=PREFIX?>"><span itemprop="name"><?=$brand_name[1]['brand_name']?></span><meta itemprop="position" content="4"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$goods['name']?><meta itemprop="name" content="<?=$goods['name']?>"><link itemprop="item" href="<?=PATH?><?=$route?><?=PREFIX?>"><meta itemprop="position" content="5"></span></li>
    <?php elseif(count($brand_name) == 1): // если не дочерняя категория ?>
            <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>"><meta itemprop="name" content="Главная"><i class="fa fa-home"></i><meta itemprop="position" content="1"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?>catalog<?=PREFIX?>"><span itemprop="name">Каталог</span><meta itemprop="position" content="2"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><a itemprop="item" href="<?=PATH?><?=$brand_name[0]['alt_cat']?><?=PREFIX?>"><span itemprop="name"><?=$brand_name[0]['brand_name']?></span><meta itemprop="position" content="2"></a></span></li> / 
			<li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$goods['name']?><meta itemprop="name" content="<?=$goods['name']?>"><link itemprop="item" href="<?=PATH?><?=$route?><?=PREFIX?>"><meta itemprop="position" content="3"></span></li>
    <?php endif; ?>
</ul> <!-- .kroshka -->
<script type="text/javascript">
		window.dataLayer = window.dataLayer || [];
		dataLayer.push({
			"ecommerce": {
				"detail": {
					"products": [
						{
							"id" : <?=$goods['goods_id']?>,
							"name" : "<?=$goods['name']?>",
							"category" : "<?=$goods['tip']?>"

						}       ]
				}
			}
		});
</script>
                <h1 itemprop="name"><?=$goods['name']?></h1>
				
				<?php 

    $sqlotz = "SELECT*FROM otziv WHERE goods_id = '".$goods['goods_id']."' AND otz_hide = 'show'";  
    $resotz = mysql_query($sqlotz);
    $n = mysql_num_rows($resotz);
    
	$sql7 = ("SELECT otz_bal FROM otziv WHERE goods_id = '".$goods['goods_id']."'");
    $result7 = mysql_query($sql7);
    $rs7 = mysql_num_rows($result7);

    $sum = mysql_fetch_array(mysql_query("SELECT sum(otz_bal) FROM otziv WHERE goods_id = '".$goods['goods_id']."'"));

    $sum_bal = $sum[0];
     if($rs7 > 0) {
     $total_bal = $sum_bal/$rs7;
     
     if($total_bal == 5) { $bal = "p5.png"; }
     if($total_bal >= 4.5 && $total_bal < 5) { $bal = "p52.png"; }
     if($total_bal >= 4 && $total_bal < 4.5) { $bal = "p52.png"; }
     if($total_bal >= 3.5 && $total_bal < 4) { $bal = "p4.png"; }
     if($total_bal >= 3 && $total_bal < 3.5) { $bal = "p42.png"; }
     if($total_bal >= 2.5 && $total_bal < 3) { $bal = "p3.png"; }
     if($total_bal >= 2 && $total_bal < 2.5) { $bal = "p32.png"; }
     if($total_bal >= 1.5 && $total_bal < 2) { $bal = "p2.png"; }
     if($total_bal >= 1 && $total_bal < 1.5) { $bal = "p22.png"; }
     if($total_bal >= 0.5 && $total_bal < 1) { $bal = "p1.png"; }
     if($total_bal > 0 && $total_bal < 0.5) { $bal = "p12.png"; }

     }
     else { $bal = "azero.png"; }
  
  echo "<div class=\"ball\">
            <div class=\"ball0\"><!--noindex--><span style=\"color:#fff;font-size:14px\">Артикул: <span itemprop=\"sku\">".$goods['article']."<span></span><!--/noindex--></div>";
			if($n>0) { echo "<span itemprop=\"aggregateRating\" itemscope itemtype=\"http://schema.org/AggregateRating\">"; }
			echo "<div class=\"ball1\">Всего отзывов: ";
			if($n>0) { echo "<span itemprop=\"reviewCount\">"; }
			echo "$n";
			if($n>0) { echo "</span>"; }
			echo "| Рейтинг: </div><div class=\"ball2\"><img src=\"../views/bypshop/images/reting/$bal\" width=\"88\" height=\"19\" title=\"Средний оценочный рейтинг: $total_bal\" alt=\"Средний оценочный рейтинг: $total_bal\" />";
			if($n>0) { echo "- <span itemprop=\"ratingValue\">$total_bal</span>"; }
			echo "</div>";
			if($n>0) { echo "</span>"; }
			echo "</div>";

?>
				<div class="detail_prod">
                    <div class="img_prod">
                        <?php if($goods['img'] == "") { ?>
                            <img src="<?=PRODUCTIMG?>no_image.jpg" alt="" title="" itemprop="image" />
                        <?php } else { ?>
                            <a href="<?=PRODUCTIMG?><?=$goods['img']?>" data-fancybox="gallery">
                            <img src="<?=PRODUCTIMG?><?=$goods['img']?>" title="<?=$goods['name']?>" alt="<?=$goods['name']?>" style="float: left;" itemprop="image" /></a>
                        <?php } ?>
                    
					<?php if($goods['img_slide']): // если есть картинки галереи ?>
                    <div class="item_gallery">
                        <div class="item_thumbs">
                            <?php foreach($goods['img_slide'] as $item): ?>
                                <a data-fancybox="gallery" title="<?=$goods['name']?>" href="<?=GALLERYIMG?>thumbs/<?=$item?>"><img src="<?=GALLERYIMG?>photos/<?=$item?>" /></a>
                            <?php endforeach; ?>
                        </div> <!-- .item_thumbs -->
                    </div> <!-- .item_gallery -->
                    <?php endif; ?>
					<div style="float:left;padding:20px 0 0 0">

<script>(function(w,doc) {
if (!w.__utlWdgt ) {
    w.__utlWdgt = true;
    var d = doc, s = d.createElement('script'), g = 'getElementsByTagName';
    s.type = 'text/javascript'; s.charset='UTF-8'; s.async = true;
    s.src = ('https:' == w.location.protocol ? 'https' : 'http')  + '://w.uptolike.com/widgets/v1/uptolike.js';
    var h=d[g]('body')[0];
    h.appendChild(s);
}})(window,document);
</script>
<div data-mobile-view="true" data-share-size="30" data-like-text-enable="false" data-background-alpha="0.0" data-pid="1826715" data-mode="share" data-background-color="#ffffff" data-share-shape="round-rectangle" data-share-counter-size="12" data-icon-color="#ffffff" data-mobile-sn-ids="fb.vk.tw.ok.wh.tm.vb." data-text-color="#000000" data-buttons-color="#FFFFFF" data-counter-background-color="#ffffff" data-share-counter-type="disable" data-orientation="horizontal" data-following-enable="false" data-sn-ids="fb.vk.ok.wh.vb.mr.em." data-preview-mobile="false" data-selection-enable="false" data-exclude-show-more="true" data-share-style="1" data-counter-background-alpha="1.0" data-top-button="false" class="uptolike-buttons" ></div>

</div>
					</div>
                    <div class="short-opais">					    
					    <!-- opisanie -->
						<div class="price_table" itemprop="offers" itemscope itemtype="http://schema.org/Offer">
						    <meta itemprop="price" content="<?=$goods['price']?>">
						    <meta itemprop="priceCurrency" content="RUB">
							<meta itemprop="priceValidUntil" content="<?php echo $date = substr(date('Y-m-d H:i:s', strtotime($order->date.'1 day')),0,10);?>">							
							<link itemprop="url" href="<?=PATH?><?=$route?>">
						    <table>
							    <tr>
									<td>
										<form action="/<?=$route?><?=PREFIX?>" method="post">
										<div class="td_price">Цена: <span><?=$goods['price']?></span> руб</div>
										<?php if($goods['stock_status_id'] != '0') { ?>										
											<div class="td_submit">
												<?php if($_SESSION['cart'][$goods['goods_id']]) { ?>
													<button data-id="<?=$goods["goods_id"]?>" style="display:none;" class="btn btn-primary addtocart my_plus-<?=$goods['goods_id']?> korzina-<?=$goods["goods_id"]?> clear-korzina" data-max="<?=$goods["quantity"]?>" value="Заказать">В корзину</button>
													<button href="javascript:;" onclick="getCart(); return false;" class="btn btn-success vkorzine-<?=$goods["goods_id"]?> clear-vkorzine">В корзине</button>												
												<?php }else{ ?>
													<button data-id="<?=$goods["goods_id"]?>" class="btn btn-primary addtocart my_plus-<?=$goods['goods_id']?> korzina-<?=$goods["goods_id"]?> clear-korzina" data-max="<?=$goods["quantity"]?>" value="Заказать">В корзину</button>
													<button href="javascript:;" onclick="getCart(); return false;" class="btn btn-success vkorzine-<?=$goods["goods_id"]?> clear-vkorzine" style="display:none;">В корзине</button>
												<?php } ?>
											</div>
											<link itemprop="availability" href="http://schema.org/InStock" />
										<?php } else { ?>
											<link itemprop="availability" href="http://schema.org/PreOrder" />
										<?php } ?>							
									</form>
									</td>
								</tr>
								<tr>
								
                            <?php if($goods['stock_status_id'] == '0') { ?>
								<td class="td_submit_zakaz">
								<div class="kl1">
									<a data-fancybox="" data-src="#zakaz_tovar-<?=$goods['goods_id']?>" href="javascript:;">Под заказ</a>
								</div>
								<!-- click -->
                                <form id="zakaz_tovar-<?=$goods['goods_id']?>" action="" method="post" class="click-1">
				
				                    <div class="click_view"><h2>Заказать товара под заказ</h2></div>
					                <div class="form_1click">
					                    <div class="fc-3"><?=$goods['name']?><input type="hidden" name="name_tovar" value="<?=$goods['name']?>"></div>
					                    <div class="fc-1">
						                    <div class="fc_name">Имя <span>*</span></div>
							                <div class="fc_input"><input type="text" name="fio_click" placeholder="Укажите Ф.И.О." required="required"></div>
						                </div>
						                <div class="fc-1">
						                    <div class="fc_name">Телефон <span>*</span></div>
						                	<div class="fc_input"><input type="text" name="tell_click" id="telForm" maxlength="20" class="js-phone phonez" placeholder="Укажите телефон для обратной связи" required="required"></div>
						                </div>
						                <div class="fc-1">
						                    <div class="fc_name">E-Mail <span>*</span></div>
						                	<div class="fc_input"><input type="text" name="email_click" placeholder="Укажите ваш e-mail" required="required"></div>
						                </div>
						                <div class="fc-1">
						                    <div class="fc_name">Комментарий к заказу</div>
						                	<div class="fc_textarea"><textarea name="prim_click" placeholder="Комментарий к заказу (количество, время для обратного звонка или другую необходимую информацию)"></textarea></div>
						                </div>
						                <div class="fc-2">
						                    <table class="zayvka_p3"><tbody><tr><td><input type="checkbox" name="politika" id="politika2" value="pk" /></td><td style="font-size:16px;padding:0 0 0 20px">Я соглашаюсь с<br><a href="/politika-konfidencialnosti<?=PREFIX?>">политикой конфиденциальности</a> и даю согласие на обработку персональных данных</td></tr></tbody></table>
						                	<input class="clickButton" id="continue2" name="zakaz_tovar" type="submit" value="Отправить" />
						                </div>
					                </div>
					
				                </form>
                            <!-- click -->
								</td>
							<?php } else { ?>

								<td class="td_submit_click">
									<div class="kl1">
										<a data-fancybox="" data-src="#1click-<?=$goods['goods_id']?>" href="javascript:;">Купить в 1 клик</a>
									</div>							
                            <!-- click -->
                                <form id="1click-<?=$goods['goods_id']?>" action="" method="post" class="click-1">
				
				                    <div class="click_view"><h2>Купить товар в 1 клик</h2></div>
					                <div class="form_1click">
					                    <div class="fc-3"><?=$goods['name']?><input type="hidden" name="name_tovar" value="<?=$goods['name']?>"></div>
					                    <div class="fc-1">
						                    <div class="fc_name">Ф.И.О. <span>*</span></div>
							                <div class="fc_input"><input type="text" name="fio_click" placeholder="Укажите Ф.И.О." required="required"></div>
						                </div>
						                <div class="fc-1">
						                    <div class="fc_name">Телефон <span>*</span></div>
						                	<div class="fc_input"><input type="text" name="tell_click" id="telForm" maxlength="20" class="js-phone phonez" placeholder="Укажите телефон для обратной связи" required="required"></div>
						                </div>
						                <div class="fc-1">
						                    <div class="fc_name">E-Mail <span>*</span></div>
						                	<div class="fc_input"><input type="text" name="email_click" placeholder="Укажите ваш e-mail" required="required"></div>
						                </div>
						                <div class="fc-1">
						                    <div class="fc_name">Комментарий к заказу</div>
						                	<div class="fc_textarea"><textarea name="prim_click" placeholder="Комментарий к заказу (количество, время для обратного звонка или другую необходимую информацию)"></textarea></div>
						                </div>
						                <div class="fc-2">
						                    <table class="zayvka_p3"><tbody><tr><td><input type="checkbox" name="politika" id="politika2" value="pk" /></td><td style="font-size:16px;padding:0 0 0 20px">Я соглашаюсь с<br><a href="/politika-konfidencialnosti<?=PREFIX?>">политикой конфиденциальности</a> и даю согласие на обработку персональных данных</td></tr></tbody></table>
						                	<input class="clickButton" id="continue2" name="zakaz_1click" type="submit" value="Отправить" />
						                </div>
					                </div>
					
				                </form>
                            <!-- click -->
							<?php } ?>
								</td>
							</tr>
						</table>
						</div>
						<div class="panelnews"><!-- harakteristics -->
						  <div class="harakt_table">
						    <table>
				                <tr itemprop="brand" itemscope itemtype="http://schema.org/Brand">
				                    <td>Производитель:</td><td itemprop="name"><?=$goods['vendor']?></td>
					            </tr>
				                <tr>	  
					                <td>Модель:</td><td itemprop="model"><?=$goods['model']?></td>
				                </tr>
					            <tr>	  
					                <td>Наличие на складе:</td><td><?=$goods['quantity']?> шт</span></td>
				                </tr>
								<?php if($goods['quantity']==0) { ?>
								<noindex>
									<?php 
										$sqlnal = mysql_query("SELECT date_scheduling FROM in_stock WHERE goods_id = '".$goods["goods_id"]."' LIMIT 1");
												$nl = mysql_fetch_array($sqlnal);
												if( $nl["date_scheduling"] == "0000-00-00") { }else{
												list($n1, $n2) = explode(" ", $nl["date_scheduling"]);
									?>
									<tr>	  
										<td class="color-red">Примерная дата поступления товара:</td><td class="color-red" itemprop="model"><?php echo "".$n1.""; ?></td>
									</tr>
								<?php } ?>
								</noindex>
								<?php } ?>
				            </table>	  
				            <?php
				                $sql_att2 = mysql_query("SELECT * FROM attribute, goods_attribute WHERE attribute.attribute_id = goods_attribute.attribute_group_id AND goods_attribute.goods_id = '".$goods['goods_id']."' GROUP BY goods_attribute.attribute_group_id ORDER BY attribute.attribute_position ASC");
					            $rat2 = mysql_num_rows($sql_att2);
				
					            for($j=0; $j<$rat2; $j++) {
					            	$ra2 = mysql_fetch_array($sql_att2);
					            	$attribute_name2 = $ra2["attribute_name"];
					            	$attribute_group_id2 = $ra2["attribute_group_id"];

                	                echo "<h2>$attribute_name2</h2>";					
			
			    	            $sql_att = mysql_query("SELECT*FROM attribute, goods_attribute WHERE attribute.attribute_id = goods_attribute.attribute_id AND goods_attribute.attribute_group_id = '".$attribute_group_id2."' AND goods_attribute.goods_id = '".$goods['goods_id']."'");
					            $rat = mysql_num_rows($sql_att);
					            
					                echo "<table>";
					            for($i=0; $i<$rat; $i++) {
					
					            	$ra = mysql_fetch_array($sql_att);
					            	$attribute_name = $ra["attribute_name"];
					            	$attribute[] = $ra["attribute_text"];
					            	$attribute_text  = $ra["attribute_text"];
					            	$color2 = ($i % 2) ? "#535f58" :'#46524c';
					            	echo "<tr style=\"background-color:$color2\"><td class=\"td-attribute-1\">$attribute_name</td><td class=\"td-attribute-2\">$attribute_text</td></tr>";
					            }
					            echo "</table>";
					            }
				            ?>
				       	    
						  </div>
						  <div class="td_hrt"></div>
							<div itemprop="description">
							<?=$goods['content']?>
	                        </div>
                             
						</div>				

					</div>
				</div> <!-- .detail_prod -->
				<div class="clr"></div>
				<div class="tabs tabs-style-linemove">
					<nav class="komp_prod">
						<ul>
							<li><a href="/<?=$route?><?=PREFIX?>#section-linemove-1">Рекомендуемые товары</a></li>
                            <li><a href="/<?=$route?><?=PREFIX?>#section-linemove-2">Доставка</a></li>
                            <li><a href="/<?=$route?><?=PREFIX?>#section-linemove-3">Отзывы (<?=$count_otzyvy?>)</a></li>
							<?php
			                    $sql_cr=mysql_query("SELECT*FROM goods_cross WHERE goods_id = '".$goods['goods_id']."'");
			                    $res_cr=mysql_num_rows($sql_cr);
				                if($res_cr>0) { ?>
							<li><a href="/<?=$route?>#section-linemove-4"><span>Аналоги</span></a></li>
							<li><a href="/<?=$route?>#section-linemove-5"><span>ОЕМ номера</span></a></li>
							<? } ?>
                        </ul>
					</nav>
					<nav class="mobil_prod">
				        <ul>
                            <li><a href="/<?=$route?><?=PREFIX?>#section-linemove-1">Похожие</a></li>
                            <li><a href="/<?=$route?><?=PREFIX?>#section-linemove-2">Дос-вка</a></li>
                            <li><a href="/<?=$route?><?=PREFIX?>#section-linemove-3">Отзывы</a></li>
                        </ul>
					</nav>
				
		        <div class="content-wrap">
					<section id="section-linemove-1">
    			<div class="rec_tb">
			    <?php 
                    $sql_rec=mysql_query("SELECT*FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = '".$goods['goods_brandid']."' AND goods.goods_id !='".$goods['goods_id']."' LIMIT 5");
				    $res_rec=mysql_num_rows($sql_rec);
				    for($t=0;$t<$res_rec;$t++){
					$rc=mysql_fetch_array($sql_rec);
			    ?>
			    <div class="rec_1">
				    <div class="rec_img">
					    <a href="<?=$sites?>/<?=$rc['url_alt']?>.html" title="<?=$rc['name']?>">
					        <?php if($rc['img'] == "") { ?>
           			            <img src="../userfiles/nof.jpg" alt="" title="" />
      			            <?php } else { ?>
        			            <img src="<?=PRODUCTIMG?><?=$rc['img']?>"  title="<?=$rc['name']?>" alt="<?=$rc['name']?>" />
    			            <?php } ?>
					    </a>
					</div>
					<div class="rec_name"><a href="<?=$sites?>/<?=$rc['url_alt']?>.html" title="<?=$rc['name']?>"><?=$rc['name']?></a></div>
					<div class="rec_price"><?=$rc['price']?> руб.</div>
				</div>
			    <?php } ?>
                </div>
			    </section>
                <section id="section-linemove-2">
			    <div class="long-sities">
				    <strong><?php echo "".$goods['name'].""; ?></strong> можно купить в нашей компании с отправкой по России в следующие города транспортными компаниями по согласованию с менеджерами: Москва, Санкт-Петербург, Новосибирск, Нижний Новгород, Екатеринбург, Самара, Омск, Казань, Челябинск, Ростов-на-Дону, Уфа, Волгоград, Пермь, Красноярск, Саратов, Воронеж, Тольятти, Краснодар, Ульяновск, Ижевск, Ярославль, Барнаул, Иркутск, Владивосток, Хабаровск, Новокузнецк, Оренбург, Рязань, Пенза, Тюмень, Набережные Челны, Астрахань, Липецк, Томск, Кемерово, Тула, Махачкала, Киров, Чебоксары, Иваново, Брянск, Калининград, Магнитогорск, Курск, Тверь, Нижний Тагил, Улан-Удэ, Архангельск, Ставрополь, Курган, Белгород, Мурманск, Калуга, Орел, Сочи, Смоленск, Чита, Владимир, Владикавказ, Череповец, Волжский, Саранск, Тамбов, Вологда, Сургут, Таганрог, Комсомольск-на-Амуре, Кострома, Нальчик, Петрозаводск, Стерлитамак, Дзержинск, Братск, Йошкар-Ола, Орск, Ангарск, Нижневартовск, Новороссийск, Сыктывкар, Нижнекамск, Прокопьевск, Грозный, Рыбинск, Шахты, Благовещенск, Бийск, Великий Новгород, Старый Оскол, Зеленоград, Якутск, Псков, Северодвинск, Балаково, Петропавловск-Камчатский, Златоуст, Армавир, Энгельс, Сызрань, Каменск-Уральский, Подольск, Южно-Сахалинск, Березники, Новочеркасск, Волгодонск, Абакан, Рубцовск, Майкоп, Миасс, Салават, Уссурийск, Ковров, Коломна, Находка, Альметьевск, Пятигорск, Норильск, Новомосковск,  Первоуральск, Невиномысск, Димитровград, Кисловодск, Камышин, Муром, Назрань, Новочебоксарск, Нефтекамск, Хасавюрт, Ачинск, Елец, Черкесск, Северск, Новокуйбышевск, Ленинск-Кузнецкий, Арзамас, Октябрьский, Нефтеюганск, Батайск, Киселевск, Новотроицк, Обнинск, Великие Луки, Элиста,  Кызыл, Ухта, Сарапул, Канск, Соликамск, Междуреченск, Новошахтинск, Глазов, Дербент, Усть-Илимск, Серов, Зеленодольск, Балашиха, Бронницы,  Дзержинский, Долгопрудный, Домодедово, Дубна, Железнодорожный, Жуковский, Звенигород, Климовск, Королёв, Котельники, Красноармейск, Краснознаменск, Лобня, Лосино-Петровский, Протвино, Пущино, Реутов, Рошаль, Троицк, Фрязино, Химки, Черноголовка, Щербинка, Электрогорск, Электросталь, Юбилейный, Щёлково, Шатура, Чехов, Талдом, Ступино, Солнечногорск, Серпухов, Серебряные Пруды, Сергиев Посад, Хотьково, Руза, Раменское, Пушкино, Львовский, Павловский Посад, Орехово-Зуево, Озёры, Одинцово, Ногинск, Наро-Фоминск, Мытищи, Можайск, Люберцы, Луховицы, Лотошино, Видное, Красногорск, Коломна, Клин, Кашира, Истра, Зарайск, Егорьевск, Дмитров, Воскресенск, Ярцево, Волоколамск и другие города России.
                </div>
			    </section>
                <section id="section-linemove-3">

                <?php include("includes/otziv.inc.php"); ?>

                </section>
				 <?php if($res_cr>0){ ?>
						<section id="section-linemove-2">
						    <table class="table table-bordered" style="text-align:center">
                                <tbody>
                                <?php $sqlan = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$goods['goods_id']."' AND goods_cross.equipment_manufacturer = '2'");
				      			    $resan = mysql_num_rows($sqlan);
					  
					  			    for($g=0; $g<$resan; $g++) {
						  			    $ran = mysql_fetch_array($sqlan);
									    $cross_name = $ran["cross_name"];
									    $manufacturer_name = $ran["manufacturer_name"];
									    $tip_cross = $ran["tip_cross"];
						                $cross_abbreviated_name = $ran["cross_abbreviated_name"];
									    if($tip_cross == 1){ $tip = "Внешняя часть";}
									    if($tip_cross == 2){ $tip = "Внутренняя часть";}
										if($tip_cross == 3){ $tip = "Не определено";}
										if($tip_cross == 4){ $tip = "Комплект из 2х частей";}
						
									    $color = ($g % 2) ? "#fff" :'#eee';
									    if($tip_cross != 3) { $class = "analog_td1"; } else {$class = "analog_td2";}

                        			    echo "<div class=\"analog_tr\" style=\"background-color:$color\"><div class=\"$class\">$manufacturer_name</div><div class=\"$class\">";
						if($cross_abbreviated_name !="") { echo "<a href=\"filter-".$cross_abbreviated_name."".PREFIX."\" title=\"Фильтр ".$cross_name." ".$manufacturer_name." аналог для фильтра ".$goods['model']."\">$cross_name</a>"; }
						else { echo "$cross_name"; }
						echo "</div>";
						
									    if($tip_cross != 3) { echo "<div class=\"$class cros_mb\">$tip</div>";}
						
									    echo "</div>";						
						  
					  			    }
				
							    ?>								

								</tbody>
							</table>
						</section>
						<section id="section-linemove-3">
						<table class="table table-bordered" style="text-align:center">
                                <tbody>							
						        <?php $sqlan2 = mysql_query("SELECT*FROM goods_cross, manufacturer WHERE goods_cross.manufacturer_id = manufacturer.manufacturer_id AND goods_cross.goods_id = '".$goods['goods_id']."' AND goods_cross.equipment_manufacturer = '1'");
						$resan2 = mysql_num_rows($sqlan2);
					  
					  for($g=0; $g<$resan2; $g++) {
						  $ran2 = mysql_fetch_array($sqlan2);
						$cross_name2 = $ran2["cross_name"];
						$manufacturer_name2 = $ran2["manufacturer_name"];
						$tip_cross2 = $ran2["tip_cross"];
						$cross_abbreviated_name2 = $ran2["cross_abbreviated_name"];
						if($tip_cross2 == 1){ $tip2 = "Внешняя часть";}
						if($tip_cross2 == 2){ $tip2 = "Внутренняя часть";}
						if($tip_cross2 == 3){ $tip2 = "Не определено";}
						if($tip_cross2== 4){ $tip2 = "Комплект из 2х частей";}
						
						$color2 = ($g % 2) ? "#fff" :'#eee';
						if($tip_cross2 != 3) { $class = "analog_td1"; } else {$class = "analog_td2";}

                        echo "<div class=\"analog_tr\" style=\"background-color:$color2\"><div class=\"$class\">$manufacturer_name2</div><div class=\"$class\">";
						if($cross_abbreviated_name2 !="") { echo "<a href=\"filter-".$cross_abbreviated_name2."".PREFIX."\" title=\"Фильтр ".$cross_name2." ".$manufacturer_name2." аналог для фильтра ".$goods['model']."\">$cross_name2</a>"; }
						else { echo "$cross_name2"; }
						echo "</div>";
						
						if($tip_cross2 != 3) { echo "<div class=\"$class cros_mb\">$tip2</div>";}
						
						echo "</div>";
					  }
				
				?>
								</tbody>
							</table>
						</section>
					<?php } ?>
            </div>
			</div>
            <script src="../views/bypshop/js/cbpFWTabs.js"></script>
		    <script>
			(function() {

				[].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
					new CBPFWTabs( el );
				});

			})();
            </script>
            <div class="clr"></div>
			
            <?php else: ?>

            <?php endif; ?>				
				
		</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>