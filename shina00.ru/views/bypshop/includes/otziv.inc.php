
<?php
			    $sql_otz=mysql_query("SELECT*FROM otziv WHERE goods_id = '".$goods['goods_id']."' LIMIT 10");
			    $res_otz=mysql_num_rows($sql_otz);
				if($res_otz>0) { ?>
	<span itemprop="review" itemscope itemtype="http://schema.org/Review">			
<?php				for($s=0;$s<$res_otz;$s++){
					$ot=mysql_fetch_array($sql_otz);
					$otz_imya = $ot["otz_imya"];
					$otz_sity = $ot["otz_sity"];
					$otz_date = $ot["otz_date"];
					$otz_text = $ot["otz_text"];
					$otz_bal = $ot["otz_bal"];
					
					$otz_id = $ot["otz_id"];
					$finger_up = $ot["finger_up"];
					$finger_down = $ot["finger_down"];
					
					if($otz_bal == 5) { $bal = "p5.png"; }
     				elseif($otz_bal == 4) { $bal = "r4.png"; }
     				elseif($otz_bal == 3) { $bal = "r3.png"; }
     				elseif($otz_bal == 2) { $bal = "r2.png"; }
     				elseif($otz_bal == 1) { $bal = "r1.png"; }
     				elseif($otz_bal == 0) { $bal = "zero.png"; }
					
					echo "<div class=\"b_otz\">
					        <div class=\"b_otz_str\">
							    <div class=\"b_str_1\">$otz_imya ($otz_sity)</div>
								<div class=\"b_str_2\"><img src=\"../views/bypshop/images/reting/$bal\" width=\"88\" height=\"19\" alt=\"Оценка $otz_bal\" title=\"Оценка $otz_bal\" /></div>
								<div class=\"b_str_3\">$otz_date</div>
							</div>
							<div class=\"b_otz_str\">$otz_text</div>";
							
						
					echo "</div>";	?>

<span itemprop="author" itemscope itemtype="http://schema.org/Person">
	<meta itemprop="name" content="<?=$otz_imya?>">
</span>
<meta itemprop="datePublished" content="<?=$otz_date?>">
	<span itemprop="reviewRating" itemscope itemtype="http://schema.org/Rating">
		<meta itemprop="ratingValue" content="<?=$otz_bal?>">
		<meta itemprop="worstRating" content="1">
        <meta itemprop="bestRating" content="5">
	</span>
<meta itemprop="reviewBody" content="<?=$otz_text?>">

<?php			   
				} ?>
</span>				
			    <?php } else { 
				
				echo "<div class=\"no_otz\">Отзыв на товар <strong>".$goods['name']."</strong> еще не оставлен.</div>";

				}
			?>
