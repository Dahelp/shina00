<div class="footer">
    <div class="footer_menu">
	    <div class="foot_m1">
		    <span>Информация</span>
			<ul>
		        <li><a href="<?=$sites?>/" title="Главная">Главная</a></li>			
			    <li><a href="<?=$sites?>/dostavka.html" title="Доставка">Доставка</a></li>
			    <li><a href="<?=$sites?>/uslugi.html" title="Услуги">Услуги</a></li>
                <li><a href="/politika-konfidencialnosti.html" title="Политика конфиденциальности">Политика конфиденциальности</a></li>				
			    <li><a href="<?=$sites?>/kontakty.html" title="Контакты">Контакты</a></li>
			</ul>
		</div>
		<div class="foot_m1">
		    <span>Полезное для вас</span>
			<ul>
			    <li><a href="<?=$sites?>/prajs-list.html" title="Прайс-лист">Прайс-лист</a></li>
			    <li><a href="<?=$sites?>/blog.html" title="Блог">Блог</a></li>
				<li><a href="<?=$sites?>/news.html" title="Новости">Новости</a></li>
				<li><a href="<?=$sites?>/sitemap.html" title="Блог">Карта сайта</a></li>
			</ul>
		</div>
		<div class="foot_m1">
		    <span>Присоединяйтесь</span>
			<ul>
			    <!--li><a href="https://www.facebook.com/shina00ru/" title="Мы в Facebook">Facebook</a></li-->
			    <li><a href="https://vk.com/id528993911" title="Мы в ВКонтакте">ВКонтакте</a></li>
			    <li>Одноклассники</li>
			    <li>Twitter</li>
			</ul>
		</div>
		<div class="foot_m1">
		    <span>Связаться с нами</span>
			<ul>
		        <li class="foot_tell"><a href="tel:79251347734">8 925 1347734</a></li>
                <li class="foot_tell"><a href="tel:79250918626">8 925 0918626</a></li>		        
				<li>г. Калуга ул. Болдина стр.6</li>				
			    <li><a href="mailto:shina00@yandex.ru">shina00@yandex.ru</a></li>
			</ul>
		</div>
	</div>
	<div class="footer_copy">
		Все права защищены © 2010 - <?php $year = date("Y"); echo $year; ?><br />
        <a href="<?=$sites?>/" style="color:#fff">Шины для спецтехники<?php if($decode !="") { echo " г. $decode";}?></a>
		    
	</div>
        </div>
    </div>
	
<!-- Modal korzina -->
<div class="modal fade" id="exampleModalLive" tabindex="-1"  role="dialog" aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
            <div class="modal-header">
				<h5 class="modal-title" id="exampleModalLiveLabel">Корзина</h5>
				<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
			</div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Продолжить покупки</button>
                <a href="/cart" type="button" class="btn btn-danger">Оформить заказ</a>
                <button type="button" class="btn btn-primary" onclick="clearCart()">Очистить корзину</button>
            </div>
        </div>
  </div>
</div>	
	
<script src="../views/bypshop/js/bootstrap.bundle.min.js"></script>
<!-- backtelefon -->
<script src="../views/bypshop/js/maskedinput.min.js" ></script> <!-- telefon -->
    <script>
	    jQuery(function($){
            jQuery(".phonez").mask("+7(999) 999-9999");
        });
    </script>
<a data-fancybox="" data-src="#callback" href="javascript:;" id="popup__toggle"><div class="circlephone" style="transform-origin: center;"></div><div class="circle-fill" style="transform-origin: center;"></div><div class="img-circle" style="transform-origin: center;"><div class="img-circleblock" style="transform-origin: center;"></div></div></a>                                   
<form id="callback" action="/<?php if($route) { echo "".$route."".PREFIX.""; } ?>" method="post" class="click-1">				
	<div class="click_view"><h2>Заказать обратный звонок</h2></div>
		<div class="form_1click">			
		<div class="fc-1">
			<div class="fc_name">Ф.И.О. <span>*</span></div>
			<div class="fc_input"><input type="text" name="zv_fio" placeholder="Как к вам обращаться?" required="required"></div>
		</div>
		<div class="fc-1">
			<div class="fc_name">Телефон <span>*</span></div>
			<div class="fc_input"><input type="text" name="zv_telefon" maxlength="20" class="js-phone phonez" aria-invalid="false" placeholder="Оставьте телефон для связи" required="required"></div>
		</div>
		<div class="fc-1">
			<div class="fc_name">E-Mail <span>*</span></div>
			<div class="fc_input"><input type="text" name="zv_email" placeholder="Мы обязательно вам ответим" required="required"></div>
		</div>
		<div class="fc-1">
			<div class="fc_name">Комментарий</div>
			<div class="fc_textarea"><textarea name="zv_prim" placeholder="Напишите тему звонка"></textarea></div>
		</div>
		<div class="fc-2">
			<table class="zayvka_p3"><tbody><tr><td><input type="checkbox" id="politika" name="politika" value="pk" /></td><td style="font-size:13px;padding:0 0 0 20px">Я соглашаюсь с<br><a href="/politika-konfidencialnosti<?=PREFIX?>">политикой конфиденциальности</a> и даю согласие на обработку персональных данных</td></tr></tbody></table>
			<input class="clickButton" id="continue" name="zakaz_telefon" type="submit" value="Отправить" />
		</div>
	</div>					
</form>
<script>
    $(document).ready(function(){
        $('#continue').prop('disabled', true);
            $('#politika').change(function() {
                $('#continue').prop('disabled', function(i, val) {
                return !val;
            })
        });
    })
	$(document).ready(function(){
        $('#continue2').prop('disabled', true);
            $('#politika2').change(function() {
                $('#continue2').prop('disabled', function(i, val) {
                return !val;
            })
        });
    })
	$(document).ready(function(){
        $('#continue3').prop('disabled', true);
            $('#politika3').change(function() {
                $('#continue3').prop('disabled', function(i, val) {
                return !val;
            })
        });
    })
	$(document).ready(function(){
        $('#continue4').prop('disabled', true);
            $('#politika4').change(function() {
                $('#continue4').prop('disabled', function(i, val) {
                return !val;
            })
        });
    })
</script>
<!-- backtelefon -->
<?php 
	//session_destroy( );
    //session_unset( );
	
	?>
	<script src="../views/bypshop/js/workscripts.js"></script>
</body>
</html>