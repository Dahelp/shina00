<?php defined('BYPSHOP') or die('Access denied');

if($tiposize) {
    $sqltitle = mysql_query("SELECT*FROM tiposize WHERE size = '".$tiposize."'");
	$rtit = mysql_fetch_array($sqltitle);
	$description = "".$rtit["description_size"]."";
	$keywords = "".$rtit["keywords_size"]."";
	$title = "".$rtit["title_size"]."";
	if($title !="") { $title = "$title"; } else { $title = "Размер шин ".$tiposize.""; }
	if($description !="") { $description = "$description"; } else { $description = "Подобрать шины по размеру ".$tiposize." можно в нашем интернет магазине, всегда низкие цены. Доставка по всем городам России."; }
	if($keywords !="") { $keywords = "$keywords"; } else { $keywords = "".$tiposize.", размер, шины"; }
} else {
	$title="Типоразмеры шин";
    $description = "Большой ассортимент шин в разделе подобрать шины по типоразмеру. Доставка по всем городам России.";
}
include("includes/header.php"); ?>

<div class="contentwrapper">
<?php include("includes/leftbar.php"); ?>
	<div class="content">
	<?php if(!empty($_SESSION['total_quantity'])): ?>
					    <?php include("includes/korzina_mobile.php");?>
					<?php endif; ?>
	    <div class="cont_index">

<?php
if(isset($_SESSION['answer'])){
    echo $_SESSION['answer'];
    unset($_SESSION['answer']);
} ?>	
	<h1 style="color:#FFDE00">Типоразмеры шин</h1>	
<?php 
    
  
    // Выводим таблицу
  echo "<div class=\"sh-flex-tiposize\">";  
      
      $sqlq = mysql_query ("SELECT goods_attribute.attribute_text, tiposize.url_alt_size FROM goods_attribute, tiposize WHERE goods_attribute.attribute_text = tiposize.size AND goods_attribute.attribute_id = '2' GROUP BY goods_attribute.attribute_text");
      $resq =  mysql_num_rows($sqlq); 
	  for($i=0; $i<$resq; $i++){
      $rq = mysql_fetch_array($sqlq);
      $attribute_text = $rq["attribute_text"];
	  $url_alt_size = $rq["url_alt_size"];
		  if($url_alt_size !=""){
			echo "<div class=\"sh-flex-tiposize-td\"><a href=\"/".$url_alt_size."".PREFIX."\" title=\"Размер шин ".$attribute_text."\">".$attribute_text."</a></div>";                       
		  }
	  }
    echo "</div>";

  
?>	
	
</div>
	</div>
</div>

<?php include("includes/footer.php"); ?>