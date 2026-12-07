	<div class="pages-cont-row">
		<div class="cart_prod">
			<div class="col-md-12 table-responsive">
				<table class="table table_cart table-striped table-bordered">
					<thead>
						 <tr>
							<th class="td_text-center">Изображение</th>
							<th class="td_text-left">Название</th>
							<th class="td_text-left"></th>
							<th class="td_text-center">Количество</th>
							<th class="td_text-left"></th>
							<th class="td_text-right">Цена за шт.</th>
							<th class="td_text-right">Всего</th>
							<th class="td_text-right"></th>
						 </tr>
					</thead>
					<tbody>
						<?php foreach($_SESSION['cart'] as $key => $item): ?>
						<?php $tips[] = "".$item['tip'].""; ?>
						<tr>
							<td class="text-center">
								<a href="/<?=$item['url_alt']?>">
									<?php if($item['img'] != "") { ?>
									<img src="../userfiles/product_img/baseimg/<?=$item['img']?>" width="100" title="" border="0" />
									<?php } else { ?>
									<img src="../userfiles/nof.jpg" width="100" title="" border="0" />
									<?php } ?>
								</a>
							</td>
							<td class="td_text-left"><a href="/<?=$item['url_alt']?>"><?=$item['name']?></a><br />[код товара: <?=$item['article']?>]</td>
							<td class="td_text-left"><span data-id="<?=$key?>" class="btn btn-card-info my-minus-<?=$key?> my-minus-cart"><i class="fa fa-minus-circle"></i></span></td>
							<td class="td_text-center"><span class="qty-item qty-cart"><?=$item['qty']?></span><div class="cart-nal">В наличии: <?=$item['quantity']?> шт.</div></td>
							<td class="td_text-left"><span data-id="<?=$key?>" class="btn btn-card-info my-plus-<?=$key?> my-plus-cart"><i class="fa fa-plus-circle"></i></span></td>
							<td class="td_text-center"><?php $skidka = $item['oldprice'] - $item["price"];
													if($item['oldprice']) { echo "<div class=\"action_oldprice2\">".$item['oldprice']."</div><div class=\"action_price\">".$item['price']."</div><div class=\"action_skidka\">Вы экономите: ".$item['goods_skidka']."&nbsp;руб.</div>"; }
													else { echo "".$item['price'].""; } ?></td>
							<td class="td_text-right"><?php echo $item['qty']*$item['price']; ?></td>
							<td class="td_text-right"><span class="btn btn-card-danger del-item-cart" data-id="<?=$key?>"><i class="fa fa-times-circle"></i></span></td>
						</tr>
						<?php endforeach; ?>
						<tr>
							<td class="text-right"><strong>Количество:</strong></td>
							<td class="text-right cart-qty" colspan="7"><?=$_SESSION['total_quantity']?></td>
						</tr>
						<tr>
							<td class="text-right"><strong>Общая скидка:</strong></td>
							<td class="text-right" colspan="7"><?=$_SESSION['total_skidka']?></td>
						</tr>
						<tr>
							<td class="text-right"><strong>Итого:</strong></td>
							<td class="text-right cart-sum" colspan="7"><?=$_SESSION['total_sum']?></td>
						</tr>	  
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="pages-cont-row">
		<div class="cart_prod">
			<div class="col-md-8">
				<div class="sposob-dostavki">
					<h2>Габаритные размеры заказа:</h2>
						<table class="zakaz-data" border="0" cellspacing="0" cellpadding="0">
							<tr class="notauth2">
								<td class="zakaz-txt">Вес:</td><td class="zakaz-txt"><?=$_SESSION['total_weight']?>, кг</td>
							</tr>
							<tr class="notauth2">
								<td class="zakaz-txt">Объем:</td><td class="zakaz-txt">
								<?=$_SESSION['total_volume']?>, м3</td>
							</tr>
						</table>
				</div>
			</div>
			<div class="col-md-4">
				<div class="promocode">	
					<div class="register-top heading">
						<h2 class="text-white">Промокод</h2>
					</div>
					<?php if($_SESSION['promocart']) { ?>
						<div class="col-md-12">
							<div class="promo-blk row">
								<div class="col-md-6">Промокод <?=$_SESSION['promocart']?> применён.</div>
								<div class="col-md-6">
									<button type="button" class="btn btn-primary w-100" onclick="clearPromo()">Отменить</button>
								</div>
							</div>
						</div>
					<?php }else{ ?>
					<div class="col-md-12" id="promocode">
						<div class="promo-blk row">
							<div class="col-md-6">
								<input type="text" name="promocode" class="form-control vpromo" id="promocode" data-value="" placeholder="Введите промокод">
							</div>
							<div class="col-md-6">
								<div class="btn btn-primary btn-promo w-100">Применить</div>
							</div>
						</div>
					</div>
					<div class="col-md-12 text-white" style="padding:10px 0 0 0">
						Где взять промокод? <a href="/poluchite-skidku-2-na-zakaz" title="Промо-код на скидку">Тут!</a>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
