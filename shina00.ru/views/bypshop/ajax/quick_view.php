<?php include( "../../config.php" ); ?>
<div align="center">
                                <form id="m" class="fancybox" name="myform" action="" method="POST">


			                    <?php if($product['stock_status_id'] != '0') { ?>
               						        <input type="hidden" name="qty" value="1" />
              						        <input type="hidden" name="goods_id" value="<?=$product['goods_id']?>" />
              						        <input type="submit" name="addtocart" class="btno nbtn2 btn-block" value="Купить">			  
		 						<?php } else { ?>
		 						            <input type="submit" class="btno nbtn2 btn-block" value="Под заказ">
         						<?php }?>
								</form>					
</div>