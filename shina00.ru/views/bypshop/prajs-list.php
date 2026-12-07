<?php defined('BYPSHOP') or die('Access denied'); 

$title="".$page_params['title']."";
if($title == '') {$title = "".$page_params['name']."";}
$description = "".$page_params['description']."";
$keywords = "".$page_params['keywords']."";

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
	        <li><span itemscope="" itemprop="itemListElement" itemtype="http://schema.org/ListItem"><?=$page_params['name']?><meta itemprop="name" content="<?=$page_params['name']?>"><link itemprop="item" href="<?=PATH?><?=$route?>"><meta itemprop="position" content="2"></span></li>
        </ul>
		<h1 style="color:#FFDE00"><?php $date_price = date("d-m-Y"); echo "".$page_params['name']." $date_price"; ?></h1>

    <?php 
	    $query_prajs = mysql_query("SELECT*FROM brands WHERE parent_id = '0'");
		$res_br = mysql_num_rows($query_prajs);
		  
		for($i=0; $i<$res_br; $i++) {
			  
			$br = mysql_fetch_array($query_prajs);
			$brand_name = $br['brand_name'];
	        $brand_id = $br['brand_id'];
			$alt_cat = $br['alt_cat'];
			echo "<div class=\"prajs_brand\"><a href=\"$sites/$alt_cat.html\">$brand_name</a></div>";
			
			    $sql_prajs2 = mysql_query("SELECT*FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = '$brand_id' AND hide !='hide'");
                $res_pr2 = mysql_num_rows($sql_prajs2);
		  
		        for($j=0; $j<$res_pr2; $j++) {
			        $pr2 = mysql_fetch_array($sql_prajs2);
			        $name2 = $pr2['name'];
					$price2 = $pr2['price'];
					$article2 = $pr2['article'];
					$img2 = $pr2['img'];
			        $url_alt2 = $pr2['url_alt'];
			        $color = ($j % 2) ? "#ddd" :'#999';
			        echo "<div class=\"prajs_tr\"><div class=\"prajs_td_1\" style=\"background-color:$color\"><img alt=\"\" src=\"../views/bypshop/images/";
					if($img2 !="") { echo "foto.gif"; }
					else { echo "nofoto.gif"; }
					echo "\"></div><div class=\"prajs_td_4\" style=\"background-color:$color\">$article2</div><div class=\"prajs_td_2\" style=\"background-color:$color\"><a href=\"$sites/$url_alt2.html\" title=\"$name2\">$name2</a></div><div class=\"prajs_td_3\" style=\"background-color:$color\">";
					if($price2 !="0") { echo "<span>$price2 руб.</span>"; }
					else { echo "<span style=\"color:#ff0000\">под заказ</span>"; }
					echo "</div></div>";
		        }
			
			        $query_prajs2 = mysql_query("SELECT*FROM brands WHERE parent_id = '$brand_id'");
		            $res_br2 = mysql_num_rows($query_prajs2);
			
			        for($c=0; $c<$res_br2; $c++) {
			  
			        $br2 = mysql_fetch_array($query_prajs2);
			        $brand_name2 = $br2['brand_name'];
	                $brand_id2 = $br2['brand_id'];
			        $alt_cat2 = $br2['alt_cat'];
			        echo "<div class=\"prajs_brand_2\"><a href=\"$sites/$alt_cat2.html\">$brand_name2</a></div>";
			
	                    $sql_prajs = mysql_query("SELECT*FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = '$brand_id2' AND hide !='hide'");
                        $res_pr = mysql_num_rows($sql_prajs);
		  
		                for($b=0; $b<$res_pr; $b++) {
			                $pr = mysql_fetch_array($sql_prajs);
			                $name = $pr['name'];
					$price = $pr['price'];
					$article = $pr['article'];
					$img = $pr['img'];
			        $url_alt = $pr['url_alt'];
			        $color = ($b % 2) ? "#ddd" :'#999';
			        echo "<div class=\"prajs_tr\"><div class=\"prajs_td_1\" style=\"background-color:$color\"><img alt=\"\" src=\"../views/bypshop/images/";
					if($img !="") { echo "foto.gif"; }
					else { echo "nofoto.gif"; }
					echo "\"></div><div class=\"prajs_td_4\" style=\"background-color:$color\">$article</div><div class=\"prajs_td_2\" style=\"background-color:$color\"><a href=\"$sites/$url_alt.html\" title=\"$name\">$name</a></div><div class=\"prajs_td_3\" style=\"background-color:$color\">";
					if($price !="0") { echo "<span>$price руб.</span>"; }
					else { echo "<span style=\"color:#ff0000\">под заказ</span>"; }
					echo "</div></div>";
		                }
						
						
					$query_prajs3 = mysql_query("SELECT*FROM brands WHERE parent_id = '$brand_id2'");
		            $res_br3 = mysql_num_rows($query_prajs3);
			
			        for($g=0; $g<$res_br3; $g++) {
			  
			        $br3 = mysql_fetch_array($query_prajs3);
			        $brand_name3 = $br3['brand_name'];
	                $brand_id3 = $br3['brand_id'];
			        $alt_cat3 = $br3['alt_cat'];
			        echo "<div class=\"prajs_brand_3\"><a href=\"$sites/$alt_cat3.html\">$brand_name3</a></div>";

			
	                    $sql_prajs3 = mysql_query("SELECT*FROM goods, goods_description WHERE goods.goods_id = goods_description.goods_id AND goods.goods_brandid = '$brand_id3' AND hide !='hide'");
                        $res_pr3 = mysql_num_rows($sql_prajs3);
		  
		                for($t=0; $t<$res_pr3; $t++) {
			                $pr3 = mysql_fetch_array($sql_prajs3);
			                $name3 = $pr3['name'];
					$price3 = $pr3['price'];
					$article3 = $pr3['article'];
					$img3 = $pr3['img'];
					$url_alt3 = $pr3['url_alt'];
			  
			        $color = ($t % 2) ? "#ddd" :'#999';
			        echo "<div class=\"prajs_tr\"><div class=\"prajs_td_1\" style=\"background-color:$color\"><img alt=\"\" src=\"../views/bypshop/images/";
					if($img3 !="") { echo "foto.gif"; }
					else { echo "nofoto.gif"; }
					echo "\"></div><div class=\"prajs_td_4\" style=\"background-color:$color\">$article3</div><div class=\"prajs_td_2\" style=\"background-color:$color\"><a href=\"$sites/$url_alt3.html\" title=\"$name3\">$name3</a></div><div class=\"prajs_td_3\" style=\"background-color:$color\">";
					if($price3 !="0") { echo "<span>$price3 руб.</span>"; }
					else { echo "<span style=\"color:#ff0000\">под заказ</span>"; }
					echo "</div></div>";
		                }
			        }	
						
						
						
			        }
					
					
		}

		  ?>
	</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>