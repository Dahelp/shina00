<?php defined('BYPSHOP') or die('Access denied'); 

$title = "Оформление заказа";
include("includes/header.php"); 

?>
<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	    <div class="cont_index">
<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
}
?>		
<h1>Оформление заказа</h1>
 <?php
 if(isset($_SESSION['order']['res'])){
    echo $_SESSION['order']['res'];
 }
 ?>
 <?php if($_SESSION['cart']): // проверка корзины, если в корзине есть товары ?>
 <a href="/cart.html?exit=korzina" class="btn btn-danger btn-cart-clean" style="margin: 0 0 15px 0;color: #fff;">Очистить корзину</a>
 <form method="post" action="" enctype="multipart/form-data">
	<div class="pages-cont-row">
		<div class="cart_prod">       
			<div id="prodcart" class="table-responsive">
	<table class="table table_cart table-bordered">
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
                        <img src="<?=PRODUCTIMG?><?=$item['img']?>" width="100" title="" border="0" />
                        <?php } else { ?>
                        <img src="../userfiles/nof.jpg" width="100" title="" border="0" />
                        <?php } ?>
                    </a>
				</td>
                <td class="td_text-left"><a href="/<?=$item['url_alt']?><?=PREFIX?>"><?=$item['name']?></a><br />[код товара: <?=$item['article']?>]</td>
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
	
<!--	<div class="sposob-dostavki">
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
-->
	<div class="sposob-dostavki">
		<h2>Способы доставки:</h2>
            <table class="zakaz-data" border="0" cellspacing="0" cellpadding="0">
			    <tr class="notauth2">
				    <td class="zakaz-txt"><input type="radio" name="dostavka" value="1" /></td><td class="zakaz-txt">Самовывоз (со склада)</td>
				</tr>
				<tr class="notauth2">
		            <td class="zakaz-txt"><input type="radio" name="dostavka" value="2" /></td><td class="zakaz-txt">Доставка до транспортной компании (Деловые линии, ПЭК, СДЭК, Байкал Сервис, КИТ, Энергия, и другими транспортными компаниями по согласованию с менеджером)</td>
                </tr>
			</table>
	</div>	
	
	<h2>Информация для связи:</h2>
 
	<table class="zakaz-data" border="0" cellspacing="0" cellpadding="0">
	  <tr class="notauth">
		<td class="zakaz-txt"><font color="red">*</font> Имя</td>
		<td class="zakaz-inpt"><input type="text" name="name" placeholder="Введите имя" value="<?=htmlspecialchars($_SESSION['order']['name'])?>" /></td>
	  </tr>
	  <tr class="notauth">
		    <td class="zakaz-txt"><font color="red">*</font> Телефон</td>
		    <td class="zakaz-inpt"><input type="text" class="phonez" name="telefon" placeholder="Введите телефон" value="<?=htmlspecialchars($_SESSION['order']['name'])?>" /></td>
	    </tr>
	  <tr class="notauth">
		<td class="zakaz-txt"><font color="red">*</font> Е-маил</td>
		<td class="zakaz-inpt"><input type="text" name="email" placeholder="test@mail.ru" value="<?=htmlspecialchars($_SESSION['order']['email'])?>" /></td>

	  </tr>
	  <tr>
		<td class="zakaz-txt">Примечание </td>
		<td class="zakaz-txtarea">
		    <textarea class="textarea_z_win" rows="5" cols="50" placeholder="Позвоните пожалуйста завтра после 12:00" name="prim"><?=htmlspecialchars($_SESSION['order']['prim'])?></textarea>
			<textarea class="textarea_z_mob" rows="5" cols="12" placeholder="Позвоните пожалуйста завтра после 12:00" name="prim_mob"><?=htmlspecialchars($_SESSION['order']['prim_mob'])?></textarea>
		</td>
	  </tr>
	</table>
	<table class="zayvka_p3"><tbody><tr><td><input type="checkbox" name="politika" id="politika3" value="pk" /></td><td style="font-size:16px;padding:0 0 0 20px">Я соглашаюсь с <a href="/politika-konfidencialnosti<?=PREFIX?>">политикой конфиденциальности</a> и даю согласие на обработку персональных данных</td></tr></tbody></table>
    
    <div class="order_submit"><a href="javascript:history.go(-1)">Продолжить покупки</a> <input type="submit" name="order" id="continue3" class="zakaz_order" value="Оформить заказ" /></div>
	
	</form>
  <?php else: ?>
    <p>Корзина пуста, перейдите в <a href="/catalog.html">каталог</a> для продолжения покупок.</p>   
  <?php endif; ?>
<?php unset($_SESSION['order']); ?>    
</div>
	</div>
</div>
<?php include("includes/footer.php"); ?>