<?php defined('BYPSHOP') or die('Access denied'); 

if(!empty($titles)) { $title="$titles"; $description="$titles, купить, цена"; $keywords = str_replace(" ",", ",$titles); }
else{ $title="Каталог товаров"; $description="Каталог товаров"; $keywords = "Каталог товаров"; }

 include("includes/header.php"); 
 ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>

	    <div class="cont_index">

    
<ul class="kroshka"><?=$breadcrumbs;?></ul> <!-- .kroshka -->
  
  <h2><?=$titles?></h2>
<!-- Меню корневых категорий -->
<div class="menu2">
<?php 

$queryw=mysql_query("SELECT * FROM brands WHERE parent_id = '$mod_id' AND hide = 'show'"); 
$total=mysql_num_rows($queryw); 

for($k = 0; $k < $total; $k++) {
    $comp=mysql_fetch_array($queryw);
	
        $alt_cat2 = $comp['alt_cat'];
        $brand_menu2 = $comp['brand_menu'];
		$brand_name2 = $comp['brand_name'];
        $img_cat2 = $comp['img_cat'];



						
  echo "<div class=\"mc_1\">
			   <div class=\"cb-img\">";
		if($img_cat2 !="") { echo "<a href=\"/".$alt_cat2.".html\"><img src=\"../userfiles/brands/baseimg/".$img_cat2."\" alt=\"".$brand_name2."\" title=\"".$brand_name2."\" /></a>"; }
		else { echo "<img src=\"../userfiles/no_image.jpg\" alt=\"\" />"; }
		       echo "</div>
			   <div class=\"cb-span\"><a href=\"/$alt_cat2.html\">";
			   if($brand_menu2 !=""){ echo "$brand_menu2"; } else { echo "$brand_name2";}
			   echo "</a></div>
		    </div>";

}

?></div>
<div class="clr"></div>
<div class="brand_content">
      <?php $sql_brn=mysql_query("SELECT*FROM brands WHERE alt_cat = '$route'");
      $res_brn = mysql_fetch_array($sql_brn);
	  $brand_content = $res_brn["brand_content"];
      echo "$brand_content"; ?>
	  </div>

        </div>
	</div>
</div>

<?php include("includes/footer.php"); ?>